<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('sizes')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'price'       => 'required|integer',
            'stock'       => 'required|integer',
            'category'    => 'required',
            'image'       => 'nullable|image|max:2048',
            'sizes'       => 'nullable|array',
            'sizes.*.size'  => 'required_with:sizes|string',
            'sizes.*.stock' => 'required_with:sizes|integer|min:0',
        ]);

        $data = $request->except(['image', 'sizes']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                                     ->store('products', 'public');
        }

        $product = Product::create($data);

        // Save sizes if present
        if ($request->has('sizes')) {
            foreach ($request->sizes as $sizeData) {
                if (!empty($sizeData['size'])) {
                    ProductSize::create([
                        'product_id' => $product->id,
                        'size'       => $sizeData['size'],
                        'stock'      => $sizeData['stock'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully');
    }

    public function edit(Product $product)
    {
        $product->load('sizes');
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required',
            'price'       => 'required|integer',
            'stock'       => 'required|integer',
            'category'    => 'required',
            'image'       => 'nullable|image|max:2048',
            'sizes'       => 'nullable|array',
            'sizes.*.size'  => 'required_with:sizes|string',
            'sizes.*.stock' => 'required_with:sizes|integer|min:0',
        ]);

        $data = $request->except(['image', 'sizes']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                                     ->store('products', 'public');
        }

        $product->update($data);

        // Sync sizes: delete old, insert new
        $product->sizes()->delete();
        if ($request->has('sizes')) {
            foreach ($request->sizes as $sizeData) {
                if (!empty($sizeData['size'])) {
                    ProductSize::create([
                        'product_id' => $product->id,
                        'size'       => $sizeData['size'],
                        'stock'      => $sizeData['stock'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully');
    }
}