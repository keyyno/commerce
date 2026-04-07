@extends('layouts.admin')

@section('title', 'Edit Staff')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Edit Staff</h1>
    <a href="{{ route('admin.staff.index') }}" class="text-blue-600 hover:underline">← Kembali</a>
</div>

<form action="{{ route('admin.staff.update', $staff) }}" method="POST" class="bg-white p-6 rounded-2xl shadow-md max-w-lg space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
        <input type="text" name="name" value="{{ $staff->name }}" required
               class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ $staff->email }}" required
               class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-gray-400">(kosongkan jika tidak diubah)</span></label>
        <input type="password" name="password"
               class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation"
               class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <button class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition font-medium">
        Update Staff
    </button>
</form>

@endsection