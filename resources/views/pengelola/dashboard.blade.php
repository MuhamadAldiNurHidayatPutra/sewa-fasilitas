<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>

    {{-- Riwayat Peminjaman --}}
    <div class="bg-white shadow rounded-2xl p-4">
        <h2 class="text-xl font-semibold mb-4">Riwayat Barang</h2>
        <div class="overflow-x-auto hidden sm:block">
            <table class="w-full min-w-[max-content] border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-700 text-center">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Nama Barang</th>
                        <th class="px-4 py-2">Jumlah</th>
                        <th class="px-4 py-2">Lokasi</th>
                        <th class="px-4 py-2">Kondisi</th>
                        <th class="px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $item)
                        @php
                            $statusClasses = match($item->status) {
                                'tersedia' => ['bg'=>'bg-green-500','icon'=>'fa-check'],
                                'dipinjam' => ['bg'=>'bg-orange-500','icon'=>'fa-clock'],
                                'dikembalikan' => ['bg'=>'bg-blue-500','icon'=>'fa-undo'],
                                'nonaktif' => ['bg'=>'bg-red-500','icon'=>'fa-ban'],
                                default => ['bg'=>'bg-gray-400','icon'=>'fa-question'],
                            };

                            $kondisiClasses = match($item->kondisi) {
                                'baik' => ['bg' => 'bg-green-500', 'icon' => 'fa-circle-check'],
                                'sebagian baik' => ['bg' => 'bg-lime-500', 'icon' => 'fa-circle-half-stroke'],
                                'rusak ringan' => ['bg' => 'bg-yellow-400', 'icon' => 'fa-wrench'],
                                'rusak berat' => ['bg' => 'bg-red-600', 'icon' => 'fa-triangle-exclamation'],
                                'sebagian rusak' => ['bg' => 'bg-orange-500', 'icon' => 'fa-circle-exclamation'],
                                'default' => ['bg' => 'bg-gray-400', 'icon' => 'fa-question'],
                            };
                        @endphp
                        <tr class="border-t hover:bg-gray-50 text-center">
                            <td class="px-4 py-2">{{ $index + $barangs->firstItem() }}</td>
                            <td class="px-4 py-2">{{ $item->nama }}</td>
                            <td class="px-4 py-2">{{ $item->jumlah }}</td>
                            <td class="px-4 py-2">{{ $item->lokasi }}</td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm {{ $kondisiClasses['bg'] }}">
                                    <i class="fa-solid {{ $kondisiClasses['icon'] }}"></i>
                                    {{ ucfirst($item->kondisi) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm {{ $statusClasses['bg'] }}">
                                    <i class="fa-solid {{ $statusClasses['icon'] }}"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                                    @if(request('search'))
                                        <span>Tidak ada barang yang cocok dengan pencarian</span>
                                        <span class="font-semibold">{{ request('search') }}</span>
                                    @else
                                        Belum ada data barang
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
            @forelse($barangs as $item)
                @php
                    $statusClasses = match($item->status) {
                        'tersedia' => ['bg'=>'bg-green-500','icon'=>'fa-check'],
                        'dipinjam' => ['bg'=>'bg-orange-500','icon'=>'fa-clock'],
                        'dikembalikan' => ['bg'=>'bg-blue-500','icon'=>'fa-undo'],
                        'nonaktif' => ['bg'=>'bg-red-500','icon'=>'fa-ban'],
                        default => ['bg'=>'bg-gray-400','icon'=>'fa-question'],
                    };
                    $kondisiClasses = match($item->kondisi) {
                        'baik' => ['bg' => 'bg-green-500', 'icon' => 'fa-circle-check'],
                        'sebagian baik' => ['bg' => 'bg-lime-500', 'icon' => 'fa-circle-half-stroke'],
                        'rusak ringan' => ['bg' => 'bg-yellow-400', 'icon' => 'fa-wrench'],
                        'rusak berat' => ['bg' => 'bg-red-600', 'icon' => 'fa-triangle-exclamation'],
                        'sebagian rusak' => ['bg' => 'bg-orange-500', 'icon' => 'fa-circle-exclamation'],
                        'default' => ['bg' => 'bg-gray-400', 'icon' => 'fa-question'],
                    };
                @endphp
                <div class="border rounded-xl p-3 shadow hover:bg-gray-50">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold">{{ $item->nama }}</span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold {{ $statusClasses['bg'] }}">
                            <i class="fa-solid {{ $statusClasses['icon'] }}"></i>
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-700"><span class="font-semibold">Jumlah:</span> {{ $item->jumlah }}</p>
                    <p class="text-sm text-gray-700"><span class="font-semibold">Lokasi:</span> {{ $item->lokasi }}</p>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Belum ada data barang</p>
            @endforelse
        </div>
    </div>
</x-app-layout>