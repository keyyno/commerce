@extends('layouts.admin')

@section('title', 'Pendapatan')
@section('page-title', 'Pendapatan')

@section('content')

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-green-500">
        <div class="text-gray-500 text-xs sm:text-sm text-center sm:text-left">Pendapatan Hari Ini</div>
        <div class="text-xl sm:text-2xl font-bold mt-2 text-center sm:text-left">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-blue-500">
        <div class="text-gray-500 text-xs sm:text-sm text-center sm:text-left">Pendapatan Bulan Ini</div>
        <div class="text-xl sm:text-2xl font-bold mt-2 text-center sm:text-left">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-purple-500 sm:col-span-2 lg:col-span-1">
        <div class="text-gray-500 text-xs sm:text-sm text-center sm:text-left">Total Pendapatan</div>
        <div class="text-xl sm:text-2xl font-bold mt-2 text-center sm:text-left">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
</div>

<!-- FILTER -->
<div class="bg-white p-4 sm:p-5 rounded-2xl shadow-md mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3 sm:gap-4">
        <div class="flex-1">
            <label class="text-sm text-gray-600 font-medium block mb-1">Bulan</label>
            <select name="month" class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
                <option value="">Semua</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="flex-1">
            <label class="text-sm text-gray-600 font-medium block mb-1">Tahun</label>
            <select name="year" class="border border-gray-200 rounded-xl px-4 py-2.5 w-full focus:ring-2 focus:ring-blue-500 outline-none transition">
                <option value="">Semua</option>
                @for($y = 2024; $y <= now()->year; $y++)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 transition font-medium flex-1 sm:flex-none">
                Filter
            </button>
            <a href="{{ route('admin.revenue.index') }}" class="text-gray-500 hover:text-gray-700 py-2.5 text-sm flex items-center justify-center">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- REVENUE TABLE (Custom Responsive) -->
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <!-- Desktop Header (Table-like style) -->
    <div class="hidden md:grid md:grid-cols-6 bg-gray-800 text-white p-4 font-semibold text-sm">
        <div class="text-center">#</div>
        <div>Tanggal</div>
        <div>Order Code</div>
        <div>Deskripsi</div>
        <div class="text-center">Metode</div>
        <div class="text-right">Jumlah</div>
    </div>

    <!-- Rows -->
    <div class="divide-y divide-gray-100">
        @forelse($revenues as $i => $rev)
        <div class="p-4 hover:bg-gray-50 transition md:grid md:grid-cols-6 md:items-center">
            <!-- Mobile label: Index -->
            <div class="md:text-center text-gray-400 text-xs mb-1 md:mb-0">
                <span class="md:hidden">No. </span>{{ $revenues->firstItem() + $i }}
            </div>

            <!-- Date -->
            <div class="text-sm text-gray-600 mb-2 md:mb-0">
                {{ $rev->created_at->format('d/m/Y H:i') }}
            </div>

            <!-- Order Code -->
            <div class="font-mono text-sm mb-2 md:mb-0">
                <a href="{{ route('admin.orders.show', $rev->order_id) }}" 
                   class="text-blue-600 hover:underline">
                    {{ $rev->order_code }}
                </a>
            </div>

            <!-- Description -->
            <div class="text-sm text-gray-800 mb-2 md:mb-0">
                {{ $rev->description }}
            </div>

            <!-- Payment Method -->
            <div class="md:text-center mb-3 md:mb-0">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                    {{ $rev->payment_method == 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                    {{ $rev->payment_method }}
                </span>
            </div>

            <!-- Amount -->
            <div class="text-right font-bold text-green-600 text-lg md:text-base">
                + {{ $rev->formatted_amount }}
            </div>
        </div>
        @empty
        <div class="p-12 text-center text-gray-500">
            Belum ada pendapatan tercatat
        </div>
        @endforelse
    </div>
</div>

<div class="mt-6">
    {{ $revenues->withQueryString()->links() }}
</div>

@endsection
