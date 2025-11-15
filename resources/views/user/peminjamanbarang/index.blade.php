<x-app-layout>
<div class="bg-white shadow-lg rounded-2xl p-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-700">Riwayat Peminjaman Barang</h2>
        <a href="{{ route('user.peminjamanbarang.create') }}"
            class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200 inline-block mt-2 md:mt-0">
            <i class="fa-solid fa-plus"></i> Tambah
        </a>
    </div>

    {{-- Desktop Table --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg shadow-sm text-center">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Barang</th>
                    <th class="px-4 py-2">Jumlah</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $index => $item)
                @php 
                    $details = $item->details;
                    $total = $details->count();
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2">
                        @if($total > 0)
                            {{ $details->first()->asset->nama }}
                            @if($total > 1)
                                <span class="text-gray-500 text-sm">+ {{ $total - 1 }} lainnya</span>
                            @endif
                        @else
                            <span class="text-gray-400 italic">Tidak ada barang</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $details->sum('jumlah') }}</td>
                    <td class="px-4 py-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm
                            {{ $item->status === 'pending' ? 'bg-gray-400' :
                            ($item->status === 'disetujui' ? 'bg-orange-500' : 
                            ($item->status === 'dipinjam' ? 'bg-blue-500' : 
                            ($item->status === 'selesai' ? 'bg-green-500' : 
                            ($item->status === 'dikembalikan' ? 'bg-green-600' : 'bg-red-500')))) }}">
                            <i class="fa-solid 
                                {{ $item->status === 'pending' ? 'fa-clock' : 
                                ($item->status === 'disetujui' ? 'fa-hourglass-half' : 
                                ($item->status === 'dipinjam' ? 'fa-box-open' : 
                                ($item->status === 'dikembalikan' ? 'fa-check-circle' :
                                ($item->status === 'selesai' ? 'fa-check' : 'fa-times')))) }}">
                            </i>
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2 flex justify-center gap-2">
                        <button onclick="openModal({{ $item->id }})"
                            class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-500 hover:to-blue-600 text-white px-3 py-1 rounded-full shadow hover:scale-105 transition">
                            <i class="fa-solid fa-info-circle"></i> Detail
                        </button>
                        @if($item->status === 'pending')
                        <a href="{{ route('user.peminjamanbarang.edit', $item->id) }}"
                            class="bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-white px-3 py-1 rounded-full shadow hover:scale-105 transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <form action="{{ route('user.peminjamanbarang.destroy', $item->id) }}" method="POST" class="delete-form">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="delete-button bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full shadow hover:scale-105 transition">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>

                {{-- Modal --}}
                <div id="modal-{{ $item->id }}" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 overflow-auto">
                    <div class="modal-content bg-white rounded-2xl shadow-lg w-full max-w-2xl p-4 sm:p-6 opacity-0 transition-opacity duration-300 max-h-[90vh] overflow-y-auto">
                        <h3 class="text-2xl font-bold mb-6 text-center">Detail Peminjaman Barang</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Barang</label>
                                <ul class="mt-1 bg-gray-50 p-3 rounded border">
                                    @foreach($item->details as $detail)
                                    <li class="flex justify-between">
                                        <span>{{ $detail->asset->nama }}</span>
                                        <span class="font-semibold">{{ $detail->jumlah }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                                <input type="text" value="{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Kembali</label>
                                <input type="text" value="{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <input type="text" value="{{ ucfirst($item->status) }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>
                        <div class="flex justify-end mt-6">
                            <button type="button" onclick="closeModal({{ $item->id }})"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-lg shadow transition">
                                Kembali
                            </button>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                        <div class="flex flex-col items-center space-y-2">
                            <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                            <span>Belum ada data peminjaman barang</span>  
                        </div>                            
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="sm:hidden space-y-4">
        @forelse($peminjamans as $item)
        @php 
            $details = $item->details;
            $total = $details->count();
        @endphp
        <div class="bg-gray-50 p-4 rounded-lg shadow space-y-2">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold">{{ $details->first()->asset->nama ?? '-' }} @if($total>1)<span class="text-gray-500 text-sm">+{{ $total-1 }} lainnya</span>@endif</h3>
                <span class="px-2 py-1 rounded-full text-white text-xs font-semibold
                    {{ $item->status === 'pending' ? 'bg-gray-400' :
                       ($item->status === 'disetujui' ? 'bg-orange-500' :
                       ($item->status === 'dipinjam' ? 'fa-box-open' : 
                       ($item->status === 'selesai' ? 'bg-green-500' : 'bg-red-500'))) }}">
                    {{ ucfirst($item->status) }}
                </span>
            </div>
            <p class="text-sm"><strong>Jumlah:</strong> {{ $details->sum('jumlah') }}</p>
            <div class="flex flex-col gap-2 mt-2">
                <button onclick="openModal({{ $item->id }})" class="bg-blue-500 text-white px-3 py-1 rounded shadow w-full">Detail</button>
                @if($item->status === 'pending')
                <a href="{{ route('user.peminjamanbarang.edit', $item->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded shadow w-full text-center">Edit</a>
                <form action="{{ route('user.peminjamanbarang.destroy', $item->id) }}" method="POST" class="delete-form w-full">
                    @csrf @method('DELETE')
                    <button type="submit" class="delete-button bg-red-500 text-white px-3 py-1 rounded shadow w-full">Hapus</button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-gray-500">
            <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
            <p>Belum ada data peminjaman barang</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $peminjamans->links() }}
    </div>
</div>

<script>
function openModal(id) {
    const modal = document.getElementById('modal-' + id);
    const content = modal.querySelector('.modal-content');
    modal.classList.remove('hidden');
    modal.classList.add('flex'); 
    setTimeout(() => content.classList.add('opacity-100'), 10); 
}

function closeModal(id) {
    const modal = document.getElementById('modal-' + id);
    const content = modal.querySelector('.modal-content');
    content.classList.remove('opacity-100');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.delete-button').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data barang akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.closest('form').submit();
            }
        })
    });
});
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session("success") }}',
    timer: 2000,
    showConfirmButton: false
});
@endif
</script>
</x-app-layout>