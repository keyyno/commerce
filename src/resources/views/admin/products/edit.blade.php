@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Edit Product</h1>
    <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:underline">← Kembali</a>
</div>

<form action="{{ route('admin.products.update', $product) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-2xl shadow-md max-w-2xl space-y-4">

    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
        <input type="text" name="name" value="{{ $product->name }}"
               class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none" required>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea name="description" rows="3"
                  class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">{{ $product->description }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
            <input type="number" name="price" value="{{ $product->price }}"
                   class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stok (umum)</label>
            <input type="number" name="stock" value="{{ $product->stock }}"
                   class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none" required>
            <p class="text-xs text-gray-400 mt-1">Stok ini digunakan jika tidak ada ukuran</p>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
        <input type="text" name="category" value="{{ $product->category }}"
               class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none" required>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" class="w-24 mb-2 rounded-lg shadow">
        @endif
        <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-4 py-3">
    </div>

    {{-- SIZE MANAGEMENT --}}
    <div class="border-t pt-4 mt-4">
        <div class="flex items-center justify-between mb-3">
            <label class="block text-sm font-medium text-gray-700">📏 Ukuran & Stok per Ukuran</label>
            <button type="button" onclick="addSizeRow()" 
                    class="text-sm bg-green-500 text-white px-3 py-1.5 rounded-lg hover:bg-green-600 transition">
                + Tambah Ukuran
            </button>
        </div>

        <p class="text-xs text-gray-400 mb-3">Kelola stok per ukuran. Kosongkan jika produk tidak memiliki variasi ukuran.</p>

        <div id="sizeContainer" class="space-y-2">
            {{-- Existing sizes will be loaded by JS --}}
        </div>
    </div>

    <button class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition font-medium">
        Update Product
    </button>

</form>

@endsection

@section('scripts')
<script>
let sizeIndex = 0;

function addSizeRow(size = '', stock = 0) {
    const container = document.getElementById('sizeContainer');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-3 bg-gray-50 p-3 rounded-lg';
    row.innerHTML = `
        <input type="text" name="sizes[${sizeIndex}][size]" value="${size}" placeholder="Ukuran (S, M, L, XL, 38, 39...)"
               class="flex-1 border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        <input type="number" name="sizes[${sizeIndex}][stock]" value="${stock}" placeholder="Stok" min="0"
               class="w-24 border rounded-lg px-3 py-2 text-sm text-center focus:ring-2 focus:ring-blue-500 outline-none">
        <button type="button" onclick="this.parentElement.remove()" 
                class="text-red-500 hover:text-red-700 text-lg font-bold px-2">✕</button>
    `;
    container.appendChild(row);
    sizeIndex++;
}

// Load existing sizes
document.addEventListener('DOMContentLoaded', function() {
    @foreach($product->sizes as $size)
        addSizeRow('{{ $size->size }}', {{ $size->stock }});
    @endforeach
});
</script>
@endsection