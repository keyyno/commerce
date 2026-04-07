@extends('layouts.user')

@section('title', 'Checkout - Terra Trail')

@section('content')

<section class="max-w-5xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold mb-8">📦 Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Form -->
        <div class="md:col-span-2">
            <form id="checkoutForm" method="POST" action="{{ route('user.checkout.store') }}" 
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
                <p>Setelah pesanan dibuat, silakan upload bukti pembayaran di halaman Pesanan Saya.</p>
            </div>
        </div>

    </div>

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
});
</script>
@endsection
