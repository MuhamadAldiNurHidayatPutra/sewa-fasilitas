<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 bg-white rounded-xl shadow-md">
        <div class="flex items-center gap-2 mb-6">
            <i class="fa-solid fa-door-open text-blue-400 w-5 h-5"></i>
            <h1 class="text-2xl font-bold text-gray-700 leading-none">Daftar Peminjaman Ruangan</h1>
        </div>

        {{-- Search --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <form action="{{ route('admin.peminjamanruangan.index') }}" method="GET" class="flex-1 relative md:max-w-xs">
                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam..."
                    class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
            </form>
            
            <div class="flex gap-2 mt-2 md:mt-0">
                <a href="{{ route('admin.peminjamanruangan.print') }}" target="_blank"
                    class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-full shadow">
                    <i class="fa-solid fa-print"></i> Print
                </a>
                <a href="{{ route('admin.peminjamanruangan.exportPeminjamanRuangan') }}" target="_blank"
                    class="w-full sm:w-auto bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-full shadow inline-block text-center">
                    <i class="fa-solid fa-file-arrow-down"></i> Export
                </a>
            </div>
        </div>

        <div x-data="{ open: false, mode: 'detail', detail: {}, routeUpdate: '' }">

            {{-- Desktop Table --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-gray-100">
                        <tr class="text-gray-700 text-center">
                            <th class="px-4 py-2 border">No</th>
                            <th class="px-4 py-2 border">Nama Peminjam</th>
                            <th class="px-4 py-2 border">Nama Ruangan</th>
                            <th class="px-4 py-2 border">Tanggal Mulai</th>
                            <th class="px-4 py-2 border">Tanggal Selesai</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                            @php
                                $styles = [
                                    'pending' => ['bg' => 'bg-gray-500',  'icon' => 'fa-clock'],
                                    'disetujui' => ['bg' => 'bg-green-600',  'icon' => 'fa-thumbs-up'],
                                    'selesai' => ['bg' => 'bg-green-600', 'icon' => 'fa-check-circle'],
                                    'ditolak' => ['bg' => 'bg-red-600',   'icon' => 'fa-times-circle'],
                                    'digunakan' => ['bg' => 'bg-blue-500', 'icon' => 'fa-play'],
                                ];
                                $st = $styles[$item->status] ?? ['bg' => 'bg-gray-500', 'icon' => 'fa-question-circle'];

                                $detailData = [
                                    'id' => $item->id,
                                    'nama_peminjam' => $item->user->name,
                                    'nik' => $item->user->nik ?? '-',
                                    'no_hp' => $item->user->no_hp ?? '-',
                                    'alamat' => $item->user->alamat ?? '-',
                                    'email' => $item->user->email ?? '-',
                                    'nama_ruangan' => $item->fasilitas->nama,
                                    'nama_acara' => $item->nama_acara,
                                    'kategori' => $item->kategori?->nama ?? '-',
                                    'deskripsi' => $item->deskripsi ?? '-',
                                    'tanggal_mulai' => (string) $item->tanggal_mulai,
                                    'tanggal_selesai' => (string) ($item->tanggal_selesai ?? '-'),
                                    'status' => $item->status,
                                    'assets' => $item->assets->map(fn($a) => [
                                        'nama' => $a->nama,
                                        'jumlah' => $a->pivot->jumlah
                                    ]),
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50 transition text-center">
                                <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 border">{{ $item->user->name }}</td>
                                <td class="px-4 py-2 border">{{ $item->fasilitas->nama }}</td>
                                <td class="px-4 py-2 border">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y H:i') }}</td>
                                <td class="px-4 py-2 border">{{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y H:i') : '-' }}</td>
                                <td class="px-4 py-2 border">
                                    <span class="px-3 py-1 rounded-full text-white text-sm font-semibold inline-flex items-center gap-2 {{ $st['bg'] }}">
                                        <i class="fa-solid {{ $st['icon'] }}"></i> {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border">
                                    <button @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open=true; mode='detail';" 
                                        class="inline-flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-full text-sm shadow"
                                        data-detail='@json($detailData)'
                                        data-route="{{ route('admin.peminjamanruangan.update', $item->id) }}">
                                        <i class="fa-solid fa-circle-info"></i> Detail
                                    </button>
                                    <button @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open=true; mode='edit';" 
                                        class="inline-flex items-center gap-1 bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-full text-sm shadow ml-1"
                                        data-detail='@json($detailData)'
                                        data-route="{{ route('admin.peminjamanruangan.update', $item->id) }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                                        Belum ada data peminjaman
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="sm:hidden space-y-4">
                @forelse ($peminjaman as $item)
                    @php
                        $styles = [
                            'pending' => ['bg' => 'bg-gray-500',  'icon' => 'fa-clock'],
                            'disetujui' => ['bg' => 'bg-green-600',  'icon' => 'fa-thumbs-up'],
                            'selesai' => ['bg' => 'bg-green-600', 'icon' => 'fa-check-circle'],
                            'ditolak' => ['bg' => 'bg-red-600',   'icon' => 'fa-times-circle'],
                            'digunakan' => ['bg' => 'bg-blue-500', 'icon' => 'fa-play'],
                        ];
                        $st = $styles[$item->status] ?? ['bg' => 'bg-gray-500', 'icon' => 'fa-question-circle'];

                        $detailData = [
                            'id' => $item->id,
                            'nama_peminjam' => $item->user->name,
                            'nik' => $item->user->nik ?? '-',
                            'no_hp' => $item->user->no_hp ?? '-',
                            'alamat' => $item->user->alamat ?? '-',
                            'email' => $item->user->email ?? '-',
                            'nama_ruangan' => $item->fasilitas->nama,
                            'nama_acara' => $item->nama_acara,
                            'kategori' => $item->kategori?->nama ?? '-',
                            'deskripsi' => $item->deskripsi ?? '-',
                            'tanggal_mulai' => (string) $item->tanggal_mulai,
                            'tanggal_selesai' => (string) ($item->tanggal_selesai ?? '-'),
                            'status' => $item->status,
                            'assets' => $item->assets->map(fn($a) => [
                                'nama' => $a->nama,
                                'jumlah' => $a->pivot->jumlah
                            ]),
                        ];
                    @endphp

                    <div class="bg-gray-50 p-4 rounded-lg shadow space-y-2">
                        <div class="flex justify-between items-center">
                            <h3 class="font-semibold text-gray-800">{{ $item->user->name }}</h3>
                            <span class="px-2 py-1 rounded-full text-white text-xs font-semibold {{ $st['bg'] }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>

                        {{-- Tambahan informasi singkat --}}
                        <p class="text-sm"><strong>NIK:</strong> {{ $item->user->nik ?? '-' }}</p>
                        <p class="text-sm"><strong>No HP:</strong> {{ $item->user->no_hp ?? '-' }}</p>
                        <p class="text-sm"><strong>Email:</strong> {{ $item->user->email ?? '-' }}</p>

                        <hr class="my-2">

                        <p class="text-sm"><strong>Ruangan:</strong> {{ $item->fasilitas->nama }}</p>
                        <p class="text-sm"><strong>Acara:</strong> {{ $item->nama_acara }}</p>
                        <p class="text-sm"><strong>Tgl Mulai:</strong> {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y H:i') }}</p>
                        <p class="text-sm"><strong>Tgl Selesai:</strong> {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y H:i') : '-' }}</p>

                        <div class="flex gap-2 mt-2">
                            <button @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open=true; mode='detail';"
                                class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-sm px-3 py-1 rounded shadow"
                                data-detail='@json($detailData)'
                                data-route="{{ route('admin.peminjamanruangan.update', $item->id) }}">
                                <i class="fa-solid fa-circle-info mr-1"></i> Detail
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500">
                        <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                        <p>Belum ada data peminjaman</p>
                    </div>
                @endforelse
            </div>

            {{-- Modal Detail/Edit --}}
            <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center"
                x-transition.opacity @keydown.escape.window="open=false">
                <div class="absolute inset-0 bg-black bg-opacity-50" @click="open=false"></div>
                <div class="bg-white w-full max-h-[90vh] sm:max-w-lg sm:rounded-2xl p-6 overflow-y-auto relative z-50 shadow-2xl">

                    {{-- Mode Detail --}}
                    <template x-if="mode=='detail'">
                        <div>
                            <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center border-b pb-3">
                                Detail Peminjaman
                            </h2>

                            {{-- Informasi Peminjam --}}
                            <div class="mb-5">
                                <h3 class="text-lg font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                    <i class="fa-solid fa-user text-blue-500"></i> Informasi Peminjam
                                </h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="text-gray-500 text-sm">Nama Peminjam</label>
                                        <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.nama_peminjam"></p>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="text-gray-500 text-sm">NIK</label>
                                            <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.nik"></p>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">No HP</label>
                                            <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.no_hp"></p>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="text-gray-500 text-sm">Alamat</label>
                                        <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.alamat"></p>
                                    </div>
                                    <div>
                                        <label class="text-gray-500 text-sm">Email</label>
                                        <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.email"></p>
                                    </div>
                                </div>
                            </div>

                            {{-- Informasi Peminjaman --}}
                            <div class="mb-5">
                                <h3 class="text-lg font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                    <i class="fa-solid fa-door-open text-green-500"></i> Informasi Peminjaman
                                </h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="text-gray-500 text-sm">Nama Ruangan</label>
                                        <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.nama_ruangan"></p>
                                    </div>
                                    <div>
                                        <label class="text-gray-500 text-sm">Nama Acara</label>
                                        <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.nama_acara"></p>
                                    </div>
                                    <div>
                                        <label class="text-gray-500 text-sm">Kategori</label>
                                        <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.kategori"></p>
                                    </div>
                                    <div>
                                        <label class="text-gray-500 text-sm">Deskripsi</label>
                                        <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.deskripsi"></p>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="text-gray-500 text-sm">Tanggal Mulai</label>
                                            <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.tanggal_mulai"></p>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Tanggal Selesai</label>
                                            <p class="font-medium bg-gray-50 p-2 rounded-md" x-text="detail.tanggal_selesai"></p>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="text-gray-500 text-sm">Fasilitas Tambahan</label>
                                        <ul class="list-disc list-inside bg-gray-50 p-2 rounded-md text-sm">
                                            <template x-for="asset in detail.assets" :key="asset.nama">
                                                <li x-text="asset.nama + ' (Jumlah: ' + asset.jumlah + ')'"></li>
                                            </template>
                                            <template x-if="!detail.assets || detail.assets.length===0">
                                                <li>Tidak ada fasilitas tambahan</li>
                                            </template>
                                        </ul>
                                    </div>
                                    <div>
                                        <label class="text-gray-500 text-sm">Status</label>
                                        <input type="text" x-model="detail.status"
                                            class="w-full border rounded-lg px-3 py-2 bg-gray-50 font-semibold text-gray-700" readonly>
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="flex justify-between mt-6">
                                <button @click="mode='edit'" 
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow">
                                    Edit Status
                                </button>
                                <div class="flex gap-2">
                                    <form :action="routeUpdate" method="POST" x-show="detail.status == 'pending'" class="flex-1">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="disetujui">
                                        <button type="submit" 
                                            class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded-lg shadow">
                                            Terima
                                        </button>
                                    </form>
                                    <button @click="open=false" 
                                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">
                                        Kembali
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Mode Edit --}}
                    <template x-if="mode=='edit'">
                        <div>
                            <h2 class="text-xl font-bold mb-4 text-gray-800 text-center border-b pb-2">Edit Status</h2>
                            <form :action="routeUpdate" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Status</label>
                                    <select name="status" x-model="detail.status" 
                                        class="w-full border rounded-lg px-3 py-2 bg-gray-50 focus:ring-2 focus:ring-blue-400">
                                        <option value="pending">Pending</option>
                                        <option value="disetujui">Disetujui</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="ditolak">Ditolak</option>
                                        <option value="digunakan">Digunakan</option>
                                    </select>
                                </div>
                                <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">
                                    <button type="button" @click="mode='detail'" 
                                        class="flex-1 sm:flex-none bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow">
                                        Kembali
                                    </button>
                                    <button type="submit" 
                                        class="flex-1 sm:flex-none bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>

    {{-- SweetAlert --}}
    @if(session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    confirmButtonColor: '#3085d6'
                })
            });
        </script>
    @endif
</x-app-layout>