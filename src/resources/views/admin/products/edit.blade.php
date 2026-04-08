@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')

<div class="flex items-center justify-between mb-6 px-1 lg:px-0">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">📦 Edit Product</h1>
    <a href="{{ route('admin.products.index') }}" class="group inline-flex items-center gap-2.5 px-4 sm:px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out whitespace-nowrap">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="hidden sm:inline text-sm font-semibold text-gray-700 group-hover:text-blue-600 transition-all duration-300 uppercase tracking-tight">Kembali</span>
    </a>
</div>

<form action="{{ route('admin.products.update', $product) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-5 sm:p-8 rounded-3xl shadow-lg border border-gray-100 max-w-full lg:max-w-4xl space-y-6 mx-auto lg:mx-0">

    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        {{-- Left Column: General Info --}}
        <div class="space-y-6">
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" placeholder="Masukkan nama..."
                       class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-bold text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
            </div>

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi Produk</label>
                <textarea name="description" rows="5" placeholder="Jelaskan detail..."
                          class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-semibold text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none transition">{{ $product->description }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ $product->price }}"
                           class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-black text-blue-600 focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Stok (Umum)</label>
                    <input type="number" name="stock" value="{{ $product->stock }}"
                           class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-black text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kategori</label>
                <input type="text" name="category" value="{{ $product->category }}"
                       class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-bold text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none transition" required>
            </div>
        </div>

        {{-- Right Column: Image and Sizes --}}
        <div class="space-y-6">
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Foto Produk</label>
                
                <div class="relative group aspect-video lg:aspect-square bg-gray-50 border-2 border-gray-100 border-dashed rounded-3xl overflow-hidden mb-4 flex flex-col items-center justify-center">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                            <span class="text-white text-xs font-bold uppercase tracking-wider">Ganti Foto</span>
                        </div>
                    @else
                        <div class="p-8 text-center">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke_linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-xs text-gray-400 font-bold uppercase">No Image</p>
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                </div>
            </div>

            {{-- SIZE MANAGEMENT --}}
            <div class="bg-gray-50/50 p-5 rounded-3xl border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-xs font-black text-gray-800 uppercase tracking-widest">📏 Stok per Ukuran</label>
                    <button type="button" onclick="addSizeRow()" 
                            class="text-[10px] bg-green-600 text-white px-3 py-1.5 rounded-xl hover:bg-green-700 transition font-black uppercase shadow-lg shadow-green-100">
                        + Tambah
                    </button>
                </div>

                <div id="sizeContainer" class="space-y-2.5 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                    {{-- JS will add rows here --}}
                </div>
            </div>
        </div>
    </div>

    <div class="pt-6 border-t border-gray-50 flex flex-col sm:flex-row gap-4 items-center justify-between">
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest italic">Terakhir diupdate: {{ $product->updated_at->format('d M Y, H:i') }}</p>
        <button class="w-full sm:w-auto bg-blue-600 text-white px-12 py-4 rounded-2xl hover:bg-blue-700 transition font-black uppercase tracking-widest shadow-2xl shadow-blue-100">
            Perbarui Produk
        </button>
    </div>

</form>

@endsection

@section('scripts')
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
</style>
<script>
let sizeIndex = 0;

function addSizeRow(size = '', stock = 0) {
    const container = document.getElementById('sizeContainer');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-2.5 bg-white border border-gray-100 p-2.5 rounded-2xl animate-in fade-in zoom-in-95 duration-300';
    row.innerHTML = `
        <div class="flex-1">
            <input type="text" name="sizes[${sizeIndex}][size]" value="${size}" placeholder="Size"
                   class="w-full bg-gray-50 border-gray-100 border-2 rounded-xl px-3 py-2 text-sm font-bold text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div class="w-20 sm:w-24">
            <input type="number" name="sizes[${sizeIndex}][stock]" value="${stock}" placeholder="Stok" min="0"
                   class="w-full bg-gray-50 border-gray-100 border-2 rounded-xl px-3 py-2 text-sm text-center font-bold text-blue-600 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <button type="button" onclick="this.parentElement.remove()" 
                class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white p-2 rounded-xl transition-all duration-300 transform active:scale-90">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke_width="3" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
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