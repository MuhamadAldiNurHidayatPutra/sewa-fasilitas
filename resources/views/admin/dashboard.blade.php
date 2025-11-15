<x-app-layout>
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    @php
        $cards = [
            ['label'=>'Total Barang','value'=>$stats['total_barang'],'icon'=>'fa-cubes','color'=>'bg-purple-500','iconBg'=>'bg-purple-600','route'=>route('admin.barang.index')],
            ['label'=>'Total Ruangan','value'=>$stats['total_ruangan'],'icon'=>'fa-building','color'=>'bg-indigo-500','iconBg'=>'bg-indigo-600','route'=>route('admin.fasilitas.index')],
            ['label'=>'Total User','value'=>$stats['total_user'],'icon'=>'fa-users','color'=>'bg-yellow-500','iconBg'=>'bg-yellow-600','route'=>route('admin.users.index')],
            ['label'=>'Peminjaman Barang','value'=>$stats['peminjaman_barang'],'icon'=>'fa-box-open','color'=>'bg-blue-500','iconBg'=>'bg-blue-600','route'=>route('admin.peminjamanbarang.index')],
            ['label'=>'Peminjaman Ruangan','value'=>$stats['peminjaman_ruangan'],'icon'=>'fa-door-open','color'=>'bg-green-500','iconBg'=>'bg-green-600','route'=>route('admin.peminjamanruangan.index')],
            ['label'=>'Laporan Kerusakan','value'=>$stats['jumlah_kerusakan'],'icon'=>'fa-tools','color'=>'bg-red-500','iconBg'=>'bg-red-600','route'=>route('admin.kerusakan.index')],
        ];

        $statusClasses = [
            'pending' => ['bg'=>'bg-gray-500','text'=>'text-white','icon'=>'fa-clock'],
            'disetujui' => ['bg'=>'bg-green-600','text'=>'text-white','icon'=>'fa-thumbs-up'],
            'digunakan' => ['bg'=>'bg-blue-600','text'=>'text-white','icon'=>'fa-box'],
            'dipinjam' => ['bg'=>'bg-blue-600','text'=>'text-white','icon'=>'fa-box-open'],
            'dikembalikan' => ['bg'=>'bg-green-600','text'=>'text-white','icon'=>'fa-check-circle'],
            'selesai' => ['bg'=>'bg-green-600','text'=>'text-white','icon'=>'fa-thumbs-up'],
            'ditolak' => ['bg'=>'bg-red-600','text'=>'text-white','icon'=>'fa-xmark'],
        ];
    @endphp

    {{-- Cards Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        @foreach($cards as $card)
            <a href="{{ $card['route'] ?? '#' }}" class="{{ $card['color'] }} text-white rounded-2xl p-4 flex justify-between items-center hover:scale-105 transition-transform duration-200 cursor-pointer">
                <div>
                    <h2 class="text-lg font-semibold">{{ $card['label'] }}</h2>
                    <p class="text-3xl font-bold">{{ $card['value'] }}</p>
                </div>
                <div class="p-3 {{ $card['iconBg'] }} rounded-full flex-shrink-0">
                    <i class="fas {{ $card['icon'] }} fa-2x"></i>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Riwayat Peminjaman --}}
    <div class="bg-white shadow rounded-2xl p-4">
        <h2 class="text-xl font-semibold mb-4">Riwayat Peminjaman</h2>
        <div class="overflow-x-auto hidden sm:block">
            <table class="min-w-full border border-gray-200 text-center text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-2 py-2">No</th>
                        <th class="px-2 py-2">Tipe</th>
                        <th class="px-2 py-2">Nama Peminjam</th>
                        <th class="px-2 py-2">Nama Barang/Ruangan</th>
                        <th class="px-2 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPeminjaman as $index => $item)
                        @php
                            $statusKey = strtolower($item['status']);
                            $cls = $statusClasses[$statusKey] ?? ['bg'=>'bg-gray-200','text'=>'text-gray-800','icon'=>'fa-question'];
                        @endphp
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-2 py-2">{{ $index + 1 }}</td>
                            <td class="px-2 py-2 font-semibold">{{ $item['tipe'] }}</td>
                            <td class="px-2 py-2">{{ $item['nama_peminjam'] }}</td>
                            <td class="px-2 py-2">{{ $item['nama'] }}</td>
                            <td class="px-2 py-2">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full font-semibold {{ $cls['bg'] }} {{ $cls['text'] }}">
                                    <i class="fas {{ $cls['icon'] }}"></i>
                                    {{ ucfirst($statusKey) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-gray-500">Belum ada riwayat peminjaman</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="sm:hidden space-y-3">
            @forelse ($riwayatPeminjaman as $index => $item)
                @php
                    $statusKey = strtolower($item['status']);
                    $cls = $statusClasses[$statusKey] ?? ['bg'=>'bg-gray-200','text'=>'text-gray-800','icon'=>'fa-question'];
                @endphp
                <div class="border rounded-xl p-3 shadow hover:bg-gray-50">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold">{{ $index + 1 }}. {{ $item['tipe'] }}</span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-sm font-semibold {{ $cls['bg'] }} {{ $cls['text'] }}">
                            <i class="fas {{ $cls['icon'] }}"></i>
                            {{ ucfirst($statusKey) }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-700">
                        <p><span class="font-semibold">Peminjam:</span> {{ $item['nama_peminjam'] }}</p>
                        <p><span class="font-semibold">Barang/Ruangan:</span> {{ $item['nama'] }}</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Belum ada riwayat peminjaman</p>
            @endforelse
        </div>
    </div>
</x-app-layout>