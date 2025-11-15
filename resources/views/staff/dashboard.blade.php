<x-app-layout>
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    {{-- Status Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-6">
        @php
            $statusCards = [
                ['label'=>'Pending','value'=>$statusCounts['pending'],'color'=>'bg-gray-500','icon'=>'fa-clock','iconBg'=>'bg-gray-600'],
                ['label'=>'Disetujui','value'=>$statusCounts['disetujui'],'color'=>'bg-yellow-500','icon'=>'fa-thumbs-up','iconBg'=>'bg-yellow-600'],
                ['label'=>'Dipinjam','value'=>$statusCounts['dipinjam'],'color'=>'bg-blue-500','icon'=>'fa-box-open','iconBg'=>'bg-blue-600'],
                ['label'=>'Dikembalikan','value'=>$statusCounts['dikembalikan'],'color'=>'bg-green-600','icon'=>'fa-check-circle','iconBg'=>'bg-green-700'],
            ];
        @endphp

        @foreach($statusCards as $card)
            <div class="{{ $card['color'] }} text-white shadow-lg rounded-2xl p-6 flex items-center space-x-4 transform transition duration-300 hover:scale-105">
                <div class="flex-shrink-0 w-16 h-16 rounded-full flex items-center justify-center {{ $card['iconBg'] }} text-white text-2xl">
                    <i class="fas {{ $card['icon'] }}"></i>
                </div>

                <div class="flex-1">
                    <p class="text-white font-medium">{{ $card['label'] }}</p>
                    <h2 class="text-3xl font-bold">{{ $card['value'] }}</h2>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Riwayat Peminjaman --}}
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <h2 class="text-xl font-semibold mb-4">Riwayat Peminjaman</h2>

        {{-- Desktop / tablet --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full table-auto border border-gray-200 text-center text-sm sm:text-base">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Tipe</th>
                        <th class="px-4 py-2">Nama Peminjam</th>
                        <th class="px-4 py-2">Nama Barang/Ruangan</th>
                        <th class="px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPeminjaman as $index => $item)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 font-semibold">{{ $item['tipe'] }}</td>
                        <td class="px-4 py-2">{{ $item['nama_peminjam'] }}</td>
                        <td class="px-4 py-2">{{ $item['nama'] }}</td>
                        <td class="px-4 py-2">
                            @php
                                $statusClasses = [
                                    'pending' => ['bg'=>'bg-gray-500','text'=>'text-white','icon'=>'fa-clock'],
                                    'disetujui' => ['bg'=>'bg-yellow-500','text'=>'text-white','icon'=>'fa-thumbs-up'],
                                    'dipinjam' => ['bg'=>'bg-blue-500','text'=>'text-white','icon'=>'fa-box-open'],
                                    'digunakan' => ['bg'=>'bg-blue-500','text'=>'text-white','icon'=>'fa-box'],
                                    'dikembalikan' => ['bg'=>'bg-green-600','text'=>'text-white','icon'=>'fa-check-circle'],
                                    'selesai' => ['bg' => 'bg-green-600', 'text'=>'text-white','icon' => 'fa-check-circle'],
                                ];
                                $cls = $statusClasses[$item['status']] ?? ['bg'=>'bg-gray-200','text'=>'text-gray-800','icon'=>'fa-question'];
                            @endphp
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold {{ $cls['bg'] }} {{ $cls['text'] }}">
                                <i class="fas {{ $cls['icon'] }}"></i>
                                {{ ucfirst($item['status']) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada riwayat peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile / stacked cards --}}
        <div class="md:hidden flex flex-col gap-4">
            @forelse ($riwayatPeminjaman as $index => $item)
            @php
                $statusClasses = [
                    'pending' => ['bg'=>'bg-gray-500','text'=>'text-white','icon'=>'fa-clock'],
                    'disetujui' => ['bg'=>'bg-yellow-500','text'=>'text-white','icon'=>'fa-thumbs-up'],
                    'dipinjam' => ['bg'=>'bg-blue-500','text'=>'text-white','icon'=>'fa-box-open'],
                    'digunakan' => ['bg'=>'bg-blue-500','text'=>'text-white','icon'=>'fa-box'],
                    'dikembalikan' => ['bg'=>'bg-green-600','text'=>'text-white','icon'=>'fa-check-circle'],
                    'selesai' => ['bg' => 'bg-green-600', 'text'=>'text-white','icon' => 'fa-check-circle'],
                ];
                $cls = $statusClasses[$item['status']] ?? ['bg'=>'bg-gray-200','text'=>'text-gray-800','icon'=>'fa-question'];
            @endphp
            <div class="border rounded-xl p-4 shadow flex flex-col gap-2">
                <div class="flex justify-between items-center">
                    <span class="font-semibold">{{ $item['tipe'] }}</span>
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold {{ $cls['bg'] }} {{ $cls['text'] }}">
                        <i class="fas {{ $cls['icon'] }}"></i>
                        {{ ucfirst($item['status']) }}
                    </span>
                </div>
                <div class="text-gray-700">
                    <p><span class="font-medium">Nama Peminjam:</span> {{ $item['nama_peminjam'] }}</p>
                    <p><span class="font-medium">Barang/Ruangan:</span> {{ $item['nama'] }}</p>
                    <p><span class="font-medium">No:</span> {{ $index + 1 }}</p>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-500 py-6">Belum ada riwayat peminjaman</div>
            @endforelse
        </div>

    </div>
</x-app-layout>