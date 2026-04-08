@extends('layouts.staff')

@section('title', 'Refund Requests')
@section('page-title', 'Refund Requests')

@section('content')

<!-- HEADER -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <p class="text-gray-500">Kelola permintaan pengembalian dana dari pelanggan</p>
    <div class="flex gap-3">
        <div class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-xl font-semibold text-sm">
            {{ $orders->where('refund_status', 'pending')->count() }} Menunggu
        </div>
    </div>
</div>

<!-- REFUND LIST -->
<div class="space-y-4">
    @forelse($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row gap-6">
                    
                    <!-- Order Info -->
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg">{{ $order->order_code }}</span>
                            @if($order->refund_status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full text-xs font-semibold">Menunggu</span>
                            @elseif($order->refund_status === 'approved')
                                <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-full text-xs font-semibold">Disetujui</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-0.5 rounded-full text-xs font-semibold">Ditolak</span>
                            @endif
                        </div>
                        
                        <h3 class="font-bold text-gray-800 text-lg mb-1">{{ $order->product_name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $order->customer_name }} • {{ $order->formatted_grand_total }}</p>
                        
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Alasan Refund:</h4>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $order->refund_reason }}</p>
                            @if($order->refund_requested_at)
                                <p class="text-[10px] text-gray-400 mt-2 italic">Diajukan pada: {{ $order->refund_requested_at->format('d M Y, H:i') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Proof and Actions -->
                    <div class="lg:w-80 flex flex-col gap-4">
                        @if($order->refund_proof)
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Bukti Pendukung:</h4>
                                <a href="{{ asset('storage/' . $order->refund_proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $order->refund_proof) }}" 
                                         class="w-full h-40 object-cover rounded-xl border border-gray-200 hover:opacity-90 transition">
                                </a>
                            </div>
                        @endif

                        @if($order->refund_status === 'pending')
                            <div class="flex flex-col gap-2 mt-auto">
                                <form method="POST" action="{{ route('staff.refunds.approve', $order) }}"
                                      onsubmit="return confirm('Setujui refund untuk order {{ $order->order_code }}?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white py-2.5 rounded-xl hover:bg-green-700 transition font-semibold text-sm shadow-sm flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Setujui Refund
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('staff.refunds.reject', $order) }}"
                                      onsubmit="return confirm('Tolak refund untuk order {{ $order->order_code }}?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="w-full bg-red-50 text-red-600 py-2.5 rounded-xl hover:bg-red-100 transition font-semibold text-sm flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Tolak Refund
                                    </button>
                                </form>
                                <a href="{{ route('staff.order.show', $order) }}"
                                   class="text-center text-sm text-gray-500 hover:text-gray-700 py-1">
                                    Lihat Detail Order
                                </a>
                            </div>
                        @else
                             <div class="bg-gray-50 rounded-xl p-4 text-center">
                                <p class="text-sm font-medium text-gray-500">Refund ini telah selesai diproses.</p>
                                <a href="{{ route('staff.order.show', $order) }}"
                                   class="inline-block mt-2 text-sm text-blue-600 hover:underline">
                                    Lihat Detail Order
                                </a>
                             </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-lg font-medium text-gray-600">Tidak ada permintaan refund</p>
            <p class="text-sm text-gray-400">Semua aman terkendali 👍</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection
