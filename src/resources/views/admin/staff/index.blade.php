@extends('layouts.admin')

@section('title', 'Manage Staff')

@section('content')

<h1 class="text-3xl font-bold mb-6">👥 Manage Staff</h1>

<a href="{{ route('admin.staff.create') }}"
   class="bg-blue-600 text-white px-5 py-2 rounded-xl mb-6 inline-block hover:bg-blue-700 transition font-medium">
   + Add Staff
</a>

<div class="bg-white shadow-md rounded-2xl overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="p-4">Name</th>
                <th class="p-4">Email</th>
                <th class="p-4">Status</th>
                <th class="p-4">Created</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($staffs as $staff)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-semibold">{{ $staff->name }}</td>
                    <td class="p-4">{{ $staff->email }}</td>

                    <td class="p-4">
                        <form method="POST" action="{{ route('admin.staff.toggle', $staff) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $staff->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}
                                hover:opacity-80 transition">
                                {{ $staff->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>

                    <td class="p-4 text-sm text-gray-500">
                        {{ $staff->created_at->format('d M Y') }}
                    </td>

                    <td class="p-4 space-x-2">
                        <a href="{{ route('admin.staff.edit', $staff) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition text-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.staff.destroy', $staff) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus staff ini?')"
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        Belum ada staff
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $staffs->links() }}
</div>

@endsection