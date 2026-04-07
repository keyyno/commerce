@extends('layouts.admin')

@section('title', 'Pendapatan')

@section('content')

<h1 class="text-3xl font-bold mb-6">💰 Pendapatan</h1>

<!-- STAT CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-green-500">
        <div class="text-gray-500 text-sm">Pendapatan Hari Ini</div>
        <div class="text-2xl font-bold mt-2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-blue-500">
        <div class="text-gray-500 text-sm">Pendapatan Bulan Ini</div>
        <div class="text-2xl font-bold mt-2">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-purple-500">
        <div class="text-gray-500 text-sm">Total Pendapatan</div>
        <div class="text-2xl font-bold mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
</div>

<!-- FILTER -->
<div class="bg-white p-4 rounded-2xl shadow-md mb-6">
    <form method="GET" class="flex items-end gap-4">
        <div>
            <label class="text-sm text-gray-600">Bulan</label>
            <select name="month" class="border rounded-lg px-3 py-2">
                <option value="">Semua</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>
        <div>
            <label class="text-sm text-gray-600">Tahun</label>
            <select name="year" class="border rounded-lg px-3 py-2">
                <option value="">Semua</option>
                @for($y = 2024; $y <= now()->year; $y++)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>
        </div>
        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Filter
        </button>
        <a href="{{ route('admin.revenue.index') }}" class="text-gray-500 hover:text-gray-700 py-2">
            Reset
        </a>
    </form>
</div>

<!-- REVENUE TABLE -->
<div class="bg-white p-6 rounded-2xl shadow-md overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="p-4 rounded-l-xl">#</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4">Order Code</th>
                <th class="p-4">Deskripsi</th>
                <th class="p-4">Metode</th>
                <th class="p-4 rounded-r-xl">Jumlah</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($revenues as $i => $rev)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-4 text-gray-500">{{ $revenues->firstItem() + $i }}</td>
                <td class="p-4 text-sm">{{ $rev->created_at->format('d/m/Y H:i') }}</td>
                <td class="p-4 font-mono text-sm">
                    <a href="{{ route('admin.orders.show', $rev->order_id) }}" 
                       class="text-blue-600 hover:underline">
                        {{ $rev->order_code }}
                    </a>
                </td>
                <td class="p-4">{{ $rev->description }}</td>
                <td class="p-4">
                    <span class="px-2 py-1 rounded text-xs font-medium
                        {{ $rev->payment_method == 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ strtoupper($rev->payment_method) }}
                    </span>
                </td>
                <td class="p-4 font-semibold text-green-600">
                    + {{ $rev->formatted_amount }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-gray-500">
                    Belum ada pendapatan tercatat
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $revenues->withQueryString()->links() }}
</div>

@endsection
