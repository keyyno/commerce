@extends('layouts.admin')

@section('title', 'Detail Order - ' . $order->order_code)

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Detail Order</h1>
    <a href="{{ route('admin.orders.index') }}" class="group inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="text-sm font-semibold bg-gradient-to-r from-gray-700 to-gray-900 bg-clip-text text-transparent group-hover:from-blue-600 group-hover:to-indigo-600 transition-all duration-300">Kembali</span>
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    <!-- Order Info -->
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <h2 class="text-xl font-semibold mb-4">📋 Informasi Order</h2>
        <table class="w-full">
            <tr class="border-b">
                <td class="py-3 text-gray-500 w-40">Order Code</td>
                <td class="py-3 font-mono font-semibold">{{ $order->order_code }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-3 text-gray-500">Tanggal</td>
                <td class="py-3">{{ $order->created_at->format('d M Y, H:i') }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-3 text-gray-500">Status</td>
                <td class="py-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                        {{ $order->status_label }}
                    </span>
                </td>
            </tr>
            <tr class="border-b">
                <td class="py-3 text-gray-500">Pembayaran</td>
                <td class="py-3">{{ strtoupper($order->payment_method) }}</td>
            </tr>
            @if($order->courier)
            <tr class="border-b">
                <td class="py-3 text-gray-500">Kurir</td>
                <td class="py-3">{{ strtoupper($order->courier) }}</td>
            </tr>
            @endif
            @if($order->tracking_number)
            <tr class="border-b">
                <td class="py-3 text-gray-500">No. Resi</td>
                <td class="py-3 font-mono">{{ $order->tracking_number }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Customer Info -->
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <h2 class="text-xl font-semibold mb-4">👤 Informasi Customer</h2>
        <table class="w-full">
            <tr class="border-b">
                <td class="py-3 text-gray-500 w-40">Nama</td>
                <td class="py-3 font-semibold">{{ $order->customer_name }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-3 text-gray-500">Email</td>
                <td class="py-3">{{ $order->user->email ?? '-' }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-3 text-gray-500">Telepon</td>
                <td class="py-3">{{ $order->customer_phone ?? '-' }}</td>
            </tr>
            <tr>
                <td class="py-3 text-gray-500">Alamat</td>
                <td class="py-3">{{ $order->shipping_address }}</td>
            </tr>
        </table>
    </div>

</div>

<!-- Product Info -->
<div class="bg-white p-6 rounded-2xl shadow-md mb-6">
    <h2 class="text-xl font-semibold mb-4">📦 Detail Produk</h2>
    <div class="flex items-center gap-6">
        @if($order->product && $order->product->image)
            <img src="{{ asset('storage/' . $order->product->image) }}" class="w-24 h-24 rounded-lg object-cover">
        @endif
        <div>
            <h3 class="text-xl font-semibold">
                {{ $order->product_name }}
                @if($order->product_size)
                    <span class="inline-block ml-1 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">Ukuran: {{ $order->product_size }}</span>
                @endif
            </h3>
            <p class="text-gray-500">Harga Satuan: Rp {{ number_format($order->product_price, 0, ',', '.') }}</p>
            <p class="text-gray-500">Qty: {{ $order->quantity }}</p>
            <p class="text-xl font-bold mt-2">Subtotal: {{ $order->formatted_total }}</p>
            @if($order->shipping_cost > 0)
                <p class="text-gray-500 mt-1">🚚 Ongkir: <span class="text-orange-600 font-semibold">{{ $order->formatted_shipping_cost }}</span></p>
                <p class="text-xl font-bold text-blue-600 mt-1">Total Bayar: {{ $order->formatted_grand_total }}</p>
            @endif
        </div>
    </div>
</div>

<!-- Payment Proof -->
@if($order->payment_proof)
<div class="bg-white p-6 rounded-2xl shadow-md mb-6">
    <h2 class="text-xl font-semibold mb-4">💳 Bukti Pembayaran</h2>
    <img src="{{ asset('storage/' . $order->payment_proof) }}" class="max-w-md rounded-lg shadow">
    @if($order->paid_at)
        <p class="text-sm text-gray-500 mt-2">Diupload: {{ $order->paid_at->format('d M Y, H:i') }}</p>
    @endif
</div>
@endif

<!-- Delivery Proof -->
@if($order->delivery_proof)
<div class="bg-white p-6 rounded-2xl shadow-md mb-6">
    <h2 class="text-xl font-semibold mb-4">📸 Bukti Penerimaan Barang</h2>
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
        <div class="flex items-center gap-2">
            <span class="text-green-700 font-semibold">✅ Customer telah mengkonfirmasi penerimaan barang</span>
        </div>
        @if($order->delivered_at)
            <p class="text-sm text-green-600 mt-1">Diterima pada: {{ $order->delivered_at->format('d M Y, H:i') }}</p>
        @endif
    </div>
    <img src="{{ asset('storage/' . $order->delivery_proof) }}" class="max-w-md rounded-lg shadow">
</div>
@endif

<!-- Update Status -->
<div class="bg-white p-6 rounded-2xl shadow-md">
    <h2 class="text-xl font-semibold mb-4">🔄 Update Status</h2>
    
    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="text-sm text-gray-600 block mb-1">Status Baru</label>
                <select name="status" id="statusSelect" class="border rounded-lg px-3 py-2 w-full"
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
                <label class="text-sm text-gray-600 block mb-1">Kurir</label>
                <select name="courier" class="border rounded-lg px-3 py-2 w-full">
                    <option value="jne">JNE</option>
                    <option value="jnt">JNT</option>
                </select>
            </div>

            <div id="trackingField" style="display:none">
                <label class="text-sm text-gray-600 block mb-1">No. Resi</label>
                <input type="text" name="tracking_number" class="border rounded-lg px-3 py-2 w-full"
                       placeholder="Masukkan nomor resi">
            </div>
        </div>

        @if(!empty($nextStatuses))
        <button class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition font-medium">
            Update Status
        </button>
        @else
        <p class="text-gray-500">Status tidak bisa diubah dari {{ $order->status_label }}.</p>
        @endif
    </form>
</div>

@endsection

@section('scripts')
<script>
function toggleShippingFields() {
    const status = document.getElementById('statusSelect').value;
    document.getElementById('courierField').style.display = status === 'shipped' ? 'block' : 'none';
    document.getElementById('trackingField').style.display = status === 'shipped' ? 'block' : 'none';
}
toggleShippingFields();
</script>
@endsection
