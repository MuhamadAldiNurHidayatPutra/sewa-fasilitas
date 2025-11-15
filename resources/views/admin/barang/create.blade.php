<x-app-layout>
    <div class="bg-white shadow-lg rounded-2xl p-6 w-full mx-auto mt-2">
        <h1 class="text-2xl font-bold mb-6">Tambah Barang</h1>

        <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Kode Barang -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Kode Barang</label>
                <input type="text" name="kode_barang" id="kode_barang" placeholder="Masukkan kode barang"
                       value="{{ old('kode_barang') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-400
                              focus:border-blue-400 transition duration-200">
            </div>

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Nama</label>
                <input type="text" name="nama" placeholder="Masukkan nama barang"
                       value="{{ old('nama') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-400
                              focus:border-blue-400 transition duration-200"
                       required>
            </div>

            <!-- Merk / Seri -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Merk / Seri</label>
                <input type="text" name="merk" placeholder="Masukkan merk atau seri barang"
                       value="{{ old('merk') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-400
                              focus:border-blue-400 transition duration-200">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" placeholder="Masukkan deskripsi barang"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                                 focus:outline-none focus:ring-2 focus:ring-blue-400
                                 focus:border-blue-400 transition duration-200"
                          rows="3">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Harga -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Harga (Rp)</label>
                <input type="number" name="harga" placeholder="Masukkan harga barang"
                       value="{{ old('harga') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-400
                              focus:border-blue-400 transition duration-200"
                       min="0">
            </div>

            <!-- Jumlah + Status -->
            <div class="w-full md:flex md:gap-4">
                <div class="w-full md:w-1/2">
                    <label class="block mb-1 font-medium text-gray-700">Jumlah</label>
                    <input type="number" name="jumlah" placeholder="Masukkan jumlah"
                           value="{{ old('jumlah') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-400
                                  focus:border-blue-400 transition duration-200"
                           >
                </div>

                <div class="w-full md:w-1/2 mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-gray-700">Status</label>
                    <select name="status"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-400
                                   focus:border-blue-400 transition duration-200"
                            required>
                        <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="tidak tersedia" {{ old('status') == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                        <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ old('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <!-- Lokasi + Kategori -->
            <div class="w-full md:flex md:gap-4">
                <!-- Lokasi -->
                <div class="w-full md:w-1/2">
                    <label class="block mb-1 font-medium text-gray-700">Lokasi</label>
                    <select id="lokasi" name="lokasi" class="w-full">
                        <option value="">Pilih atau ketik lokasi</option>
                        @foreach($lokasi as $nama)
                            <option value="{{ $nama }}" {{ old('lokasi') == $nama ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kategori -->
                <div class="w-full md:w-1/2 mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-gray-700">Kategori</label>
                    <select id="kategori" name="kategori" class="w-full">
                        <option value="">Pilih atau ketik kategori</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Kondisi + Tahun Pembelian -->
            <div class="w-full md:flex md:gap-4">
                <div class="w-full md:w-1/2">
                    <label class="block mb-1 font-medium text-gray-700">Kondisi</label>
                    <select name="kondisi"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-400
                                   focus:border-blue-400 transition duration-200"
                            required>
                        <option value="baik" {{ old('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak ringan" {{ old('kondisi') == 'rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak berat" {{ old('kondisi') == 'rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                        <option value="sebagian baik" {{ old('kondisi') == 'sebagian baik' ? 'selected' : '' }}>Sebagian Baik</option>
                        <option value="sebagian rusak" {{ old('kondisi') == 'sebagian rusak' ? 'selected' : '' }}>Sebagian Rusak</option>
                    </select>
                </div>

                <div class="w-full md:w-1/2 mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-gray-700">Tahun Pembelian</label>
                    <input type="text" name="tahun_pembelian" placeholder="Misal: 2023"
                           value="{{ old('tahun_pembelian') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-400
                                  focus:border-blue-400 transition duration-200"
                           >
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto (Opsional)</label>
                <input type="file" name="foto" class="w-full border rounded px-3 py-2">
            </div>

            <!-- Tombol -->
            <div class="md:col-span-2 flex justify-end gap-4 mt-6">
                <a href="{{ route('admin.barang.index') }}"
                   class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-2 rounded-full shadow
                          hover:from-gray-600 hover:to-gray-700 transition duration-200">
                    Kembali
                </a>

                <button type="submit"
                        class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-2 rounded-full shadow
                               hover:from-blue-600 hover:to-blue-700 transition duration-200">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <!-- Notifikasi Swal -->
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                html: `{!! implode('<br>', $errors->all()) !!}`,
            });
        </script>
    @endif

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.8/jquery.inputmask.min.js"></script>

    <script>
    $(document).ready(function(){
        $("#kode_barang").inputmask({
            mask: "9.9.9.99.99.99.999",
            placeholder: "_",
            autoUnmask: false,
            showMaskOnHover: false,
            showMaskOnFocus: true,
            clearIncomplete: true
        });
    });
    </script>

    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#lokasi').select2({
            tags: true,  // bisa input manual
            placeholder: "Pilih atau ketik lokasi",
            allowClear: true,
            width: '100%'
        });
    });
    </script> --}}

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#lokasi, #kategori').select2({
            tags: true,
            placeholder: "Pilih atau ketik",
            allowClear: true,
            width: '100%'
        });

        $('.select2-container--default .select2-selection--single').css({
            'height': '2.5rem',
            'line-height': '2.5rem',
            'padding': '0 0.75rem',
            'border-radius': '0.5rem',
            'border': '1px solid #d1d5db'
        });

        $('.select2-container--default .select2-selection--single .select2-selection__rendered').css({
            'line-height': '2.5rem'
        });

        $('.select2-container--default .select2-selection--single .select2-selection__arrow').css({
            'height': '2.5rem',
            'top': '0'
        });
    });
    </script>
</x-app-layout>