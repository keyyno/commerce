@extends('layouts.user')

@section('title', $product->name . ' - Terra Trail')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-10">

    <a href="{{ route('shop') }}" class="group inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out mb-6">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="text-sm font-semibold bg-gradient-to-r from-gray-700 to-gray-900 bg-clip-text text-transparent group-hover:from-blue-600 group-hover:to-indigo-600 transition-all duration-300">Kembali ke Shop</span>
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- Product Image -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="w-full h-96 object-cover"
                     alt="{{ $product->name }}">
            @else
                <div class="w-full h-96 bg-gray-200 flex items-center justify-center text-gray-400 text-xl">
                    No Image
                </div>
            @endif
        </div>

        <!-- Product Info -->
        <div>
            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                {{ $product->category }}
            </span>

            <h1 class="text-3xl font-bold mt-4">{{ $product->name }}</h1>

            <p class="text-3xl font-bold text-blue-600 mt-4">{{ $product->formatted_price }}</p>

            {{-- Stock display --}}
            @if($product->sizes->count() > 0)
                <p class="text-gray-500 mt-2">
                    Total stok tersedia: 
                    <span class="{{ $product->sizes->sum('stock') < 10 ? 'text-red-500 font-semibold' : 'text-green-600' }}">
                        {{ $product->sizes->sum('stock') }}
                    </span>
                </p>
            @else
                <p class="text-gray-500 mt-2">
                    Stok tersedia: 
                    <span class="{{ $product->stock < 10 ? 'text-red-500 font-semibold' : 'text-green-600' }}">
                        {{ $product->stock }}
                    </span>
                </p>
            @endif

            @if($product->description)
                <div class="mt-6">
                    <h3 class="font-semibold mb-2">Deskripsi</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>
            @endif

            @auth
            @php
                $totalStock = $product->sizes->count() > 0 ? $product->sizes->sum('stock') : $product->stock;
            @endphp
            @if($totalStock > 0)
            <form method="POST" action="{{ route('user.cart.store') }}" class="mt-8">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                {{-- Size Selection --}}
                @if($product->sizes->count() > 0)
                <div class="mb-5">
                    <label class="font-medium block mb-2">📏 Pilih Ukuran:</label>
                    <div class="flex flex-wrap gap-2" id="sizeSelector">
                        @foreach($product->sizes as $size)
                            @if($size->stock > 0)
                            <label class="relative cursor-pointer">
                                <input type="radio" name="size" value="{{ $size->size }}" 
                                       class="sr-only peer" data-stock="{{ $size->stock }}"
                                       {{ $loop->first ? 'checked' : '' }}
                                       onchange="updateMaxQty(this)">
                                <div class="px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm font-semibold 
                                            peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700
                                            hover:border-blue-300 hover:bg-blue-50/50 transition-all duration-200">
                                    {{ $size->size }}
                                    <span class="block text-xs font-normal text-gray-400 mt-0.5">Stok: {{ $size->stock }}</span>
                                </div>
                            </label>
                            @else
                            <div class="px-4 py-2.5 border-2 border-gray-100 rounded-xl text-sm font-semibold text-gray-300 bg-gray-50 cursor-not-allowed">
                                {{ $size->size }}
                                <span class="block text-xs font-normal mt-0.5">Habis</span>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="flex items-center gap-4 mb-4">
                    <label class="font-medium">Jumlah:</label>
                    <input type="number" name="quantity" id="qtyInput" value="1" min="1" 
                           max="{{ $product->sizes->count() > 0 ? $product->sizes->where('stock', '>', 0)->first()->stock ?? 1 : $product->stock }}"
                           class="border rounded-lg px-3 py-2 w-24 text-center">
                </div>

                <button class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition font-semibold text-lg">
                    🛒 Tambah ke Keranjang
                </button>
            </form>
            @else
                <div class="mt-8 bg-red-100 text-red-700 p-4 rounded-xl text-center font-semibold">
                    Produk habis / stok kosong
                </div>
            @endif
            @else
            <a href="{{ route('login') }}" class="block mt-8 bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition font-semibold text-lg text-center">
                Login untuk Belanja
            </a>
            @endauth
        </div>
    </div>

    <!-- Related Products -->
    @if($related->count() > 0)
    <div class="mt-16">
        <h2 class="text-2xl font-bold mb-6">Produk Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($related as $rel)
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition">
                <a href="{{ route('product.show', $rel) }}">
                    @if($rel->image)
                        <img src="{{ asset('storage/' . $rel->image) }}" class="w-full h-48 object-cover" alt="{{ $rel->name }}">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                </a>
                <div class="p-5">
                    <a href="{{ route('product.show', $rel) }}" class="hover:text-blue-600">
                        <h3 class="font-semibold">{{ $rel->name }}</h3>
                    </a>
                    <p class="text-lg font-bold text-blue-600 mt-2">{{ $rel->formatted_price }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</section>

@endsection

@section('scripts')
<script>
function updateMaxQty(radio) {
    const maxStock = radio.dataset.stock;
    const qtyInput = document.getElementById('qtyInput');
    qtyInput.max = maxStock;
    if (parseInt(qtyInput.value) > parseInt(maxStock)) {
        qtyInput.value = maxStock;
    }
}
</script>
@endsection
