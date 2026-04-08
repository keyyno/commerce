@extends('layouts.admin')

@section('title', 'Detail Order - ' . $order->order_code)
@section('page-title', 'Detail Order')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent truncate pr-4">Order #{{ $order->order_code }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="group inline-flex items-center gap-2.5 px-4 sm:px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out whitespace-nowrap">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="hidden sm:inline text-sm font-semibold text-gray-700 group-hover:text-blue-600 transition-all duration-300 uppercase tracking-tight">Kembali</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <!-- Order Info -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border border-gray-100 h-fit">
        <div class="flex items-center gap-3 mb-4">
            <div class="p-2 bg-blue-50 rounded-xl">
                 <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Informasi Order</h2>
        </div>
        <div class="space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">Order Code</span>
                <span class="text-sm font-mono font-bold text-gray-800 bg-gray-50 px-2.5 py-1 rounded-lg">{{ $order->order_code }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">Tanggal</span>
                <span class="text-sm text-gray-700 font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">Status</span>
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $order->status_badge }}">
                    {{ $order->status_label }}
                </span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">Pembayaran</span>
                <span class="text-sm font-bold text-gray-700 bg-blue-50 text-blue-700 px-3 py-1 rounded-lg">{{ strtoupper($order->payment_method) }}</span>
            </div>
            @if($order->courier)
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">Kurir</span>
                <span class="text-sm font-bold text-gray-800 uppercase">{{ $order->courier }}</span>
            </div>
            @endif
            @if($order->tracking_number)
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">No. Resi</span>
                <span class="text-sm font-mono font-bold text-gray-800">{{ $order->tracking_number }}</span>
            </div>
            @endif
        </div>
    </div>

    <!-- Customer Info -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border border-gray-100 h-fit">
        <div class="flex items-center gap-3 mb-4">
            <div class="p-2 bg-purple-50 rounded-xl">
                 <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Informasi Customer</h2>
        </div>
        <div class="space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">Nama</span>
                <span class="text-sm font-bold text-gray-800">{{ $order->customer_name }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium whitespace-nowrap">Email</span>
                <span class="text-sm text-gray-700 font-semibold truncate ml-4">{{ $order->user->email ?? '-' }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500 font-medium">Telepon</span>
                <span class="text-sm text-gray-700 font-semibold">{{ $order->customer_phone ?? '-' }}</span>
            </div>
            <div class="flex flex-col py-3">
                <span class="text-sm text-gray-500 font-medium mb-1">Alamat</span>
                <span class="text-sm text-gray-700 font-semibold leading-relaxed">{{ $order->shipping_address }}</span>
            </div>
        </div>
    </div>

</div>

<!-- Product Info -->
<div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border border-gray-100 mb-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="p-2 bg-green-50 rounded-xl">
             <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800">Detail Produk</h2>
    </div>
    
    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-8">
        @if($order->product && $order->product->image)
            <img src="{{ asset('storage/' . $order->product->image) }}" class="w-24 h-24 sm:w-32 sm:h-32 rounded-2xl object-cover shadow-lg border-2 border-gray-100">
        @else
            <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                No Img
            </div>
        @endif
        <div class="flex-1 text-center sm:text-left">
            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2">
                {{ $order->product_name }}
                @if($order->product_size)
                    <span class="inline-block ml-2 px-2.5 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold uppercase tracking-wider">Size: {{ $order->product_size }}</span>
                @endif
            </h3>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                <div>
                    <div class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1">Harga Satuan</div>
                    <div class="font-bold text-gray-800">Rp {{ number_format($order->product_price, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1">Kuantitas</div>
                    <div class="font-bold text-gray-800">{{ $order->quantity }} Item</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1">Ongkir</div>
                    <div class="font-bold text-orange-600">{{ $order->formatted_shipping_cost }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1">Total Bayar</div>
                    <div class="text-xl font-extrabold text-blue-600 leading-none">{{ $order->formatted_grand_total }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Proof Section (Grid) -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <!-- Payment Proof -->
    @if($order->payment_proof)
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            Bukti Pembayaran
        </h2>
        <div class="aspect-auto bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
            <img src="{{ asset('storage/' . $order->payment_proof) }}" class="w-full object-contain max-h-96 hover:scale-105 transition duration-500 cursor-zoom-in" onclick="window.open(this.src)">
        </div>
        @if($order->paid_at)
            <div class="mt-3 text-center text-xs text-gray-400 font-medium">Diupload pada {{ $order->paid_at->format('d M Y, H:i') }}</div>
        @endif
    </div>
    @endif

    <!-- Delivery Proof -->
    @if($order->delivery_proof)
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Bukti Penerimaan
        </h2>
        <div class="aspect-auto bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
            <img src="{{ asset('storage/' . $order->delivery_proof) }}" class="w-full object-contain max-h-96 hover:scale-105 transition duration-500 cursor-zoom-in" onclick="window.open(this.src)">
        </div>
        @if($order->delivered_at)
            <div class="mt-3 text-center text-xs text-gray-400 font-medium">Diterima pada {{ $order->delivered_at->format('d M Y, H:i') }}</div>
        @endif
    </div>
    @endif
</div>

<!-- Update Status -->
<div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border border-gray-200">
    <div class="flex items-center gap-3 mb-6">
        <div class="p-2 bg-amber-50 rounded-xl">
             <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800">Update Status Pesanan</h2>
    </div>
    
    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-end">
            <div>
                <label class="text-xs text-gray-400 font-bold uppercase tracking-wider block mb-2">Pilih Status Baru</label>
                <select name="status" id="statusSelect" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 w-full font-semibold text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        onchange="toggleShippingFields()">
                    @php
                        $nextStatuses = match($order->status) {
                            'pending'    => ['confirmed', 'cancelled'],
                            'confirmed'  => ['processing'],
                            'processing' => ['packed'],
                            'packed'     => ['shipped'],
                            'shipped'    => ['delivered'],
                            default      => [],
                        };
                    @endphp
                    @foreach($nextStatuses as $status)
                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div id="courierField" style="display:none">
                <label class="text-xs text-gray-400 font-bold uppercase tracking-wider block mb-2">Pilih Kurir</label>
                <select name="courier" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 w-full font-semibold text-gray-700 outline-none">
                    <option value="jne">JNE - Jalur Nugraha Ekakurir</option>
                    <option value="jnt">J&T Express</option>
                    <option value="sicepat">SiCepat Ekspres</option>
                </select>
            </div>

            <div id="trackingField" style="display:none">
                <label class="text-xs text-gray-400 font-bold uppercase tracking-wider block mb-2">Nomor Resi</label>
                <input type="text" name="tracking_number" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 w-full font-mono font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="Contoh: TT123456789">
            </div>
            
            @if(!empty($nextStatuses))
            <div class="lg:col-span-1">
                <button class="w-full bg-blue-600 text-white px-6 py-3.5 rounded-xl hover:bg-blue-700 transition font-bold shadow-lg shadow-blue-100">
                    Update Status Pesanan
                </button>
            </div>
            @endif
        </div>

        @if(empty($nextStatuses))
        <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl text-blue-800 text-sm font-medium">
            ✨ Status pesanan ini adalah <strong>{{ $order->status_label }}</strong> dan tidak memerlukan update lebih lanjut dari panel admin.
        </div>
        @endif
    </form>
</div>

@endsection

@section('scripts')
<script>
function toggleShippingFields() {
    const status = document.getElementById('statusSelect').value;
    const courier = document.getElementById('courierField');
    const tracking = document.getElementById('trackingField');
    
    if (status === 'shipped') {
        courier.style.display = 'block';
        tracking.style.display = 'block';
    } else {
        courier.style.display = 'none';
        tracking.style.display = 'none';
    }
}
toggleShippingFields();
</script>
@endsection
