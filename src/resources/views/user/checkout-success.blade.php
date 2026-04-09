@extends('layouts.user')

@section('title', 'Pesanan Berhasil - Terra Trail')

@section('content')

<section class="max-w-3xl mx-auto px-6 py-10">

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

    {{-- Order Summary Cards --}}
    <div class="space-y-4 mb-8">
        @foreach($orders as $order)
        <div class="bg-white rounded-2xl shadow-md p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg">{{ $order->order_code }}</span>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Menunggu Pembayaran</span>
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

</section>

@endsection

@section('scripts')
<script>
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

// Countdown timers for all orders
document.addEventListener('DOMContentLoaded', function() {
    const TOTAL_SECONDS = 7 * 60;
    
    document.querySelectorAll('.countdown-timer').forEach(function(timerEl) {
        let remaining = parseInt(timerEl.dataset.remaining);
        const progressEl = timerEl.closest('.bg-gradient-to-r').parentElement.querySelector('.countdown-progress');
        const form = timerEl.closest('.border-t, .pt-4')?.querySelector('.payment-form') 
                     || timerEl.closest('.mt-4')?.querySelector('.payment-form');
        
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
