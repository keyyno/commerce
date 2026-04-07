@extends('layouts.staff')

@section('title', 'Report')
@section('page-title', 'Report')

@section('content')

<!-- PERIOD FILTER -->
<div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-end gap-3 sm:gap-4">
        <div>
            <label class="text-sm text-gray-600 font-medium block mb-1">Periode</label>
            <select name="period" class="border border-gray-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Hari Ini</option>
                <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Bulan Ini</option>
            </select>
        </div>
        <div>
            <label class="text-sm text-gray-600 font-medium block mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="border border-gray-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
        </div>
        <div>
            <label class="text-sm text-gray-600 font-medium block mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="border border-gray-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
        </div>
        <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium shadow-sm">
            Terapkan
        </button>
        <a href="{{ route('staff.report') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm">
            Reset
        </a>
        <a href="{{ route('staff.report.pdf', request()->query()) }}" 
           class="bg-red-600 text-white px-5 py-2.5 rounded-xl hover:bg-red-700 transition font-medium shadow-sm flex items-center gap-2 ml-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Download PDF
        </a>
    </form>
    <p class="text-xs text-gray-400 mt-3">
        Menampilkan data: <strong>{{ $startDate->format('d M Y') }}</strong> — <strong>{{ $endDate->format('d M Y') }}</strong>
    </p>
</div>

<!-- STAT CARDS -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 mb-6">
    <div class="stat-card border-l-4 border-green-500">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-lg font-bold text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-500">Total Revenue</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-blue-500">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            </div>
            <div>
                <div class="text-lg font-bold text-gray-800">{{ $totalOrders }}</div>
                <div class="text-xs text-gray-500">Total Orders</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-emerald-500">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-lg font-bold text-gray-800">{{ $completedOrders }}</div>
                <div class="text-xs text-gray-500">Completed</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-amber-500">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-lg font-bold text-gray-800">{{ $pendingOrders }}</div>
                <div class="text-xs text-gray-500">Pending</div>
            </div>
        </div>
    </div>
    <div class="stat-card border-l-4 border-red-500">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div>
                <div class="text-lg font-bold text-gray-800">{{ $cancelledOrders }}</div>
                <div class="text-xs text-gray-500">Cancelled</div>
            </div>
        </div>
    </div>
</div>

<!-- CHARTS ROW -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4">📈 Revenue & Orders Trend</h2>
        <canvas id="revenueChart" height="120"></canvas>
    </div>

    <!-- Status Distribution -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4">📊 Status Distribution</h2>
        <canvas id="statusChart"></canvas>
        <div class="mt-4 space-y-2">
            @foreach($statusDistribution as $status => $count)
                @if($count > 0)
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold badge-{{ $status }}">{{ ucfirst($status) }}</span>
                    </div>
                    <span class="font-bold text-gray-700">{{ $count }}</span>
                </div>
                @endif
            @endforeach
        </div>
    </div>

</div>

<!-- PAYMENT & TOP PRODUCTS -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <!-- Payment Method Breakdown -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4">💳 Payment Method Breakdown</h2>
        @if($paymentBreakdown->count() > 0)
        <div class="space-y-3">
            @foreach($paymentBreakdown as $pm)
                @php
                    $percentage = $totalOrders > 0 ? round(($pm->count / $totalOrders) * 100) : 0;
                @endphp
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-700">{{ strtoupper($pm->payment_method) }}</span>
                        <span class="text-sm text-gray-500">{{ $pm->count }} orders • Rp {{ number_format($pm->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
        @else
            <p class="text-gray-400 text-sm text-center py-6">Belum ada data pembayaran</p>
        @endif
    </div>

    <!-- Top Products -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold text-gray-800 mb-4">🏆 Top Products</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600">
                        <th class="p-3 rounded-l-lg font-semibold">#</th>
                        <th class="p-3 font-semibold">Produk</th>
                        <th class="p-3 font-semibold">Terjual</th>
                        <th class="p-3 rounded-r-lg font-semibold">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topProducts as $i => $prod)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-3">
                            @if($i < 3)
                                <span class="w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold text-white
                                    {{ $i === 0 ? 'bg-yellow-500' : ($i === 1 ? 'bg-gray-400' : 'bg-amber-700') }}">
                                    {{ $i + 1 }}
                                </span>
                            @else
                                <span class="text-gray-500 font-medium">{{ $i + 1 }}</span>
                            @endif
                        </td>
                        <td class="p-3 font-medium text-gray-800">{{ Str::limit($prod->name, 30) }}</td>
                        <td class="p-3 text-gray-700">{{ $prod->total_sold ?? 0 }}</td>
                        <td class="p-3 font-semibold text-gray-800">Rp {{ number_format($prod->total_revenue ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-400">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- RECENT TRANSACTIONS -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-800">📋 Recent Transactions</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-gray-800 text-white">
                    <th class="p-4 font-semibold">Order Code</th>
                    <th class="p-4 font-semibold">Tanggal</th>
                    <th class="p-4 font-semibold">Customer</th>
                    <th class="p-4 font-semibold">Produk</th>
                    <th class="p-4 font-semibold">Total</th>
                    <th class="p-4 font-semibold">Payment</th>
                    <th class="p-4 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($recentTransactions as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-mono text-sm font-medium">{{ $order->order_code }}</td>
                    <td class="p-4 text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-4">
                        <div class="font-medium text-gray-800">{{ $order->customer_name }}</div>
                    </td>
                    <td class="p-4 text-gray-700">{{ Str::limit($order->product_name, 25) }}</td>
                    <td class="p-4 font-semibold text-gray-800">{{ $order->formatted_total }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded-lg text-xs font-medium {{ $order->payment_method == 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ strtoupper($order->payment_method) }}
                        </span>
                    </td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold badge-{{ $order->status }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-400">Tidak ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue & Orders Trend Chart
const chartData = @json($chartData);

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: chartData.map(d => d.date),
        datasets: [
            {
                label: 'Revenue (Rp)',
                data: chartData.map(d => d.revenue),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 6,
                yAxisID: 'y'
            },
            {
                label: 'Orders',
                data: chartData.map(d => d.orders),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.08)',
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 6,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: { position: 'top' },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        if (ctx.datasetIndex === 0) {
                            return 'Revenue: Rp ' + ctx.raw.toLocaleString('id-ID');
                        }
                        return 'Orders: ' + ctx.raw;
                    }
                }
            }
        },
        scales: {
            y: {
                type: 'linear', display: true, position: 'left',
                ticks: {
                    callback: function(value) {
                        if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                        if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'k';
                        return 'Rp ' + value;
                    }
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            y1: {
                type: 'linear', display: true, position: 'right',
                grid: { drawOnChartArea: false },
            },
            x: {
                grid: { display: false }
            }
        }
    }
});

// Status Distribution Doughnut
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
            borderWidth: 0,
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: { display: false }
        }
    }
});
</script>
@endsection
