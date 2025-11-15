<x-app-layout>
    <script>
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        };
    </script>

<div x-data="{ open: false, detail: {}, routeUpdate: '' }" class="bg-white shadow-lg rounded-2xl p-6">
    {{-- Header --}}
    <div class="flex items-center gap-2 mb-6">
        <i class="fa-solid fa-triangle-exclamation text-red-400 w-5 h-5"></i>
        <h1 class="text-2xl font-bold text-gray-700 leading-none">Laporan Kerusakan</h1>
    </div>

    {{-- Search --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <form action="{{ route('admin.kerusakan.index') }}" method="GET" class="flex-1 relative md:max-w-xs">
            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kerusakan..."
                class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
        </form>

        <div class="flex gap-2 mt-2 md:mt-0">
            <a href="{{ route('admin.kerusakan.print') }}" target="_blank"
                class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-full shadow">
                <i class="fa-solid fa-print"></i> Print
            </a>

            <a href="{{ route('admin.kerusakan.exportKerusakan') }}" target="_blank"
                class="w-full sm:w-auto bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-full shadow inline-block text-center">
                <i class="fa-solid fa-file-arrow-down"></i> Export
            </a>
        </div>
    </div>

    {{-- Desktop Table --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="w-full border border-gray-200 text-center">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">No</th>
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
                            'diproses'   => ['bg' => 'bg-blue-500', 'icon' => 'fa-spinner fa-spin'],
                            'selesai'    => ['bg' => 'bg-green-500', 'icon' => 'fa-check'],
                        ];
                        $st = $styles[$item->status] ?? ['bg'=>'bg-gray-400','icon'=>'fa-question'];
                        $detailData = [
                            'id' => $item->id,
                            'deskripsi' => $item->deskripsi,
                            'status' => $item->status,
                            'asset' => $item->asset ? ['nama'=>$item->asset->nama] : null,
                            'fasilitas' => $item->fasilitas ? ['nama'=>$item->fasilitas->nama] : null,
                            'foto' => $item->foto,
                            'diperbaiki_oleh' => $item->diperbaiki_oleh,
                        ];
                    @endphp
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $index + $kerusakans->firstItem() }}</td>
                        <td class="px-4 py-2">{{ $item->asset ? $item->asset->nama : ($item->fasilitas ? $item->fasilitas->nama : '-') }}</td>
                        <td class="px-4 py-2">
                            <span class="px-3 py-1 rounded-full text-white {{ $st['bg'] }}">
                                <i class="fa-solid {{ $st['icon'] }} mr-1"></i>
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 flex justify-center gap-2 flex-wrap">
                            <button
                                class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded-full shadow text-sm"
                                @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open = true"
                                data-detail='@json($detailData)'
                                data-route="{{ route('admin.kerusakan.updateStatus', $item->id) }}"
                            >
                                <i class="fa-solid fa-circle-info"></i> Detail
                            </button>

                            <form action="{{ route('admin.kerusakan.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="flex items-center gap-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full text-sm shadow delete-button">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-gray-500">Belum ada laporan kerusakan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $kerusakans->links() }}
        </div>
    </div>

    {{-- Mobile Cards --}}
    <div class="sm:hidden space-y-4">
        @forelse($kerusakans as $item)
            @php
                $st = $styles[$item->status] ?? ['bg'=>'bg-gray-400','icon'=>'fa-question'];
                $detailData = [
                    'id' => $item->id,
                    'deskripsi' => $item->deskripsi,
                    'status' => $item->status,
                    'asset' => $item->asset ? ['nama'=>$item->asset->nama] : null,
                    'fasilitas' => $item->fasilitas ? ['nama'=>$item->fasilitas->nama] : null,
                    'foto' => $item->foto,
                    'diperbaiki_oleh' => $item->diperbaiki_oleh,
                ];
            @endphp
            <div class="border rounded-xl p-4 shadow space-y-2">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-gray-700">
                        {{ $item->asset ? $item->asset->nama : ($item->fasilitas ? $item->fasilitas->nama : '-') }}
                    </span>
                    <span class="px-2 py-1 rounded-full text-white text-xs font-semibold {{ $st['bg'] }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>
                <p class="text-sm">{{ Str::limit($item->deskripsi, 80) }}</p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <button
                        class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded-full shadow text-sm"
                        @click="detail = JSON.parse($el.dataset.detail); routeUpdate = $el.dataset.route; open = true"
                        data-detail='@json($detailData)'
                        data-route="{{ route('admin.kerusakan.updateStatus', $item->id) }}"
                    >
                        <i class="fa-solid fa-circle-info"></i> Detail
                    </button>

                    <form action="{{ route('admin.kerusakan.destroy', $item->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="flex items-center gap-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full text-sm shadow delete-button">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500">
                <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                <p>Belum ada laporan kerusakan</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Detail --}}
    <div
        x-show="open"
        class="fixed inset-0 z-50 flex items-end md:items-center justify-center"
        x-transition.opacity
        @keydown.escape.window="open = false"
    >
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="open = false"></div>
        <div
            class="bg-white w-full md:max-w-lg rounded-t-2xl md:rounded-2xl shadow-lg p-6 relative z-50 overflow-y-auto max-h-[90vh]"
        >
            <h2 class="text-xl font-bold mb-4 text-gray-700">Detail Kerusakan</h2>

            <form class="space-y-4">
                <div x-show="detail.asset">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Nama Barang</label>
                    <input type="text" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700"
                           :value="detail.asset && detail.asset.nama ? detail.asset.nama : '-'">
                </div>

                <div x-show="detail.fasilitas">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Nama Ruangan</label>
                    <input type="text" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700"
                           :value="detail.fasilitas && detail.fasilitas.nama ? detail.fasilitas.nama : '-'">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Deskripsi</label>
                    <textarea x-model="detail.deskripsi" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700"></textarea>
                </div>

                <div x-show="detail.foto">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Foto</label>
                    <img :src="detail.foto ? ('/storage/' + detail.foto) : ''" class="max-w-full rounded-lg" alt="Foto kerusakan">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Status</label>
                    <input type="text" x-model="detail.status" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                </div>

                <div x-show="['diperbaiki','selesai'].includes(detail.status)">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Diperbaiki oleh</label>
                    <input type="text" readonly
                        class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700"
                        :value="detail.diperbaiki_oleh || '-'">
                </div>
            </form>

            <div class="flex justify-between mt-6 flex-wrap gap-2">
                <button
                    @click="updateStatus(detail, routeUpdate)"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-sm">
                    <i class="fa-solid fa-edit mr-1"></i> Edit Status
                </button>

                <button @click="open = false" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg shadow">
                    Kembali
                </button>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert & Delete --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function updateStatus(detail, routeUpdate) {
    Swal.fire({
        title: 'Update Status',
        html: `
            <div class="flex flex-col gap-4">
                <div>
                    <label for="statusSelect" class="block text-sm font-medium text-gray-700">Pilih Status</label>
                    <select id="statusSelect" class="swal2-input !w-full">
                        <option value="diproses" ${detail.status === 'diproses' ? 'selected' : ''}>Diproses</option>
                        <option value="diperbaiki" ${detail.status === 'diperbaiki' ? 'selected' : ''}>Diperbaiki</option>
                        <option value="selesai" ${detail.status === 'selesai' ? 'selected' : ''}>Selesai</option>
                    </select>
                </div>
                <div id="diperbaikiOlehWrapper" style="display:none;">
                    <label for="diperbaikiOleh" class="block text-sm font-medium text-gray-700">Diperbaiki Oleh</label>
                    <input id="diperbaikiOleh" type="text" class="swal2-input !w-full" />
                </div>
            </div>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            const status = document.getElementById('statusSelect').value;
            let diperbaikiOleh = document.getElementById('diperbaikiOleh').value.trim();

            if (status === 'diperbaiki' && !diperbaikiOleh) {
                Swal.showValidationMessage('Harap isi nama teknisi yang memperbaiki');
                return false;
            }

            if (status === 'selesai' && !diperbaikiOleh && detail.diperbaiki_oleh) {
                diperbaikiOleh = detail.diperbaiki_oleh;
            }

            return { status, diperbaiki_oleh: diperbaikiOleh };
        },
        didOpen: () => {
            const statusSelect = document.getElementById('statusSelect');
            const inputWrapper = document.getElementById('diperbaikiOlehWrapper');
            const inputTeknisi = document.getElementById('diperbaikiOleh');

            function toggleTeknisi() {
                if (statusSelect.value === 'diperbaiki') {
                    inputWrapper.style.display = 'block';
                    inputTeknisi.removeAttribute('readonly');
                    inputTeknisi.value = detail.diperbaiki_oleh || '';
                } else if (statusSelect.value === 'selesai') {
                    inputWrapper.style.display = 'block';
                    inputTeknisi.setAttribute('readonly', true);
                    inputTeknisi.value = detail.diperbaiki_oleh || '';
                } else {
                    inputWrapper.style.display = 'none';
                    inputTeknisi.value = '';
                }
            }

            statusSelect.addEventListener('change', toggleTeknisi);
            toggleTeknisi();
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const payload = {
                status: result.value.status,
                diperbaiki_oleh: result.value.diperbaiki_oleh ?? null
            };

            fetch(routeUpdate, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.Laravel.csrfToken
                },
                body: JSON.stringify(payload)
            })
            .then(async res => {
                if (!res.ok) {
                    let text = await res.text();
                    throw new Error(text || 'Server error');
                }
                return res.json();
            })
            .then(data => {
                Swal.fire('Berhasil!', data.message || 'Status berhasil diperbarui', 'success')
                     .then(()=> location.reload());
            })
            .catch(err => {
                console.error('updateStatus error:', err);
                Swal.fire('Error!', 'Terjadi kesalahan saat memperbarui status. Cek console / laravel.log', 'error');
            });
        }
    });
}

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