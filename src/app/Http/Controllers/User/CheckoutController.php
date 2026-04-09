<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Flat shipping cost in Rupiah.
     */
    const SHIPPING_COST = 5000;

    public function index()
    {
        // Only show payment upload section if redirected from store() (checkout_success flash)
        $checkoutOrders = collect();

        if (session('checkout_success')) {
            $checkoutOrderIds = session('checkout_order_ids', []);

            if (!empty($checkoutOrderIds)) {
                $checkoutOrders = Order::with('product')
                                       ->where('user_id', Auth::id())
                                       ->whereIn('id', $checkoutOrderIds)
                                       ->latest()
                                       ->get();
            }
        } else {
            // Clear stale session from previous checkout
            session()->forget('checkout_order_ids');
        }

        $carts = Cart::with('product.sizes')
                     ->where('user_id', Auth::id())
                     ->get();

        if ($carts->isEmpty() && $checkoutOrders->isEmpty()) {
            return redirect()->route('user.cart')
                             ->with('error', 'Keranjang kosong.');
        }

        $subtotal     = $carts->sum(fn($c) => $c->quantity * $c->product->price);
        $shippingCost = self::SHIPPING_COST;
        $total        = $subtotal + $shippingCost;
        $user         = Auth::user();
        $addresses    = Address::where('user_id', Auth::id())
                               ->orderByDesc('is_default')
                               ->get();

        return view('user.checkout', compact('carts', 'subtotal', 'shippingCost', 'total', 'user', 'addresses', 'checkoutOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|in:transfer,qris',
            'payment_proof'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $carts = Cart::with('product.sizes')
                     ->where('user_id', Auth::id())
                     ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('user.cart')
                             ->with('error', 'Keranjang kosong.');
        }

        $shippingCost = self::SHIPPING_COST;

        DB::beginTransaction();
        try {
            $isFirstItem = true;
            $orderIds = [];

            foreach ($carts as $cart) {
                $product = $cart->product;

                // Check stock based on size
                if ($cart->size && $product->hasSizes()) {
                    $productSize = ProductSize::where('product_id', $product->id)
                                               ->where('size', $cart->size)
                                               ->first();

                    if (!$productSize || $productSize->stock < $cart->quantity) {
                        DB::rollBack();
                        return back()->with('error', "Stok {$product->name} ukuran {$cart->size} tidak mencukupi.");
                    }
                } else {
                    if ($product->stock < $cart->quantity) {
                        DB::rollBack();
                        return back()->with('error', "Stok {$product->name} tidak mencukupi.");
                    }
                }

                // Add shipping cost to the first item only
                $itemShipping = $isFirstItem ? $shippingCost : 0;

                $newOrder = Order::create([
                    'order_code'       => Order::generateOrderCode(),
                    'user_id'          => Auth::id(),
                    'product_id'       => $product->id,
                    'product_name'     => $product->name,
                    'product_size'     => $cart->size,
                    'product_price'    => $product->price,
                    'quantity'         => $cart->quantity,
                    'total_amount'     => $cart->quantity * $product->price,
                    'shipping_cost'    => $itemShipping,
                    'customer_name'    => $request->customer_name,
                    'customer_phone'   => $request->customer_phone,
                    'shipping_address' => $request->shipping_address,
                    'payment_method'   => $request->payment_method,
                    'status'           => 'pending',
                ]);
                $orderIds[] = $newOrder->id;

                // Decrement stock from the correct place
                if ($cart->size && $product->hasSizes()) {
                    ProductSize::where('product_id', $product->id)
                               ->where('size', $cart->size)
                               ->decrement('stock', $cart->quantity);
                } else {
                    $product->decrement('stock', $cart->quantity);
                }

                $isFirstItem = false;
            }

            Cart::where('user_id', Auth::id())->delete();

            // Handle optional payment proof upload
            if ($request->hasFile('payment_proof')) {
                $path = $request->file('payment_proof')->store('payment_proofs', 'public');
                Order::whereIn('id', $orderIds)->update(['payment_proof' => $path]);
            }

            DB::commit();

            session(['checkout_order_ids' => $orderIds]);

            return redirect()->route('user.checkout')->with('checkout_success', true);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show checkout success page — redirects to checkout.
     */
    public function success()
    {
        return redirect()->route('user.checkout');
    }
}
