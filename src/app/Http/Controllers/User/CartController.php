<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product.sizes')
                     ->where('user_id', Auth::id())
                     ->get();

        $total = $carts->sum(fn($c) => $c->quantity * $c->product->price);

        return view('user.cart', compact('carts', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1',
            'size'       => 'nullable|string',
        ]);

        $product = Product::with('sizes')->findOrFail($request->product_id);
        $qty     = $request->quantity ?? 1;
        $size    = $request->size;

        // Check stock based on whether product has sizes
        if ($product->hasSizes()) {
            if (!$size) {
                return back()->with('error', 'Silakan pilih ukuran.');
            }

            $productSize = ProductSize::where('product_id', $product->id)
                                       ->where('size', $size)
                                       ->first();

            if (!$productSize || $productSize->stock < $qty) {
                return back()->with('error', 'Stok ukuran ' . $size . ' tidak mencukupi.');
            }
        } else {
            if ($product->stock < $qty) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
        }

        // Check if same product + size already in cart
        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->where('size', $size)
                    ->first();

        if ($cart) {
            $cart->increment('quantity', $qty);
        } else {
            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'size'       => $size,
                'quantity'   => $qty,
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $product = $cart->product;

        // Check stock based on size
        if ($cart->size && $product->hasSizes()) {
            $productSize = ProductSize::where('product_id', $product->id)
                                       ->where('size', $cart->size)
                                       ->first();
            if (!$productSize || $request->quantity > $productSize->stock) {
                return back()->with('error', 'Stok ukuran ' . $cart->size . ' tidak mencukupi.');
            }
        } else {
            if ($request->quantity > $product->stock) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
        }

        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
