<x-app-layout>
    <div class="bg-white shadow-lg rounded-2xl p-6 max-w-lg mx-auto">
        <h2 class="text-2xl font-bold mb-6 text-gray-700">Detail Peminjaman</h2>

        <div class="space-y-3">
            <p><strong>Nama Peminjam:</strong> {{ $peminjaman->user->name }}</p>
            <p><strong>Nama Barang:</strong> {{ $peminjaman->barang->nama }}</p>
            <p><strong>Jumlah:</strong> {{ $peminjaman->jumlah }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam }}</p>
            <p><strong>Tanggal Kembali:</strong> {{ $peminjaman->tanggal_kembali ?? '-' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($peminjaman->status) }}</p>
        </div>

        <div class="mt-6">
            <a href="{{ route('user.peminjaman.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-full">Kembali</a>
        </div>
    </div>
</x-app-layout>