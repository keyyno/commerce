<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Revenue;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StaffOrderController extends Controller
{
    /**
     * Manage Transaction - All orders with full filter
     */
    public function transactions(Request $request)
    {
        $query = Order::with(['user', 'product'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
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
        $totalRevenue    = Revenue::active()->sum('amount');
        $pendingOrders   = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();

        return view('staff.transactions', compact(
            'orders', 'totalOrders', 'totalRevenue', 'pendingOrders', 'completedOrders'
        ));
    }

    /**
     * View Products (read-only)
     */
    public function products(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('stock_filter')) {
            if ($request->stock_filter === 'low') {
                $query->where('stock', '<', 10);
            } elseif ($request->stock_filter === 'out') {
                $query->where('stock', 0);
            }
        }

        $products   = $query->latest()->paginate(12);
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('staff.products', compact('products', 'categories'));
    }

    /**
     * Incoming Orders - New pending orders
     */
    public function incoming(Request $request)
    {
        $query = Order::with(['user', 'product'])
                      ->where('status', 'pending')
                      ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->paginate(15);

        return view('staff.incoming', compact('orders'));
    }

    /**
     * Verify Payment - Show orders with payment proof waiting verification
     */
    public function verify(Request $request)
    {
        $query = Order::with(['user', 'product'])
                      ->where('status', 'pending')
                      ->whereNotNull('payment_proof')
                      ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->paginate(15);

        return view('staff.verify', compact('orders'));
    }

    /**
     * Confirm (verify) a payment
     */
    public function confirmPayment(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order ini sudah diproses sebelumnya.');
        }

        if (!$order->payment_proof) {
            return back()->with('error', 'Bukti pembayaran belum diupload oleh customer.');
        }

        $order->update([
            'status'       => 'confirmed',
            'confirmed_at' => now(),
        ]);

        // Create revenue record
        Revenue::create([
            'order_id'       => $order->id,
            'order_code'     => $order->order_code,
            'description'    => "Pembayaran order {$order->order_code} - {$order->product_name}",
            'amount'         => $order->total_amount,
            'payment_method' => $order->payment_method,
            'type'           => 'order_payment',
        ]);

        return back()->with('success', 'Pembayaran order ' . $order->order_code . ' berhasil diverifikasi!');
    }

    /**
     * Reject a payment
     */
    public function rejectPayment(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order ini sudah diproses sebelumnya.');
        }

        $order->update([
            'status' => 'cancelled',
        ]);

        // Restore stock
        $order->product->increment('stock', $order->quantity);

        return back()->with('success', 'Pembayaran order ' . $order->order_code . ' ditolak dan stok dikembalikan.');
    }

    /**
     * Update Order - Show orders that need status updates
     */
    public function updateOrder(Request $request)
    {
        $query = Order::with(['user', 'product'])
                      ->whereIn('status', ['confirmed', 'processing', 'packed'])
                      ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15);

        return view('staff.update-order', compact('orders'));
    }

    /**
     * Show order detail for update
     */
    public function showOrder(Order $order)
    {
        $order->load(['user', 'product']);
        return view('staff.order-detail', compact('order'));
    }

    /**
     * Perform status update on an order
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status'               => 'required|in:confirmed,processing,packed,shipped,cancelled',
            'estimated_arrival_at' => 'nullable|date',
        ]);

        $newStatus = $request->status;

        // Restriction: Cannot move from pending to anything except cancelled without payment proof
        if ($order->status === 'pending' && $newStatus !== 'cancelled' && !$order->payment_proof) {
            return back()->with('error', 'Bukti pembayaran belum diupload oleh customer. Status hanya bisa diubah menjadi Cancelled.');
        }

        $data = ['status' => $newStatus];

        if ($newStatus === 'confirmed' && $order->status === 'pending') {
            $data['confirmed_at'] = now();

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
                'courier'         => 'required|in:jne,jnt,sicepat,anteraja,pos',
                'tracking_number' => 'required|string',
            ]);
            $data['courier']              = $request->courier;
            $data['tracking_number']      = $request->tracking_number;
            $data['estimated_arrival_at'] = $request->estimated_arrival_at;
            $data['shipped_at']           = now();
        }

        if ($newStatus === 'cancelled' && $order->status === 'pending') {
            $order->product->increment('stock', $order->quantity);
        }

        $order->update($data);

        return back()->with('success', 'Status order ' . $order->order_code . ' diperbarui menjadi ' . ucfirst($newStatus));
    }

    /**
     * Process Shipment - Orders ready to ship (packed status)
     */
    public function shipment(Request $request)
    {
        $query = Order::with(['user', 'product'])
                      ->whereIn('status', ['packed', 'shipped'])
                      ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15);

        return view('staff.shipment', compact('orders'));
    }

    /**
     * Ship an order
     */
    public function shipOrder(Request $request, Order $order)
    {
        $request->validate([
            'courier'              => 'required|in:jne,jnt,sicepat,anteraja,pos',
            'tracking_number'      => 'required|string|max:100',
            'estimated_arrival_at' => 'nullable|date',
        ]);

        $order->update([
            'status'               => 'shipped',
            'courier'              => $request->courier,
            'tracking_number'      => $request->tracking_number,
            'estimated_arrival_at' => $request->estimated_arrival_at,
            'shipped_at'           => now(),
        ]);

        return back()->with('success', 'Order ' . $order->order_code . ' berhasil dikirim dengan resi ' . $request->tracking_number);
    }

    /**
     * Verify Delivery - Show shipped orders with delivery proof waiting verification
     */
    public function verifyDelivery(Request $request)
    {
        $query = Order::with(['user', 'product'])
                      ->where('status', 'shipped')
                      ->whereNotNull('delivery_proof')
                      ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->paginate(15);

        return view('staff.verify-delivery', compact('orders'));
    }

    /**
     * Confirm delivery proof - mark order as delivered/success
     */
    public function confirmDelivery(Order $order)
    {
        if ($order->status !== 'shipped' || !$order->delivery_proof) {
            return back()->with('error', 'Order ini tidak valid untuk konfirmasi penerimaan.');
        }

        $order->update([
            'status'       => 'delivered',
            'delivered_at' => now(),
        ]);

        return back()->with('success', 'Penerimaan order ' . $order->order_code . ' berhasil dikonfirmasi! Status: Success.');
    }

    /**
     * Reject delivery proof - remove proof so user can re-upload
     */
    public function rejectDelivery(Order $order)
    {
        if ($order->status !== 'shipped' || !$order->delivery_proof) {
            return back()->with('error', 'Order ini tidak valid untuk penolakan.');
        }

        // Remove the delivery proof so user can re-upload
        if ($order->delivery_proof && \Storage::disk('public')->exists($order->delivery_proof)) {
            \Storage::disk('public')->delete($order->delivery_proof);
        }

        $order->update([
            'delivery_proof' => null,
        ]);

        return back()->with('success', 'Bukti penerimaan order ' . $order->order_code . ' ditolak. Customer harus upload ulang.');
    }

    /**
     * Report page
     */
    public function report(Request $request)
    {
        $now = Carbon::now();
        $period = $request->get('period', 'monthly');

        // Determine date range
        if ($period === 'daily') {
            $startDate = $now->copy()->startOfDay();
            $endDate   = $now->copy()->endOfDay();
        } elseif ($period === 'weekly') {
            $startDate = $now->copy()->startOfWeek();
            $endDate   = $now->copy()->endOfWeek();
        } else {
            $startDate = $now->copy()->startOfMonth();
            $endDate   = $now->copy()->endOfMonth();
        }

        // Custom date range
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $startDate = Carbon::parse($request->date_from)->startOfDay();
            $endDate   = Carbon::parse($request->date_to)->endOfDay();
        }

        // Revenue
        $totalRevenue = Revenue::active()->whereBetween('created_at', [$startDate, $endDate])->sum('amount');

        // Orders stats
        $totalOrders      = Order::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedOrders  = Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'delivered')->count();
        $cancelledOrders  = Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'cancelled')->count();
        $pendingOrders    = Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count();

        // Status distribution
        $statusDistribution = [
            'pending'    => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count(),
            'confirmed'  => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'confirmed')->count(),
            'processing' => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'processing')->count(),
            'packed'     => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'packed')->count(),
            'shipped'    => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'shipped')->count(),
            'delivered'  => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'delivered')->count(),
            'cancelled'  => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'cancelled')->count(),
        ];

        // Payment method breakdown
        $paymentBreakdown = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered'])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get();

        // Top products
        $topProducts = Product::withCount(['orders as total_sold' => function ($q) use ($startDate, $endDate) {
                            $q->whereBetween('orders.created_at', [$startDate, $endDate])
                              ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered']);
                        }])
                        ->withSum(['orders as total_revenue' => function ($q) use ($startDate, $endDate) {
                            $q->whereBetween('orders.created_at', [$startDate, $endDate])
                              ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered']);
                        }], 'total_amount')
                        ->orderByDesc('total_sold')
                        ->limit(10)
                        ->get();

        // Daily revenue for chart (last 30 days or current period)
        $chartData  = [];
        $chartStart = $startDate->copy();
        $chartEnd   = $endDate->copy();
        
        // Limit to 31 days for readability
        if ($chartStart->diffInDays($chartEnd) > 31) {
            $chartStart = $chartEnd->copy()->subDays(31);
        }

        $current = $chartStart->copy();
        while ($current <= $chartEnd) {
            $dayRevenue = Revenue::active()->whereDate('created_at', $current)->sum('amount');
            $dayOrders  = Order::whereDate('created_at', $current)->count();
            $chartData[] = [
                'date'    => $current->format('d M'),
                'revenue' => $dayRevenue,
                'orders'  => $dayOrders,
            ];
            $current->addDay();
        }

        // Recent transactions
        $recentTransactions = Order::with(['user', 'product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->limit(20)
            ->get();

        return view('staff.report', compact(
            'period', 'startDate', 'endDate',
            'totalRevenue', 'totalOrders', 'completedOrders', 'cancelledOrders', 'pendingOrders',
            'statusDistribution', 'paymentBreakdown', 'topProducts',
            'chartData', 'recentTransactions'
        ));
    }

    /**
     * Export report as PDF
     */
    public function exportPdf(Request $request)
    {
        $period = $request->input('period', 'monthly');

        if ($request->filled('date_from') && $request->filled('date_to')) {
            $startDate = Carbon::parse($request->date_from)->startOfDay();
            $endDate   = Carbon::parse($request->date_to)->endOfDay();
        } else {
            switch ($period) {
                case 'daily':
                    $startDate = Carbon::today();
                    $endDate   = Carbon::today()->endOfDay();
                    break;
                case 'weekly':
                    $startDate = Carbon::now()->startOfWeek();
                    $endDate   = Carbon::now()->endOfWeek();
                    break;
                default:
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate   = Carbon::now()->endOfMonth();
            }
        }

        $totalRevenue     = Revenue::active()->whereBetween('created_at', [$startDate, $endDate])->sum('amount');
        $totalOrders      = Order::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedOrders  = Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'delivered')->count();
        $cancelledOrders  = Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'cancelled')->count();
        $pendingOrders    = Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count();

        $statusDistribution = [
            'pending'    => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count(),
            'confirmed'  => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'confirmed')->count(),
            'processing' => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'processing')->count(),
            'packed'     => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'packed')->count(),
            'shipped'    => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'shipped')->count(),
            'delivered'  => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'delivered')->count(),
            'cancelled'  => Order::whereBetween('created_at', [$startDate, $endDate])->where('status', 'cancelled')->count(),
        ];

        $paymentBreakdown = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered'])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get();

        $topProducts = Product::withCount(['orders as total_sold' => function ($q) use ($startDate, $endDate) {
                            $q->whereBetween('orders.created_at', [$startDate, $endDate])
                              ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered']);
                        }])
                        ->withSum(['orders as total_revenue' => function ($q) use ($startDate, $endDate) {
                            $q->whereBetween('orders.created_at', [$startDate, $endDate])
                              ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered']);
                        }], 'total_amount')
                        ->orderByDesc('total_sold')
                        ->limit(10)
                        ->get();

        $recentTransactions = Order::with(['user', 'product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('staff.report-pdf', compact(
            'startDate', 'endDate',
            'totalRevenue', 'totalOrders', 'completedOrders', 'cancelledOrders', 'pendingOrders',
            'statusDistribution', 'paymentBreakdown', 'topProducts', 'recentTransactions'
        ))->setPaper('a4', 'landscape');

        $filename = 'laporan-terratrail-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * View all refund requests
     */
    public function refunds(Request $request)
    {
        $query = Order::with(['user', 'product'])
                      ->whereNotNull('refund_requested_at')
                      ->latest();

        if ($request->filled('status')) {
            $query->where('refund_status', $request->status);
        }

        $orders = $query->paginate(15);

        return view('staff.refunds', compact('orders'));
    }

    /**
     * Approve a refund request
     */
    public function approveRefund(Order $order)
    {
        if ($order->refund_status !== 'pending') {
            return back()->with('error', 'Refund ini sudah diproses.');
        }

        $order->update([
            'status'        => 'cancelled',
            'refund_status' => 'approved',
        ]);

        // Restore stock
        if ($order->product) {
            $order->product->increment('stock', $order->quantity);
        }

        return back()->with('success', 'Refund untuk order ' . $order->order_code . ' telah disetujui! Status berubah menjadi Cancelled.');
    }

    /**
     * Reject a refund request
     */
    public function rejectRefund(Order $order)
    {
        if ($order->refund_status !== 'pending') {
            return back()->with('error', 'Refund ini sudah diproses.');
        }

        $order->update([
            'refund_status' => 'rejected',
        ]);

        return back()->with('success', 'Refund untuk order ' . $order->order_code . ' ditolak.');
    }
}
