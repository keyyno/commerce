@extends('layouts.admin')

@section('title', 'Edit Staff')
@section('page-title', 'Edit Staff')

@section('content')

<div class="flex items-center justify-between mb-8 px-1 lg:px-0">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">👤 Update Staff Data</h1>
    <a href="{{ route('admin.staff.index') }}" class="group inline-flex items-center gap-2.5 px-4 sm:px-5 py-2.5 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200/60 shadow-sm hover:shadow-md hover:border-blue-300/60 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 ease-out whitespace-nowrap">
        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm shadow-blue-200 group-hover:shadow-md group-hover:shadow-blue-300 group-hover:-translate-x-0.5 transition-all duration-300">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </span>
        <span class="hidden sm:inline text-sm font-semibold text-gray-700 group-hover:text-blue-600 transition-all duration-300 uppercase tracking-tight">Kembali</span>
    </a>
</div>

<form action="{{ route('admin.staff.update', $staff) }}" method="POST" 
      class="bg-white p-6 sm:p-10 rounded-3xl shadow-xl border border-gray-100 max-w-full sm:max-w-xl mx-auto lg:mx-0 space-y-6">
    @csrf
    @method('PUT')

    <div class="space-y-4">
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
            <input type="text" name="name" value="{{ $staff->name }}" placeholder="Contoh: Budi Santoso"
                   class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-bold text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
        </div>

        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Email Staff</label>
            <input type="email" name="email" value="{{ $staff->email }}" placeholder="budi@terratrail.com"
                   class="w-full bg-gray-100 border-gray-200 border-2 rounded-2xl px-4 py-3.5 font-bold text-gray-400 focus:ring-0 outline-none cursor-not-allowed opacity-60" readonly>
            <p class="text-[10px] text-gray-400 mt-1.5 font-medium italic">Email tidak dapat diubah setelah registrasi.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">New Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-bold text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                <p class="text-[9px] text-gray-400 mt-1 font-medium">Kosongkan jika tidak ingin mengubah password.</p>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Konfirmasi</label>
                <input type="password" name="password_confirmation" placeholder="••••••••"
                       class="w-full bg-gray-50 border-gray-100 border-2 rounded-2xl px-4 py-3.5 font-bold text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
            </div>
        </div>
    </div>

    <div class="pt-4 border-t border-gray-50">
        <button class="w-full bg-green-600 text-white px-8 py-4 rounded-2xl hover:bg-green-700 transition font-black uppercase tracking-widest shadow-xl shadow-green-100 transform active:scale-[0.98]">
            Update Data Staff
        </button>
        <p class="mt-4 text-[10px] text-center text-gray-400 font-bold uppercase tracking-widest italic leading-none">Register ID: #{{ $staff->id }} — Join: {{ $staff->created_at->format('d/m/Y') }}</p>
    </div>
</form>

@endsection