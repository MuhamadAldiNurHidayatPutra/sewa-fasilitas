<x-app-layout>
    <div class="bg-white p-6 rounded-lg shadow max-w-lg mx-auto">
        <h2 class="text-xl font-bold mb-4">Tambah Kategori</h2>
        <form action="{{ route('admin.kategori_fasilitas.store') }}" method="POST">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Kategori</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('nama') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
            <div class="mt-4 flex justify-end">
                <a href="{{ route('admin.kategori_fasilitas.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg mr-2">Batal</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>