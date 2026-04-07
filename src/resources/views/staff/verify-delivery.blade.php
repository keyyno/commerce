@extends('layouts.staff')

@section('title', 'Verify Delivery')
@section('page-title', 'Verify Delivery')

@section('content')

<!-- HEADER -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <p class="text-gray-500">Verifikasi bukti penerimaan barang dari customer</p>
    <div class="bg-orange-100 text-orange-800 px-4 py-2 rounded-xl font-semibold text-sm">
        {{ $orders->total() }} Menunggu Verifikasi
    </div>
</div>

<!-- FILTER -->
<div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="text-sm text-gray-600 font-medium block mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Order code / customer..."
                   class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
        </div>
        <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium shadow-sm">
            Filter
        </button>
        <a href="{{ route('staff.verify-delivery') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm">
            Reset
        </a>
    </form>
</div>

<!-- DELIVERY PROOF LIST -->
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
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">
                                    Menunggu Verifikasi
                                </span>
                            </div>
                            <h3 class="font-semibold text-gray-800">{{ $order->product_name }}</h3>
                            <p class="text-sm text-gray-500">{{ $order->customer_name }} • {{ $order->quantity }}x • {{ $order->formatted_total }}</p>
                            
                            <div class="mt-2 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <span class="text-gray-400">Kurir:</span>
                                    <span class="text-gray-700 font-medium">{{ strtoupper($order->courier) }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-400">No. Resi:</span>
                                    <span class="text-gray-700 font-medium font-mono">{{ $order->tracking_number }}</span>
                                </div>
                            </div>

                            @if($order->shipped_at)
                                <p class="text-xs text-gray-400 mt-1">Dikirim: {{ $order->shipped_at->format('d M Y, H:i') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Delivery Proof + Actions -->
                    <div class="lg:w-80 flex-shrink-0">
                        <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                            <div class="text-sm font-semibold text-gray-700 mb-2">📸 Bukti Penerimaan</div>
                            
                            @if($order->delivery_proof)
                                <a href="{{ asset('storage/' . $order->delivery_proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $order->delivery_proof) }}" 
                                         class="w-full max-h-48 object-cover rounded-lg shadow-sm border border-gray-200 hover:opacity-90 transition cursor-pointer mb-3">
                                </a>
                            @endif

                            <div class="flex gap-2">
                                <!-- Confirm Button -->
                                <form method="POST" action="{{ route('staff.verify-delivery.confirm', $order) }}" class="flex-1"
                                      onsubmit="return confirm('Konfirmasi penerimaan order {{ $order->order_code }}? Status akan berubah menjadi Success.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white py-2.5 rounded-xl hover:bg-green-700 transition font-medium text-sm shadow-sm flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Konfirmasi
                                    </button>
                                </form>

                                <!-- Reject Button -->
                                <form method="POST" action="{{ route('staff.verify-delivery.reject', $order) }}"
                                      onsubmit="return confirm('Tolak bukti penerimaan order {{ $order->order_code }}? Customer harus upload ulang.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="bg-red-100 text-red-700 py-2.5 px-4 rounded-xl hover:bg-red-200 transition font-medium text-sm flex items-center justify-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-lg font-medium text-gray-600">Tidak ada bukti penerimaan yang perlu diverifikasi</p>
            <p class="text-sm text-gray-400">Semua bukti penerimaan sudah dikonfirmasi 👍</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection
