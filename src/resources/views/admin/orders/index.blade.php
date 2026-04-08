@extends('layouts.admin')

@section('title', 'Order History')
@section('page-title', 'Order History')

@section('content')

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-6">
    <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-md border-l-4 border-gray-700">
        <div class="text-gray-500 text-xs sm:text-sm">Total Orders</div>
        <div class="text-xl sm:text-2xl font-bold">{{ $totalOrders }}</div>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-md border-l-4 border-yellow-500">
        <div class="text-gray-500 text-xs sm:text-sm">Pending</div>
        <div class="text-xl sm:text-2xl font-bold">{{ $pendingOrders }}</div>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-md border-l-4 border-blue-500">
        <div class="text-gray-500 text-xs sm:text-sm">Confirmed</div>
        <div class="text-xl sm:text-2xl font-bold">{{ $confirmedOrders }}</div>
    </div>
</div>

<!-- FILTER -->
<div class="bg-white p-4 sm:p-5 rounded-2xl shadow-md mb-6">
    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1 min-w-0 sm:min-w-[180px]">
            <label class="text-sm text-gray-600 font-medium block mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Order code / customer..."
                   class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
        </div>
        <div class="grid grid-cols-2 sm:flex gap-3 sm:gap-4">
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Status</label>
                <select name="status" class="border border-gray-200 rounded-xl px-3 sm:px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="">Semua</option>
                    @foreach(['pending','confirmed','processing','packed','shipped','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="border border-gray-200 rounded-xl px-3 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-3 sm:gap-4">
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="border border-gray-200 rounded-xl px-3 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>
            <div class="flex items-end gap-3">
                <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium flex-1 sm:flex-none">
                    Filter
                </button>
                <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm whitespace-nowrap">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

<!-- ORDERS TABLE (Desktop) -->
<div class="hidden lg:block bg-white p-4 sm:p-6 rounded-2xl shadow-md overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="p-4 rounded-l-xl">Order Code</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4">Customer</th>
                <th class="p-4">Produk</th>
                <th class="p-4">Qty</th>
                <th class="p-4">Total</th>
                <th class="p-4">Pembayaran</th>
                <th class="p-4">Status</th>
                <th class="p-4 rounded-r-xl">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($orders as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-mono text-sm">{{ $order->order_code }}</td>
                    <td class="p-4 text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-4">
                        <div class="font-semibold">{{ $order->customer_name }}</div>
                        <div class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</div>
                    </td>
                    <td class="p-4">{{ $order->product_name }}</td>
                    <td class="p-4">{{ $order->quantity }}</td>
                    <td class="p-4 font-semibold">{{ $order->formatted_total }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $order->payment_method == 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ strtoupper($order->payment_method) }}
                        </span>
                        @if($order->payment_proof)
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" 
                               class="text-blue-500 text-xs block mt-1 hover:underline">
                                📎 Bukti
                            </a>
                        @endif
                    </td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="p-4">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="p-6 text-center text-gray-500">
                        Tidak ada pesanan ditemukan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ORDERS CARDS (Mobile) -->
<div class="lg:hidden space-y-3">
    @forelse ($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
            <!-- Header: Order code + Status -->
            <div class="flex items-center justify-between mb-3">
                <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-2.5 py-1 rounded-lg">{{ $order->order_code }}</span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                    {{ $order->status_label }}
                </span>
            </div>

            <!-- Customer & Product -->
            <div class="space-y-2 mb-3">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="font-semibold text-gray-800">{{ $order->customer_name }}</div>
                        <div class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-800">{{ $order->formatted_total }}</div>
                        <div class="text-xs text-gray-500">{{ $order->quantity }}x</div>
                    </div>
                </div>
                <div class="text-sm text-gray-600">{{ $order->product_name }}</div>
            </div>

            <!-- Footer: Date, Payment, Action -->
            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    <span class="px-2 py-0.5 rounded-lg text-xs font-medium
                        {{ $order->payment_method == 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ strtoupper($order->payment_method) }}
                    </span>
                    @if($order->payment_proof)
                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" 
                           class="text-blue-500 text-xs hover:underline">📎</a>
                    @endif
                </div>
                <a href="{{ route('admin.orders.show', $order) }}"
                   class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm hover:bg-blue-700 transition font-medium">
                    Detail
                </a>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center text-gray-400">
            Tidak ada pesanan ditemukan
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection