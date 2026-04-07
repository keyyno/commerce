<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Revenue;
use Illuminate\Http\Request;

class AdminRevenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Revenue::with('order')->latest();

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $revenues     = $query->paginate(15);
        $totalRevenue = Revenue::sum('amount');
        $monthRevenue = Revenue::whereMonth('created_at', now()->month)
                               ->whereYear('created_at', now()->year)
                               ->sum('amount');
        $todayRevenue = Revenue::whereDate('created_at', today())->sum('amount');

        return view('admin.revenue.index', compact('revenues', 'totalRevenue', 'monthRevenue', 'todayRevenue'));
    }
}
