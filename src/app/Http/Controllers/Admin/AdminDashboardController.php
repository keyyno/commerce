<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Revenue;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $now        = Carbon::now();
        $startMonth = $now->copy()->startOfMonth();
        $endMonth   = $now->copy()->endOfMonth();
        $lastStart  = $now->copy()->subMonth()->startOfMonth();
        $lastEnd    = $now->copy()->subMonth()->endOfMonth();

        // Revenue this month
        $revenueThisMonth = Revenue::active()->whereBetween('created_at', [$startMonth, $endMonth])
                                   ->sum('amount');

        $revenueLastMonth = Revenue::active()->whereBetween('created_at', [$lastStart, $lastEnd])
                                   ->sum('amount');

        $revenueChange = $revenueLastMonth > 0
            ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100)
            : 0;

        // Transactions this month
        $transThisMonth = Order::whereBetween('created_at', [$startMonth, $endMonth])
                              ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered'])
                              ->count();

        $transLastMonth = Order::whereBetween('created_at', [$lastStart, $lastEnd])
                              ->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered'])
                              ->count();

        $transChange = $transLastMonth > 0
            ? round((($transThisMonth - $transLastMonth) / $transLastMonth) * 100)
            : 0;

        // Average sales per day
        $daysInMonth = $now->day;
        $avgPerDay   = $daysInMonth > 0 ? round($revenueThisMonth / $daysInMonth) : 0;

        // Revenue chart data (monthly for current year)
        $revenueChartData    = [];
        $revenueLastYearData = [];
        $months              = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        for ($i = 1; $i <= 12; $i++) {
            $revenueChartData[] = Revenue::active()->whereYear('created_at', $now->year)
                                        ->whereMonth('created_at', $i)
                                        ->sum('amount');

            $revenueLastYearData[] = Revenue::active()->whereYear('created_at', $now->year - 1)
                                           ->whereMonth('created_at', $i)
                                           ->sum('amount');
        }

        // Status breakdown
        $statusData = [
            Order::where('status', 'confirmed')->count() +
            Order::where('status', 'processing')->count() +
            Order::where('status', 'delivered')->count(),
            Order::where('status', 'pending')->count(),
            Order::where('status', 'cancelled')->count(),
        ];

        // Recent orders
        $recentOrders = Order::with(['user', 'product'])
                             ->latest()
                             ->limit(10)
                             ->get();

        // Low stock products
        $lowStockProducts = Product::where('stock', '<', 10)
                                   ->orderBy('stock')
                                   ->limit(5)
                                   ->get();

        // Top selling products
        $topProducts = Product::withCount(['orders as total_sold' => function ($q) {
                            $q->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'delivered']);
                        }])
                        ->orderByDesc('total_sold')
                        ->limit(5)
                        ->get();

        return view('admin.dashboard', compact(
            'revenueThisMonth',
            'revenueChange',
            'transThisMonth',
            'transChange',
            'avgPerDay',
            'revenueChartData',
            'revenueLastYearData',
            'months',
            'statusData',
            'recentOrders',
            'lowStockProducts',
            'topProducts'
        ));
    }
}
