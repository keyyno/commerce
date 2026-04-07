<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan - Terra Trail</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; padding: 30px; }

        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #2563eb; padding-bottom: 20px; }
        .header h1 { font-size: 22px; color: #1e40af; margin-bottom: 4px; }
        .header h2 { font-size: 14px; color: #555; font-weight: normal; }
        .header .period { font-size: 11px; color: #888; margin-top: 8px; }

        .stats-grid { display: table; width: 100%; margin-bottom: 25px; }
        .stat-row { display: table-row; }
        .stat-box { display: table-cell; width: 20%; text-align: center; padding: 12px 8px; border: 1px solid #e5e7eb; }
        .stat-box .value { font-size: 16px; font-weight: bold; color: #1e40af; }
        .stat-box .label { font-size: 9px; color: #888; text-transform: uppercase; margin-top: 4px; }

        .section { margin-bottom: 25px; }
        .section-title { font-size: 13px; font-weight: bold; color: #1e40af; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #dbeafe; }

        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        table th { background-color: #1e40af; color: white; padding: 8px 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        table td { padding: 7px 6px; border-bottom: 1px solid #e5e7eb; }
        table tr:nth-child(even) { background-color: #f9fafb; }
        table tr:hover { background-color: #eff6ff; }

        .badge { padding: 2px 8px; border-radius: 10px; font-size: 8px; font-weight: bold; text-transform: uppercase; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #dbeafe; color: #1e40af; }
        .badge-processing { background: #e0e7ff; color: #3730a3; }
        .badge-packed { background: #ede9fe; color: #5b21b6; }
        .badge-shipped { background: #cffafe; color: #155e75; }
        .badge-delivered { background: #d1fae5; color: #065f46; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .text-green { color: #059669; }
        .text-red { color: #dc2626; }

        .summary-row { display: table; width: 100%; margin-bottom: 8px; }
        .summary-label { display: table-cell; width: 60%; padding: 6px 10px; background: #f3f4f6; border: 1px solid #e5e7eb; }
        .summary-value { display: table-cell; width: 40%; padding: 6px 10px; background: #fff; border: 1px solid #e5e7eb; text-align: right; font-weight: bold; }

        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #aaa; border-top: 1px solid #e5e7eb; padding-top: 15px; }

        .two-col { display: table; width: 100%; }
        .two-col .col { display: table-cell; width: 48%; vertical-align: top; }
        .two-col .col-spacer { display: table-cell; width: 4%; }

        .rank-badge { display: inline-block; width: 18px; height: 18px; border-radius: 50%; text-align: center; line-height: 18px; font-size: 9px; font-weight: bold; color: white; }
        .rank-1 { background: #f59e0b; }
        .rank-2 { background: #9ca3af; }
        .rank-3 { background: #b45309; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h1>🏔️ TERRA TRAIL</h1>
        <h2>Laporan Penjualan</h2>
        <div class="period">
            Periode: {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}
            &nbsp;|&nbsp; Dicetak: {{ now()->format('d M Y, H:i') }}
        </div>
    </div>

    <!-- STATISTICS -->
    <div class="stats-grid">
        <div class="stat-row">
            <div class="stat-box">
                <div class="value text-green">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="label">Total Revenue</div>
            </div>
            <div class="stat-box">
                <div class="value">{{ $totalOrders }}</div>
                <div class="label">Total Orders</div>
            </div>
            <div class="stat-box">
                <div class="value text-green">{{ $completedOrders }}</div>
                <div class="label">Completed</div>
            </div>
            <div class="stat-box">
                <div class="value" style="color:#f59e0b">{{ $pendingOrders }}</div>
                <div class="label">Pending</div>
            </div>
            <div class="stat-box">
                <div class="value text-red">{{ $cancelledOrders }}</div>
                <div class="label">Cancelled</div>
            </div>
        </div>
    </div>

    <!-- TWO COLUMNS: Status Distribution + Payment Breakdown -->
    <div class="two-col">
        <div class="col">
            <div class="section">
                <div class="section-title">📊 Distribusi Status</div>
                @foreach($statusDistribution as $status => $count)
                    @if($count > 0)
                    <div class="summary-row">
                        <div class="summary-label">
                            <span class="badge badge-{{ $status }}">{{ ucfirst($status) }}</span>
                        </div>
                        <div class="summary-value">{{ $count }} pesanan</div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="col-spacer"></div>

        <div class="col">
            <div class="section">
                <div class="section-title">💳 Metode Pembayaran</div>
                @forelse($paymentBreakdown as $pm)
                <div class="summary-row">
                    <div class="summary-label">{{ strtoupper($pm->payment_method) }} ({{ $pm->count }}x)</div>
                    <div class="summary-value">Rp {{ number_format($pm->total, 0, ',', '.') }}</div>
                </div>
                @empty
                <p style="color:#999; text-align:center; padding:10px;">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TOP PRODUCTS -->
    <div class="section">
        <div class="section-title">🏆 Produk Terlaris</div>
        <table>
            <thead>
                <tr>
                    <th style="width:5%">#</th>
                    <th>Produk</th>
                    <th class="text-center" style="width:15%">Terjual</th>
                    <th class="text-right" style="width:25%">Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $i => $prod)
                <tr>
                    <td class="text-center">
                        @if($i < 3)
                            <span class="rank-badge rank-{{ $i + 1 }}">{{ $i + 1 }}</span>
                        @else
                            {{ $i + 1 }}
                        @endif
                    </td>
                    <td class="font-bold">{{ $prod->name }}</td>
                    <td class="text-center">{{ $prod->total_sold ?? 0 }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($prod->total_revenue ?? 0, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding:15px; color:#999;">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TRANSACTIONS -->
    <div class="section">
        <div class="section-title">📋 Daftar Transaksi</div>
        <table>
            <thead>
                <tr>
                    <th>Order Code</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th class="text-right">Total</th>
                    <th class="text-center">Payment</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $order)
                <tr>
                    <td style="font-family: monospace; font-weight:bold;">{{ $order->order_code }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ Str::limit($order->product_name, 20) }}</td>
                    <td class="text-right font-bold">{{ $order->formatted_total }}</td>
                    <td class="text-center">{{ strtoupper($order->payment_method) }}</td>
                    <td class="text-center">
                        <span class="badge badge-{{ $order->status }}">{{ $order->status === 'delivered' ? 'Success' : ucfirst($order->status) }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding:15px; color:#999;">Tidak ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Terra Trail — Laporan digenerate secara otomatis pada {{ now()->format('d M Y, H:i:s') }}</p>
        <p>Dokumen ini bersifat rahasia dan hanya untuk kepentingan internal.</p>
    </div>

</body>
</html>
