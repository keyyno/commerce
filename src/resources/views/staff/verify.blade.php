@extends('layouts.staff')

@section('title', 'Verify Payment')
@section('page-title', 'Verify Payment')

@section('content')

<!-- HEADER -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <p class="text-gray-500">Verifikasi bukti pembayaran dari customer</p>
    <div class="bg-amber-100 text-amber-800 px-4 py-2 rounded-xl font-semibold text-sm">
        {{ $orders->total() }} Menunggu Verifikasi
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

<!-- VERIFICATION CARDS -->
<div class="space-y-6">
    @forelse($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row gap-6">
                    
                    <!-- Order Info -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg">{{ $order->order_code }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold badge-pending">Pending Verification</span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <div class="text-xs text-gray-500 mb-1">Customer</div>
                                <div class="font-semibold text-gray-800">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->customer_phone ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 mb-1">Produk</div>
                                <div class="font-semibold text-gray-800">{{ $order->product_name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->quantity }}x @ {{ $order->formatted_price }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 mb-1">Total Pembayaran</div>
                                <div class="text-xl font-bold text-gray-800">{{ $order->formatted_total }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 mb-1">Metode Bayar</div>
                                <span class="px-3 py-1 rounded-lg text-xs font-semibold
                                    {{ $order->payment_method == 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ strtoupper($order->payment_method) }}
                                </span>
                            </div>
                        </div>
                        <div class="text-xs text-gray-400">
                            Tanggal Order: {{ $order->created_at->format('d M Y, H:i') }}
                            @if($order->paid_at)
                                • Bukti diupload: {{ $order->paid_at->format('d M Y, H:i') }}
                            @endif
                        </div>
                    </div>

                    <!-- Payment Proof -->
                    <div class="lg:w-72 flex-shrink-0">
                        <div class="text-xs text-gray-500 mb-2 font-medium">Bukti Pembayaran</div>
                        @if($order->payment_proof)
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                                     class="w-full h-48 object-cover rounded-xl border border-gray-200 hover:opacity-90 transition cursor-pointer"
                                     alt="Bukti Pembayaran">
                            </a>
                        @else
                            <div class="w-full h-48 bg-gray-100 rounded-xl flex items-center justify-center">
                                <p class="text-gray-400 text-sm">Tidak ada bukti</p>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-gray-50 px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 border-t border-gray-100">
                <form method="POST" action="{{ route('staff.verify.reject', $order) }}" class="inline"
                      onsubmit="return confirm('Yakin ingin menolak pembayaran ini? Stok akan dikembalikan.')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="bg-white border-2 border-red-500 text-red-600 px-6 py-2.5 rounded-xl hover:bg-red-50 transition font-medium text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tolak
                    </button>
                </form>
                <form method="POST" action="{{ route('staff.verify.confirm', $order) }}" class="inline"
                      onsubmit="return confirm('Konfirmasi pembayaran untuk order {{ $order->order_code }}?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="bg-green-600 text-white px-6 py-2.5 rounded-xl hover:bg-green-700 transition font-medium text-sm shadow-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Verifikasi & Konfirmasi
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            <p class="text-lg font-medium text-gray-600">Semua pembayaran telah diverifikasi</p>
            <p class="text-sm text-gray-400">Tidak ada pembayaran yang menunggu verifikasi saat ini</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection
