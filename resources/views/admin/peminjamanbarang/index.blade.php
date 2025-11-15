<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 bg-white rounded-xl shadow-md">
        <div class="flex items-center gap-2 mb-6">
            <i class="fa-solid fa-box-open text-green-400 w-5 h-5"></i>
            <h1 class="text-2xl font-bold text-gray-700 leading-none">Daftar Peminjaman Barang</h1>
        </div>

        {{-- Search --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <form action="{{ route('admin.peminjamanbarang.index') }}" method="GET" class="flex-1 relative md:max-w-xs">
                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam..."
                    class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
            </form>

            <div class="flex gap-2 mt-2 md:mt-0">
                <a href="{{ route('admin.peminjamanbarang.print') }}" target="_blank"
                    class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-full shadow">
                    <i class="fa-solid fa-print"></i> Print
                </a>

                <a href="{{ route('admin.peminjamanbarang.exportPeminjamanBarang') }}" target="_blank"
                    class="w-full sm:w-auto bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-full shadow inline-block text-center">
                    <i class="fa-solid fa-file-arrow-down"></i> Export
                </a>
            </div>
        </div>

        {{-- Table & Card --}}
        <div x-data="{ open: false, editOpen: false, detail: {}, routeUpdate: '' }">

            {{-- Desktop Table --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-gray-100">
                        <tr class="bg-gray-100 text-gray-700 text-center">
                            <th class="px-4 py-2 border">No</th>
                            <th class="px-4 py-2 border">Nama Peminjam</th>
                            <th class="px-4 py-2 border">Tanggal Pinjam</th>
                            <th class="px-4 py-2 border">Tanggal Kembali</th>
                            <th class="px-4 py-2 border">Tanggal Diterima</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                            @php
                                $styles = [
                                    'pending'      => ['bg' => 'bg-gray-500',  'icon' => 'fa-clock'],
                                    'disetujui'    => ['bg' => 'bg-blue-600',  'icon' => 'fa-thumbs-up'],
                                    'ditolak'      => ['bg' => 'bg-red-600',   'icon' => 'fa-times-circle'],
                                    'dikembalikan' => ['bg' => 'bg-green-600', 'icon' => 'fa-check-circle'],
                                    'dipinjam'     => ['bg' => 'bg-blue-500',  'icon' => 'fa-box-open'],
                                ];
                                $st = $styles[$item->status] ?? ['bg' => 'bg-gray-500', 'icon' => 'fa-question-circle'];

                                $detailData = [
                                    'id'               => $item->id,
                                    'nama_peminjam'    => $item->user->name,
                                    'nik'              => $item->user->nik,
                                    'no_hp'            => $item->user->no_hp,
                                    'email'            => $item->user->email,
                                    'alamat'           => $item->user->alamat,
                                    'tanggal_pinjam'   => (string) $item->tanggal_pinjam,
                                    'tanggal_diterima' => (string) ($item->tanggal_diterima ?? '-'),
                                    'tanggal_kembali'  => (string) ($item->tanggal_kembali ?? '-'),
                                    'status'           => $item->status,
                                    'details'          => $item->details->map(fn($d) => [
                                        'nama_barang' => $d->asset->nama,
                                        'jumlah'      => $d->jumlah,
                                    ])->values()->toArray(),
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-2 border text-center">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 border text-center">{{ $item->user->name }}</td>
                                <td class="px-4 py-2 border text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-2 border text-center">
                                    {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-4 py-2 border text-center">
                                    {{ $item->tanggal_diterima ? \Carbon\Carbon::parse($item->tanggal_diterima)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-4 py-2 border text-center">
                                    <span class="px-3 py-1 rounded-full text-white text-sm font-semibold inline-flex items-center gap-2 {{ $st['bg'] }}">
                                        <i class="fa-solid {{ $st['icon'] }}"></i>
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border text-center">
                                    <button
                                        class="inline-flex items-center gap-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded-full shadow text-sm"
                                        @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open = true"
                                        data-detail='@json($detailData)'
                                        data-route="{{ route('admin.peminjamanbarang.update', $item->id) }}"
                                    >
                                        <i class="fa-solid fa-circle-info"></i>
                                        Detail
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

            {{-- Mobile Card --}}
            <div class="sm:hidden space-y-4">
                @forelse ($peminjaman as $item)
                    @php
                        $st = $styles[$item->status] ?? ['bg' => 'bg-gray-500', 'icon' => 'fa-question-circle'];

                        $detailData = [
                            'id'               => $item->id,
                            'nama_peminjam'    => $item->user->name,
                            'nik'              => $item->user->nik,
                            'no_hp'            => $item->user->no_hp,
                            'email'            => $item->user->email,
                            'alamat'           => $item->user->alamat,
                            'tanggal_pinjam'   => (string) $item->tanggal_pinjam,
                            'tanggal_diterima' => (string) ($item->tanggal_diterima ?? '-'),
                            'tanggal_kembali'  => (string) ($item->tanggal_kembali ?? '-'),
                            'status'           => $item->status,
                            'details'          => $item->details->map(fn($d) => [
                                'nama_barang' => $d->asset->nama,
                                'jumlah'      => $d->jumlah,
                            ])->values()->toArray(),
                        ];
                    @endphp
                    <div class="border rounded-xl p-4 shadow-sm bg-white">
                        {{-- Header --}}
                        <div class="flex justify-between items-center mb-3">
                            <h2 class="font-semibold text-gray-800">{{ $item->user->name }}</h2>
                            <span class="px-2 py-1 rounded-full text-xs text-white {{ $st['bg'] }}">
                                <i class="fa-solid {{ $st['icon'] }}"></i> {{ ucfirst($item->status) }}
                            </span>
                        </div>

                        {{-- Identitas --}}
                        <div class="space-y-1 text-sm text-gray-600 border-b pb-2 mb-2">
                            <p><i class="fa-regular fa-id-card mr-1"></i> NIK: {{ $item->user->nik }}</p>
                            <p><i class="fa-solid fa-phone mr-1"></i> {{ $item->user->no_hp }}</p>
                            <p><i class="fa-regular fa-envelope mr-1"></i> {{ $item->user->email }}</p>
                            <p><i class="fa-solid fa-location-dot mr-1"></i> {{ $item->user->alamat }}</p>
                        </div>

                        {{-- Tanggal --}}
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><i class="fa-regular fa-calendar mr-1"></i> Pinjam: 
                                {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d M Y') }}
                            </p>
                            <p><i class="fa-solid fa-box-open mr-1"></i> Diterima: 
                                {{ $item->tanggal_diterima ? \Carbon\Carbon::parse($item->tanggal_diterima)->translatedFormat('d M Y') : '-' }}
                            </p>
                            <p><i class="fa-solid fa-rotate-left mr-1"></i> Kembali: 
                                {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->translatedFormat('d M Y') : '-' }}
                            </p>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-wrap gap-2 mt-3">
                            <button
                                class="flex-1 inline-flex items-center justify-center gap-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded-full shadow text-sm"
                                @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open = true"
                                data-detail='@json($detailData)'
                                data-route="{{ route('admin.peminjamanbarang.update', $item->id) }}"
                            >
                                <i class="fa-solid fa-circle-info"></i> Detail
                            </button>

                            @if ($item->status == 'pending')
                                <form action="{{ route('admin.peminjamanbarang.update', $item->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-1 bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-full shadow text-sm">
                                        <i class="fa-solid fa-check"></i> Terima
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-6">
                        <i class="fa-solid fa-box-open text-3xl mb-2"></i>
                        <p>Belum ada data peminjaman</p>
                    </div>
                @endforelse
            </div>

            {{-- Modal Detail --}}
            <div x-show="open" class="fixed inset-0 z-50 flex items-end md:items-center justify-center" x-transition.opacity @keydown.escape.window="open = false">
                <div class="absolute inset-0 bg-black bg-opacity-50" @click="open = false"></div>
                <div class="bg-white w-full md:max-w-3xl rounded-t-2xl md:rounded-2xl shadow-lg p-6 relative z-50 overflow-y-auto max-h-[90vh]"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="translate-y-full md:scale-90 md:opacity-0"
                     x-transition:enter-end="translate-y-0 md:scale-100 md:opacity-100"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="translate-y-0 md:scale-100 md:opacity-100"
                     x-transition:leave-end="translate-y-full md:scale-90 md:opacity-0">
                    
                    <h2 class="text-xl font-bold mb-4 text-gray-700">Detail Peminjaman</h2>
                    
                    {{-- Grid 2 kolom --}}
                    <form class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Nama Peminjam</label>
                            <input type="text" x-model="detail.nama_peminjam" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">NIK</label>
                            <input type="text" x-model="detail.nik" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">No. HP</label>
                            <input type="text" x-model="detail.no_hp" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Email</label>
                            <input type="text" x-model="detail.email" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600">Alamat</label>
                            <textarea readonly x-model="detail.alamat" class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Tanggal Pinjam</label>
                            <input type="text" x-model="detail.tanggal_pinjam" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Tanggal Kembali</label>
                            <input type="text" x-model="detail.tanggal_kembali" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Tanggal Diterima</label>
                            <input type="text" x-model="detail.tanggal_diterima" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Status</label>
                            <input type="text" x-model="detail.status" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1">Barang Dipinjam</label>
                            <table class="w-full text-sm border rounded-lg overflow-hidden">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-3 py-1 border">Nama Barang</th>
                                        <th class="px-3 py-1 border text-center">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="d in detail.details" :key="d.nama_barang">
                                        <tr>
                                            <td class="px-3 py-1 border text-center" x-text="d.nama_barang"></td>
                                            <td class="px-3 py-1 border text-center" x-text="d.jumlah"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </form>

                    {{-- Tombol aksi --}}
                    <div class="flex justify-between mt-6">
                        <button @click="open = false; editOpen = true" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-lg shadow">Edit Status</button>
                        <div class="flex gap-2">
                            <form :action="routeUpdate" method="POST" x-show="detail.status == 'pending'">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="disetujui">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded-lg shadow">Terima</button>
                            </form>
                            <button @click="open = false" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg shadow">Kembali</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Edit Status --}}
            <div x-show="editOpen" class="fixed inset-0 z-50 flex items-center justify-center" x-transition.opacity @keydown.escape.window="editOpen = false">
                <div class="absolute inset-0 bg-black bg-opacity-50" @click="editOpen = false"></div>
                <div class="bg-white w-full md:max-w-md rounded-2xl shadow-lg p-6 relative z-50">
                    <h2 class="text-xl font-bold mb-4 text-gray-700">Edit Status</h2>
                    <form :action="routeUpdate" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Status</label>
                            <select name="status" x-model="detail.status" class="w-full border rounded-lg px-3 py-2">
                                <option value="pending">Pending</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="dikembalikan">Dikembalikan</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 mt-6">
                            <button type="button" @click="editOpen = false; open = true" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Kembali</button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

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