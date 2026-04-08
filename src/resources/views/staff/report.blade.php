@extends('layouts.staff')

@section('title', 'Report')
@section('page-title', 'Report')

@section('content')

<!-- PERIOD FILTER -->
<div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="text-sm text-gray-600 font-medium block mb-1">Periode</label>
            <select name="period" class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition font-semibold text-gray-700">
                <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Hari Ini</option>
                <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Bulan Ini</option>
            </select>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-3 sm:gap-4 flex-1">
            <div class="flex-1">
                <label class="text-sm text-gray-600 font-medium block mb-1 uppercase tracking-widest text-[10px]">Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="border border-gray-200 rounded-xl px-3 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition text-sm">
            </div>
            <div class="flex-1">
                <label class="text-sm text-gray-600 font-medium block mb-1 uppercase tracking-widest text-[10px]">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="border border-gray-200 rounded-xl px-3 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition text-sm">
            </div>
        </div>
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-bold shadow-sm flex-1 sm:flex-none uppercase tracking-wider text-xs">
                Terapkan
            </button>
            <a href="{{ route('staff.report') }}" class="text-gray-400 hover:text-gray-600 py-2.5 text-xs font-bold uppercase tracking-wider flex items-center justify-center">
                Reset
            </a>
        </div>
        <a href="{{ route('staff.report.pdf', request()->query()) }}" 
           class="bg-red-500 text-white px-5 py-3 rounded-xl hover:bg-red-600 transition font-bold shadow-lg shadow-red-100 flex items-center justify-center gap-2 w-full sm:w-auto sm:ml-auto uppercase tracking-wider text-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Download Report (PDF)
        </a>
    </form>
    <p class="text-[10px] text-gray-400 mt-4 font-bold uppercase tracking-widest bg-gray-50 inline-block px-3 py-1 rounded-full border border-gray-100">
        Data Period: <span class="text-gray-600">{{ $startDate->format('d M Y') }}</span> — <span class="text-gray-600">{{ $endDate->format('d M Y') }}</span>
    </p>
</div>

<!-- STAT CARDS -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 mb-6">
    <div class="stat-card border-l-4 border-green-500">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-sm sm:text-xl font-black text-gray-800 leading-tight">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="text-[9px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Total Revenue</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-blue-500">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            </div>
            <div>
                <div class="text-sm sm:text-xl font-black text-gray-800 leading-tight">{{ $totalOrders }}</div>
                <div class="text-[9px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Total Orders</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-emerald-500">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-sm sm:text-xl font-black text-gray-800 leading-tight">{{ $completedOrders }}</div>
                <div class="text-[9px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Completed</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-amber-500">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-sm sm:text-xl font-black text-gray-800 leading-tight">{{ $pendingOrders }}</div>
                <div class="text-[9px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Pending</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-red-500">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 text-center sm:text-left">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div>
                <div class="text-sm sm:text-xl font-black text-gray-800 leading-tight">{{ $cancelledOrders }}</div>
                <div class="text-[9px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Cancelled</div>
            </div>
        </div>
    </div>
</div>

<!-- CHARTS ROW -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-white p-5 sm:p-6 rounded-3xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-black text-gray-800 mb-6 uppercase tracking-widest flex items-center gap-2 text-xs sm:text-base">
            <span class="w-1.5 h-6 bg-blue-600 rounded-full"></span> Trend Pendapatan & Pesanan
        </h2>
        <div class="relative h-[250px] sm:h-[300px] lg:h-[350px]">
             <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Status Distribution -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-black text-gray-800 mb-6 uppercase tracking-widest flex items-center gap-2 text-xs sm:text-base">
            <span class="w-1.5 h-6 bg-purple-600 rounded-full"></span> Status Distribution
        </h2>
        <div class="aspect-square max-w-[220px] mx-auto mb-6">
            <canvas id="statusChart"></canvas>
        </div>
        <div class="space-y-2 mt-4 max-h-[150px] overflow-y-auto px-1">
            @foreach($statusDistribution as $status => $count)
                @if($count > 0)
                <div class="flex items-center justify-between text-xs sm:text-sm bg-gray-50/50 p-2 rounded-xl border border-gray-50">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ 
                            match($status) {
                                'pending'    => '#fbbf24',
                                'confirmed'  => '#3b82f6',
                                'processing' => '#6366f1',
                                'packed'     => '#8b5cf6',
                                'shipped'    => '#06b6d4',
                                'delivered'  => '#10b981',
                                'cancelled'  => '#ef4444',
                                default      => '#9ca3af'
                            }
                        }}"></span>
                        <span class="font-bold text-gray-700 tracking-tight">{{ ucfirst($status) }}</span>
                    </div>
                    <span class="font-black text-gray-800 bg-white px-2 py-0.5 rounded-lg border border-gray-100 shadow-sm">{{ $count }}</span>
                </div>
                @endif
            @endforeach
        </div>
    </div>

</div>

<!-- PAYMENT & TOP PRODUCTS -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <!-- Payment Method Breakdown -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-black text-gray-800 mb-6 uppercase tracking-widest flex items-center gap-2 text-xs sm:text-base">
            <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span> Payment Methods
        </h2>
        @if($paymentBreakdown->count() > 0)
        <div class="space-y-5">
            @foreach($paymentBreakdown as $pm)
                @php
                    $percentage = $totalOrders > 0 ? round(($pm->count / $totalOrders) * 100) : 0;
                @endphp
                <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-50">
                    <div class="flex justify-between items-center mb-2.5">
                        <span class="text-xs font-black text-gray-800 uppercase tracking-widest">{{ strtoupper($pm->payment_method) }}</span>
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">{{ $pm->count }} orders <span class="mx-1.5 opacity-30">|</span> <span class="text-blue-600">Rp {{ number_format($pm->total, 0, ',', '.') }}</span></span>
                    </div>
                    <div class="w-full bg-gray-200/50 rounded-full h-1.5">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-1.5 rounded-full transition-all duration-1000 shadow-sm" style="width: {{ $percentage }}%"></div>
                    </div>
                    <div class="mt-1.5 text-right text-[10px] font-black text-blue-600">{{ $percentage }}%</div>
                </div>
            @endforeach
        </div>
        @else
            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest text-center py-12">Belum ada data pembayaran</p>
        @endif
    </div>

    <!-- Top Products -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <h2 class="text-lg font-black text-gray-800 mb-6 uppercase tracking-widest flex items-center gap-2 text-xs sm:text-base">
            <span class="w-1.5 h-6 bg-yellow-500 rounded-full"></span> Top Products
        </h2>
        
        <!-- Desktop Table -->
        <div class="hidden sm:block overflow-x-auto overflow-y-auto max-h-[400px]">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 text-[10px] font-black uppercase tracking-widest border-b border-gray-100">
                        <th class="p-3">#</th>
                        <th class="p-3">Produk</th>
                        <th class="p-3 text-center">Terjual</th>
                        <th class="p-3 text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topProducts as $i => $prod)
                    <tr class="hover:bg-gray-50 transition border-b border-white">
                        <td class="p-3 font-black text-gray-300">#{{ $i + 1 }}</td>
                        <td class="p-3 font-bold text-gray-700 tracking-tight">{{ Str::limit($prod->name, 35) }}</td>
                        <td class="p-3 text-center">
                            <span class="bg-white text-gray-800 px-2 py-0.5 rounded-lg border border-gray-100 shadow-sm font-black">{{ $prod->total_sold ?? 0 }}</span>
                        </td>
                        <td class="p-3 text-right font-black text-gray-800 text-xs">Rp {{ number_format($prod->total_revenue ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-8 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Layout -->
        <div class="sm:hidden space-y-3 max-h-[400px] overflow-y-auto px-1">
            @forelse($topProducts as $i => $prod)
            <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <span class="font-black text-gray-300 text-xs mt-1">#{{ $i + 1 }}</span>
                    <div class="flex-1 font-bold text-gray-800 tracking-tight text-sm leading-snug">{{ $prod->name }}</div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-gray-100/50">
                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Terjual: <span class="text-gray-800">{{ $prod->total_sold ?? 0 }}</span></div>
                    <div class="text-xs font-black text-blue-600">Rp {{ number_format($prod->total_revenue ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            @empty
            <div class="text-center py-12 text-xs font-bold text-gray-400 uppercase tracking-widest leading-none">Belum ada data</div>
            @endforelse
        </div>
    </div>

</div>

<!-- RECENT TRANSACTIONS -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg font-black text-gray-800 uppercase tracking-widest flex items-center gap-2 text-xs sm:text-base">
            <span class="w-1.5 h-6 bg-slate-800 rounded-full"></span> Recent Transactions
        </h2>
    </div>

    <!-- Desktop View Table -->
    <div class="hidden lg:block overflow-x-auto min-h-[300px]">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-gray-900 text-white text-[10px] font-black uppercase tracking-widest">
                    <th class="p-4 rounded-tl-xl">Order Code</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Produk</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Payment</th>
                    <th class="p-4 rounded-tr-xl">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recentTransactions as $order)
                <tr class="hover:bg-gray-50/80 transition-colors group">
                    <td class="p-4 font-mono text-sm font-black text-gray-800 transition group-hover:text-blue-600">{{ $order->order_code }}</td>
                    <td class="p-4 text-gray-500 font-bold tabular-nums text-xs">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-4">
                        <div class="font-black text-gray-800 tracking-tight">{{ $order->customer_name }}</div>
                    </td>
                    <td class="p-4 text-gray-600 font-semibold">{{ Str::limit($order->product_name, 25) }}</td>
                    <td class="p-4 font-black text-gray-900 tabular-nums">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest {{ $order->payment_method == 'qris' ? 'bg-purple-50 text-purple-600 border border-purple-100' : 'bg-blue-50 text-blue-600 border border-blue-100' }}">
                            {{ $order->payment_method }}
                        </span>
                    </td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest badge-{{ $order->status }} shadow-sm">
                            {{ $order->status_label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="p-16 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">No transaction detected in this period</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="lg:hidden p-4 space-y-4">
        @forelse($recentTransactions as $order)
        <div class="bg-gray-50/50 p-5 rounded-3xl border border-gray-100 relative group active:scale-[0.98] transition hover:bg-white hover:shadow-xl hover:shadow-gray-200/50">
            <div class="flex items-center justify-between mb-4">
                <span class="font-mono text-sm font-black text-gray-800 bg-white px-3 py-1.5 rounded-xl border border-gray-100 shadow-sm">{{ $order->order_code }}</span>
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest badge-{{ $order->status }} shadow-sm">
                    {{ $order->status_label }}
                </span>
            </div>
            <div class="space-y-1 mb-4">
                <div class="font-black text-gray-900 text-lg tracking-tight">{{ $order->customer_name }}</div>
                <div class="text-xs text-gray-500 font-bold uppercase tracking-widest opacity-60">{{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div class="bg-white/80 backdrop-blur-sm p-4 rounded-2xl border border-gray-100/50 mb-1">
                <div class="text-sm font-bold text-gray-700 mb-1.5 leading-snug">{{ $order->product_name }}</div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $order->payment_method }}</span>
                    <span class="text-lg font-black text-gray-900 tabular-nums">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-16 text-xs font-bold text-gray-400 uppercase tracking-widest leading-none">No transaction detected</div>
        @endforelse
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const statusData = @json($statusDistribution);
const statusColors = {
    'pending': '#fbbf24',
    'confirmed': '#3b82f6',
    'processing': '#6366f1',
    'packed': '#8b5cf6',
    'shipped': '#06b6d4',
    'delivered': '#10b981',
    'cancelled': '#ef4444'
};

const chartData = @json($chartData);

// Revenue & Orders Trend Chart
let ctxTrend = document.getElementById('revenueChart').getContext('2d');
let gradientRev = ctxTrend.createLinearGradient(0, 0, 0, 400);
gradientRev.addColorStop(0, 'rgba(37, 99, 235, 0.2)');
gradientRev.addColorStop(1, 'rgba(37, 99, 235, 0)');

new Chart(ctxTrend, {
    type: 'line',
    data: {
        labels: chartData.map(d => d.date),
        datasets: [
            {
                label: 'Revenue (Rp)',
                data: chartData.map(d => d.revenue),
                borderColor: '#2563eb',
                backgroundColor: gradientRev,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#2563eb',
                pointHoverBorderWidth: 4,
                yAxisID: 'y'
            },
            {
                label: 'Orders',
                data: chartData.map(d => d.orders),
                borderColor: '#ef4444',
                borderDash: [5, 5],
                fill: false,
                tension: 0,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#ef4444',
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                titleColor: '#1f2937',
                bodyColor: '#1f2937',
                borderColor: '#e5e7eb',
                borderWidth: 1,
                padding: 12,
                titleFont: { size: 13, weight: 'bold' },
                bodyFont: { size: 12 },
                cornerRadius: 12,
                displayColors: true,
                callbacks: {
                    label: function(ctx) {
                        if (ctx.datasetIndex === 0) return 'Revenue: Rp ' + ctx.raw.toLocaleString('id-ID');
                        return 'Orders: ' + ctx.raw;
                    }
                }
            }
        },
        scales: {
            y: {
                type: 'linear', display: true, position: 'left',
                grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
                ticks: {
                    font: { size: 10, weight: 'bold' },
                    callback: function(value) {
                        if (value >= 1000000) return (value / 1000000).toFixed(1) + 'jt';
                        if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                        return value;
                    }
                }
            },
            y1: {
                type: 'linear', display: true, position: 'right',
                grid: { display: false },
                ticks: { font: { size: 10, weight: 'bold' } }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 9, weight: 'bold' }, maxRotation: 45, minRotation: 45 }
            }
        }
    }
});

// Status Distribution Doughnut
const filteredLabels = Object.keys(statusData).filter(k => statusData[k] > 0);
const filteredValues = filteredLabels.map(k => statusData[k]);
const filteredColors = filteredLabels.map(k => statusColors[k] || '#9ca3af');

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: filteredLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
        datasets: [{
            data: filteredValues,
            backgroundColor: filteredColors,
            borderWidth: 8,
            borderColor: '#fff',
            hoverOffset: 15,
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '80%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                titleColor: '#1f2937',
                bodyColor: '#1f2937',
                borderColor: '#e5e7eb',
                borderWidth: 1,
                padding: 10,
                cornerRadius: 12
            }
        }
    }
});
</script>
@endsection
