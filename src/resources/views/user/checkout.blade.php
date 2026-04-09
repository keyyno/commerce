@extends('layouts.user')

@section('title', 'Checkout - Terra Trail')

@section('content')

<section class="max-w-5xl mx-auto px-6 py-10">

    {{-- ============================================================ --}}
    {{-- PAYMENT UPLOAD SECTION — shown after order creation          --}}
    {{-- ============================================================ --}}
    @if($checkoutOrders->isNotEmpty())

        {{-- Success Banner --}}
        <div class="bg-gradient-to-r from-green-50 via-emerald-50 to-teal-50 border border-green-200/60 rounded-2xl p-6 mb-8 text-center shadow-sm">
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-200/50">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-green-800 mb-1">Pesanan Berhasil Dibuat! 🎉</h1>
            <p class="text-sm text-green-600">Silakan upload bukti pembayaran di bawah ini agar pesanan segera diproses.</p>
        </div>

        {{-- Order Cards with Upload --}}
        <div class="space-y-4 mb-8">
            @foreach($checkoutOrders as $order)
            <div class="bg-white rounded-2xl shadow-md p-5 border border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg">{{ $order->order_code }}</span>
                    </div>
                    @if($order->payment_proof)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Bukti Terkirim ✓</span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Menunggu Pembayaran</span>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    @if($order->product && $order->product->image)
                        <img src="{{ asset('storage/' . $order->product->image) }}" class="w-16 h-16 rounded-xl object-cover shadow-sm">
                    @endif
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">
                            {{ $order->product_name }}
                            @if($order->product_size)
                                <span class="inline-block ml-1 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">{{ $order->product_size }}</span>
                            @endif
                        </h3>
                        <p class="text-sm text-gray-500">{{ $order->quantity }}x Rp {{ number_format($order->product_price, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">{{ $order->formatted_total }}</p>
                        @if($order->shipping_cost > 0)
                            <p class="text-xs text-orange-600">+ Ongkir {{ $order->formatted_shipping_cost }}</p>
                        @endif
                    </div>
                </div>

                {{-- Upload Payment Proof --}}
                <div class="mt-4 pt-4 border-t border-gray-100">
                    @if($order->payment_proof)
                        <div class="flex items-center gap-2 text-green-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Bukti pembayaran sudah diupload</span>
                        </div>
                    @else
                        {{-- Countdown Timer --}}
                        <div class="bg-gradient-to-r from-red-50 via-orange-50 to-amber-50 border border-red-200/60 rounded-xl p-4 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-orange-500 rounded-lg flex items-center justify-center shadow-md shadow-red-200/50 animate-pulse flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-red-800">Segera upload bukti pembayaran!</p>
                                    <p class="text-xs text-red-600">Pesanan otomatis dibatalkan jika tidak bayar dalam waktu:</p>
                                </div>
                                <div class="bg-white/80 backdrop-blur rounded-xl px-4 py-2 shadow-inner border border-red-100">
                                    <span class="countdown-timer text-2xl font-black text-red-600 font-mono tabular-nums" data-remaining="{{ $order->remaining_seconds ?? 0 }}">07:00</span>
                                </div>
                            </div>
                            <div class="mt-2 w-full bg-red-100 rounded-full h-1.5 overflow-hidden">
                                <div class="countdown-progress h-full bg-gradient-to-r from-green-500 via-yellow-500 to-red-500 rounded-full transition-all duration-1000 ease-linear" style="width: 100%"></div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('user.orders.payment', $order) }}" enctype="multipart/form-data" class="payment-form">
                            @csrf
                            <div class="flex items-end gap-3">
                                <div class="flex-1">
                                    <label class="text-sm text-gray-600 block mb-1.5 font-medium">📎 Pilih gambar bukti pembayaran</label>
                                    <div class="relative">
                                        <input type="file" name="payment_proof" accept="image/*" required
                                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition"
                                               onchange="previewPayment(this)">
                                    </div>
                                </div>
                                <button type="submit" class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-2.5 rounded-xl hover:from-green-700 hover:to-emerald-700 transition font-semibold text-sm shadow-md shadow-green-200/50 flex items-center gap-2 flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    Upload
                                </button>
                            </div>
                            <div class="preview-container mt-3 hidden">
                                <img class="preview-img max-h-40 rounded-xl shadow-sm border border-gray-200">
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Payment Info --}}
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-6">
            <h3 class="font-semibold text-blue-800 mb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Informasi Pembayaran
            </h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• Upload bukti pembayaran untuk setiap pesanan di atas.</li>
                <li>• Setelah diupload, staff akan memverifikasi pembayaran Anda.</li>
                <li>• Status akan berubah menjadi <strong>"Confirmed"</strong> setelah diverifikasi.</li>
            </ul>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('user.orders') }}" class="flex-1 text-center bg-white border border-gray-200 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-50 transition font-semibold shadow-sm">
                📋 Lihat Semua Pesanan
            </a>
            <a href="{{ route('user.dashboard') }}" class="flex-1 text-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition font-semibold shadow-md shadow-blue-200/50">
                🏠 Kembali ke Dashboard
            </a>
        </div>

    @else
    {{-- ============================================================ --}}
    {{-- NORMAL CHECKOUT FORM — shown when cart has items             --}}
    {{-- ============================================================ --}}

    <h1 class="text-3xl font-bold mb-8">📦 Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Form -->
        <div class="md:col-span-2">
            <form id="checkoutForm" method="POST" action="{{ route('user.checkout.store') }}" 
                  enctype="multipart/form-data"
                  class="bg-white rounded-2xl shadow-md p-6 space-y-5">
                @csrf

                <!-- Saved Address Selector -->
                @if($addresses->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📍 Pilih Alamat Tersimpan</label>
                    <select id="addressSelector" onchange="fillAddress(this.value)"
                            class="w-full border rounded-lg px-4 py-3 text-sm bg-white">
                        <option value="">-- Isi manual --</option>
                        @foreach($addresses as $addr)
                            <option value="{{ $addr->id }}"
                                    data-name="{{ $addr->recipient_name }}"
                                    data-phone="{{ $addr->phone }}"
                                    data-address="{{ $addr->full_address }}"
                                    {{ $addr->is_default ? 'selected' : '' }}>
                                {{ $addr->label }} — {{ $addr->recipient_name }}
                                @if($addr->is_default) ⭐ @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-400 mt-1">
                        Atau <a href="{{ route('user.profile') }}" class="text-blue-600 hover:underline">tambah alamat baru</a>
                    </p>
                </div>
                <hr class="border-gray-100">
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima</label>
                    <input type="text" name="customer_name" id="inputName" value="{{ $user->name }}" required
                           class="w-full border rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="customer_phone" id="inputPhone" value="{{ $user->phone ?? '' }}" required
                           placeholder="08xxxxxxxxxx"
                           class="w-full border rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman</label>
                    <textarea name="shipping_address" id="inputAddress" rows="3" required
                              placeholder="Jl. lengkap, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos"
                              class="w-full border rounded-lg px-4 py-3">{{ $user->address ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                    <div class="space-y-3">

                        <!-- E-Money / Transfer Bank -->
                        <div>
                            <label class="flex items-center gap-3 bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl cursor-pointer hover:border-blue-400 hover:bg-blue-50/50 transition payment-option" data-target="emoneyOptions">
                                <input type="radio" name="payment_method" value="transfer" checked class="w-4 h-4 text-blue-600">
                                <span class="font-semibold text-sm">💳 E-Money / Transfer Bank</span>
                            </label>

                            <!-- Sub-options -->
                            <div id="emoneyOptions" class="mt-2 ml-7 space-y-2">
                                <label class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-2.5 rounded-lg cursor-pointer hover:border-blue-300 hover:bg-blue-50/30 transition">
                                    <input type="radio" name="payment_channel" value="gopay" checked class="w-3.5 h-3.5 text-blue-600">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="bg-green-500 text-white text-xs font-bold px-2 py-0.5 rounded">GoPay</span>
                                            <span class="text-sm text-gray-600">GoPay / GoPayLater</span>
                                        </div>
                                        <p class="text-xs text-gray-400 mt-1 font-mono">No. 0813-2486-8389</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-2.5 rounded-lg cursor-pointer hover:border-blue-300 hover:bg-blue-50/30 transition">
                                    <input type="radio" name="payment_channel" value="dana" class="w-3.5 h-3.5 text-blue-600">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="bg-blue-500 text-white text-xs font-bold px-2 py-0.5 rounded">DANA</span>
                                            <span class="text-sm text-gray-600">DANA Wallet</span>
                                        </div>
                                        <p class="text-xs text-gray-400 mt-1 font-mono">No. 0813-2486-8389</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-2.5 rounded-lg cursor-pointer hover:border-blue-300 hover:bg-blue-50/30 transition">
                                    <input type="radio" name="payment_channel" value="seabank" class="w-3.5 h-3.5 text-blue-600">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="bg-teal-500 text-white text-xs font-bold px-2 py-0.5 rounded">SeaBank</span>
                                            <span class="text-sm text-gray-600">SeaBank Transfer</span>
                                        </div>
                                        <p class="text-xs text-gray-400 mt-1 font-mono">Rek. 901035234172</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-2.5 rounded-lg cursor-pointer hover:border-blue-300 hover:bg-blue-50/30 transition">
                                    <input type="radio" name="payment_channel" value="bankjago" class="w-3.5 h-3.5 text-blue-600">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="bg-yellow-500 text-white text-xs font-bold px-2 py-0.5 rounded">Bank Jago</span>
                                            <span class="text-sm text-gray-600">Bank Jago Transfer</span>
                                        </div>
                                        <p class="text-xs text-gray-400 mt-1 font-mono">Rek. 100392410115</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- QRIS -->
                        <div>
                            <label class="flex items-center gap-3 bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl cursor-pointer hover:border-blue-400 hover:bg-blue-50/50 transition payment-option" data-target="qrisPanel">
                                <input type="radio" name="payment_method" value="qris" class="w-4 h-4 text-blue-600">
                                <span class="font-semibold text-sm">📱 QRIS</span>
                                <span class="text-xs text-gray-400 ml-auto">Scan QR untuk bayar</span>
                            </label>

                            <!-- QR Code Panel -->
                            <div id="qrisPanel" class="hidden mt-3 ml-7">
                                <div class="bg-white border border-gray-200 rounded-xl p-5 text-center">
                                    <p class="text-sm font-semibold text-gray-700 mb-3">Scan QR Code berikut untuk pembayaran</p>
                                    <div class="inline-block p-3 bg-white border-2 border-gray-100 rounded-xl shadow-sm">
                                        <img src="{{ asset('img/kyuar.png') }}" class="w-62 h-62 object-contain mx-auto" alt="QRIS QR Code">
                                    </div>
                                    <p class="text-xs text-gray-400 mt-3">Gunakan aplikasi e-wallet atau mobile banking untuk scan</p>
                                    <div class="flex justify-center gap-3 mt-3">
                                        <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500">GoPay</span>
                                        <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500">OVO</span>
                                        <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500">DANA</span>
                                        <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500">ShopeePay</span>
                                        <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500">LinkAja</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Upload Bukti Pembayaran --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📎 Upload Bukti Pembayaran</label>
                    <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl p-5 text-center hover:border-blue-400 hover:bg-blue-50/30 transition cursor-pointer" onclick="document.getElementById('paymentProofInput').click()">
                        <div id="uploadPlaceholder">
                            <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <p class="text-sm text-gray-500 font-medium">Klik untuk pilih gambar bukti pembayaran</p>
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                        </div>
                        <div id="uploadPreview" class="hidden">
                            <img id="previewImg" class="max-h-48 rounded-xl shadow-sm border border-gray-200 mx-auto">
                            <p id="fileName" class="text-sm text-green-600 font-medium mt-2"></p>
                            <p class="text-xs text-gray-400 mt-1">Klik untuk ganti gambar</p>
                        </div>
                    </div>
                    <input type="file" name="payment_proof" id="paymentProofInput" accept="image/*"
                           class="hidden" onchange="previewCheckoutPayment(this)">
                    <p class="text-xs text-gray-400 mt-1.5">Opsional — bisa diupload nanti di halaman Pesanan Saya</p>
                </div>

                <button type="submit" onclick="return confirm('Yakin ingin membuat pesanan?')"
                        class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition font-semibold text-lg">
                    Buat Pesanan
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div>
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>

                <div class="space-y-4">
                    @foreach($carts as $cart)
                    <div class="flex items-center gap-3">
                        @if($cart->product->image)
                            <img src="{{ asset('storage/' . $cart->product->image) }}" 
                                 class="w-12 h-12 rounded object-cover">
                        @endif
                        <div class="flex-1">
                            <p class="font-medium text-sm">{{ $cart->product->name }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $cart->quantity }}x {{ $cart->product->formatted_price }}
                                @if($cart->size)
                                    <span class="inline-block ml-1 px-1.5 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">{{ $cart->size }}</span>
                                @endif
                            </p>
                        </div>
                        <span class="font-semibold text-sm">
                            Rp {{ number_format($cart->quantity * $cart->product->price, 0, ',', '.') }}
                        </span>
                    </div>
                    @endforeach
                </div>

                <hr class="my-4">

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-semibold">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">🚚 Ongkos Kirim</span>
                        <span class="font-semibold text-orange-600">
                            Rp {{ number_format($shippingCost, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <hr class="my-3">

                <div class="flex justify-between items-center">
                    <span class="font-semibold text-lg">Total Bayar:</span>
                    <span class="font-bold text-xl text-blue-600">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 mt-4 text-sm text-yellow-800">
                <p class="font-semibold mb-1">ℹ️ Informasi</p>
                <p>Setelah pesanan dibuat, Anda bisa langsung upload bukti pembayaran di halaman ini.</p>
            </div>
        </div>

    </div>

    @endif

</section>

@endsection

@section('scripts')
<script>
function fillAddress(id) {
    if (!id) {
        document.getElementById('inputName').value = '{{ $user->name }}';
        document.getElementById('inputPhone').value = '{{ $user->phone ?? '' }}';
        document.getElementById('inputAddress').value = '{{ $user->address ?? '' }}';
        return;
    }

    const select = document.getElementById('addressSelector');
    const option = select.querySelector('option[value="' + id + '"]');

    if (option) {
        document.getElementById('inputName').value = option.dataset.name;
        document.getElementById('inputPhone').value = option.dataset.phone;
        document.getElementById('inputAddress').value = option.dataset.address;
    }
}

function previewPayment(input) {
    const form = input.closest('form');
    const container = form.querySelector('.preview-container');
    const img = form.querySelector('.preview-img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            container.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewCheckoutPayment(input) {
    const placeholder = document.getElementById('uploadPlaceholder');
    const preview = document.getElementById('uploadPreview');
    const img = document.getElementById('previewImg');
    const nameEl = document.getElementById('fileName');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            nameEl.textContent = '✅ ' + input.files[0].name;
            placeholder.classList.add('hidden');
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Auto-fill default address on page load
document.addEventListener('DOMContentLoaded', function() {
    const selector = document.getElementById('addressSelector');
    if (selector && selector.value) {
        fillAddress(selector.value);
    }

    // Payment method toggle
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const emoneyOptions = document.getElementById('emoneyOptions');
    const qrisPanel = document.getElementById('qrisPanel');

    if (paymentRadios.length && emoneyOptions && qrisPanel) {
        function togglePayment() {
            const selected = document.querySelector('input[name="payment_method"]:checked').value;

            if (selected === 'transfer') {
                emoneyOptions.classList.remove('hidden');
                emoneyOptions.style.maxHeight = emoneyOptions.scrollHeight + 'px';
                emoneyOptions.style.opacity = '1';
                qrisPanel.classList.add('hidden');
                qrisPanel.style.maxHeight = '0';
                qrisPanel.style.opacity = '0';
            } else {
                emoneyOptions.classList.add('hidden');
                emoneyOptions.style.maxHeight = '0';
                emoneyOptions.style.opacity = '0';
                qrisPanel.classList.remove('hidden');
                qrisPanel.style.maxHeight = qrisPanel.scrollHeight + 'px';
                qrisPanel.style.opacity = '1';
            }
        }

        paymentRadios.forEach(function(radio) {
            radio.addEventListener('change', togglePayment);
        });

        // Set initial state
        togglePayment();

        // Highlight selected payment option border
        paymentRadios.forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment-option').forEach(function(el) {
                    el.classList.remove('border-blue-500', 'bg-blue-50/50');
                    el.classList.add('border-gray-200');
                });
                const parent = this.closest('.payment-option');
                if (parent) {
                    parent.classList.remove('border-gray-200');
                    parent.classList.add('border-blue-500', 'bg-blue-50/50');
                }
            });
        });

        // Trigger initial highlight
        const checkedPayment = document.querySelector('input[name="payment_method"]:checked');
        if (checkedPayment) {
            const parent = checkedPayment.closest('.payment-option');
            if (parent) {
                parent.classList.remove('border-gray-200');
                parent.classList.add('border-blue-500', 'bg-blue-50/50');
            }
        }
    }

    // Countdown timers for payment upload section
    const TOTAL_SECONDS = 7 * 60;
    
    document.querySelectorAll('.countdown-timer').forEach(function(timerEl) {
        let remaining = parseInt(timerEl.dataset.remaining);
        const progressEl = timerEl.closest('.bg-gradient-to-r').parentElement.querySelector('.countdown-progress');
        
        function update() {
            const mins = Math.floor(remaining / 60);
            const secs = remaining % 60;
            timerEl.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            
            if (progressEl) {
                const pct = (remaining / TOTAL_SECONDS) * 100;
                progressEl.style.width = pct + '%';
            }
            
            if (remaining <= 60) {
                timerEl.classList.add('animate-pulse');
            }
        }
        
        if (remaining <= 0) {
            timerEl.textContent = '00:00';
            if (progressEl) progressEl.style.width = '0%';
            return;
        }
        
        update();
        
        const interval = setInterval(function() {
            remaining--;
            if (remaining <= 0) {
                remaining = 0;
                update();
                clearInterval(interval);
                setTimeout(function() { window.location.reload(); }, 2000);
            } else {
                update();
            }
        }, 1000);
    });
});
</script>
@endsection
