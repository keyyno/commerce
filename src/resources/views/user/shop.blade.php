@extends('layouts.user')

@section('title', 'Shop - Terra Trail')

@section('content')

<!-- HERO -->
<section class="w-full relative">
    <img src="{{ asset('img/pd.jpg') }}" class="w-full h-64 object-cover" alt="Banner">
    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
        <div class="text-center text-white">
            <h1 class="text-4xl font-bold mb-2">Terra Trail Collection</h1>
            <p class="text-lg">Find the best hiking boots for your adventure</p>
        </div>
    </div>
</section>

<!-- FILTER BAR -->
<section class="max-w-7xl mx-auto px-6 py-6">
    <form method="GET" action="{{ route('shop') }}" class="bg-white p-4 rounded-2xl shadow-md flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-48">
            <label class="text-sm text-gray-600">Cari Produk</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama produk..."
                   class="border rounded-lg px-3 py-2 w-full">
        </div>
        <div>
            <label class="text-sm text-gray-600">Kategori</label>
            <select name="category" class="border rounded-lg px-3 py-2">
                <option value="">Semua</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm text-gray-600">Urutkan</label>
            <select name="sort" class="border rounded-lg px-3 py-2">
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
            </select>
        </div>
        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Filter
        </button>
    </form>
</section>

<!-- PRODUCTS GRID -->
<section class="max-w-7xl mx-auto px-6 pb-16">
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse($products as $product)
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition group">
            <a href="{{ route('product.show', $product) }}">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                         alt="{{ $product->name }}">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                        No Image
                    </div>
                @endif
            </a>

            <div class="p-5">
                <a href="{{ route('product.show', $product) }}" class="hover:text-blue-600">
                    <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                </a>
                <p class="text-sm text-gray-500 mt-1">{{ $product->category }}</p>

                <div class="flex justify-between items-center mt-3">
                    <span class="text-lg font-bold text-blue-600">{{ $product->formatted_price }}</span>
                    @php
                        $displayStock = $product->sizes && $product->sizes->count() > 0
                            ? $product->sizes->sum('stock')
                            : $product->stock;
                    @endphp
                    <span class="text-sm {{ $displayStock < 10 ? 'text-red-500 font-semibold' : 'text-gray-400' }}">Stok: {{ $displayStock }}</span>
                </div>

                @auth
                <form method="POST" action="{{ route('user.cart.store') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button class="w-full bg-blue-600 text-white py-2 rounded-xl hover:bg-blue-700 transition font-medium text-sm">
                        + Tambah ke Keranjang
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="block mt-4 text-center bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition text-sm">
                    Login untuk Belanja
                </a>
                @endauth
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-16 text-gray-500">
            <p class="text-2xl mb-2">🔍</p>
            <p>Tidak ada produk ditemukan</p>
        </div>
        @endforelse

    </div>

    <div class="mt-8">
        {{ $products->withQueryString()->links() }}
    </div>
</section>

@endsection
