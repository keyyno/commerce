<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                       ->latest()
                       ->paginate(10);

        return view('user.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.order-detail', compact('order'));
    }

    public function uploadPayment(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);

        $path = $request->file('payment_proof')
                        ->store('payment_proofs', 'public');

        $order->update([
            'payment_proof' => $path,
            'paid_at'       => now(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }

    /**
     * User confirms delivery by uploading photo proof
     */
    public function confirmDelivery(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'shipped') {
            return back()->with('error', 'Pesanan belum dalam status pengiriman.');
        }

        $request->validate([
            'delivery_proof' => 'required|image|max:2048',
        ]);

        $path = $request->file('delivery_proof')
                        ->store('delivery_proofs', 'public');

        // Save proof but keep status as 'shipped' — staff will verify
        $order->update([
            'delivery_proof' => $path,
        ]);

        return back()->with('success', 'Bukti penerimaan berhasil diupload! Menunggu verifikasi dari staff.');
    }
}
