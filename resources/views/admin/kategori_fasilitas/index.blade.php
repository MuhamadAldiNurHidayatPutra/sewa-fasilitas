<x-app-layout>
<div class="bg-white p-6 rounded-lg shadow">
    <div class="flex items-center gap-2 mb-6">
        <i class="fa-solid fa-layer-group text-purple-400 w-5 h-5"></i>
        <h1 class="text-2xl font-bold text-gray-700 leading-none">Manajemen Kategori</h1>
    </div>

    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <div class="relative flex-1 max-w-sm">
            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input 
                type="text" 
                id="searchKategori" 
                placeholder="Cari kategori..." 
                class="w-full pl-10 pr-3 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200"
                onkeyup="cariKategori()"
            >
        </div>

        <button 
            onclick="tambahKategori()" 
            class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200 inline-block mt-2 md:mt-0">
            <i class="fa-solid fa-plus"></i> Tambah
        </button>
    </div>

    <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100">
            <tr class="bg-gray-100 text-gray-700 text-center">
                <th class="px-4 py-2 border">No</th>
                <th class="px-4 py-2 border">Nama Kategori</th>
                <th class="px-4 py-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori as $index => $k)
            <tr class="hover:bg-gray-50 text-center">
                <td class="px-4 py-2 border">{{ $kategori->firstItem() + $index }}</td>
                <td class="px-4 py-2 border">{{ $k->nama }}</td>
                <td class="px-4 py-2 border flex justify-center gap-2">
                    <button onclick="editKategori({{ $k->id }}, '{{ $k->nama }}')" 
                        class="flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>

                    <button onclick="hapusKategori({{ $k->id }})" 
                        class="flex items-center gap-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105 delete-button">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="py-4 text-gray-500">Belum ada kategori</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $kategori->links() }}
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function tambahKategori() {
        Swal.fire({
            title: 'Tambah Kategori',
            input: 'text',
            inputLabel: 'Nama Kategori',
            inputPlaceholder: 'Masukkan nama kategori...',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            preConfirm: (nama) => {
                if (!nama) {
                    Swal.showValidationMessage('Nama kategori wajib diisi!');
                    return false;
                }
                return fetch("{{ route('admin.kategori_fasilitas.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ nama: nama })
                })
                .then(res => res.json())
                .catch(() => {
                    Swal.showValidationMessage('Gagal simpan kategori');
                });
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Berhasil!', 'Kategori berhasil ditambahkan.', 'success')
                .then(() => location.reload());
            }
        });
    }

    function editKategori(id, namaLama) {
        Swal.fire({
            title: 'Edit Kategori',
            input: 'text',
            inputLabel: 'Nama Kategori',
            inputValue: namaLama,
            showCancelButton: true,
            confirmButtonText: 'Update',
            cancelButtonText: 'Batal',
            preConfirm: (nama) => {
                if (!nama) {
                    Swal.showValidationMessage('Nama kategori wajib diisi!');
                    return false;
                }
                return fetch(`/admin/kategori_fasilitas/${id}`, {
                    method: 'POST', 
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ _method: 'PUT', nama: nama })
                })
                .then(res => res.json())
                .catch(() => {
                    Swal.showValidationMessage('Gagal update kategori');
                });
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Berhasil!', 'Kategori berhasil diupdate.', 'success')
                .then(() => location.reload());
            }
        });
    }

    function hapusKategori(id) {
        Swal.fire({
            title: 'Yakin?',
            text: "Data kategori akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/kategori_fasilitas/${id}`, {
                    method: 'POST', 
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ _method: 'DELETE' })
                })
                .then(res => res.json())
                .then(() => {
                    Swal.fire('Berhasil!', 'Kategori berhasil dihapus.', 'success')
                    .then(() => location.reload());
                })
                .catch(() => {
                    Swal.fire('Error', 'Gagal menghapus kategori.', 'error');
                });
            }
        });
    }

    function cariKategori() {
        const input = document.getElementById('searchKategori').value.toLowerCase();
        const rows = document.querySelectorAll('table tbody tr');

        rows.forEach(row => {
            const nama = row.cells[1].textContent.toLowerCase();
            if (nama.includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
</x-app-layout>