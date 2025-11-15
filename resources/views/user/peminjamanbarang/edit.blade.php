<x-app-layout>
<div class="bg-gray-100 min-h-screen py-6">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-3xl p-10">
        <h2 class="text-2xl font-bold mb-8 text-gray-800 text-center">Edit Peminjaman Barang</h2>

        <form id="formEditPeminjaman" action="{{ route('user.peminjamanbarang.update', $peminjaman->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div id="barang-wrapper" class="space-y-4">
                @foreach($peminjaman->details as $i => $detail)
                    <div class="barang-group border border-gray-200 rounded-2xl p-4 relative">
                        <button type="button" class="hapus-barang absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full px-2 py-1 text-xs">❌</button>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Barang</label>
                        <div class="flex gap-2">
                            <select name="barangs[{{ $i }}][asset_id]" class="w-full border rounded-xl p-2 barang-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}" 
                                            data-kategori="{{ $barang->kategori }}"
                                            {{ $barang->id == $detail->asset_id ? 'selected' : '' }}>
                                        {{ $barang->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="bg-blue-500 text-white px-3 rounded-xl hover:bg-blue-600 transition filter-btn">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                        </div>

                        <label class="block text-sm font-semibold text-gray-700 mt-3 mb-2">Jumlah</label>
                        <input type="number" name="barangs[{{ $i }}][jumlah]" value="{{ $detail->jumlah }}" min="1" max="1" placeholder="Maks peminjaman 1" class="w-full border rounded-xl p-2 jumlah-input" required>
                        <p class="text-red-500 text-sm mt-1 hidden error-jumlah">Jumlah peminjaman maksimal hanya 1</p>
                    </div>
                @endforeach
            </div>

            <button type="button" id="btnTambahBarang" class="bg-blue-500 text-white px-3 py-2 rounded-full shadow hover:bg-blue-600 transition">
                Tambah Barang
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" class="w-full border rounded-xl p-2" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}" class="w-full border rounded-xl p-2" required>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('user.peminjamanbarang.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-full shadow transition">
                    Batal
                </a>
                <button type="button" id="btnSubmit" class="btn-submit bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-5 py-2 rounded-full shadow transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('jumlah-input')) {
            const error = e.target.closest('.barang-group').querySelector('.error-jumlah');
            if (parseInt(e.target.value) > 1) {
                e.target.value = "";
                error.classList.remove('hidden');
            } else {
                error.classList.add('hidden');
            }
        }
    });

    let index = {{ $peminjaman->details->count() }};
    const wrapper = document.getElementById('barang-wrapper');
    const btnTambah = document.getElementById('btnTambahBarang');
    const btnSubmit = document.getElementById('btnSubmit');
    const form = document.getElementById('formEditPeminjaman');

    document.querySelectorAll('#barang-wrapper .barang-group').forEach((el, i) => {
        const btnHapus = el.querySelector('.hapus-barang');
        if(i === 0){
            btnHapus.style.display = 'none';
        }
    });

    btnTambah.addEventListener('click', () => {
        const html = `
        <div class="barang-group border border-gray-200 rounded-2xl p-4 relative">
            <button type="button" class="hapus-barang absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full px-2 py-1 text-xs">❌</button>

            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Barang</label>
            <div class="flex gap-2">
                <select name="barangs[${index}][asset_id]" class="w-full border rounded-xl p-2 barang-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}" data-kategori="{{ $barang->kategori }}">{{ $barang->nama }}</option>
                    @endforeach
                </select>
                <button type="button" class="bg-blue-500 text-white px-3 rounded-xl hover:bg-blue-600 transition filter-btn">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>

            <label class="block text-sm font-semibold text-gray-700 mt-3 mb-2">Jumlah</label>
            <input type="number" name="barangs[${index}][jumlah]" min="1" max="1" placeholder="Maks peminjaman 1" class="w-full border rounded-xl p-2 jumlah-input" required>
            <p class="text-red-500 text-sm mt-1 hidden error-jumlah">Jumlah peminjaman maksimal hanya 1</p>
        </div>`;
        wrapper.insertAdjacentHTML('beforeend', html);
        index++;
    });

    wrapper.addEventListener('click', function(e){
        if(e.target && e.target.classList.contains('hapus-barang')){
            const button = e.target;
            Swal.fire({
                title: "Hapus Barang?",
                text: "Barang ini akan dihapus dari daftar.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Ya, hapus",
                cancelButtonText: "Batal"
            }).then((result) => {
                if(result.isConfirmed){
                    button.closest('.barang-group').remove();
                }
            });
        }

        // 🔹 Filter kategori SweetAlert
        if(e.target.closest('.filter-btn')){
            const barangSelect = e.target.closest('.barang-group').querySelector('.barang-select');

            if (!barangSelect.dataset.originalOptions) {
                barangSelect.dataset.originalOptions = barangSelect.innerHTML;
            }

            Swal.fire({
                title: 'Filter Kategori Barang',
                html: `
                    <div class="text-left space-y-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                        <select id="filterKategori" class="w-full border rounded-xl p-2">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategoriList as $kategori)
                                <option value="{{ $kategori }}">{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                `,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: 'Terapkan',
                denyButtonText: 'Reset',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3085d6',
                denyButtonColor: '#6c757d',
                cancelButtonColor: '#6c757d',
                preConfirm: () => {
                    const kategori = document.getElementById('filterKategori').value;
                    barangSelect.innerHTML = barangSelect.dataset.originalOptions;
                    if (kategori) {
                        Array.from(barangSelect.options).forEach(opt => {
                            const kategoriAttr = opt.getAttribute('data-kategori');
                            if (opt.value !== '' && kategoriAttr !== kategori) {
                                opt.remove();
                            }
                        });
                    }
                },
                preDeny: () => {
                    barangSelect.innerHTML = barangSelect.dataset.originalOptions;
                }
            });
        }
    });

    btnSubmit.addEventListener('click', async () => {
        const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
        const tanggalKembali = document.getElementById('tanggal_kembali').value;

        if (new Date(tanggalKembali) < new Date(tanggalPinjam)) {
            Swal.fire({
                icon: 'error',
                title: 'Tanggal tidak valid',
                text: 'Tanggal kembali tidak boleh lebih kecil dari tanggal pinjam.'
            });
            return;
        }

        const result = await Swal.fire({
            title: "Update Peminjaman?",
            text: "Pastikan data sudah benar.",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, Update",
            cancelButtonText: "Batal"
        });

        if(result.isConfirmed){
            form.submit();
        }
    });
</script>
</x-app-layout>