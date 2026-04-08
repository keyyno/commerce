@extends('layouts.admin')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">📦 Add New Product</h1>
    <a href="{{ route('admin.products.index') }}" class="group inline-flex items-center gap-2.5 px-4 sm:px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out whitespace-nowrap">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke_width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="hidden sm:inline text-sm font-semibold text-gray-700 group-hover:text-blue-600 transition-all duration-300 uppercase tracking-tight">Kembali</span>
    </a>
</div>

<form action="{{ route('admin.products.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-5 sm:p-8 rounded-2xl shadow-md max-w-full lg:max-w-3xl space-y-6 mx-auto lg:mx-0">

    @csrf

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap produk..."
                   class="w-full border-gray-200 border-2 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Deskripsi Produk</label>
            <textarea name="description" rows="4" placeholder="Jelaskan detail produk, bahan, dan keunggulan..."
                      class="w-full border-gray-200 border-2 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Harga (IDR)</label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-gray-400 font-bold">Rp</span>
                    <input type="number" name="price" value="{{ old('price') }}" placeholder="0"
                           class="w-full border-gray-200 border-2 rounded-xl pl-12 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Stok Umum</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" placeholder="0"
                       class="w-full border-gray-200 border-2 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                <p class="text-[10px] text-gray-400 mt-1.5 font-medium italic">Digunakan jika produk tidak memiliki variasi ukuran.</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Kategori</label>
            <input type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Trail Running, Hiking, Lifestyle..."
                   class="w-full border-gray-200 border-2 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Foto Produk Utama</label>
            <div class="flex items-center justify-center w-full">
                <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-200 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 mb-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke_width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        <p class="mb-2 text-sm text-gray-500"><span class="font-bold">Klik untuk upload</span> atau drag and drop</p>
                        <p class="text-xs text-gray-400">PNG, JPG, JPEG (Max. 2MB)</p>
                    </div>
                    <input type="file" name="image" accept="image/*" class="hidden">
                </label>
            </div>
        </div>
    </div>

    {{-- SIZE MANAGEMENT --}}
    <div class="border-t-2 border-gray-100 pt-6 mt-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <label class="block text-sm font-extrabold text-gray-800 uppercase tracking-widest leading-none">📏 Variasi Ukuran</label>
                <p class="text-[10px] text-gray-400 mt-1 font-medium">Kelola stok spesifik untuk setiap ukuran.</p>
            </div>
            <button type="button" onclick="addSizeRow()" 
                    class="inline-flex items-center gap-1.5 text-xs bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition font-bold shadow-md shadow-green-100">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke_width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Ukuran
            </button>
        </div>

        <div id="sizeContainer" class="space-y-3 mt-4">
            {{-- JS will add rows here --}}
        </div>
    </div>

    <div class="pt-6">
        <button class="w-full sm:w-auto bg-blue-600 text-white px-10 py-4 rounded-xl hover:bg-blue-700 transition font-bold shadow-xl shadow-blue-100 uppercase tracking-widest">
            Simpan Produk
        </button>
    </div>

</form>

@endsection

@section('scripts')
<script>
let sizeIndex = 0;

function addSizeRow(size = '', stock = 0) {
    const container = document.getElementById('sizeContainer');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-3 bg-gray-50 border border-gray-100 p-3 sm:p-4 rounded-xl animate-in fade-in slide-in-from-top-4 duration-300';
    row.innerHTML = `
        <div class="flex-1">
            <input type="text" name="sizes[${sizeIndex}][size]" value="${size}" placeholder="Ukuran (S, M, 42...)"
                   class="w-full border-gray-200 border-2 rounded-lg px-3 py-2 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div class="w-24 sm:w-32">
            <input type="number" name="sizes[${sizeIndex}][stock]" value="${stock}" placeholder="Stok" min="0"
                   class="w-full border-gray-200 border-2 rounded-lg px-3 py-2 text-sm text-center font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <button type="button" onclick="this.parentElement.remove()" 
                class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white p-2 rounded-lg transition-all duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke_width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </button>
    `;
    container.appendChild(row);
    sizeIndex++;
}
</script>
@endsection