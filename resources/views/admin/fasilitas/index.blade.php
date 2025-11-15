<x-app-layout>
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <div class="flex items-center gap-2 mb-6">
            <i class="fa-solid fa-building text-blue-400 w-5 h-5"></i>
            <h1 class="text-2xl font-bold text-gray-700 leading-none">Manajemen Ruangan</h1>
        </div>

        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <form action="{{ route('admin.fasilitas.index') }}" method="GET" class="flex-1 relative md:max-w-xs">
                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari fasilitas..."
                    class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
            </form>

            <a href="{{ route('admin.fasilitas.create') }}"
               class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200 inline-block mt-2 md:mt-0">
               <i class="fa-solid fa-plus"></i> Tambah
            </a>
        </div>

        {{-- Desktop Table --}}
        <div class="overflow-x-auto hidden sm:block">
            <table class="w-full min-w-[max-content] border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-700 text-center">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Deskripsi</th>
                        <th class="px-4 py-2">Kapasitas</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fasilitas as $index => $item)
                        @php
                            $statusBg = match($item->status) {
                                'tersedia' => 'bg-green-500',
                                'digunakan' => 'bg-blue-500',
                                'tidak tersedia' => 'bg-red-500',
                                default => 'bg-gray-400',
                            };
                            $statusIcon = match($item->status) {
                                'tersedia' => 'fa-check',
                                'digunakan' => 'fa-hourglass-half',
                                'tidak tersedia' => 'fa-circle-xmark',
                                default => 'fa-question',
                            };
                        @endphp
                        <tr class="border-t hover:bg-gray-50 text-center">
                            <td class="px-4 py-2">{{ $index + 1 }}</td>
                            <td class="px-4 py-2">{{ $item->nama }}</td>
                            <td class="px-4 py-2 break-words max-w-xs">{{ $item->deskripsi }}</td>
                            <td class="px-4 py-2">{{ $item->kapasitas }}</td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm {{ $statusBg }}">
                                    <i class="fa-solid {{ $statusIcon }}"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex flex-col sm:flex-row justify-center gap-2">
                                    <a href="{{ route('admin.fasilitas.edit', $item->id) }}"
                                       class="flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105">
                                       <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.fasilitas.destroy', $item->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="flex items-center gap-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105 delete-button">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                                    @if(request('search'))
                                        <span>Tidak ada fasilitas yang cocok dengan pencarian</span>
                                        <span class="font-semibold">{{ request('search') }}</span>
                                    @else
                                        Belum ada data fasilitas
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="sm:hidden space-y-3">
            @forelse($fasilitas as $item)
                @php
                    $statusBg = match($item->status) {
                        'tersedia' => 'bg-green-500',
                        'digunakan' => 'bg-blue-500',
                        'tidak tersedia' => 'bg-red-500',
                        default => 'bg-gray-400',
                    };
                    $statusIcon = match($item->status) {
                        'tersedia' => 'fa-check',
                        'digunakan' => 'fa-hourglass-half',
                        'tidak tersedia' => 'fa-circle-xmark',
                        default => 'fa-question',
                    };
                @endphp
                <div class="border rounded-xl p-3 shadow hover:bg-gray-50">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold">{{ $item->nama }}</span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold {{ $statusBg }}">
                            <i class="fa-solid {{ $statusIcon }}"></i>
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-700"><span class="font-semibold">Deskripsi:</span> {{ $item->deskripsi }}</p>
                    <p class="text-sm text-gray-700"><span class="font-semibold">Kapasitas:</span> {{ $item->kapasitas }}</p>
                    <div class="flex justify-start gap-2 mt-2">
                        <a href="{{ route('admin.fasilitas.edit', $item->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-full text-sm shadow">Edit</a>
                        <form action="{{ route('admin.fasilitas.destroy', $item->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-full text-sm shadow delete-button">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Belum ada data fasilitas</p>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $fasilitas->links() }}
        </div>
    </div>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-button').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data fasilitas akan dihapus permanen!",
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
                })
            });
        });

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                timer: 2000,
                showConfirmButton: false
            });
        @endif
    </script>
</x-app-layout>