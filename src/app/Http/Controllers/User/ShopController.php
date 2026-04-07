<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where(function ($q) {
            $q->where('stock', '>', 0)
              ->orWhereHas('sizes', function ($sq) {
                  $sq->where('stock', '>', 0);
              });
        });

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_low'  => $query->orderBy('price', 'asc'),
                'price_high' => $query->orderBy('price', 'desc'),
                'newest'     => $query->latest(),
                default      => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products   = $query->with('sizes')->paginate(12);
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('user.shop', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('sizes');

        $related = Product::where('category', $product->category)
                          ->where('id', '!=', $product->id)
                          ->limit(3)
                          ->get();

        return view('user.product-detail', compact('product', 'related'));
    }
}
