<x-app-layout>
<div class="max-w-7xl mx-auto p-6 bg-white rounded-xl shadow-md">
    <div class="flex items-center gap-2 mb-6">
        <i class="fa-solid fa-boxes-packing text-blue-400 w-5 h-5"></i>
        <h1 class="text-2xl font-bold text-gray-700 leading-none">Daftar Peminjaman Barang</h1>
    </div>

    {{-- Search --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <form action="{{ route('staff.peminjamanbarang.index') }}" method="GET" class="flex-1 relative md:max-w-xs">
            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam..."
                   class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
        </form>
    </div>

    {{-- Table --}}
    <div x-data="{ open: false, detail: {}, routeUpdate: '' }">

    {{-- Table untuk desktop --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="w-full border border-gray-200 text-sm sm:text-base">
            <thead class="bg-gray-100 text-gray-700 text-center">
                <tr>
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
                @foreach ($peminjaman as $item)
                    @php
                        $styles = [
                            'pending' => ['bg'=>'bg-gray-500','icon'=>'fa-clock'],
                            'disetujui' => ['bg'=>'bg-yellow-500','icon'=>'fa-check'],
                            'ditolak' => ['bg'=>'bg-red-500','icon'=>'fa-xmark'],
                            'dipinjam' => ['bg'=>'bg-blue-500','icon'=>'fa-box-open'],
                            'dikembalikan' => ['bg'=>'bg-green-600','icon'=>'fa-check-circle'],
                        ];
                        $st = $styles[$item->status] ?? ['bg'=>'bg-gray-500','icon'=>'fa-question-circle'];
                        $detailData = [
                            'id' => $item->id,
                            'nama_peminjam' => $item->user->name ?? '-',
                            'nik' => $item->user->nik ?? '-',
                            'no_hp' => $item->user->no_hp ?? '-',
                            'email' => $item->user->email ?? '-',
                            'alamat' => $item->user->alamat ?? '-',
                            'tanggal_pinjam' => (string)$item->tanggal_pinjam,
                            'tanggal_kembali' => (string)$item->tanggal_kembali,
                            'tanggal_diterima' => (string)$item->tanggal_diterima,
                            'status' => $item->status,
                            'kondisi_awal' => $item->kondisi_awal ?? '-',
                            'kondisi_akhir' => $item->kondisi_akhir ?? '-',
                            'foto_awal' => $item->foto_awal ?? null,
                            'foto_akhir' => $item->foto_akhir ?? null,
                            'assets' => $item->details->map(fn($d)=>['nama'=>$d->asset->nama,'jumlah'=>$d->jumlah])->toArray(),
                        ];
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-2 border text-center">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 border text-center">{{ $item->user->name ?? '-' }}</td>
                        <td class="px-4 py-2 border text-center">{{ $item->tanggal_pinjam }}</td>
                        <td class="px-4 py-2 border text-center">{{ $item->tanggal_kembali ?? '-' }}</td>
                        <td class="px-4 py-2 border text-center">{{ $item->tanggal_diterima ?? '-' }}</td>
                        <td class="px-4 py-2 border text-center">
                            <span class="px-3 py-1 rounded-full text-white text-sm font-semibold inline-flex items-center gap-2 {{ $st['bg'] }}">
                                <i class="fa-solid {{ $st['icon'] }}"></i> {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 border text-center">
                            <button class="inline-flex items-center gap-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded-full shadow text-sm"
                                @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open = true;"
                                data-detail='@json($detailData, JSON_HEX_APOS|JSON_HEX_QUOT)'
                                data-route="{{ route('staff.peminjamanbarang.update', $item->id) }}">
                                <i class="fa-solid fa-circle-info"></i> Detail
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Card untuk mobile --}}
    <div class="sm:hidden flex flex-col gap-4">
        @foreach ($peminjaman as $item)
            @php
                $styles = [
                    'pending' => ['bg'=>'bg-gray-500','icon'=>'fa-clock'],
                    'disetujui' => ['bg'=>'bg-yellow-500','icon'=>'fa-check'],
                    'ditolak' => ['bg'=>'bg-red-500','icon'=>'fa-xmark'],
                    'dipinjam' => ['bg'=>'bg-blue-500','icon'=>'fa-box-open'],
                    'dikembalikan' => ['bg'=>'bg-green-600','icon'=>'fa-check-circle'],
                ];
                $st = $styles[$item->status] ?? ['bg'=>'bg-gray-500','icon'=>'fa-question-circle'];
                $detailData = [
                    'id' => $item->id,
                    'nama_peminjam' => $item->user->name ?? '-',
                    'nik' => $item->user->nik ?? '-',
                    'no_hp' => $item->user->no_hp ?? '-',
                    'email' => $item->user->email ?? '-',
                    'alamat' => $item->user->alamat ?? '-',
                    'tanggal_pinjam' => (string)$item->tanggal_pinjam,
                    'tanggal_kembali' => (string)$item->tanggal_kembali,
                    'tanggal_diterima' => (string)$item->tanggal_diterima,
                    'status' => $item->status,
                    'kondisi_awal' => $item->kondisi_awal ?? '-',
                    'kondisi_akhir' => $item->kondisi_akhir ?? '-',
                    'foto_awal' => $item->foto_awal ?? null,
                    'foto_akhir' => $item->foto_akhir ?? null,
                    'assets' => $item->details->map(fn($d)=>['nama'=>$d->asset->nama,'jumlah'=>$d->jumlah])->toArray(),
                ];
            @endphp
            <div class="border border-gray-200 rounded-lg p-4 shadow flex flex-col gap-2">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-semibold">{{ $item->user->name ?? '-' }}</h3>
                        <p class="text-sm text-gray-500">Pinjam: {{ $item->tanggal_pinjam }}</p>
                        <p class="text-sm text-gray-500">Kembali: {{ $item->tanggal_kembali ?? '-' }}</p>
                    </div>
                    <span class="px-2 py-1 rounded-full text-white text-xs font-semibold {{ $st['bg'] }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>                
                <p class="text-sm text-gray-500">Diterima: {{ $item->tanggal_diterima ?? '-' }}</p>
                <button class="mt-2 inline-flex items-center gap-1 bg-blue-500 text-white px-3 py-1 rounded-full text-sm shadow"
                    @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open = true;"
                    data-detail='@json($detailData, JSON_HEX_APOS|JSON_HEX_QUOT)'
                    data-route="{{ route('staff.peminjamanbarang.update', $item->id) }}">
                    <i class="fa-solid fa-circle-info"></i> Detail
                </button>
            </div>
        @endforeach
    </div>

    {{-- Include Modal --}}
    @include('staff.peminjamanbarang.modal')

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