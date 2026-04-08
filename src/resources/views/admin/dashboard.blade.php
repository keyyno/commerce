@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">

    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-green-500">
        <div class="text-gray-500 text-xs sm:text-sm">Total Pendapatan Bulan Ini</div>
        <div class="text-xl sm:text-2xl font-bold mt-2">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</div>
        <div class="{{ $revenueChange >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm mt-1">
            {{ $revenueChange >= 0 ? '+' : '' }}{{ $revenueChange }}% dari bulan lalu
        </div>
    </div>

    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-blue-500">
        <div class="text-gray-500 text-xs sm:text-sm">Total Transaksi Bulan Ini</div>
        <div class="text-xl sm:text-2xl font-bold mt-2">{{ $transThisMonth }}</div>
        <div class="{{ $transChange >= 0 ? 'text-blue-600' : 'text-red-600' }} text-sm mt-1">
            {{ $transChange >= 0 ? '+' : '' }}{{ $transChange }}% dari bulan lalu
        </div>
    </div>

    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-purple-500 sm:col-span-2 lg:col-span-1">
        <div class="text-gray-500 text-xs sm:text-sm">Rata-rata Pendapatan/Hari</div>
        <div class="text-xl sm:text-2xl font-bold mt-2">Rp {{ number_format($avgPerDay, 0, ',', '.') }}</div>
    </div>

</div>

<!-- CHART SECTION -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">

    <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-2xl shadow-md">
        <h2 class="text-lg sm:text-xl font-semibold mb-4">Revenue Overview</h2>
        <canvas id="revenueChart"></canvas>
    </div>

    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-md">
        <h2 class="text-lg sm:text-xl font-semibold mb-4">Status Breakdown</h2>
        <canvas id="statusChart"></canvas>
    </div>

</div>

<!-- TOP SELLING & LOW STOCK -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-8">

    <!-- Top Selling Products -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-md">
        <h2 class="text-lg sm:text-xl font-semibold mb-4">🏆 Top Selling Products</h2>

        <!-- Desktop Table -->
        <div class="hidden sm:block">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm">
                        <th class="p-3">Produk</th>
                        <th class="p-3">Terjual</th>
                        <th class="p-3">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($topProducts as $prod)
                    <tr>
                        <td class="p-3 font-medium">{{ $prod->name }}</td>
                        <td class="p-3">{{ $prod->total_sold ?? 0 }}</td>
                        <td class="p-3">{{ $prod->formatted_price }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-3 text-center text-gray-500">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="sm:hidden space-y-3">
            @forelse($topProducts as $prod)
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="font-medium text-gray-800">{{ $prod->name }}</div>
                <div class="flex justify-between mt-1 text-sm text-gray-500">
                    <span>Terjual: {{ $prod->total_sold ?? 0 }}</span>
                    <span class="font-semibold text-gray-700">{{ $prod->formatted_price }}</span>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-500 py-4">Belum ada data</p>
            @endforelse
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-md">
        <h2 class="text-lg sm:text-xl font-semibold mb-4">⚠️ Low Stock Alert</h2>

        <!-- Desktop Table -->
        <div class="hidden sm:block">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm">
                        <th class="p-3">Produk</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($lowStockProducts as $prod)
                    <tr>
                        <td class="p-3 font-medium">{{ $prod->name }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                {{ $prod->stock }}
                            </span>
                        </td>
                        <td class="p-3">{{ $prod->category }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-3 text-center text-gray-500">Semua stok aman 👍</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="sm:hidden space-y-3">
            @forelse($lowStockProducts as $prod)
            <div class="bg-gray-50 rounded-xl p-3 flex items-center justify-between">
                <div>
                    <div class="font-medium text-gray-800">{{ $prod->name }}</div>
                    <div class="text-xs text-gray-500">{{ $prod->category }}</div>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                    {{ $prod->stock }}
                </span>
            </div>
            @empty
            <p class="text-center text-gray-500 py-4">Semua stok aman 👍</p>
            @endforelse
        </div>
    </div>

</div>

<!-- RECENT ORDERS -->
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="p-4 sm:p-6 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg sm:text-xl font-semibold">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline text-sm">
            Lihat Semua →
        </a>
    </div>

    <!-- Desktop Table -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-100 text-gray-600 text-sm">
                    <th class="p-3 rounded-l-xl">Order Code</th>
                    <th class="p-3">Customer</th>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Total</th>
                    <th class="p-3 rounded-r-xl">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3 font-mono text-sm">{{ $order->order_code }}</td>
                    <td class="p-3">{{ $order->customer_name }}</td>
                    <td class="p-3">{{ $order->product_name }}</td>
                    <td class="p-3 font-semibold">{{ $order->formatted_total }}</td>
                    <td class="p-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        Belum ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="lg:hidden p-4 space-y-3">
        @forelse($recentOrders as $order)
        <div class="bg-gray-50 rounded-xl p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="font-mono text-sm font-bold text-gray-800 bg-white px-2 py-0.5 rounded-lg">{{ $order->order_code }}</span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                    {{ $order->status_label }}
                </span>
            </div>
            <div class="text-sm text-gray-600 mb-1">{{ $order->customer_name }}</div>
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">{{ $order->product_name }}</span>
                <span class="font-semibold text-gray-800">{{ $order->formatted_total }}</span>
            </div>
        </div>
        @empty
        <div class="text-center text-gray-500 py-4">Belum ada pesanan</div>
        @endforelse
    </div>
</div>

@endsection


@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($months) !!},
        datasets: [
            {
                label: 'Tahun Ini',
                data: {!! json_encode($revenueChartData) !!},
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4
            },
            {
                label: 'Tahun Lalu',
                data: {!! json_encode($revenueLastYearData) !!},
                borderColor: '#9ca3af',
                borderDash: [5,5],
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        },
        scales: {
            y: {
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Confirmed', 'Pending', 'Cancelled'],
        datasets: [{
            data: {!! json_encode($statusData) !!},
            backgroundColor: ['#22c55e', '#eab308', '#ef4444']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
@endsection