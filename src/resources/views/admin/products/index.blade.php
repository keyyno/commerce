@extends('layouts.admin')

@section('title', 'Manage Products')
@section('page-title', 'Manage Products')

@section('content')

<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold">📦 Manage Products</h1>
    <a href="{{ route('admin.products.create') }}"
       class="bg-blue-600 text-white px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl hover:bg-blue-700 transition font-medium text-center text-sm sm:text-base">
        + Add Product
    </a>
</div>

<!-- Desktop Table -->
<div class="hidden lg:block bg-white p-4 sm:p-6 rounded-2xl shadow-md overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-gray-100 text-gray-600">
                <th class="p-3">Image</th>
                <th class="p-3">Name</th>
                <th class="p-3">Price</th>
                <th class="p-3">Stock</th>
                <th class="p-3">Category</th>
                <th class="p-3">Action</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-3">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="w-16 h-16 object-cover rounded-lg">
                    @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">
                            No Img
                        </div>
                    @endif
                </td>

                <td class="p-3 font-semibold">{{ $product->name }}</td>
                <td class="p-3">{{ $product->formatted_price }}</td>
                <td class="p-3">
                    @if($product->sizes->count() > 0)
                        <div class="space-y-1">
                            @foreach($product->sizes as $size)
                                <div class="flex items-center gap-2">
                                    <span class="inline-block px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold min-w-[2rem] text-center">{{ $size->size }}</span>
                                    <span class="{{ $size->stock < 5 ? 'text-red-600 font-semibold' : 'text-gray-700' }} text-sm">
                                        {{ $size->stock }}
                                    </span>
                                </div>
                            @endforeach
                            <div class="text-xs text-gray-400 mt-1 pt-1 border-t border-gray-100">
                                Total: <strong>{{ $product->sizes->sum('stock') }}</strong>
                            </div>
                        </div>
                    @else
                        <span class="{{ $product->stock < 10 ? 'text-red-600 font-semibold' : '' }}">
                            {{ $product->stock }}
                        </span>
                    @endif
                </td>
                <td class="p-3">
                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium">
                        {{ $product->category }}
                    </span>
                </td>

                <td class="p-3 space-x-2">
                    <a href="{{ route('admin.products.edit', $product) }}"
                       class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition text-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.products.destroy', $product) }}"
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus produk ini?')"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition text-sm">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-gray-500">
                    Belum ada produk. <a href="{{ route('admin.products.create') }}" class="text-blue-600 hover:underline">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Cards -->
<div class="lg:hidden space-y-4">
    @forelse($products as $product)
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="flex gap-4 p-4">
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}"
                     class="w-20 h-20 object-cover rounded-xl flex-shrink-0">
            @else
                <div class="w-20 h-20 bg-gray-200 rounded-xl flex items-center justify-center text-gray-400 text-xs flex-shrink-0">
                    No Img
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-gray-800 truncate">{{ $product->name }}</h3>
                <div class="text-lg font-bold text-gray-800 mt-1">{{ $product->formatted_price }}</div>
                <div class="flex items-center gap-2 mt-1">
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs font-medium">{{ $product->category }}</span>
                    @if($product->sizes->count() > 0)
                        <span class="text-xs text-gray-500">Total stok: {{ $product->sizes->sum('stock') }}</span>
                    @else
                        <span class="text-xs {{ $product->stock < 10 ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                            Stok: {{ $product->stock }}
                        </span>
                    @endif
                </div>

                @if($product->sizes->count() > 0)
                <div class="flex flex-wrap gap-1.5 mt-2">
                    @foreach($product->sizes as $size)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-indigo-50 rounded text-xs">
                            <strong class="text-indigo-700">{{ $size->size }}</strong>
                            <span class="{{ $size->stock < 5 ? 'text-red-600' : 'text-gray-600' }}">{{ $size->stock }}</span>
                        </span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        <div class="flex border-t border-gray-100">
            <a href="{{ route('admin.products.edit', $product) }}"
               class="flex-1 text-center py-3 text-yellow-600 font-medium text-sm hover:bg-yellow-50 transition border-r border-gray-100">
                ✏️ Edit
            </a>
            <form action="{{ route('admin.products.destroy', $product) }}"
                  method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus produk ini?')"
                        class="w-full py-3 text-red-600 font-medium text-sm hover:bg-red-50 transition">
                    🗑️ Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl shadow-md p-8 text-center text-gray-500">
        Belum ada produk. <a href="{{ route('admin.products.create') }}" class="text-blue-600 hover:underline">Tambah sekarang</a>
    </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>

@endsection