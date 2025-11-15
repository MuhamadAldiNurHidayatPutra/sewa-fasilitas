<div x-show="open" class="fixed inset-0 z-50 flex items-end md:items-center justify-center"
     x-transition.opacity
     @keydown.escape.window="open = false">
    <div class="absolute inset-0 bg-black bg-opacity-50" @click="open = false"></div>

    <div class="bg-white w-full md:max-w-lg rounded-2xl shadow-2xl p-6 relative z-50 max-h-[90vh] overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-y-full md:scale-90 md:opacity-0"
         x-transition:enter-end="translate-y-0 md:scale-100 md:opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-y-0 md:scale-100 md:opacity-100"
         x-transition:leave-end="translate-y-full md:scale-90 md:opacity-0">

        <h2 class="text-2xl font-bold text-gray-800 text-center border-b pb-2 mb-4">Detail Peminjaman Barang</h2>

        <form :action="routeUpdate" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Grid Detail -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <!-- Nama Peminjam -->
                <div>
                    <label class="block font-semibold text-gray-600 mb-1">Nama Peminjam</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.nama_peminjam"></p>
                </div>

                <!-- NIK -->
                <div>
                    <label class="block font-semibold text-gray-600 mb-1">NIK</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.nik ?? '-'"></p>
                </div>

                <!-- No HP -->
                <div>
                    <label class="block font-semibold text-gray-600 mb-1">No HP</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.no_hp ?? '-'"></p>
                </div>

                <!-- Email -->
                <div>
                    <label class="block font-semibold text-gray-600 mb-1">Email</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.email ?? '-'"></p>
                </div>

                <!-- Alamat -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-600 mb-1">Alamat</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.alamat ?? '-'"></p>
                </div>

                <!-- Tanggal Pinjam -->
                <div>
                    <label class="block font-semibold text-gray-600 mb-1">Tanggal Pinjam</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.tanggal_pinjam"></p>
                </div>

                <!-- Tanggal Diterima -->
                <div>
                    <label class="block font-semibold text-gray-600 mb-1">Tanggal Diterima</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.tanggal_diterima ?? '-'"></p>
                </div>

                <!-- Tanggal Kembali -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-600 mb-1">Tanggal Kembali</label>
                    <p class="bg-gray-50 p-2 rounded shadow-inner" x-text="detail.tanggal_kembali ?? '-'"></p>
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-600 mb-1">Status</label>
                    <input type="text" x-model="detail.status" readonly
                           class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                </div>

                <!-- Aset Tambahan -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-600 mb-1">Detail Aset</label>
                    <ul class="list-disc list-inside bg-gray-50 p-2 rounded shadow-inner">
                        <template x-for="asset in detail.assets" :key="asset.nama">
                            <li x-text="asset.nama + ' (Jumlah: ' + asset.jumlah + ')'"></li>
                        </template>
                        <template x-if="!detail.assets || detail.assets.length === 0">
                            <li>Tidak ada aset tambahan</li>
                        </template>
                    </ul>
                </div>

                <!-- Kondisi & Foto Awal -->
                <div class="md:col-span-2 grid grid-cols-2 gap-4 mt-2"
                     x-show="detail.status==='disetujui' || detail.status==='dipinjam' || detail.status==='dikembalikan'">
                    <div>
                        <label class="block font-semibold text-gray-600 mb-1">Kondisi Awal</label>
                        <select name="kondisi_awal" x-model="detail.kondisi_awal"
                                class="w-full border rounded-lg px-3 py-2 bg-gray-50 text-gray-700">
                            <option value="">Pilih kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-600 mb-1">Foto Awal</label>
                        <input type="file" name="foto_awal" class="w-full border rounded-lg px-3 py-2">
                        <template x-if="detail.foto_awal">
                            <button type="button" @click="previewFoto('{{ asset('storage') }}/' + detail.foto_awal, 'Foto Awal')" class="mt-1 text-sm text-blue-500 underline">Lihat Foto Awal</button>
                        </template>
                    </div>
                </div>

                <!-- Kondisi & Foto Akhir -->
                <div class="md:col-span-2 grid grid-cols-2 gap-4 mt-2"
                     x-show="detail.status==='dipinjam' || detail.status==='dikembalikan'">
                    <div>
                        <label class="block font-semibold text-gray-600 mb-1">Kondisi Akhir</label>
                        <select name="kondisi_akhir" x-model="detail.kondisi_akhir"
                                class="w-full border rounded-lg px-3 py-2 bg-gray-50 text-gray-700">
                            <option value="">Pilih kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-600 mb-1">Foto Akhir</label>
                        <input type="file" name="foto_akhir" class="w-full border rounded-lg px-3 py-2">
                        <template x-if="detail.foto_akhir">
                            <button type="button" @click="previewFoto('{{ asset('storage') }}/' + detail.foto_akhir, 'Foto Akhir')" class="mt-1 text-sm text-blue-500 underline">Lihat Foto Akhir</button>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-between mt-6">
                <div class="flex gap-2">
                    <button type="button" name="edit" value="1"
                            x-show="detail.status === 'dipinjam' || detail.status === 'dikembalikan'"
                            @click="editStatus(detail.id)"
                            class="px-4 py-2 text-sm bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg shadow">
                        Edit Status
                    </button>
                </div>

                <div class="flex gap-2">
                    <button type="button" @click="open=false"
                            class="px-4 py-2 text-sm bg-gray-500 hover:bg-gray-600 text-white rounded-lg shadow">
                        Kembali
                    </button>

                    <button type="submit" name="status" value="dipinjam"
                            x-show="detail.status === 'disetujui'"
                            class="px-4 py-2 text-sm bg-green-500 hover:bg-green-600 text-white rounded-lg shadow">
                        Terima
                    </button>

                    <button type="submit" name="status" value="dikembalikan"
                            x-show="detail.status === 'dipinjam'"
                            class="px-4 py-2 text-sm bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow">
                        Selesai
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function previewFoto(url, title) {
        Swal.fire({
            title: title,
            imageUrl: url,
            imageAlt: title,
            confirmButtonText: 'Tutup',
            width: 'auto',
            padding: '1em',
        })
    }

    function editStatus(id) {
        Swal.fire({
            title: 'Pilih status baru',
            input: 'select',
            inputOptions: {
                'disetujui': 'Disetujui',
                'dipinjam': 'Digunakan',
                'dikembalikan': 'Dikembalikan'
            },
            inputPlaceholder: 'Pilih status',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ route('staff.peminjamanbarang.update', ':id') }}`.replace(':id', id);
                form.innerHTML = `
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="${result.value}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>