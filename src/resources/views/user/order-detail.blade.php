@extends('layouts.user')

@section('title', 'Detail Pesanan - ' . $order->order_code)

@section('content')

<section class="max-w-4xl mx-auto px-6 py-10">

    <a href="{{ route('user.orders') }}" class="group inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out mb-6">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="text-sm font-semibold bg-gradient-to-r from-gray-700 to-gray-900 bg-clip-text text-transparent group-hover:from-blue-600 group-hover:to-indigo-600 transition-all duration-300">Kembali</span>
    </a>

    <h1 class="text-3xl font-bold mb-8">Detail Pesanan</h1>

    <!-- Status Timeline -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <h2 class="font-semibold mb-4">Status Pesanan</h2>
        @php
            $statuses = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered'];
            $currentIndex = array_search($order->status, $statuses);
            if ($order->status === 'cancelled') $currentIndex = -1;
        @endphp
        <div class="flex items-center justify-between">
            @foreach($statuses as $i => $s)
                <div class="flex flex-col items-center flex-1">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                        {{ $i <= $currentIndex ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-400' }}">
                        {{ $i + 1 }}
                    </div>
                    <span class="text-xs mt-1 {{ $i <= $currentIndex ? 'text-blue-600 font-semibold' : 'text-gray-400' }}">
                        {{ $s === 'delivered' ? 'Success' : ucfirst($s) }}
                    </span>
                </div>
                @if(!$loop->last)
                    <div class="flex-1 h-1 {{ $i < $currentIndex ? 'bg-blue-600' : 'bg-gray-200' }} -mt-4"></div>
                @endif
            @endforeach
        </div>

        @if($order->status === 'cancelled')
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mt-4 text-center font-semibold">
                ❌ Pesanan dibatalkan
            </div>
        @endif
    </div>

    <!-- Order Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        <!-- Order Info -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="font-semibold mb-4">📋 Info Pesanan</h2>
            <table class="w-full text-sm">
                <tr class="border-b">
                    <td class="py-2 text-gray-500">Order Code</td>
                    <td class="py-2 font-mono font-semibold">{{ $order->order_code }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-2 text-gray-500">Tanggal</td>
                    <td class="py-2">{{ $order->created_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-2 text-gray-500">Pembayaran</td>
                    <td class="py-2">{{ strtoupper($order->payment_method) }}</td>
                </tr>
                @if($order->courier)
                <tr class="border-b">
                    <td class="py-2 text-gray-500">Kurir</td>
                    <td class="py-2">{{ strtoupper($order->courier) }}</td>
                </tr>
                @endif
                @if($order->tracking_number)
                <tr class="border-b">
                    <td class="py-2 text-gray-500">No. Resi</td>
                    <td class="py-2 font-mono">{{ $order->tracking_number }}</td>
                </tr>
                @endif
                @if($order->estimated_arrival_at)
                <tr>
                    <td class="py-2 text-gray-500">Estimasi Sampai</td>
                    <td class="py-2 text-blue-600 font-semibold">{{ $order->estimated_arrival_at->format('d M Y') }}</td>
                </tr>
                @endif
            </table>
        </div>

        <!-- Shipping Info -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="font-semibold mb-4">🚚 Info Pengiriman</h2>
            <table class="w-full text-sm">
                <tr class="border-b">
                    <td class="py-2 text-gray-500">Penerima</td>
                    <td class="py-2 font-semibold">{{ $order->customer_name }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-2 text-gray-500">Telepon</td>
                    <td class="py-2">{{ $order->customer_phone ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="py-2 text-gray-500">Alamat</td>
                    <td class="py-2">{{ $order->shipping_address }}</td>
                </tr>
            </table>
        </div>

    </div>

    <!-- Product -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <h2 class="font-semibold mb-4">📦 Produk</h2>
        <div class="flex items-center gap-6">
            @if($order->product && $order->product->image)
                <img src="{{ asset('storage/' . $order->product->image) }}" class="w-20 h-20 rounded-lg object-cover">
            @endif
            <div class="flex-1">
                <h3 class="font-semibold text-lg">
                    {{ $order->product_name }}
                    @if($order->product_size)
                        <span class="inline-block ml-1 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">Ukuran: {{ $order->product_size }}</span>
                    @endif
                </h3>
                <p class="text-gray-500">{{ $order->quantity }}x Rp {{ number_format($order->product_price, 0, ',', '.') }}</p>
            </div>
            <div class="text-right">
                <p class="text-lg font-bold text-gray-800">{{ $order->formatted_total }}</p>
            </div>
        </div>

        @if($order->shipping_cost > 0)
        <hr class="my-4">
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Subtotal Produk</span>
                <span class="font-semibold">{{ $order->formatted_total }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">🚚 Ongkos Kirim</span>
                <span class="font-semibold text-orange-600">{{ $order->formatted_shipping_cost }}</span>
            </div>
            <hr class="my-2">
            <div class="flex justify-between text-base">
                <span class="font-semibold">Total Bayar</span>
                <span class="font-bold text-blue-600 text-xl">{{ $order->formatted_grand_total }}</span>
            </div>
        </div>
        @endif
    </div>

    <!-- Payment Proof Upload -->
    @if($order->status === 'pending')
    <div class="bg-white rounded-2xl shadow-md p-6">
        <h2 class="font-semibold mb-4">💳 Upload Bukti Pembayaran</h2>

        @if($order->payment_proof)
            <div class="mb-4">
                <p class="text-sm text-green-600 mb-2">✅ Bukti sudah diupload</p>
                <img src="{{ asset('storage/' . $order->payment_proof) }}" class="max-w-xs rounded-lg shadow">
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-3 mt-4 text-sm text-green-800">
                <p>💡 Bukti pembayaran sudah dikirim. Admin akan memverifikasi pembayaran Anda. Status akan berubah menjadi "Confirmed" setelah diverifikasi.</p>
            </div>
        @else
            {{-- ⏰ COUNTDOWN TIMER --}}
            <div id="countdown-section" class="mb-6">
                <div class="bg-gradient-to-r from-red-50 via-orange-50 to-amber-50 border border-red-200/60 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-red-200/50 animate-pulse">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-red-800 text-base">Segera Upload Bukti Pembayaran!</h3>
                            <p class="text-sm text-red-600 mt-1">Pesanan akan otomatis <strong>dibatalkan</strong> jika bukti pembayaran tidak dikirim dalam waktu:</p>
                            
                            {{-- Timer Display --}}
                            <div class="mt-4 flex items-center gap-3">
                                <div class="bg-white/80 backdrop-blur rounded-xl px-5 py-3 shadow-inner border border-red-100">
                                    <span id="countdown-timer" class="text-3xl font-black text-red-600 font-mono tabular-nums">07:00</span>
                                </div>
                            </div>

                            {{-- Progress Bar --}}
                            <div class="mt-3 w-full bg-red-100 rounded-full h-2 overflow-hidden">
                                <div id="countdown-progress" class="h-full bg-gradient-to-r from-green-500 via-yellow-500 to-red-500 rounded-full transition-all duration-1000 ease-linear" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Expired Banner (hidden by default, shown by JS) --}}
            <div id="expired-banner" class="mb-6 hidden">
                <div class="bg-red-100 border border-red-300 rounded-2xl p-5 text-center">
                    <div class="w-14 h-14 bg-red-200 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-red-800 text-lg">Waktu Pembayaran Habis!</h3>
                    <p class="text-sm text-red-600 mt-1">Pesanan Anda akan otomatis dibatalkan. Halaman akan di-refresh...</p>
                </div>
            </div>

            <form method="POST" action="{{ route('user.orders.payment', $order) }}" enctype="multipart/form-data" class="flex items-end gap-4" id="payment-form">
                @csrf
                <div class="flex-1">
                    <label class="text-sm text-gray-600 block mb-1">Pilih gambar bukti pembayaran</label>
                    <input type="file" name="payment_proof" accept="image/*" required
                           class="border rounded-lg px-3 py-2 w-full">
                </div>
                <button class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition font-medium">
                    Upload
                </button>
            </form>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mt-4 text-sm text-yellow-800">
                <p>💡 Setelah upload bukti, admin akan memverifikasi pembayaran Anda. Status akan berubah menjadi "Confirmed" setelah diverifikasi.</p>
            </div>
        @endif

        <div class="mt-6 border-t pt-4">
            <form method="POST" action="{{ route('user.orders.cancel', $order) }}" 
                  onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan.')">
                @csrf
                <button type="submit" class="text-red-600 font-medium hover:underline text-sm flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Batalkan Pesanan
                </button>
            </form>
        </div>
    </div>
    @endif

    {{-- CONFIRM DELIVERY - When status is shipped --}}
    @if($order->status === 'shipped')
    <div class="bg-white rounded-2xl shadow-md p-6">
        
        @if($order->delivery_proof)
            {{-- Already uploaded - waiting for staff verification --}}
            <h2 class="font-semibold mb-4">📸 Bukti Penerimaan Barang</h2>
            
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-5">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="font-semibold text-amber-800">Menunggu Verifikasi Staff</p>
                        <p class="text-sm text-amber-700 mt-1">
                            Bukti penerimaan sudah diupload. Staff sedang memverifikasi bukti penerimaan Anda. 
                            Status akan berubah menjadi <strong>"Success"</strong> setelah diverifikasi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <p class="text-sm text-gray-600 font-medium mb-2">📷 Foto yang diupload:</p>
                <a href="{{ asset('storage/' . $order->delivery_proof) }}" target="_blank">
                    <img src="{{ asset('storage/' . $order->delivery_proof) }}" 
                         class="max-w-sm rounded-xl shadow-sm border border-gray-200 hover:opacity-90 transition cursor-pointer">
                </a>
            </div>

        @else
            {{-- No proof yet - show upload form --}}
            <h2 class="font-semibold mb-4">📸 Konfirmasi Penerimaan Barang</h2>
            
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-5">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                    <div>
                        <p class="font-semibold text-blue-800">Pesanan Anda sedang dalam perjalanan!</p>
                        <p class="text-sm text-blue-700 mt-1">
                            Kurir: <strong>{{ strtoupper($order->courier) }}</strong> | 
                            No. Resi: <strong class="font-mono">{{ $order->tracking_number }}</strong>
                        </p>
                        @if($order->shipped_at)
                            <p class="text-xs text-blue-600 mt-1">Dikirim pada: {{ $order->shipped_at->format('d M Y, H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <p class="text-sm text-gray-600 mb-4">Barang sudah sampai? Upload foto sebagai bukti penerimaan untuk menyelesaikan pesanan.</p>

            <form method="POST" action="{{ route('user.orders.delivery', $order) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="text-sm text-gray-600 font-medium block mb-2">📷 Foto Bukti Penerimaan</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition cursor-pointer relative"
                         onclick="document.getElementById('deliveryInput').click()">
                        <div id="previewArea">
                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <p class="text-sm text-gray-500">Klik untuk upload foto barang yang diterima</p>
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG (Maks. 2MB)</p>
                        </div>
                        <input type="file" name="delivery_proof" id="deliveryInput" accept="image/*" required class="hidden"
                               onchange="previewImage(this)">
                    </div>
                </div>

                <button type="submit" onclick="return confirm('Upload bukti penerimaan barang?')"
                        class="w-full bg-green-600 text-white py-3.5 rounded-xl hover:bg-green-700 transition font-semibold text-lg flex items-center justify-center gap-2 shadow-lg shadow-green-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Upload Bukti Penerimaan
                </button>
            </form>

            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mt-4 text-sm text-amber-800">
                <p>⚠️ Setelah upload bukti, staff akan memverifikasi penerimaan Anda. Status akan berubah menjadi <strong>"Success"</strong> setelah diverifikasi.</p>
            </div>
        @endif
    </div>
    @endif

    {{-- REFUND SECTION --}}
    @if(in_array($order->status, ['confirmed', 'processing', 'packed', 'shipped']) && !$order->refund_requested_at)
    <div class="bg-white rounded-2xl shadow-md p-6 mt-6">
        <h2 class="font-semibold mb-4 text-red-600 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
            Ajukan Refund (Pengembalian Dana)
        </h2>
        <p class="text-sm text-gray-500 mb-4">Ingin membatalkan pesanan dan meminta dana kembali? Silakan isi formulir di bawah ini.</p>
        
        <form method="POST" action="{{ route('user.orders.refund', $order) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Alasan Refund</label>
                <textarea name="refund_reason" rows="3" required minlength="10"
                          class="border rounded-xl px-4 py-3 w-full focus:ring-2 focus:ring-red-500 outline-none transition text-sm"
                          placeholder="Jelaskan alasan Anda mengajukan refund (Min. 10 karakter)..."></textarea>
            </div>
            <div>
                <label class="text-sm text-gray-600 font-medium block mb-1">Bukti Pendukung (Opsional)</label>
                <input type="file" name="refund_proof" accept="image/*"
                       class="border rounded-xl px-3 py-2 w-full text-sm">
            </div>
            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mengajukan refund?')"
                    class="w-full bg-red-50 text-red-600 py-3 rounded-xl hover:bg-red-100 transition font-semibold text-sm border border-red-100 flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Kirim Permintaan Refund
            </button>
        </form>
    </div>
    @endif

    @if($order->refund_requested_at)
    <div class="bg-white rounded-2xl shadow-md p-6 mt-6 border-l-4 border-red-500">
        <h2 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
            Status Refund
            @if($order->refund_status === 'pending')
                <span class="bg-yellow-100 text-yellow-800 px-2.5 py-0.5 rounded-full text-xs font-semibold">Menunggu Verifikasi</span>
            @elseif($order->refund_status === 'approved')
                <span class="bg-green-100 text-green-800 px-2.5 py-0.5 rounded-full text-xs font-semibold">Disetujui</span>
            @else
                <span class="bg-red-100 text-red-800 px-2.5 py-0.5 rounded-full text-xs font-semibold">Ditolak</span>
            @endif
        </h2>
        <div class="bg-gray-50 rounded-xl p-4 mb-4">
            <p class="text-xs font-bold text-gray-400 tracking-wider uppercase mb-1">Alasan Anda:</p>
            <p class="text-gray-700 text-sm">{{ $order->refund_reason }}</p>
            <p class="text-[10px] text-gray-400 mt-2">Diajukan pada: {{ $order->refund_requested_at->format('d M Y, H:i') }}</p>
        </div>
        @if($order->refund_status === 'pending')
            <p class="text-sm text-gray-500 italic">⚠️ Staff kami sedang meninjau permintaan refund Anda. Mohon tunggu informasi selanjutnya.</p>
        @elseif($order->refund_status === 'approved')
            <p class="text-sm text-green-600 font-medium">✅ Permintaan refund telah disetujui. Dana akan dikembalikan sesuai dengan metode pembayaran Anda.</p>
        @else
            <p class="text-sm text-red-600 font-medium">❌ Permintaan refund ditolak oleh staff. Jika ada pertanyaan, silakan hubungi layanan pelanggan.</p>
        @endif
    </div>
    @endif

    {{-- DELIVERED SUCCESS --}}
    @if($order->status === 'delivered')
    <div class="bg-white rounded-2xl shadow-md p-6">
        <div class="text-center mb-4">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-green-700">Pesanan Selesai! 🎉</h2>
            <p class="text-sm text-gray-500 mt-1">Terima kasih telah berbelanja di Terra Trail</p>
            @if($order->delivered_at)
                <p class="text-xs text-gray-400 mt-1">Diterima: {{ $order->delivered_at->format('d M Y, H:i') }}</p>
            @endif
        </div>

        @if($order->delivery_proof)
            <div class="mt-4">
                <p class="text-sm text-gray-600 font-medium mb-2">📸 Bukti Penerimaan:</p>
                <a href="{{ asset('storage/' . $order->delivery_proof) }}" target="_blank">
                    <img src="{{ asset('storage/' . $order->delivery_proof) }}" 
                         class="max-w-sm rounded-xl shadow-sm border border-gray-200 hover:opacity-90 transition cursor-pointer mx-auto">
                </a>
            </div>
        @endif
    </div>
    @endif

</section>

@endsection

@section('scripts')
<script>
function previewImage(input) {
    const previewArea = document.getElementById('previewArea'); 
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewArea.innerHTML = `
                <img src="${e.target.result}" class="max-h-48 mx-auto rounded-lg shadow-sm mb-2">
                <p class="text-sm text-green-600 font-medium">✅ Foto siap diupload</p>
                <p class="text-xs text-gray-400">Klik untuk ganti foto</p>
            `;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ⏰ Countdown Timer for Payment Deadline
(function() {
    const countdownSection = document.getElementById('countdown-section');
    if (!countdownSection) return;

    const TOTAL_SECONDS = 7 * 60;
    let remainingSeconds = {{ $order->remaining_seconds ?? 0 }};

    const timerEl = document.getElementById('countdown-timer');
    const progressEl = document.getElementById('countdown-progress');
    const expiredBanner = document.getElementById('expired-banner');
    const paymentForm = document.getElementById('payment-form');

    function updateDisplay() {
        const mins = Math.floor(remainingSeconds / 60);
        const secs = remainingSeconds % 60;
        timerEl.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');

        // Update progress bar
        const progress = (remainingSeconds / TOTAL_SECONDS) * 100;
        progressEl.style.width = progress + '%';

        // Color changes based on urgency
        if (remainingSeconds <= 60) {
            timerEl.classList.add('animate-pulse');
            countdownSection.querySelector('.bg-gradient-to-r').classList.add('ring-2', 'ring-red-400', 'ring-offset-2');
        } else if (remainingSeconds <= 180) {
            timerEl.className = timerEl.className.replace('text-red-600', 'text-orange-600');
        }
    }

    function onExpired() {
        clearInterval(timer);
        countdownSection.classList.add('hidden');
        expiredBanner.classList.remove('hidden');

        if (paymentForm) {
            paymentForm.querySelectorAll('input, button').forEach(el => {
                el.disabled = true;
                el.classList.add('opacity-50', 'cursor-not-allowed');
            });
        }

        setTimeout(() => { window.location.reload(); }, 3000);
    }

    if (remainingSeconds <= 0) {
        onExpired();
    } else {
        updateDisplay();
    }

    const timer = setInterval(() => {
        remainingSeconds--;
        if (remainingSeconds <= 0) {
            remainingSeconds = 0;
            updateDisplay();
            onExpired();
        } else {
            updateDisplay();
        }
    }, 1000);
})();
</script>
@endsection
