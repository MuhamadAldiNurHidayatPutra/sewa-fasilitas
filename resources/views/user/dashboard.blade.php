<x-app-layout>
<div class="p-6 space-y-6">

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-6">
        @php
            $cards = [
                ['label'=>'Total Peminjaman','value'=>$stats['total'],'icon'=>'fa-box-open','color'=>'from-blue-500 to-blue-600'],
                ['label'=>'Pending','value'=>$stats['pending'],'icon'=>'fa-clock','color'=>'from-gray-400 to-gray-500'],
                ['label'=>'Disetujui','value'=>$stats['disetujui'],'icon'=>'fa-thumbs-up','color'=>'from-orange-500 to-orange-600'],
                ['label'=>'Selesai/Dikembalikan','value'=>$stats['selesai'],'icon'=>'fa-check-circle','color'=>'from-green-500 to-green-600'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="bg-gradient-to-r {{ $card['color'] }} text-white shadow-lg rounded-xl p-5 text-center transform hover:scale-105 transition">
            <i class="fa-solid {{ $card['icon'] }} text-3xl mb-2"></i>
            <h3 class="text-sm font-medium">{{ $card['label'] }}</h3>
            <p class="text-3xl font-bold">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Desktop Table --}}
    <div class="hidden sm:block bg-white shadow-lg rounded-2xl p-6 overflow-x-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-700">Riwayat Peminjaman</h2>
        <table class="min-w-full table-auto border border-gray-200 text-center">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Tipe</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Acara</th>
                    <th class="px-4 py-2">Tanggal Mulai</th>
                    <th class="px-4 py-2">Tanggal Selesai</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $index => $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 font-semibold">{{ $item['tipe'] }}</td>
                    <td class="px-4 py-2">{{ $item['nama'] }}</td>
                    <td class="px-4 py-2">{{ $item['acara'] }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item['tanggal_mulai'])->format('d M Y') }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item['tanggal_selesai'])->format('d M Y') }}</td>
                    <td class="px-4 py-2">
                        @php
                            $statusIcon = [
                                'digunakan' => 'fa-box', 
                                'dipinjam' => 'fa-box-open',
                                'pending' => 'fa-clock',
                                'disetujui' => 'fa-thumbs-up',
                                'selesai' => 'fa-thumbs-up',
                                'ditolak' => 'fa-times',
                                'dikembalikan' => 'fa-check-circle'
                                
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm
                            {{ $item['status'] === 'pending' ? 'bg-gray-400' :
                            ($item['status'] === 'digunakan' ? 'bg-blue-500' :
                            ($item['status'] === 'dipinjam' ? 'bg-blue-500' :
                            ($item['status'] === 'disetujui' ? 'bg-orange-600' :
                            ($item['status'] === 'selesai' ? 'bg-green-500' :
                            ($item['status'] === 'dikembalikan' ? 'bg-green-600' : 'bg-red-500'))))) }}">
                            <i class="fa-solid {{ $statusIcon[$item['status']] ?? 'fa-question' }}"></i>
                            {{ ucfirst($item['status']) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                        <div class="flex flex-col items-center space-y-2">
                            <i class="fa-solid fa-box-archive text-4xl text-gray-300"></i>
                            <span>Belum ada riwayat peminjaman</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="sm:hidden space-y-4">
        @forelse($riwayat as $index => $item)
        @php
            $statusIcon = [
                'digunakan' => 'fa-box',
                'dipinjam' => 'fa-box-open',
                'pending' => 'fa-clock',
                'disetujui' => 'fa-thumbs-up',
                'selesai' => 'fa-thumbs-up',
                'ditolak' => 'fa-times',
                'dikembalikan' => 'fa-check-circle'
            ];
            $statusColor = $item['status'] === 'pending' ? 'bg-gray-400' :
                            ($item['status'] === 'digunakan' ? 'bg-blue-500' :
                            ($item['status'] === 'disetujui' ? 'bg-orange-600' :
                            ($item['status'] === 'dipinjam' ? 'bg-blue-500' :
                            ($item['status'] === 'selesai' ? 'bg-green-500' :
                            ($item['status'] === 'dikembalikan' ? 'bg-green-600' : 'bg-red-500')))));
        @endphp
        <div class="border rounded-xl p-4 shadow space-y-2 bg-white">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-gray-700">{{ $item['nama'] }}</span>
                <span class="px-2 py-1 rounded-full text-white text-xs font-semibold {{ $statusColor }}">
                    <i class="fa-solid {{ $statusIcon[$item['status']] }}"></i> {{ ucfirst($item['status']) }}
                </span>
            </div>
            <div class="text-sm space-y-1">
                <p><span class="font-semibold">Tipe:</span> {{ $item['tipe'] }}</p>
                <p><span class="font-semibold">Acara:</span> {{ $item['acara'] }}</p>
                <p><span class="font-semibold">Mulai:</span> {{ \Carbon\Carbon::parse($item['tanggal_mulai'])->format('d M Y') }}</p>
                <p><span class="font-semibold">Selesai:</span> {{ \Carbon\Carbon::parse($item['tanggal_selesai'])->format('d M Y') }}</p>
            </div>
        </div>
        @empty
        <div class="text-center text-gray-500">
            <i class="fa-solid fa-box-archive text-4xl text-gray-300"></i>
            <p>Belum ada riwayat peminjaman</p>
        </div>
        @endforelse
    </div>

</div>
</x-app-layout>