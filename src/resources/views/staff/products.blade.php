@extends('layouts.staff')

@section('title', 'View Product')
@section('page-title', 'View Product')

@section('content')

<!-- FILTER -->
<div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1 min-w-0 sm:min-w-[200px]">
            <label class="text-sm text-gray-600 font-medium block mb-1">Cari Produk</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama produk..."
                   class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
        </div>
        <div>
            <label class="text-sm text-gray-600 font-medium block mb-1">Kategori</label>
            <select name="category" class="border border-gray-200 rounded-xl px-4 py-2.5 w-full sm:w-auto focus:ring-2 focus:ring-blue-500 outline-none transition">
                <option value="">Semua</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm text-gray-600 font-medium block mb-1">Stok</label>
            <select name="stock_filter" class="border border-gray-200 rounded-xl px-4 py-2.5 w-full sm:w-auto focus:ring-2 focus:ring-blue-500 outline-none transition">
                <option value="">Semua</option>
                <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>Low Stock (&lt;10)</option>
                <option value="out" {{ request('stock_filter') == 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
        </div>
        <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium shadow-sm">
            Filter
        </button>
        <a href="{{ route('staff.products') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm">
            Reset
        </a>
    </form>
</div>

<!-- PRODUCTS GRID -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($products as $product)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group">
            <div class="relative overflow-hidden">
                <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/no-image.png') }}" 
                     class="w-full h-48 object-cover group-hover:scale-105 transition duration-300"
                     alt="{{ $product->name }}">
                @if($product->stock < 10 && $product->stock > 0)
                    <span class="absolute top-3 right-3 bg-amber-500 text-white text-xs px-2 py-1 rounded-lg font-semibold">
                        Low Stock
                    </span>
                @elseif($product->stock == 0)
                    <span class="absolute top-3 right-3 bg-red-500 text-white text-xs px-2 py-1 rounded-lg font-semibold">
                        Out of Stock
                    </span>
                @endif
            </div>
            <div class="p-4">
                <div class="text-xs text-blue-600 font-medium mb-1">{{ $product->category }}</div>
                <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">{{ $product->name }}</h3>
                <div class="flex items-center justify-between">
                    <span class="text-lg font-bold text-gray-800">{{ $product->formatted_price }}</span>
                    <span class="text-sm {{ $product->stock < 10 ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                        Stok: {{ $product->stock }}
                    </span>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <p class="text-lg font-medium">Tidak ada produk ditemukan</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $products->withQueryString()->links() }}
</div>

@endsection
