<x-app-layout>
<div class="bg-white shadow-lg rounded-2xl p-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-700">Riwayat Peminjaman Ruangan</h2>
        <a href="{{ route('user.peminjamanruangan.create') }}"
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
                    <th class="px-4 py-2">Nama Ruangan</th>
                    <th class="px-4 py-2">Tanggal Mulai</th>
                    <th class="px-4 py-2">Tanggal Selesai</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $index => $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2">{{ $item->fasilitas->nama }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}</td>
                    <td class="px-4 py-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm
                            {{ $item->status === 'pending' ? 'bg-gray-400' :
                               ($item->status === 'disetujui' ? 'bg-orange-500' :
                               ($item->status === 'digunakan' ? 'bg-blue-500' :
                               ($item->status === 'selesai' ? 'bg-green-500' : 'bg-red-500'))) }}">
                            <i class="fa-solid
                                {{ $item->status === 'pending' ? 'fa-clock' :
                                    ($item->status === 'disetujui' ? 'fa-thumbs-up' :
                                    ($item->status === 'digunakan' ? 'fa-play' :
                                    ($item->status === 'selesai' ? 'fa-check' : 'fa-times'))) }}"></i>
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2 flex justify-center gap-2">
                        <button onclick="openModal({{ $item->id }})" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-500 hover:to-blue-600 text-white px-3 py-1 rounded-full shadow hover:scale-105 transition">
                            <i class="fa-solid fa-info-circle"></i> Detail
                        </button>

                        @if($item->status === 'pending')
                        <a href="{{ route('user.peminjamanruangan.edit', $item->id) }}" class="bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-white px-3 py-1 rounded-full shadow hover:scale-105 transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>

                        <form action="{{ route('user.peminjamanruangan.destroy', $item->id) }}" method="POST" class="delete-form">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-button bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full shadow hover:scale-105 transition">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        <div class="flex flex-col items-center space-y-2">
                            <i class="fa-solid fa-door-closed text-4xl text-gray-300"></i>
                            <span>Belum ada data peminjaman ruangan</span>  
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
        <div class="bg-gray-50 p-4 rounded-lg shadow space-y-2">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold">{{ $item->fasilitas->nama }}</h3>
                <span class="px-2 py-1 rounded-full text-white text-xs font-semibold
                    {{ $item->status === 'pending' ? 'bg-gray-400' :
                       ($item->status === 'disetujui' ? 'bg-orange-500' :
                       ($item->status === 'digunakan' ? 'bg-blue-500' :
                       ($item->status === 'selesai' ? 'bg-green-500' : 'bg-red-500'))) }}">
                       <i class="fa-solid
                                {{ $item->status === 'pending' ? 'fa-clock' :
                                    ($item->status === 'disetujui' ? 'fa-thumbs-up' :
                                    ($item->status === 'digunakan' ? 'fa-play' :
                                    ($item->status === 'selesai' ? 'fa-check' : 'fa-times'))) }}"></i>
                    {{ ucfirst($item->status) }}
                </span>
            </div>
            <p class="text-sm"><strong>Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</p>
            <p class="text-sm"><strong>Tanggal Selesai:</strong> {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}</p>
            <div class="flex flex-col gap-2 mt-2">
                <button onclick="openModal({{ $item->id }})" class="bg-blue-500 text-white px-3 py-1 rounded shadow w-full">Detail</button>
                @if($item->status === 'pending')
                <a href="{{ route('user.peminjamanruangan.edit', $item->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded shadow w-full text-center">Edit</a>
                <form action="{{ route('user.peminjamanruangan.destroy', $item->id) }}" method="POST" class="delete-form w-full">
                    @csrf @method('DELETE')
                    <button type="submit" class="delete-button bg-red-500 text-white px-3 py-1 rounded shadow w-full">Hapus</button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-gray-500">
            <i class="fa-solid fa-door-closed text-4xl text-gray-300"></i>
            <p>Belum ada data peminjaman ruangan</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">{{ $peminjamans->links() }}</div>

    {{-- Modal Semua --}}
    @foreach($peminjamans as $item)
    <div id="modal-{{ $item->id }}" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 overflow-auto">
        <div class="bg-white rounded-2xl shadow-lg w-full sm:max-w-2xl p-4 sm:p-6 opacity-0 transition-opacity duration-300 max-h-[90vh] overflow-y-auto">
            <h3 class="text-2xl font-bold mb-4 text-center">Detail Peminjaman Ruangan</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Nama Ruangan</label>
                    <input type="text" value="{{ $item->fasilitas->nama }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Acara</label>
                    <input type="text" value="{{ $item->nama_acara }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <input type="text" value="{{ $item->kategori->nama ?? '-' }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ $item->deskripsi }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="text" value="{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                    <input type="text" value="{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <input type="text" value="{{ ucfirst($item->status) }}" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Fasilitas Tambahan</label>
                    @if($item->assets->count())
                    <div class="mt-1 grid grid-cols-1 sm:grid-cols-2 gap-2 border border-gray-200 rounded-lg p-2">
                        @foreach($item->assets as $asset)
                        <div class="flex justify-between bg-gray-50 p-2 rounded">
                            <span>{{ $asset->nama }}</span>
                            <span class="font-semibold">{{ $asset->pivot->jumlah }}</span>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="mt-1 text-gray-500">Tidak ada fasilitas tambahan</p>
                    @endif
                </div>
            </div>
            <div class="flex justify-end mt-6">
                <button type="button" onclick="closeModal({{ $item->id }})" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-lg shadow transition">Kembali</button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
    function openModal(id){
        const modal = document.getElementById('modal-'+id);
        const content = modal.querySelector('div');
        modal.classList.remove('hidden'); modal.classList.add('flex');
        setTimeout(()=>content.classList.add('opacity-100'),10);
    }
    function closeModal(id){
        const modal = document.getElementById('modal-'+id);
        const content = modal.querySelector('div');
        content.classList.remove('opacity-100');
        setTimeout(()=>{modal.classList.add('hidden'); modal.classList.remove('flex');},300);
    }

    document.querySelectorAll('.delete-button').forEach(button=>{
        button.addEventListener('click',function(e){
            e.preventDefault();
            Swal.fire({
                title:'Yakin ingin menghapus?',
                text:"Data ruangan akan dihapus permanen!",
                icon:'warning',
                showCancelButton:true,
                confirmButtonColor:'#d33',
                cancelButtonColor:'#3085d6',
                confirmButtonText:'Hapus',
                cancelButtonText:'Batal'
            }).then((result)=>{
                if(result.isConfirmed){ this.closest('form').submit(); }
            });
        });
    });

    @if(session('success'))
    Swal.fire({icon:'success',title:'Berhasil!',text:'{{ session("success") }}',timer:2000,showConfirmButton:false});
    @endif
</script>
</x-app-layout>
