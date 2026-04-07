@extends('layouts.user')

@section('title', 'Keranjang Belanja - Terra Trail')

@section('content')

<section class="max-w-5xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold mb-8">🛒 Keranjang Belanja</h1>

    @if($carts->count() > 0)

    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4">Produk</th>
                    <th class="p-4">Harga</th>
                    <th class="p-4">Qty</th>
                    <th class="p-4">Subtotal</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($carts as $cart)
                <tr class="hover:bg-gray-50">
                    <td class="p-4">
                        <div class="flex items-center gap-4">
                            @if($cart->product->image)
                                <img src="{{ asset('storage/' . $cart->product->image) }}" 
                                     class="w-16 h-16 object-cover rounded-lg">
                            @endif
                            <div>
                                <h3 class="font-semibold">{{ $cart->product->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $cart->product->category }}</p>
                                @if($cart->size)
                                    <span class="inline-block mt-1 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">
                                        Ukuran: {{ $cart->size }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="p-4">{{ $cart->product->formatted_price }}</td>
                    <td class="p-4">
                        <form method="POST" action="{{ route('user.cart.update', $cart) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            @php
                                $maxStock = $cart->product->stock;
                                if ($cart->size && $cart->product->sizes->count() > 0) {
                                    $sizeObj = $cart->product->sizes->where('size', $cart->size)->first();
                                    $maxStock = $sizeObj ? $sizeObj->stock : 0;
                                }
                            @endphp
                            <input type="number" name="quantity" value="{{ $cart->quantity }}" 
                                   min="1" max="{{ $maxStock }}"
                                   class="border rounded px-2 py-1 w-16 text-center">
                            <button class="text-blue-600 text-sm hover:underline">Update</button>
                        </form>
                    </td>
                    <td class="p-4 font-semibold">
                        Rp {{ number_format($cart->quantity * $cart->product->price, 0, ',', '.') }}
                    </td>
                    <td class="p-4">
                        <form method="POST" action="{{ route('user.cart.destroy', $cart) }}">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus dari keranjang?')"
                                    class="text-red-500 hover:text-red-700 text-sm">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Total & Checkout -->
    <div class="bg-white rounded-2xl shadow-md p-6 mt-6 flex justify-between items-center">
        <div>
            <span class="text-gray-500">Total:</span>
            <span class="text-2xl font-bold text-blue-600 ml-2">
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>
        <a href="{{ route('user.checkout') }}" 
           class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition font-semibold">
            Checkout →
        </a>
    </div>

    @else
    <div class="bg-white rounded-2xl shadow-md p-16 text-center">
        <p class="text-5xl mb-4">🛒</p>
        <p class="text-xl text-gray-500 mb-4">Keranjang Anda kosong</p>
        <a href="{{ route('shop') }}" class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition font-semibold">
            Mulai Belanja
        </a>
    </div>
    @endif

</section>

@endsection
