<x-app-layout>
    <div class="bg-white shadow-lg rounded-2xl p-6 w-full mx-auto mt-2">
        <h1 class="text-2xl font-bold mb-6">Edit Ruangan</h1>

        <form action="{{ route('admin.fasilitas.update', $fasilitas->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-1 font-medium text-gray-700">Nama</label>
                <input type="text" name="nama" placeholder="Masukkan nama fasilitas"
                    value="{{ old('nama', $fasilitas->nama) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200"
                    required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" placeholder="Masukkan deskripsi fasilitas"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200"
                    rows="4">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
            </div>

            <div class="w-full md:flex md:gap-4">
                <div class="w-full md:w-1/2">
                    <label class="block mb-1 font-medium text-gray-700">Kapasitas</label>
                    <input type="number" name="kapasitas" placeholder="Masukkan kapasitas"
                        value="{{ old('kapasitas', $fasilitas->kapasitas) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200"
                        required min="1">
                </div>

                <div class="w-full md:w-1/2 mt-4 md:mt-0">
                <label class="block mb-1 font-medium text-gray-700">Status</label>
                    <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">
                        <option value="tersedia" {{ (old('status', $fasilitas->status) == 'tersedia') ? 'selected' : '' }}>Tersedia</option>
                        <option value="digunakan" {{ (old('status', $fasilitas->status) == 'digunakan') ? 'selected' : '' }}>Digunakan</option>
                        <option value="tidak tersedia" {{ (old('status', $fasilitas->status) == 'tidak tersedia') ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>
            </div>

            <div class="md:col-span-2 flex justify-end gap-4 mt-6">
                <a href="{{ route('admin.fasilitas.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-2 rounded-full shadow hover:from-gray-600 hover:to-gray-700 transition duration-200">
                    Kembali
                </a>
                <button type="submit"
                    class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200">
                    Simpan
                </button>
            </div>
        </form>
    </div>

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