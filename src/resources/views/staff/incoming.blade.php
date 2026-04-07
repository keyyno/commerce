@extends('layouts.staff')

@section('title', 'Incoming Order')
@section('page-title', 'Incoming Order')

@section('content')

<!-- HEADER -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-gray-500">Pesanan baru yang masuk dan perlu ditindaklanjuti</p>
    </div>
    <div class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-xl font-semibold text-sm">
        {{ $orders->total() }} Pesanan Pending
    </div>
</div>

<!-- SEARCH -->
<div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari order code atau nama customer..."
                   class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
        </div>
        <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium">
            Cari
        </button>
    </form>
</div>

<!-- ORDERS LIST -->
<div class="space-y-4">
    @forelse($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <div class="flex items-start gap-4 flex-1">
                    @if($order->product && $order->product->image)
                        <img src="{{ asset('storage/' . $order->product->image) }}" 
                             class="w-16 h-16 rounded-xl object-cover flex-shrink-0"
                             alt="{{ $order->product_name }}">
                    @else
                        <div class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-mono text-sm font-bold text-gray-800">{{ $order->order_code }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold badge-pending">Pending</span>
                        </div>
                        <h3 class="font-semibold text-gray-800">{{ $order->product_name }}</h3>
                        <p class="text-sm text-gray-500">
                            {{ $order->customer_name }} • {{ $order->quantity }}x • {{ strtoupper($order->payment_method) }}
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-lg font-bold text-gray-800">{{ $order->formatted_total }}</div>
                        @if($order->payment_proof)
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" 
                               class="text-blue-600 text-xs hover:underline inline-flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                Bukti Bayar
                            </a>
                        @else
                            <span class="text-xs text-red-500">Belum upload bukti</span>
                        @endif
                    </div>
                    <a href="{{ route('staff.order.show', $order) }}"
                       class="bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium text-sm shadow-sm">
                        Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-lg font-medium text-gray-600">Tidak ada pesanan masuk saat ini</p>
            <p class="text-sm text-gray-400">Semua pesanan sudah diproses 👍</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection
