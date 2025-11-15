<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white shadow-lg rounded-2xl p-6 space-y-6">

            <h2 class="text-2xl font-bold text-gray-700">Detail Laporan Kerusakan</h2>

            {{-- User --}}
            <div class="flex flex-col">
                <label class="text-gray-600 font-medium mb-1">User</label>
                <input type="text" readonly value="{{ $kerusakan->user->name ?? '-' }}"
                    class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>

            {{-- Asset --}}
            <div class="flex flex-col">
                <label class="text-gray-600 font-medium mb-1">Asset</label>
                <input type="text" readonly value="{{ $kerusakan->asset ? $kerusakan->asset->nama : '-' }}"
                    class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>

            {{-- Fasilitas --}}
            <div class="flex flex-col">
                <label class="text-gray-600 font-medium mb-1">Fasilitas</label>
                <input type="text" readonly value="{{ $kerusakan->fasilitas ? $kerusakan->fasilitas->nama : '-' }}"
                    class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>

            {{-- Deskripsi --}}
            <div class="flex flex-col">
                <label class="text-gray-600 font-medium mb-1">Deskripsi</label>
                <textarea readonly class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">{{ $kerusakan->deskripsi }}</textarea>
            </div>

            {{-- Status --}}
            <div class="flex flex-col">
                <label class="text-gray-600 font-medium mb-1">Status</label>
                <input type="text" readonly value="{{ $kerusakan->status ?? '-' }}"
                    class="w-full border rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
            </div>

            {{-- Foto --}}
            @if($kerusakan->foto)
                <div class="flex flex-col">
                    <label class="text-gray-600 font-medium mb-1">Foto</label>
                    <img src="{{ asset('storage/'.$kerusakan->foto) }}" class="max-w-full rounded-lg shadow-md">
                </div>
            @endif

            {{-- Tombol Kembali --}}
            <div class="mt-4">
                <a href="{{ route('staff.kerusakan.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow">
                   Kembali
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
