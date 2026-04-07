@extends('layouts.staff')

@section('title', 'Update Order')
@section('page-title', 'Update Order')

@section('content')

<!-- HEADER -->
<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500">Update status pesanan yang sedang diproses</p>
</div>

<!-- FILTER -->
<div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1 min-w-0 sm:min-w-[200px]">
            <label class="text-sm text-gray-600 font-medium block mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Order code / customer..."
                   class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
        </div>
        <div>
            <label class="text-sm text-gray-600 font-medium block mb-1">Status</label>
            <select name="status" class="border border-gray-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                <option value="">Semua</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="packed" {{ request('status') == 'packed' ? 'selected' : '' }}>Packed</option>
            </select>
        </div>
        <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium">
            Filter
        </button>
        <a href="{{ route('staff.update-order') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm">
            Reset
        </a>
    </form>
</div>

<!-- ORDERS LIST -->
<div class="space-y-4">
    @forelse($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <div class="flex items-start gap-4 flex-1">
                    @if($order->product && $order->product->image)
                        <img src="{{ asset('storage/' . $order->product->image) }}" 
                             class="w-14 h-14 rounded-xl object-cover flex-shrink-0"
                             alt="{{ $order->product_name }}">
                    @else
                        <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-mono text-sm font-bold text-gray-800">{{ $order->order_code }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold badge-{{ $order->status }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <h3 class="font-semibold text-gray-800">{{ $order->product_name }}</h3>
                        <p class="text-sm text-gray-500">{{ $order->customer_name }} • {{ $order->quantity }}x • {{ $order->formatted_total }}</p>
                    </div>
                </div>

                <!-- Quick Update -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                    <form method="POST" action="{{ route('staff.order.updateStatus', $order) }}" class="flex items-center gap-2"
                          id="updateForm{{ $order->id }}">
                        @csrf
                        @method('PATCH')
                        
                        @php
                            $nextStatuses = match($order->status) {
                                'confirmed'  => ['processing'],
                                'processing' => ['packed'],
                                'packed'     => ['shipped'],
                                default      => [],
                            };
                        @endphp

                        @if(!empty($nextStatuses))
                            <select name="status" class="border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                                    onchange="toggleShipFields({{ $order->id }}, this.value)">
                                @foreach($nextStatuses as $status)
                                    <option value="{{ $status }}">→ {{ ucfirst($status) }}</option>
                                @endforeach
                            </select>

                            <!-- Shipping fields (shown when ->shipped) -->
                            <div id="shipFields{{ $order->id }}" class="hidden flex items-center gap-2">
                                <select name="courier" class="border border-gray-200 rounded-xl px-3 py-2 text-sm">
                                    <option value="jne">JNE</option>
                                    <option value="jnt">J&T</option>
                                    <option value="sicepat">SiCepat</option>
                                    <option value="anteraja">AnterAja</option>
                                    <option value="pos">POS</option>
                                </select>
                                <input type="text" name="tracking_number" placeholder="No. Resi"
                                       class="border border-gray-200 rounded-xl px-3 py-2 text-sm w-40">
                            </div>

                            <button type="submit" 
                                    class="bg-blue-600 text-white px-5 py-2 rounded-xl hover:bg-blue-700 transition font-medium text-sm shadow-sm">
                                Update
                            </button>
                        @else
                            <span class="text-sm text-gray-400">No update available</span>
                        @endif
                    </form>

                    <a href="{{ route('staff.order.show', $order) }}"
                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl hover:bg-gray-200 transition text-sm font-medium">
                        Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-lg font-medium text-gray-600">Semua pesanan sudah diupdate</p>
            <p class="text-sm text-gray-400">Tidak ada pesanan yang perlu diupdate status</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>

@endsection

@section('scripts')
<script>
function toggleShipFields(orderId, status) {
    const el = document.getElementById('shipFields' + orderId);
    if (el) {
        el.classList.toggle('hidden', status !== 'shipped');
        el.classList.toggle('flex', status === 'shipped');
    }
}
</script>
@endsection
