<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Latest arrivals (3 newest products)
        $latestProducts = Product::where('stock', '>', 0)
                                ->latest()
                                ->limit(3)
                                ->get();

        // All products for "Our Products" section (6 products)
        $products = Product::where('stock', '>', 0)
                           ->latest()
                           ->limit(6)
                           ->get();

        return view('user.dashboard', compact('latestProducts', 'products'));
    }
}
