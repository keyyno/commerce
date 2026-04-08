<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Revenue;
use Carbon\Carbon;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Stats cards
        $totalSalesToday = Revenue::active()->whereDate('created_at', $today)->sum('amount');
        $incomingOrders  = Order::where('status', 'pending')->count();
        $productOrders   = Order::whereIn('status', ['confirmed', 'processing', 'packed'])->count();
        $pendingVerification = Order::where('status', 'pending')
                                   ->whereNotNull('payment_proof')
                                   ->count();
        $pendingDelivery = Order::where('status', 'shipped')
                                   ->whereNotNull('delivery_proof')
                                   ->count();

        // Recent orders
        $recentOrders = Order::with(['user', 'product'])
                             ->latest()
                             ->limit(10)
                             ->get();

        return view('staff.dashboard', compact(
            'totalSalesToday',
            'incomingOrders',
            'productOrders',
            'pendingVerification',
            'pendingDelivery',
            'recentOrders'
        ));
    }
}
