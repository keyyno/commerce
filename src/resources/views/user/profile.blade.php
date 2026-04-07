@extends('layouts.user')

@section('title', 'Profil Saya - Terra Trail')

@section('content')

<section class="max-w-5xl mx-auto px-6 py-10">

    <!-- Profile Header -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                @if($user->phone)
                    <p class="text-gray-500 text-sm">📞 {{ $user->phone }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('user.orders') }}" class="bg-white rounded-xl shadow-sm p-4 text-center hover:shadow-md transition group">
            <div class="text-2xl mb-2">📦</div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600 transition">Pesanan Saya</span>
        </a>
        <a href="{{ route('user.cart') }}" class="bg-white rounded-xl shadow-sm p-4 text-center hover:shadow-md transition group">
            <div class="text-2xl mb-2">🛒</div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600 transition">Keranjang</span>
        </a>
        <a href="{{ route('shop') }}" class="bg-white rounded-xl shadow-sm p-4 text-center hover:shadow-md transition group">
            <div class="text-2xl mb-2">🛍️</div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600 transition">Belanja</span>
        </a>
        <a href="#alamat" class="bg-white rounded-xl shadow-sm p-4 text-center hover:shadow-md transition group">
            <div class="text-2xl mb-2">📍</div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600 transition">Alamat Saya</span>
        </a>
    </div>

    <!-- Alamat Saya -->
    <div id="alamat" class="bg-white rounded-2xl shadow-md p-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">📍 Alamat Saya</h2>
            <button onclick="document.getElementById('addAddressModal').classList.remove('hidden')"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                + Tambah Alamat
            </button>
        </div>

        @if($addresses->isEmpty())
            <div class="text-center py-10 text-gray-400">
                <p class="text-4xl mb-3">🏠</p>
                <p class="text-sm">Belum ada alamat tersimpan</p>
                <p class="text-xs text-gray-400 mt-1">Tambahkan alamat agar checkout lebih mudah</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($addresses as $address)
                <div class="border rounded-xl p-4 {{ $address->is_default ? 'border-blue-400 bg-blue-50/50' : 'border-gray-200' }} relative group">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-semibold text-sm">{{ $address->label }}</span>
                                @if($address->is_default)
                                    <span class="bg-blue-600 text-white text-xs px-2 py-0.5 rounded-full font-medium">Utama</span>
                                @endif
                            </div>
                            <p class="font-medium text-sm">{{ $address->recipient_name }}</p>
                            <p class="text-gray-500 text-sm">{{ $address->phone }}</p>
                            <p class="text-gray-600 text-sm mt-1">{{ $address->full_address }}</p>
                        </div>

                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition">
                            @if(!$address->is_default)
                                <form method="POST" action="{{ route('user.address.default', $address) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-blue-600 hover:text-blue-800 text-xs font-medium px-2 py-1 border border-blue-200 rounded-lg hover:bg-blue-50 transition">
                                        Jadikan Utama
                                    </button>
                                </form>
                            @endif

                            <button onclick="openEditModal({{ $address->id }}, '{{ addslashes($address->label) }}', '{{ addslashes($address->recipient_name) }}', '{{ addslashes($address->phone) }}', `{{ addslashes($address->full_address) }}`)"
                                    class="text-gray-500 hover:text-gray-700 text-xs font-medium px-2 py-1 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('user.address.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 border border-red-200 rounded-lg hover:bg-red-50 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</section>

<!-- ADD ADDRESS MODAL -->
<div id="addAddressModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 relative animate-fade-in">
        <button onclick="document.getElementById('addAddressModal').classList.add('hidden')"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

        <h3 class="text-lg font-bold mb-4">Tambah Alamat Baru</h3>

        <form method="POST" action="{{ route('user.address.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Label Alamat</label>
                <div class="flex gap-2">
                    <button type="button" onclick="this.closest('div').querySelector('input').value='Rumah'" class="px-3 py-1.5 border rounded-lg text-sm hover:bg-gray-50 transition">🏠 Rumah</button>
                    <button type="button" onclick="this.closest('div').querySelector('input').value='Kantor'" class="px-3 py-1.5 border rounded-lg text-sm hover:bg-gray-50 transition">🏢 Kantor</button>
                    <button type="button" onclick="this.closest('div').querySelector('input').value='Kos'" class="px-3 py-1.5 border rounded-lg text-sm hover:bg-gray-50 transition">🏘️ Kos</button>
                </div>
                <input type="text" name="label" required placeholder="atau ketik sendiri..."
                       class="w-full border rounded-lg px-4 py-2.5 mt-2 text-sm" value="Rumah">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima</label>
                <input type="text" name="recipient_name" required value="{{ $user->name }}"
                       class="w-full border rounded-lg px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" name="phone" required placeholder="08xxxxxxxxxx" value="{{ $user->phone ?? '' }}"
                       class="w-full border rounded-lg px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea name="full_address" rows="3" required
                          placeholder="Jl. lengkap, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos"
                          class="w-full border rounded-lg px-4 py-2.5 text-sm"></textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_default" value="1" id="addDefault" class="rounded">
                <label for="addDefault" class="text-sm text-gray-700">Jadikan alamat utama</label>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2.5 rounded-xl hover:bg-blue-700 transition font-semibold text-sm">
                Simpan Alamat
            </button>
        </form>
    </div>
</div>

<!-- EDIT ADDRESS MODAL -->
<div id="editAddressModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 relative animate-fade-in">
        <button onclick="document.getElementById('editAddressModal').classList.add('hidden')"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

        <h3 class="text-lg font-bold mb-4">Edit Alamat</h3>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Label Alamat</label>
                <input type="text" name="label" id="editLabel" required
                       class="w-full border rounded-lg px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima</label>
                <input type="text" name="recipient_name" id="editRecipient" required
                       class="w-full border rounded-lg px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" name="phone" id="editPhone" required
                       class="w-full border rounded-lg px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea name="full_address" id="editAddress" rows="3" required
                          class="w-full border rounded-lg px-4 py-2.5 text-sm"></textarea>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2.5 rounded-xl hover:bg-blue-700 transition font-semibold text-sm">
                Perbarui Alamat
            </button>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-fade-in {
        animation: fade-in 0.2s ease-out;
    }
</style>
<script>
function openEditModal(id, label, name, phone, address) {
    document.getElementById('editForm').action = '/user/address/' + id;
    document.getElementById('editLabel').value = label;
    document.getElementById('editRecipient').value = name;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editAddress').value = address;
    document.getElementById('editAddressModal').classList.remove('hidden');
}
</script>
@endsection
