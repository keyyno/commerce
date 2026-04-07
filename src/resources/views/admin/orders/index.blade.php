@extends('layouts.admin')

@section('title', 'Order History')

@section('content')

<h1 class="text-3xl font-bold mb-6">Order History</h1>

<!-- STAT CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-5 rounded-2xl shadow-md border-l-4 border-gray-700">
        <div class="text-gray-500 text-sm">Total Orders</div>
        <div class="text-2xl font-bold">{{ $totalOrders }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-md border-l-4 border-yellow-500">
        <div class="text-gray-500 text-sm">Pending</div>
        <div class="text-2xl font-bold">{{ $pendingOrders }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-md border-l-4 border-blue-500">
        <div class="text-gray-500 text-sm">Confirmed</div>
        <div class="text-2xl font-bold">{{ $confirmedOrders }}</div>
    </div>
</div>

<!-- FILTER -->
<div class="bg-white p-4 rounded-2xl shadow-md mb-6">
    <form method="GET" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="text-sm text-gray-600">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Order code / customer..."
                   class="border rounded-lg px-3 py-2 w-full">
        </div>
        <div>
            <label class="text-sm text-gray-600">Status</label>
            <select name="status" class="border rounded-lg px-3 py-2">
                <option value="">Semua</option>
                @foreach(['pending','confirmed','processing','packed','shipped','delivered','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm text-gray-600">Dari</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="text-sm text-gray-600">Sampai</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="border rounded-lg px-3 py-2">
        </div>
        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Filter
        </button>
        <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700 py-2">
            Reset
        </a>
    </form>
</div>

<!-- ORDERS TABLE -->
<div class="bg-white p-6 rounded-2xl shadow-md overflow-x-auto">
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

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection