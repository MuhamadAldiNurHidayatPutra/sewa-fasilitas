<x-app-layout>
    <div class="bg-white shadow-lg rounded-2xl p-6 w-full mx-auto mt-2">
        <h1 class="text-2xl font-bold mb-6">Edit Barang</h1>

        <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Nama</label>
                <input type="text" name="nama" placeholder="Masukkan nama barang"
                    value="{{ old('nama', $barang->nama) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                           focus:outline-none focus:ring-2 focus:ring-blue-400 
                           focus:border-blue-400 transition duration-200"
                    required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" placeholder="Masukkan deskripsi barang"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                           focus:outline-none focus:ring-2 focus:ring-blue-400 
                           focus:border-blue-400 transition duration-200"
                    rows="4">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
            </div>

            <!-- Jumlah + Status -->
            <div class="w-full md:flex md:gap-4">
                <div class="w-full md:w-1/2">
                    <label class="block mb-1 font-medium text-gray-700">Jumlah</label>
                    <input type="number" name="jumlah" placeholder="Masukkan jumlah"
                        value="{{ old('jumlah', $barang->jumlah) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                               focus:outline-none focus:ring-2 focus:ring-blue-400 
                               focus:border-blue-400 transition duration-200"
                        required min="1">
                </div>

                <div class="w-full md:w-1/2 mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-gray-700">Status</label>
                    <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                               focus:outline-none focus:ring-2 focus:ring-blue-400 
                               focus:border-blue-400 transition duration-200"
                        required>
                        <option value="tersedia" {{ old('status', $barang->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ old('status', $barang->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ old('status', $barang->status) == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="nonaktif" {{ old('status', $barang->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <!-- Lokasi -->
            <div>
                <label class="block mb-1 font-medium text-gray-700">Lokasi</label>
                <input type="text" name="lokasi" placeholder="Masukkan lokasi barang"
                    value="{{ old('lokasi', $barang->lokasi) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                           focus:outline-none focus:ring-2 focus:ring-blue-400 
                           focus:border-blue-400 transition duration-200"
                    required>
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
                        value="{{ old('tahun_pembelian', $barang->tahun_pembelian) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                               focus:outline-none focus:ring-2 focus:ring-blue-400 
                               focus:border-blue-400 transition duration-200"
                        required>
                </div>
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

    <!-- Notifikasi -->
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
</x-app-layout>