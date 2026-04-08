<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Revenue;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'product'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(15);

        // Stats
        $totalOrders     = Order::count();
        $pendingOrders   = Order::where('status', 'pending')->count();
        $confirmedOrders = Order::where('status', 'confirmed')->count();

        return view('admin.orders.index', compact('orders', 'totalOrders', 'pendingOrders', 'confirmedOrders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,processing,packed,shipped,delivered,cancelled',
        ]);

        $newStatus = $request->status;

        // Restriction: Cannot move from pending to anything except cancelled without payment proof
        if ($order->status === 'pending' && $newStatus !== 'cancelled' && !$order->payment_proof) {
            return back()->with('error', 'Bukti pembayaran belum diupload oleh customer. Status hanya bisa diubah menjadi Cancelled.');
        }

        $data      = ['status' => $newStatus];

        // When confirmed → create revenue entry
        if ($newStatus === 'confirmed' && $order->status === 'pending') {
            $data['confirmed_at'] = now();

            // Create revenue record = income from this order
            Revenue::create([
                'order_id'       => $order->id,
                'order_code'     => $order->order_code,
                'description'    => "Pembayaran order {$order->order_code} - {$order->product_name}",
                'amount'         => $order->total_amount,
                'payment_method' => $order->payment_method,
                'type'           => 'order_payment',
            ]);
        }

        if ($newStatus === 'shipped') {
            $request->validate([
                'courier'         => 'required|in:jne,jnt',
                'tracking_number' => 'required|string',
            ]);
            $data['courier']         = $request->courier;
            $data['tracking_number'] = $request->tracking_number;
            $data['shipped_at']      = now();
        }

        if ($newStatus === 'cancelled' && $order->status === 'pending') {
            // Restore stock
            $order->product->increment('stock', $order->quantity);
        }

        $order->update($data);

        return back()->with('success', 'Status order diperbarui menjadi ' . ucfirst($newStatus));
    }
}