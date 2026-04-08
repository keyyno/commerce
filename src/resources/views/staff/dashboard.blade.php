@extends('layouts.staff')

@section('title', 'Staff Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- STAT CARDS -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 lg:gap-6 mb-8">

    <div class="stat-card">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-lg sm:text-2xl font-bold text-gray-800">Rp {{ number_format($totalSalesToday, 0, ',', '.') }}</div>
                <div class="text-[10px] sm:text-sm text-gray-500 font-medium uppercase tracking-wider">Total sales today</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            </div>
            <div>
                <div class="text-lg sm:text-2xl font-bold text-gray-800">{{ $incomingOrders }}</div>
                <div class="text-[10px] sm:text-sm text-gray-500 font-medium uppercase tracking-wider">Incoming orders</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <div>
                <div class="text-lg sm:text-2xl font-bold text-gray-800">{{ $productOrders }}</div>
                <div class="text-[10px] sm:text-sm text-gray-500 font-medium uppercase tracking-wider">Product orders</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-amber-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <div class="text-lg sm:text-2xl font-bold text-gray-800">{{ $pendingVerification }}</div>
                <div class="text-[10px] sm:text-sm text-gray-500 font-medium uppercase tracking-wider">Pending Verification</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-orange-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-lg sm:text-2xl font-bold text-gray-800">{{ $pendingDelivery }}</div>
                <div class="text-[10px] sm:text-sm text-gray-500 font-medium uppercase tracking-wider">Pending Delivery</div>
            </div>
        </div>
    </div>

</div>

<!-- RECENT ORDERS -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg sm:text-xl font-bold text-gray-800">Recent Orders</h2>
        <a href="{{ route('staff.transactions') }}" class="text-blue-600 hover:text-blue-800 text-xs sm:text-sm font-bold uppercase tracking-wider transition">
            Lihat Semua →
        </a>
    </div>

    <!-- Desktop View Table -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-[10px] font-black uppercase tracking-widest">
                    <th class="p-4">Order ID</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Product</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-gray-50/50 transition">
                    <td class="p-4 font-mono text-sm font-bold text-gray-800">{{ $order->order_code }}</td>
                    <td class="p-4">
                        <div class="font-bold text-gray-800">{{ $order->customer_name }}</div>
                    </td>
                    <td class="p-4 text-sm text-gray-600 font-medium">{{ $order->product_name }}</td>
                    <td class="p-4 font-bold text-gray-800">{{ $order->formatted_total }}</td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider badge-{{ $order->status }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <a href="{{ route('staff.order.show', $order) }}" class="p-2 inline-block bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition shadow-sm">
                             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-12 text-center text-gray-400">
                        Belum ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile View Cards -->
    <div class="lg:hidden p-4 space-y-4">
        @forelse($recentOrders as $order)
        <div class="bg-gray-50/50 border border-gray-100 p-4 rounded-2xl hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="font-mono text-sm font-bold text-gray-800 bg-white px-2.5 py-1 rounded-lg border border-gray-100">{{ $order->order_code }}</span>
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider badge-{{ $order->status }}">
                    {{ $order->status_label }}
                </span>
            </div>
            
            <div class="space-y-1 mb-4">
                <div class="font-bold text-gray-800">{{ $order->customer_name }}</div>
                <div class="text-sm text-gray-600">{{ $order->product_name }}</div>
                <div class="text-lg font-black text-blue-600">{{ $order->formatted_total }}</div>
            </div>

            <a href="{{ route('staff.order.show', $order) }}" 
               class="w-full flex items-center justify-center gap-2 bg-white border-2 border-blue-600 text-blue-600 py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest hover:bg-blue-600 hover:text-white transition">
               Lihat Detail Order
            </a>
        </div>
        @empty
        <div class="text-center py-8 text-gray-400">Belum ada pesanan</div>
        @endforelse
    </div>
</div>

@endsection
