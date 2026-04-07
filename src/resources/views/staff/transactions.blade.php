@extends('layouts.staff')

@section('title', 'Manage Transaction')
@section('page-title', 'Manage Transaction')

@section('content')

<!-- STAT CARDS --> 
<div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6">
    <div class="stat-card border-l-4 border-gray-700">
        <div class="text-gray-500 text-xs sm:text-sm">Total Orders</div>
        <div class="text-lg sm:text-2xl font-bold mt-1">{{ $totalOrders }}</div>
    </div>
    <div class="stat-card border-l-4 border-green-500">
        <div class="text-gray-500 text-xs sm:text-sm">Total Revenue</div>
        <div class="text-lg sm:text-2xl font-bold mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="stat-card border-l-4 border-yellow-500">
        <div class="text-gray-500 text-xs sm:text-sm">Pending</div>
        <div class="text-lg sm:text-2xl font-bold mt-1">{{ $pendingOrders }}</div>
    </div>
    <div class="stat-card border-l-4 border-blue-500">
        <div class="text-gray-500 text-xs sm:text-sm">Completed</div>
        <div class="text-lg sm:text-2xl font-bold mt-1">{{ $completedOrders }}</div>
    </div>
</div>

<!-- FILTER -->
<div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1 min-w-0 sm:min-w-[200px]">
            <label class="text-sm text-gray-600 font-medium block mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Order code / customer..."
                   class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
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
                <label class="text-sm text-gray-600 font-medium block mb-1">Pembayaran</label>
                <select name="payment_method" class="border border-gray-200 rounded-xl px-3 sm:px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="">Semua</option>
                    <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="gopay" {{ request('payment_method') == 'gopay' ? 'selected' : '' }}>GoPay</option>
                    <option value="dana" {{ request('payment_method') == 'dana' ? 'selected' : '' }}>DANA</option>
                    <option value="seabank" {{ request('payment_method') == 'seabank' ? 'selected' : '' }}>SeaBank</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-3 sm:gap-4">
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="border border-gray-200 rounded-xl px-3 sm:px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="border border-gray-200 rounded-xl px-3 sm:px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>
        </div>
        <div class="flex gap-3 sm:gap-4 items-end">
            <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium shadow-sm flex-1 sm:flex-none">
                Filter
            </button>
            <a href="{{ route('staff.transactions') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm whitespace-nowrap">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- ORDERS TABLE (Desktop: lg+) -->
<div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-800 text-white">
                    <th class="p-4 rounded-tl-xl font-semibold">Order Code</th>
                    <th class="p-4 font-semibold">Tanggal</th>
                    <th class="p-4 font-semibold">Customer</th>
                    <th class="p-4 font-semibold">Produk</th>
                    <th class="p-4 font-semibold">Qty</th>
                    <th class="p-4 font-semibold">Total</th>
                    <th class="p-4 font-semibold">Pembayaran</th>
                    <th class="p-4 font-semibold">Status</th>
                    <th class="p-4 rounded-tr-xl font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-mono text-sm font-medium">{{ $order->order_code }}</td>
                        <td class="p-4 text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-4">
                            <div class="font-semibold text-gray-800">{{ $order->customer_name }}</div>
                            <div class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</div>
                        </td>
                        <td class="p-4 text-gray-700">{{ $order->product_name }}</td>
                        <td class="p-4 text-center">{{ $order->quantity }}</td>
                        <td class="p-4 font-semibold text-gray-800">{{ $order->formatted_total }}</td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-lg text-xs font-medium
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
                            <span class="px-3 py-1 rounded-full text-xs font-semibold badge-{{ $order->status }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="p-4">
                            <a href="{{ route('staff.order.show', $order) }}"
                               class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm hover:bg-blue-700 transition font-medium">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-8 text-center text-gray-400">
                            Tidak ada pesanan ditemukan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ORDERS CARDS (Mobile: < lg) -->
<div class="lg:hidden space-y-3">
    @forelse ($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
            <!-- Header row: Order code + Status -->
            <div class="flex items-center justify-between mb-3">
                <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-2.5 py-1 rounded-lg">{{ $order->order_code }}</span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold badge-{{ $order->status }}">
                    {{ $order->status_label }}
                </span>
            </div>

            <!-- Customer & Product info -->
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

            <!-- Footer row: Date, Payment, Action -->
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
                <a href="{{ route('staff.order.show', $order) }}"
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
