@extends('layouts.admin')

@section('title', 'Manage Staff')
@section('page-title', 'Manage Staff')

@section('content')

<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">👥 Manage Staff</h1>
    <a href="{{ route('admin.staff.create') }}"
       class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition font-medium text-center text-sm sm:text-base shadow-sm">
       + Add Staff
    </a>
</div>

<!-- Desktop Table View -->
<div class="hidden lg:block bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="p-4 font-semibold text-sm">Name</th>
                <th class="p-4 font-semibold text-sm">Email</th>
                <th class="p-4 font-semibold text-sm text-center">Status</th>
                <th class="p-4 font-semibold text-sm text-center">Created</th>
                <th class="p-4 font-semibold text-sm text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($staffs as $staff)
                <tr class="hover:bg-gray-50 transition group">
                    <td class="p-4">
                        <div class="font-bold text-gray-800">{{ $staff->name }}</div>
                    </td>
                    <td class="p-4 text-gray-600 font-medium">
                        {{ $staff->email }}
                    </td>

                    <td class="p-4 text-center">
                        <form method="POST" action="{{ route('admin.staff.toggle', $staff) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider
                                {{ $staff->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}
                                hover:shadow-sm transition-all duration-200">
                                {{ $staff->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>

                    <td class="p-4 text-center text-sm text-gray-500">
                        {{ $staff->created_at->format('d M Y') }}
                    </td>

                    <td class="p-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.staff.edit', $staff) }}"
                               class="inline-flex items-center justify-center w-9 h-9 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors shadow-sm bg-white border border-yellow-100"
                               title="Edit Staff">
                               <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>

                            <form action="{{ route('admin.staff.destroy', $staff) }}"
                                  method="POST" class="inline-flex">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus staff ini?')"
                                        class="inline-flex items-center justify-center w-9 h-9 text-red-500 hover:bg-red-50 rounded-lg transition-colors shadow-sm bg-white border border-red-100"
                                        title="Delete Staff">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-12 text-center text-gray-400 font-medium">
                        <svg class="w-16 h-16 mx-auto mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Belum ada staff terdaftar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div class="lg:hidden space-y-4">
    @forelse($staffs as $staff)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <div class="font-bold text-gray-800 text-lg leading-tight">{{ $staff->name }}</div>
                    <div class="text-gray-500 text-sm mt-1 truncate">{{ $staff->email }}</div>
                </div>
                <form method="POST" action="{{ route('admin.staff.toggle', $staff) }}" class="flex-shrink-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                        {{ $staff->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $staff->is_active ? 'Active' : 'Inactive' }}
                    </button>
                </form>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                <div class="text-xs text-gray-400">
                    Registered: <span class="text-gray-600 font-medium">{{ $staff->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.staff.edit', $staff) }}"
                       class="p-2 text-yellow-500 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition shadow-sm border border-yellow-100">
                       <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus staff ini?')"
                                class="p-2 text-red-500 bg-red-50 rounded-xl hover:bg-red-100 transition shadow-sm border border-red-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-md p-12 text-center text-gray-400">
            Belum ada staff terdaftar
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $staffs->links() }}
</div>

@endsection