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
        Order::autoCancelExpired();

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

        Order::autoCancelExpired();
        $order->refresh();

        return view('user.order-detail', compact('order'));
    }

    public function uploadPayment(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Check if payment deadline has passed (7 minutes)
        if ($order->is_payment_expired) {
            $order->update(['status' => 'cancelled']);
            if ($order->product) {
                $order->product->increment('stock', $order->quantity);
            }
            return back()->with('error', 'Waktu pembayaran telah habis. Pesanan otomatis dibatalkan.');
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

    /**
     * User requests a refund
     */
    public function requestRefund(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow refund for paid orders that are not yet delivered (or delivered but having issues)
        // For simplicity, let's allow for 'confirmed', 'processing', 'packed', 'shipped'
        if (!in_array($order->status, ['confirmed', 'processing', 'packed', 'shipped'])) {
            return back()->with('error', 'Pesanan ini tidak dapat diajukan refund.');
        }

        $request->validate([
            'refund_reason' => 'required|string|min:10',
            'refund_proof'  => 'nullable|image|max:2048',
        ]);

        $data = [
            'refund_requested_at' => now(),
            'refund_reason'       => $request->refund_reason,
            'refund_status'       => 'pending',
        ];

        if ($request->hasFile('refund_proof')) {
            $data['refund_proof'] = $request->file('refund_proof')->store('refund_proofs', 'public');
        }

        $order->update($data);

        return back()->with('success', 'Permintaan refund berhasil diajukan! Menunggu verifikasi dari staff.');
    }

    /**
     * User cancels a pending order
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Hanya pesanan pending yang bisa dibatalkan.');
        }

        if ($order->payment_proof) {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak bisa dibatalkan secara manual. Silakan ajukan refund jika sudah dikonfirmasi.');
        }

        $order->update(['status' => 'cancelled']);

        // Restore stock
        if ($order->product) {
            $order->product->increment('stock', $order->quantity);
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
