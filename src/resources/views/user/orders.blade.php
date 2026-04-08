@extends('layouts.user')

@section('title', 'Pesanan Saya - Terra Trail')

@section('content')

<section class="max-w-5xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold mb-8">📋 Pesanan Saya</h1>

    @if($orders->count() > 0)

    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
            <div class="flex flex-wrap justify-between items-start gap-4">
                
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="font-mono text-sm text-gray-500">{{ $order->order_code }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                            {{ $order->status_label }}
                        </span>
                    </div>

                    {{-- ⏰ Countdown badge for pending orders without payment --}}
                    @if($order->status === 'pending' && !$order->payment_proof)
                    <div class="mb-3">
                        <div class="inline-flex items-center gap-2 bg-gradient-to-r from-red-50 to-orange-50 border border-red-200/60 rounded-xl px-3.5 py-2 shadow-sm">
                            <div class="w-6 h-6 bg-gradient-to-br from-red-500 to-orange-500 rounded-lg flex items-center justify-center animate-pulse">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-red-500 font-semibold uppercase tracking-wider leading-none">Batas Bayar</p>
                                <span class="order-countdown text-sm font-bold font-mono text-red-600" data-remaining="{{ $order->remaining_seconds }}">
                                    --:--
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif

                    <h3 class="text-lg font-semibold">
                        {{ $order->product_name }}
                        @if($order->product_size)
                            <span class="inline-block ml-1 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">{{ $order->product_size }}</span>
                        @endif
                    </h3>

                    <div class="text-sm text-gray-500 mt-1">
                        {{ $order->quantity }}x Rp {{ number_format($order->product_price, 0, ',', '.') }}
                        @if($order->shipping_cost > 0)
                            <span class="text-orange-500">+ Ongkir Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="text-xl font-bold text-blue-600 mt-2">
                        {{ $order->formatted_grand_total }}
                    </div>

                    <div class="text-xs text-gray-400 mt-2">
                        {{ $order->created_at->format('d M Y, H:i') }} • {{ strtoupper($order->payment_method) }}
                    </div>

                    @if($order->tracking_number)
                    <div class="mt-2 bg-cyan-50 border border-cyan-200 rounded-lg px-3 py-2 text-sm">
                        📦 Kurir: <strong>{{ strtoupper($order->courier) }}</strong> | 
                        No. Resi: <strong class="font-mono">{{ $order->tracking_number }}</strong>
                    </div>
                    @endif

                    @if($order->status === 'shipped' && $order->delivery_proof)
                    <div class="mt-2 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 text-sm text-amber-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Bukti penerimaan terkirim — Menunggu verifikasi staff
                    </div>
                    @endif
                </div>

                <div class="text-right">
                    <a href="{{ route('user.orders.show', $order) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                        Detail
                    </a>
                </div>

            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>

    @else
    <div class="bg-white rounded-2xl shadow-md p-16 text-center">
        <p class="text-5xl mb-4">📋</p>
        <p class="text-xl text-gray-500 mb-4">Belum ada pesanan</p>
        <a href="{{ route('shop') }}" class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition font-semibold">
            Mulai Belanja
        </a>
    </div>
    @endif

</section>

@endsection

@section('scripts')
<script>
// ⏰ Live countdown for order list
document.querySelectorAll('.order-countdown').forEach(el => {
    let remaining = parseInt(el.dataset.remaining, 10);
    
    function update() {
        if (remaining <= 0) {
            el.textContent = '00:00';
            el.classList.add('text-gray-400');
            // Reload page after 2s to reflect cancelled status
            setTimeout(() => window.location.reload(), 2000);
            return;
        }
        const m = Math.floor(remaining / 60);
        const s = remaining % 60;
        el.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        
        if (remaining <= 60) {
            el.classList.remove('text-red-600');
            el.classList.add('text-red-700', 'animate-pulse');
        }
        remaining--;
        setTimeout(update, 1000);
    }
    
    update();
});
</script>
@endsection
