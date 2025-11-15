<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 bg-white rounded-2xl shadow-md">

        <div class="flex items-center gap-2 mb-6">
            <i class="fa-solid fa-triangle-exclamation text-red-400 w-5 h-5"></i>
            <h1 class="text-2xl font-bold text-gray-700 leading-none">Laporan Kerusakan</h1>
        </div>

        {{-- Search & Add --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <form action="{{ route('staff.kerusakan.index') }}" method="GET" class="flex-1 relative md:max-w-xs">
                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kerusakan..."
                    class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
            </form>

            <a href="{{ route('staff.kerusakan.create') }}"
               class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200 inline-block mt-2 md:mt-0">
               <i class="fa-solid fa-plus"></i> Tambah
            </a>
        </div>

        {{-- Table Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full border border-gray-200 text-center">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">User</th>
                        <th class="px-4 py-2">Asset/Fasilitas</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kerusakans as $index => $item)
                        @php
                            $styles = [
                                'diperbaiki' => ['bg' => 'bg-yellow-500', 'icon' => 'fa-screwdriver-wrench'],
                                'diproses' => ['bg'=>'bg-blue-500','icon'=>'fa-spinner fa-spin'],
                                'selesai' => ['bg'=>'bg-green-500','icon'=>'fa-check'],
                            ];
                            $st = $styles[$item->status] ?? ['bg'=>'bg-gray-400','icon'=>'fa-question'];
                        @endphp
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $index + $kerusakans->firstItem() }}</td>
                            <td class="px-4 py-2">{{ $item->user->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $item->asset ? $item->asset->nama : ($item->fasilitas ? $item->fasilitas->nama : '-') }}</td>
                            <td class="px-4 py-2">
                                <span class="px-3 py-1 rounded-full text-white {{ $st['bg'] }}">
                                    <i class="fa-solid {{ $st['icon'] }} mr-1"></i>{{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2 flex justify-center gap-2">
                                <a href="{{ route('staff.kerusakan.show', $item->id) }}"
                                   class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-3 py-1 rounded-full shadow text-sm">
                                   <i class="fa-solid fa-circle-info"></i> Detail
                                </a>
                                <a href="{{ route('staff.kerusakan.edit', $item->id) }}"
                                   class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-white px-3 py-1 rounded-full shadow text-sm">
                                   <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('staff.kerusakan.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-3 py-1 rounded-full shadow text-sm delete-button">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-gray-500">Belum ada laporan kerusakan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Card Mobile --}}
        <div class="md:hidden flex flex-col gap-4">
            @forelse($kerusakans as $index => $item)
                @php
                    $styles = [
                        'diperbaiki' => ['bg' => 'bg-yellow-500', 'icon' => 'fa-screwdriver-wrench'],
                        'diproses' => ['bg'=>'bg-blue-500','icon'=>'fa-spinner fa-spin'],
                        'selesai' => ['bg'=>'bg-green-500','icon'=>'fa-check'],
                    ];
                    $st = $styles[$item->status] ?? ['bg'=>'bg-gray-400','icon'=>'fa-question'];
                @endphp
                <div class="border border-gray-200 rounded-xl p-4 shadow flex flex-col gap-2">
                    <div class="flex justify-between items-center">
                        <div class="font-semibold text-gray-700">{{ $item->user->name ?? '-' }}</div>
                        <span class="px-3 py-1 rounded-full text-white {{ $st['bg'] }}">
                            <i class="fa-solid {{ $st['icon'] }} mr-1"></i>{{ ucfirst($item->status) }}
                        </span>
                    </div>
                    <div class="text-gray-600">
                        {{ $item->asset ? $item->asset->nama : ($item->fasilitas ? $item->fasilitas->nama : '-') }}
                    </div>
                    <div class="flex gap-2 mt-2">
                        <a href="{{ route('staff.kerusakan.show', $item->id) }}" class="flex-1 bg-blue-500 text-white px-3 py-1 rounded-full text-center text-sm shadow">Detail</a>
                        <a href="{{ route('staff.kerusakan.edit', $item->id) }}" class="flex-1 bg-yellow-400 text-white px-3 py-1 rounded-full text-center text-sm shadow">Edit</a>
                    </div>
                </div>
            @empty
                <div class="py-6 text-gray-500 text-center">Belum ada laporan kerusakan</div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $kerusakans->links() }}
        </div>
    </div>

    {{-- SweetAlert & Delete --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-button').forEach(btn=>{
            btn.addEventListener('click', function(e){
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data kerusakan akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal'
                }).then(result=>{
                    if(result.isConfirmed){
                        this.closest('form').submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>
