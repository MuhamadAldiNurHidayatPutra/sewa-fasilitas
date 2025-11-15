<x-app-layout>
<div class="max-w-full mx-auto p-6 bg-white rounded-xl shadow-md">
    <!-- Header -->
    <div class="flex items-center gap-2 mb-6">
        <i class="fa-solid fa-user-gear text-yellow-400 text-2xl"></i>
        <h1 class="text-2xl font-bold text-gray-700">Daftar User</h1>
    </div>

    <!-- Search + Tambah -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex-1 md:max-w-xs relative">
            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari user..."
                class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm 
                       focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
        </form>

        <a href="{{ route('admin.users.create') }}"
           class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200 inline-block mt-2 md:mt-0">
           <i class="fa-solid fa-plus"></i> Tambah
        </a>
    </div>

    <!-- Tabel Desktop -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg overflow-hidden text-sm">
            <thead class="bg-gray-100 text-gray-700 text-center">
                <tr>
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Role</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr class="hover:bg-gray-50 text-center transition">
                    <td class="px-4 py-2 border">{{ $loop->iteration + ($users->currentPage()-1) * $users->perPage() }}</td>
                    <td class="px-4 py-2 border font-medium text-gray-700">{{ $user->name }}</td>
                    <td class="px-4 py-2 border text-gray-600">{{ $user->email }}</td>
                    <td class="px-4 py-2 border">
                        @php
                            $roleColors = [
                                'admin' => 'bg-red-500',
                                'pengelola' => 'bg-green-500',
                                'user' => 'bg-blue-500',
                                'staff' => 'bg-purple-500',
                            ];
                            $color = $roleColors[$user->role] ?? 'bg-gray-500';
                        @endphp
                        <span class="px-3 py-1 rounded-full text-white text-sm font-semibold {{ $color }}">
                            {{ ucfirst($user->role ?? 'user') }}
                        </span>
                    </td>
                    <td class="px-4 py-2 border flex flex-wrap justify-center gap-2">
                        <!-- Detail -->
                        <button type="button"
                            class="flex items-center gap-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105 detail-button"
                            data-user='@json($user)'>
                            <i class="fa-solid fa-circle-info"></i> Detail
                        </button>

                        <!-- Edit -->
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                           class="flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105">
                           <i class="fa fa-edit"></i> Edit
                        </a>

                        <!-- Hapus -->
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="flex items-center gap-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105 delete-button">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        <i class="fa-solid fa-box-open text-3xl text-gray-300 mb-2"></i>
                        <p>Belum ada data user</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Mobile Card -->
    <div class="md:hidden space-y-4">
        @forelse ($users as $user)
            <div class="border rounded-xl p-4 shadow space-y-2">
                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-gray-700">{{ $user->name }}</h3>
                    @php
                        $color = [
                            'admin' => 'bg-red-500',
                            'pengelola' => 'bg-green-500',
                            'user' => 'bg-blue-500',
                            'staff' => 'bg-purple-500',
                        ][$user->role] ?? 'bg-gray-500';
                    @endphp
                    <span class="px-3 py-1 rounded-full text-white text-xs font-semibold {{ $color }}">
                        {{ ucfirst($user->role ?? 'user') }}
                    </span>
                </div>
                <p><span class="font-medium">Email:</span> {{ $user->email }}</p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <button type="button"
                        class="detail-button flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-full text-xs shadow transition"
                        data-user='@json($user)'>
                        <i class="fa-solid fa-circle-info"></i> Detail
                    </button>
                    <a href="{{ route('admin.users.edit', $user->id) }}"
                       class="flex items-center gap-1 bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-full text-xs shadow transition">
                       <i class="fa fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                                class="flex items-center gap-1 bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-full text-xs shadow transition delete-button">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500">
                <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                <p>Belum ada data user</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Detail -->
<div id="detailModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 items-center justify-center z-50 px-4">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-lg relative animate__animated animate__fadeIn">
        <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Detail User</h2>
        <div class="space-y-3 text-sm">
            <div><label class="font-medium text-gray-600">Nama</label>
                <input id="detail_nama" readonly class="w-full p-2 border rounded-lg bg-gray-100">
            </div>
            <div><label class="font-medium text-gray-600">Username</label>
                <input id="detail_username" readonly class="w-full p-2 border rounded-lg bg-gray-100">
            </div>
            <div><label class="font-medium text-gray-600">Email</label>
                <input id="detail_email" readonly class="w-full p-2 border rounded-lg bg-gray-100">
            </div>
            <div><label class="font-medium text-gray-600">NIK</label>
                <input id="detail_nik" readonly class="w-full p-2 border rounded-lg bg-gray-100">
            </div>
            <div><label class="font-medium text-gray-600">No HP</label>
                <input id="detail_no_hp" readonly class="w-full p-2 border rounded-lg bg-gray-100">
            </div>
            <div><label class="font-medium text-gray-600">Alamat</label>
                <textarea id="detail_alamat" readonly class="w-full p-2 border rounded-lg bg-gray-100"></textarea>
            </div>
            <div><label class="font-medium text-gray-600">Role</label>
                <input id="detail_role" readonly class="w-full p-2 border rounded-lg bg-gray-100">
            </div>
        </div>
        <div class="mt-6 text-right">
            <button id="closeModal" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // modal detail
    document.querySelectorAll('.detail-button').forEach(btn => {
        btn.addEventListener('click', function () {
            const user = JSON.parse(this.dataset.user);
            document.getElementById('detail_nama').value = user.name ?? '-';
            document.getElementById('detail_username').value = user.username ?? '-';
            document.getElementById('detail_email').value = user.email ?? '-';
            document.getElementById('detail_nik').value = user.nik ?? '-';
            document.getElementById('detail_no_hp').value = user.no_hp ?? '-';
            document.getElementById('detail_alamat').value = user.alamat ?? '-';
            document.getElementById('detail_role').value = user.role ?? '-';

            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    // Tutup modal
    document.getElementById('closeModal').addEventListener('click', () => {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    document.querySelectorAll('.delete-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data user akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                }
            });
        });
    });

    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: @json(session('success')),
        confirmButtonColor: '#3085d6'
    });
    @endif
});
</script>
</x-app-layout>