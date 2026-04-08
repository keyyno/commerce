@extends('layouts.staff')

@section('title', 'Detail Order - ' . $order->order_code)
@section('page-title', 'Detail Order')

@section('content')

<!-- BACK BUTTON -->
<div class="mb-6">
    <a href="{{ url()->previous() }}" class="group inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="text-sm font-semibold bg-gradient-to-r from-gray-700 to-gray-900 bg-clip-text text-transparent group-hover:from-blue-600 group-hover:to-indigo-600 transition-all duration-300">Kembali</span>
    </a>
</div>

<!-- ORDER STATUS TIMELINE -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4">Status Pesanan</h2>
    @php
        $statuses = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered'];
        $currentIndex = array_search($order->status, $statuses);
        if ($order->status === 'cancelled') $currentIndex = -1;
    @endphp

    @if($order->status === 'cancelled')
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3 text-red-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            Pesanan ini telah dibatalkan
        </div>
    @else
        <!-- Desktop timeline -->
        <div class="hidden sm:flex items-center justify-between">
            @foreach($statuses as $i => $status)
                <div class="flex flex-col items-center flex-1">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300
                        {{ $i <= $currentIndex ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-200 text-gray-500' }}">
                        @if($i < $currentIndex)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $i + 1 }}
                        @endif
                    </div>
                    <span class="text-xs font-medium mt-2 {{ $i <= $currentIndex ? 'text-blue-600' : 'text-gray-400' }}">
                        {{ $status === 'delivered' ? 'Success' : ucfirst($status) }}
                    </span>
                </div>
                @if($i < count($statuses) - 1)
                    <div class="flex-1 h-1 rounded-full mx-1 {{ $i < $currentIndex ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
                @endif
            @endforeach
        </div>
        <!-- Mobile timeline (vertical) -->
        <div class="sm:hidden flex flex-col gap-0">
            @foreach($statuses as $i => $status)
                <div class="flex items-center gap-3">
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                            {{ $i <= $currentIndex ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-gray-200 text-gray-500' }}">
                            @if($i < $currentIndex)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $i + 1 }}
                            @endif
                        </div>
                        @if($i < count($statuses) - 1)
                            <div class="w-0.5 h-6 {{ $i < $currentIndex ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
                        @endif
                    </div>
                    <span class="text-sm font-medium {{ $i <= $currentIndex ? 'text-blue-600' : 'text-gray-400' }}">
                        {{ $status === 'delivered' ? 'Success' : ucfirst($status) }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    <!-- Order Info -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Informasi Order
        </h2>
        <table class="w-full">
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 w-40 text-sm">Order Code</td>
                <td class="py-3 font-mono font-bold text-gray-800">{{ $order->order_code }}</td>
            </tr>
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Tanggal</td>
                <td class="py-3 text-gray-800">{{ $order->created_at->format('d M Y, H:i') }}</td>
            </tr>
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Status</td>
                <td class="py-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold badge-{{ $order->status }}">
                        {{ $order->status_label }}
                    </span>
                </td>
            </tr>
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Pembayaran</td>
                <td class="py-3">
                    <span class="px-2 py-1 rounded-lg text-xs font-medium {{ $order->payment_method == 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ strtoupper($order->payment_method) }}
                    </span>
                </td>
            </tr>
            @if($order->courier)
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Kurir</td>
                <td class="py-3 text-gray-800 font-medium">{{ strtoupper($order->courier) }}</td>
            </tr>
            @endif
            @if($order->tracking_number)
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">No. Resi</td>
                <td class="py-3 font-mono font-bold text-gray-800">{{ $order->tracking_number }}</td>
            </tr>
            @endif
            @if($order->confirmed_at)
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Dikonfirmasi</td>
                <td class="py-3 text-gray-800">{{ $order->confirmed_at->format('d M Y, H:i') }}</td>
            </tr>
            @endif
            @if($order->shipped_at)
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Dikirim</td>
                <td class="py-3 text-gray-800">{{ $order->shipped_at->format('d M Y, H:i') }}</td>
            </tr>
            @endif
            @if($order->estimated_arrival_at)
            <tr>
                <td class="py-3 text-gray-500 text-sm">Estimasi Sampai</td>
                <td class="py-3 text-blue-600 font-bold">{{ $order->estimated_arrival_at->format('d M Y') }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Customer Info -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Informasi Customer
        </h2>
        <table class="w-full">
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 w-40 text-sm">Nama</td>
                <td class="py-3 font-semibold text-gray-800">{{ $order->customer_name }}</td>
            </tr>
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Email</td>
                <td class="py-3 text-gray-800">{{ $order->user->email ?? '-' }}</td>
            </tr>
            <tr class="border-b border-gray-100">
                <td class="py-3 text-gray-500 text-sm">Telepon</td>
                <td class="py-3 text-gray-800">{{ $order->customer_phone ?? '-' }}</td>
            </tr>
            <tr>
                <td class="py-3 text-gray-500 text-sm">Alamat Pengiriman</td>
                <td class="py-3 text-gray-800">{{ $order->shipping_address }}</td>
            </tr>
        </table>
    </div>

</div>

<!-- Product Info -->
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        Detail Produk
    </h2>
    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
        @if($order->product && $order->product->image)
            <img src="{{ asset('storage/' . $order->product->image) }}" class="w-24 h-24 rounded-xl object-cover shadow-sm">
        @else
            <div class="w-24 h-24 rounded-xl bg-gray-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        @endif
        <div>
            <h3 class="text-xl font-bold text-gray-800">
                {{ $order->product_name }}
                @if($order->product_size)
                    <span class="inline-block ml-1 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">Ukuran: {{ $order->product_size }}</span>
                @endif
            </h3>
            <p class="text-gray-500 text-sm mt-1">Harga Satuan: Rp {{ number_format($order->product_price, 0, ',', '.') }}</p>
            <p class="text-gray-500 text-sm">Qty: {{ $order->quantity }}</p>
            <p class="text-xl font-bold text-gray-800 mt-2">Subtotal: {{ $order->formatted_total }}</p>
            @if($order->shipping_cost > 0)
                <p class="text-gray-500 text-sm mt-1">🚚 Ongkir: <span class="text-orange-600 font-semibold">{{ $order->formatted_shipping_cost }}</span></p>
                <p class="text-xl font-bold text-blue-600 mt-1">Total Bayar: {{ $order->formatted_grand_total }}</p>
            @endif
        </div>
    </div>
</div>

@if($order->payment_proof)
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        Bukti Pembayaran
    </h2>
    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
        <img src="{{ asset('storage/' . $order->payment_proof) }}" class="w-full max-w-md rounded-xl shadow-sm border border-gray-200 hover:opacity-90 transition cursor-pointer">
    </a>
    @if($order->paid_at)
        <p class="text-sm text-gray-400 mt-3">Diupload: {{ $order->paid_at->format('d M Y, H:i') }}</p>
    @endif
</div>
@endif

<!-- Refund Info -->
@if($order->refund_requested_at)
<div class="bg-red-50 border border-red-200 p-6 rounded-2xl shadow-sm mb-6">
    <h2 class="text-lg font-bold text-red-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
        Informasi Refund
        @if($order->refund_status === 'pending')
            <span class="bg-yellow-100 text-yellow-800 px-2.5 py-0.5 rounded-full text-xs font-semibold ml-2">Menunggu Persetujuan</span>
        @elseif($order->refund_status === 'approved')
            <span class="bg-green-100 text-green-800 px-2.5 py-0.5 rounded-full text-xs font-semibold ml-2">Disetujui</span>
        @else
            <span class="bg-red-100 text-red-800 px-2.5 py-0.5 rounded-full text-xs font-semibold ml-2">Ditolak</span>
        @endif
    </h2>
    <div class="space-y-4">
        <div>
            <p class="text-sm font-bold text-red-700 uppercase tracking-wider mb-1">Alasan Customer:</p>
            <p class="text-gray-700 leading-relaxed">{{ $order->refund_reason }}</p>
        </div>
        @if($order->refund_proof)
        <div>
            <p class="text-sm font-bold text-red-700 uppercase tracking-wider mb-2">Bukti Pendukung:</p>
            <a href="{{ asset('storage/' . $order->refund_proof) }}" target="_blank">
                <img src="{{ asset('storage/' . $order->refund_proof) }}" class="max-w-md rounded-xl shadow-sm border border-red-200">
            </a>
        </div>
        @endif
        <div class="flex items-center gap-3 pt-2">
            @if($order->refund_status === 'pending')
                <a href="{{ route('staff.refunds') }}" class="bg-red-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-red-700 transition">Proses Refund</a>
            @endif
            <span class="text-xs text-red-400 italic">Diajukan pada: {{ $order->refund_requested_at->format('d M Y, H:i') }}</span>
        </div>
    </div>
</div>
@endif

<!-- Delivery Proof -->
@if($order->delivery_proof)
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Bukti Penerimaan Barang
    </h2>

    @if($order->status === 'shipped')
        {{-- Waiting for staff verification --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-4">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-amber-800 font-semibold">Customer sudah upload bukti — Menunggu verifikasi Anda</span>
            </div>
            <p class="text-sm text-amber-700 mt-1 ml-7">Periksa foto di bawah lalu konfirmasi atau tolak bukti penerimaan.</p>
        </div>
    @else
        {{-- Already confirmed --}}
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="text-green-800 font-semibold">Penerimaan barang telah dikonfirmasi ✅</span>
            </div>
            @if($order->delivered_at)
                <p class="text-sm text-green-600 mt-1 ml-7">Diterima pada: {{ $order->delivered_at->format('d M Y, H:i') }}</p>
            @endif
        </div>
    @endif

    <a href="{{ asset('storage/' . $order->delivery_proof) }}" target="_blank">
        <img src="{{ asset('storage/' . $order->delivery_proof) }}" class="w-full max-w-md rounded-xl shadow-sm border border-gray-200 hover:opacity-90 transition cursor-pointer">
    </a>

    @if($order->status === 'shipped')
        <div class="flex flex-col sm:flex-row gap-3 mt-4">
            <form method="POST" action="{{ route('staff.verify-delivery.confirm', $order) }}" class="flex-1"
                  onsubmit="return confirm('Konfirmasi penerimaan order {{ $order->order_code }}? Status akan berubah menjadi Success.')">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition font-semibold text-sm shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Konfirmasi Penerimaan (Success)
                </button>
            </form>
            <form method="POST" action="{{ route('staff.verify-delivery.reject', $order) }}"
                  onsubmit="return confirm('Tolak bukti penerimaan? Customer harus upload ulang.')">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="bg-red-100 text-red-700 py-3 px-5 rounded-xl hover:bg-red-200 transition font-semibold text-sm flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Tolak
                </button>
            </form>
        </div>
    @endif
</div>
@elseif($order->status === 'shipped')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Bukti Penerimaan Barang
    </h2>
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-gray-700 font-semibold">Customer belum mengirimkan bukti penerimaan</span>
        </div>
        <p class="text-sm text-gray-500 mt-1 ml-7">Status tidak bisa diubah ke "Success" sampai customer upload bukti penerimaan barang.</p>
    </div>
</div>
@endif

<!-- Update Status -->
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        Update Status
    </h2>

    @if($order->status === 'pending' && !$order->payment_proof)
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <p class="text-amber-800 font-semibold text-sm">Pembayaran Belum Dilakukan</p>
                <p class="text-amber-700 text-xs mt-1">Status tidak dapat diubah menjadi <strong>Confirmed</strong> sampai customer mengupload bukti pembayaran.</p>
            </div>
        </div>
    @endif
    
    <form action="{{ route('staff.order.updateStatus', $order) }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Status Baru</label>
                @php
                    $nextStatuses = match($order->status) {
                        'pending'    => ['confirmed', 'cancelled'],
                        'confirmed'  => ['processing'],
                        'processing' => ['packed'],
                        'packed'     => ['shipped'],
                        'shipped'    => [], // delivered only via verify-delivery
                        default      => [],
                    };
                @endphp
                <select name="status" id="statusSelect" 
                        class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition"
                        onchange="toggleShippingFields()">
                    @foreach($nextStatuses as $status)
                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div id="courierField" style="display:none">
                <label class="text-sm text-gray-600 font-medium block mb-1">Kurir</label>
                <select name="courier" class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="jne">JNE</option>
                    <option value="jnt">J&T Express</option>
                    <option value="sicepat">SiCepat</option>
                    <option value="anteraja">AnterAja</option>
                    <option value="pos">POS Indonesia</option>
                </select>
            </div>

            <div id="trackingField" style="display:none">
                <label class="text-sm text-gray-600 font-medium block mb-1">No. Resi</label>
                <input type="text" name="tracking_number" 
                       class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition"
                       placeholder="Masukkan nomor resi">
            </div>

            <div id="estimationField" style="display:none">
                <label class="text-sm text-gray-600 font-medium block mb-1">Estimasi Sampai</label>
                <input type="date" name="estimated_arrival_at" 
                       class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>
        </div>

        @if(!empty($nextStatuses))
        <button class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition font-medium shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Update Status
        </button>
        @else
        <div class="bg-gray-50 rounded-xl px-5 py-3 text-gray-500 text-sm">
            Status tidak bisa diubah dari <strong>{{ $order->status_label }}</strong>.
        </div>
        @endif
    </form>
</div>

@endsection

@section('scripts')
<script>
function toggleShippingFields() {
    const status = document.getElementById('statusSelect').value;
    const isShipped = status === 'shipped';
    document.getElementById('courierField').style.display = isShipped ? 'block' : 'none';
    document.getElementById('trackingField').style.display = isShipped ? 'block' : 'none';
    document.getElementById('estimationField').style.display = isShipped ? 'block' : 'none';
}
toggleShippingFields();
</script>
@endsection
