<x-app-layout>
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <!-- Header -->
        <div class="flex items-center gap-2 mb-6">
            <i class="fa-solid fa-box text-green-400 w-5 h-5"></i>
            <h1 class="text-2xl font-bold text-gray-700 leading-none">Manajemen Barang</h1>
        </div>

        <!-- Search + Filter + Buttons -->
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <form action="{{ route('admin.barang.index') }}" method="GET" class="flex-1 relative md:max-w-xs">
                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
                    class="w-full pl-10 pr-10 py-2 rounded-full border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">

                <button type="button" id="btnFilter" 
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </form>

            <div class="flex flex-col sm:flex-row gap-2 mt-2 md:mt-0">
                <a href="{{ route('admin.barang.create') }}"
                    class="w-full sm:w-auto bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200 inline-block text-center">
                    <i class="fa-solid fa-plus"></i> Tambah
                </a>

                <a href="{{ route('admin.barang.print') }}" target="_blank"
                    class="w-full sm:w-auto bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-full shadow text-center">
                    <i class="fa-solid fa-print"></i> Print
                </a>

                <a href="{{ route('admin.barang.exportKategori') }}" target="_blank"
                    class="w-full sm:w-auto bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-full shadow text-center">                 
                    <i class="fa-solid fa-file-arrow-down"></i> Export
                </a>

                <button id="btnImport"
                    class="w-full sm:w-auto bg-purple-500 hover:bg-purple-600 text-white px-5 py-2 rounded-full shadow text-center">
                    <i class="fa-solid fa-file-import"></i> Import
                </button>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="overflow-x-auto hidden sm:block">
            <table class="w-full min-w-[max-content] border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-700 text-center">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Nama Barang</th>
                        <th class="px-4 py-2">Jumlah</th>
                        <th class="px-4 py-2">Stok</th>
                        <th class="px-4 py-2">Lokasi</th>
                        <th class="px-4 py-2">Kondisi</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $item)
                        @php
                            $statusClasses = match($item->status) {
                                'tersedia' => ['bg'=>'bg-green-500','icon'=>'fa-check'],
                                'tidak tersedia' => ['bg' => 'bg-gray-700', 'icon' => 'fa-circle-xmark'],
                                'dipinjam' => ['bg'=>'bg-orange-500','icon'=>'fa-clock'],
                                'dikembalikan' => ['bg'=>'bg-blue-500','icon'=>'fa-undo'],
                                'nonaktif' => ['bg'=>'bg-red-500','icon'=>'fa-ban'],
                                default => ['bg'=>'bg-gray-400','icon'=>'fa-question'],
                            };

                            $kondisiClasses = match($item->kondisi) {
                                'baik' => ['bg' => 'bg-green-500', 'icon' => 'fa-circle-check'],
                                'sebagian baik' => ['bg' => 'bg-lime-500', 'icon' => 'fa-circle-half-stroke'],
                                'rusak ringan' => ['bg' => 'bg-yellow-400', 'icon' => 'fa-wrench'],
                                'rusak berat' => ['bg' => 'bg-red-600', 'icon' => 'fa-triangle-exclamation'],
                                'sebagian rusak' => ['bg' => 'bg-orange-500', 'icon' => 'fa-circle-exclamation'],
                                'default' => ['bg' => 'bg-gray-400', 'icon' => 'fa-question'],
                            };
                        @endphp
                        <tr class="border-t hover:bg-gray-50 text-center">
                            <td class="px-4 py-2">{{ $index + $barangs->firstItem() }}</td>
                            <td class="px-4 py-2">{{ $item->nama }}</td>
                            <td class="px-4 py-2">{{ $item->jumlah }}</td>
                            <td class="px-4 py-2">{{ $item->stok }}</td>
                            <td class="px-4 py-2">{{ $item->lokasi }}</td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm {{ $kondisiClasses['bg'] }}">
                                    <i class="fa-solid {{ $kondisiClasses['icon'] }}"></i>
                                    {{ ucfirst($item->kondisi) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold shadow-sm {{ $statusClasses['bg'] }}">
                                    <i class="fa-solid {{ $statusClasses['icon'] }}"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex flex-col sm:flex-row justify-center gap-2">
                                    <button type="button"
                                            class="flex items-center gap-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105 detail-button"
                                            data-barang='@json($item)'>
                                        <i class="fa-solid fa-circle-info"></i> Detail
                                    </button>

                                    <a href="{{ route('admin.barang.edit', $item->id) }}"
                                       class="flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105">
                                       <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.barang.destroy', $item->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="flex items-center gap-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-full text-sm shadow transition transform hover:scale-105 delete-button">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada data barang</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="sm:hidden space-y-3">
            @forelse($barangs as $item)
                @php
                    $statusClasses = match($item->status) {
                        'tersedia' => ['bg'=>'bg-green-500','icon'=>'fa-check'],
                        'tidak tersedia' => ['bg' => 'bg-gray-700', 'icon' => 'fa-circle-xmark'],
                        'dipinjam' => ['bg'=>'bg-orange-500','icon'=>'fa-clock'],
                        'dikembalikan' => ['bg'=>'bg-blue-500','icon'=>'fa-undo'],
                        'nonaktif' => ['bg'=>'bg-red-500','icon'=>'fa-ban'],
                        default => ['bg'=>'bg-gray-400','icon'=>'fa-question'],
                    };
                    $kondisiClasses = match($item->kondisi) {
                        'baik' => ['bg' => 'bg-green-500', 'icon' => 'fa-circle-check'],
                        'sebagian baik' => ['bg' => 'bg-lime-500', 'icon' => 'fa-circle-half-stroke'],
                        'rusak ringan' => ['bg' => 'bg-yellow-400', 'icon' => 'fa-wrench'],
                        'rusak berat' => ['bg' => 'bg-red-600', 'icon' => 'fa-triangle-exclamation'],
                        'sebagian rusak' => ['bg' => 'bg-orange-500', 'icon' => 'fa-circle-exclamation'],
                        'default' => ['bg' => 'bg-gray-400', 'icon' => 'fa-question'],
                    };
                @endphp
                <div class="border rounded-xl p-3 shadow hover:bg-gray-50">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold">{{ $item->nama }}</span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-sm font-semibold {{ $statusClasses['bg'] }}">
                            <i class="fa-solid {{ $statusClasses['icon'] }}"></i>
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-700"><span class="font-semibold">Jumlah:</span> {{ $item->jumlah }}</p>
                    <p class="text-sm text-gray-700"><span class="font-semibold">Stok:</span> {{ $item->stok }}</p>
                    <p class="text-sm text-gray-700"><span class="font-semibold">Lokasi:</span> {{ $item->lokasi }}</p>
                    <div class="flex justify-start gap-2 mt-2">
                        <button type="button"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-full text-sm shadow detail-button"
                                data-barang='@json($item)'>
                            Detail
                        </button>
                        <a href="{{ route('admin.barang.edit', $item->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-full text-sm shadow">Edit</a>
                        <form action="{{ route('admin.barang.destroy', $item->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-full text-sm shadow delete-button">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Belum ada data barang</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $barangs->links() }}
        </div>
    </div>

    <!-- Modal detail -->
    <div id="detailModal"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 overflow-y-auto p-4">
        <div
            class="bg-white rounded-2xl w-full max-w-2xl mx-auto shadow-lg p-6 sm:p-8 space-y-4 max-h-[90vh] overflow-y-auto">
            <h2 class="text-xl font-bold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-blue-500"></i> Detail Barang
            </h2>

            <div id="fotoWrapper" class="flex justify-center mb-4">
                <img id="detail_foto" src="" alt="Foto Barang" 
                    class="w-40 h-40 object-cover rounded-lg shadow border border-gray-200">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach(['kode_barang','nama','merk','deskripsi','jumlah','stok','tahun_pembelian','harga','kategori','lokasi','kondisi','status'] as $field)
                    <div>
                        <label class="block text-sm font-semibold text-gray-600">{{ ucfirst(str_replace('_',' ',$field)) }}</label>
                        <input type="text" id="detail_{{ $field }}" class="w-full p-2 border rounded-lg bg-gray-100" readonly>
                    </div>
                @endforeach
            </div>

            <div id="peminjamInfo" class="hidden mt-4">
                <h3 class="font-semibold mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-user-clock text-blue-500"></i>
                    Peminjam Terbaru
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-gray-200 rounded-lg text-center">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-1">Nama User</th>
                                <th class="px-3 py-1">Tanggal Pinjam</th>
                                <th class="px-3 py-1">Tanggal Kembali</th>
                                <th class="px-3 py-1">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td id="peminjam_nama" class="px-3 py-1"></td>
                                <td id="peminjam_tgl_pinjam" class="px-3 py-1"></td>
                                <td id="peminjam_tgl_kembali" class="px-3 py-1"></td>
                                <td>
                                    <button id="btnDetailUser"
                                        class="hidden bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded-full shadow">
                                        <i class="fa-solid fa-user"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button id="closeDetail"
                    class="px-5 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg w-full sm:w-auto">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Detail User -->
    <div id="userDetailModal"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 overflow-y-auto p-4">
        <div class="bg-white rounded-2xl w-full max-w-md mx-auto shadow-lg p-6 sm:p-8 space-y-4">
            <h2 class="text-xl font-bold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-user text-blue-500"></i> Detail User
            </h2>

            <div class="space-y-3">
                @foreach(['name' => 'Nama Lengkap', 'username' => 'Username', 'email' => 'Email', 'nik' => 'NIK', 'no_hp' => 'Nomor HP', 'alamat' => 'Alamat', 'role' => 'Role'] as $key => $label)
                    <div>
                        <label class="block text-sm font-semibold text-gray-600">{{ $label }}</label>
                        <input type="text" id="user_detail_{{ $key }}" class="w-full p-2 border rounded-lg bg-gray-100" readonly>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end mt-6">
                <button id="closeUserDetail"
                    class="px-5 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg w-full sm:w-auto">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Import -->
    <div id="importModal"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl w-full max-w-md mx-auto shadow-lg p-6 sm:p-8">
            <h2 class="text-xl font-bold mb-4 text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-file-import text-purple-500"></i> Import Data Excel
            </h2>
            <form id="importForm" action="{{ route('admin.barang.import') }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                    class="block w-full border rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200">

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" id="cancelImport"
                        class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold w-full sm:w-auto">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-purple-500 hover:bg-purple-600 text-white font-semibold w-full sm:w-auto">Import</button>
                </div>
            </form>
        </div>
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

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session("error") }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>       
        // Import Modal
        const btnImport = document.getElementById('btnImport');
        const importModal = document.getElementById('importModal');
        const cancelImport = document.getElementById('cancelImport');

        btnImport.addEventListener('click', () => {
            importModal.classList.remove('hidden');
            importModal.classList.add('flex');
        });

        cancelImport.addEventListener('click', () => {
            importModal.classList.add('hidden');
            importModal.classList.remove('flex');
        });

        // Delete confirmation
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

        // Detail Modal
        const detailModal = document.getElementById('detailModal');
        const closeDetail = document.getElementById('closeDetail');
        const userDetailModal = document.getElementById('userDetailModal');
        const closeUserDetail = document.getElementById('closeUserDetail');
        const btnDetailUser = document.getElementById('btnDetailUser');

        document.querySelectorAll('.detail-button').forEach(button => {
            button.addEventListener('click', function () {
                const barang = JSON.parse(this.dataset.barang);

                // Isi data barang ke modal
                for (const key in barang) {
                    const input = document.getElementById('detail_' + key);
                    if (input) input.value = barang[key] ?? '-';
                }

                // Tampilkan foto jika ada
                const fotoWrapper = document.getElementById('fotoWrapper');
                const fotoEl = document.getElementById('detail_foto');

                if (barang.foto && barang.foto !== '') {
                    fotoEl.src = '/' + barang.foto; 
                    fotoWrapper.classList.remove('hidden');
                } else {
                    fotoWrapper.classList.add('hidden');
                    fotoEl.src = 'https://via.placeholder.com/150?text=Tidak+Ada+Foto';
                }

                // Ambil data peminjaman & user
                const peminjamanDetail = barang.peminjaman_terbaru;
                const peminjaman = peminjamanDetail?.peminjaman ?? null;
                const peminjamDiv = document.getElementById('peminjamInfo');

                if (peminjaman && peminjaman.user) {
                    document.getElementById('peminjam_nama').textContent = peminjaman.user.name || '-';
                    document.getElementById('peminjam_tgl_pinjam').textContent = peminjaman.tanggal_pinjam ?? '-';
                    document.getElementById('peminjam_tgl_kembali').textContent = peminjaman.tanggal_kembali ?? '-';
                    peminjamDiv.classList.remove('hidden');
                    btnDetailUser.classList.remove('hidden');

                    // Tombol detail user
                    btnDetailUser.onclick = () => {
                        const user = peminjaman.user;
                        for (const key of ['name','username','email','nik','no_hp','alamat','role']) {
                            const input = document.getElementById('user_detail_' + key);
                            if (input) input.value = user[key] ?? '-';
                        }
                        userDetailModal.classList.remove('hidden');
                        userDetailModal.classList.add('flex');
                    };
                } else {
                    peminjamDiv.classList.add('hidden');
                    btnDetailUser.classList.add('hidden');
                }

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');
            });
        });

        closeDetail.addEventListener('click', () => {
            detailModal.classList.add('hidden');
            detailModal.classList.remove('flex');
        });

        // Modal Detail User
        closeUserDetail.addEventListener('click', () => {
            userDetailModal.classList.add('hidden');
            userDetailModal.classList.remove('flex');
        });

        // Filter
        document.getElementById('btnFilter').addEventListener('click', function () {
            Swal.fire({
                title: 'Filter Barang',
                html: `
                    <form id="filterForm" action="{{ route('admin.barang.index') }}" method="GET" class="text-left space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Lokasi</label>
                            <select name="lokasi" class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 py-2 px-3">
                                <option value="">-- Semua Lokasi --</option>
                                @foreach($lokasiList as $lokasi)
                                    <option value="{{ $lokasi }}" {{ request('lokasi') == $lokasi ? 'selected' : '' }}>
                                        {{ $lokasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                            <select name="kategori" class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 py-2 px-3">
                                <option value="">-- Semua Kategori --</option>
                                @foreach($kategoriList as $kategori)
                                    <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    </form>
                `,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: 'Terapkan',
                cancelButtonText: 'Batal',
                denyButtonText: 'Reset',
                customClass: {
                    confirmButton: 'bg-purple-500 hover:bg-purple-600 text-white px-5 py-2 rounded-lg shadow font-semibold',
                    cancelButton: 'bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-lg shadow font-semibold',
                    denyButton: 'bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg shadow font-semibold'
                },
                preConfirm: () => {
                    document.getElementById('filterForm').submit();
                }
            }).then((result) => {
                if (result.isDenied) {
                    window.location.href = "{{ route('admin.barang.index') }}";
                }
            });
        });
    </script>
</x-app-layout>