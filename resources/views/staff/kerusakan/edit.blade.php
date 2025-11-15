<x-app-layout>
    <div class="bg-white shadow-lg rounded-2xl p-6 w-full mx-auto mt-2">
        <h2 class="text-2xl font-bold mb-6">Edit Laporan Kerusakan</h2>

        <form action="{{ route('staff.kerusakan.update', $kerusakan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang</label>
                <select name="asset_id" class="w-full border rounded px-3 py-2">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}" {{ $kerusakan->asset_id == $asset->id ? 'selected' : '' }}>{{ $asset->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ruangan</label>
                <select name="fasilitas_id" class="w-full border rounded px-3 py-2">
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach($fasilitas as $f)
                        <option value="{{ $f->id }}" {{ $kerusakan->fasilitas_id == $f->id ? 'selected' : '' }}>{{ $f->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border rounded px-3 py-2" rows="4">{{ old('deskripsi', $kerusakan->deskripsi) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto (Opsional)</label>
                <input type="file" name="foto" class="w-full border rounded px-3 py-2 mb-4">
                @if($kerusakan->foto)
                    <img src="{{ asset('storage/'.$kerusakan->foto) }}" class="mb-2 w-48">
                @endif                
            </div>

            <div class="md:col-span-2 flex justify-end gap-4 mt-6">
                <a href="{{ route('staff.kerusakan.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-2 rounded-full shadow hover:from-gray-600 hover:to-gray-700 transition duration-200">
                    Kembali
                </a>

                <button type="submit"
                    class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>