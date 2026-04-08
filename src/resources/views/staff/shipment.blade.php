@extends('layouts.staff')

@section('title', 'Process Shipment')
@section('page-title', 'Process Shipment')

@section('content')

<!-- HEADER -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <p class="text-gray-500">Kelola pengiriman pesanan yang sudah siap kirim</p>
    <div class="flex gap-3">
        <div class="bg-purple-100 text-purple-800 px-4 py-2 rounded-xl font-semibold text-sm">
            {{ $orders->where('status', 'packed')->count() }} Siap Kirim
        </div>
        <div class="bg-cyan-100 text-cyan-800 px-4 py-2 rounded-xl font-semibold text-sm">
            {{ $orders->where('status', 'shipped')->count() }} Sudah Dikirim
        </div>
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
        <div>
            <label class="text-sm text-gray-600 font-medium block mb-1">Status</label>
            <select name="status" class="border border-gray-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                <option value="">Semua</option>
                <option value="packed" {{ request('status') == 'packed' ? 'selected' : '' }}>Packed (Siap Kirim)</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped (Sudah Dikirim)</option>
            </select>
        </div>
        <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium shadow-sm">
            Filter
        </button>
        <a href="{{ route('staff.shipment') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm">
            Reset
        </a>
    </form>
</div>

<!-- SHIPMENT LIST -->
<div class="space-y-4">
    @forelse($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                    
                    <!-- Order Info -->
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
                                <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg">{{ $order->order_code }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold badge-{{ $order->status }}">
                                    {{ $order->status_label }}
                                </span>
                            </div>
                            <h3 class="font-semibold text-gray-800">{{ $order->product_name }}</h3>
                            <p class="text-sm text-gray-500">{{ $order->customer_name }} • {{ $order->quantity }}x • {{ $order->formatted_total }}</p>
                            
                            <div class="mt-2 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <span class="text-gray-400">Telepon:</span>
                                    <span class="text-gray-700 font-medium">{{ $order->customer_phone ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-400">Alamat:</span>
                                    <span class="text-gray-700 font-medium">{{ Str::limit($order->shipping_address, 50) }}</span>
                                </div>
                            </div>

                            @if($order->status === 'shipped')
                                <div class="mt-3 bg-cyan-50 border border-cyan-200 rounded-xl px-4 py-3">
                                    <div class="flex items-center gap-4 text-sm">
                                        <div>
                                            <span class="text-cyan-600 font-medium">Kurir:</span>
                                            <span class="text-cyan-800 font-bold">{{ strtoupper($order->courier) }}</span>
                                        </div>
                                        <div>
                                            <span class="text-cyan-600 font-medium">No. Resi:</span>
                                            <span class="text-cyan-800 font-bold font-mono">{{ $order->tracking_number }}</span>
                                        </div>
                                        @if($order->shipped_at)
                                            <div>
                                                <span class="text-cyan-600 font-medium">Dikirim:</span>
                                                <span class="text-cyan-800">{{ $order->shipped_at->format('d M Y, H:i') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Ship Form (only for packed orders) -->
                    @if($order->status === 'packed')
                        <div class="lg:w-80 flex-shrink-0">
                            <form method="POST" action="{{ route('staff.shipment.ship', $order) }}" class="bg-gray-50 rounded-xl p-4 space-y-3"
                                  onsubmit="return confirm('Kirim order {{ $order->order_code }}?')">
                                @csrf
                                @method('PATCH')
                                
                                <div class="text-sm font-semibold text-gray-700 mb-2">🚚 Proses Pengiriman</div>
                                
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">Kurir</label>
                                    <select name="courier" class="border border-gray-200 rounded-xl px-3 py-2 w-full text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                        <option value="jne">JNE</option>
                                        <option value="jnt">J&T Express</option>
                                        <option value="sicepat">SiCepat</option>
                                        <option value="anteraja">AnterAja</option>
                                        <option value="pos">POS Indonesia</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">No. Resi</label>
                                    <input type="text" name="tracking_number" required placeholder="Masukkan nomor resi"
                                           class="border border-gray-200 rounded-xl px-3 py-2 w-full text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                                
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">Estimasi Sampai</label>
                                    <input type="date" name="estimated_arrival_at" 
                                           class="border border-gray-200 rounded-xl px-3 py-2 w-full text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                                
                                <button type="submit" 
                                        class="w-full bg-blue-600 text-white py-2.5 rounded-xl hover:bg-blue-700 transition font-medium text-sm shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                    Kirim Pesanan
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center">
                            <a href="{{ route('staff.order.show', $order) }}"
                               class="bg-gray-100 text-gray-700 px-5 py-2.5 rounded-xl hover:bg-gray-200 transition text-sm font-medium">
                                Detail
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-lg font-medium text-gray-600">Tidak ada pesanan untuk dikirim</p>
            <p class="text-sm text-gray-400">Semua pesanan sudah diproses pengirimannya 👍</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection
