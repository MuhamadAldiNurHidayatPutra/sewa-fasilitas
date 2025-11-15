<x-app-layout>
<div class="bg-white shadow-lg rounded-2xl p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-700 mb-6 text-center">Edit Peminjaman Ruangan</h2>

    <form id="formRuangan" action="{{ route('user.peminjamanruangan.update', $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama Ruangan -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Nama Ruangan</label>
            <select name="fasilitas_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                <option value="">-- Pilih Ruangan --</option>
                @foreach($fasilitas as $f)
                <option value="{{ $f->id }}" {{ old('fasilitas_id', $peminjaman->fasilitas_id)==$f->id?'selected':'' }}>
                    {{ $f->nama }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Nama Acara -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Nama Acara</label>
            <input type="text" name="nama_acara" value="{{ old('nama_acara', $peminjaman->nama_acara) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <!-- Kategori -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Kategori</label>
            <select name="kategori_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategori as $k)
                <option value="{{ $k->id }}" {{ old('kategori_id', $peminjaman->kategori_id)==$k->id?'selected':'' }}>
                    {{ $k->nama }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('deskripsi', $peminjaman->deskripsi) }}</textarea>
        </div>

        <!-- Tanggal -->
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $peminjaman->tanggal_mulai) }}" min="{{ date('Y-m-d') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $peminjaman->tanggal_selesai) }}" min="{{ date('Y-m-d') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            </div>
        </div>

        <!-- Fasilitas Tambahan -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Fasilitas Tambahan</label>
            <div id="asset-wrapper" class="space-y-2">
                @foreach($peminjaman->assets as $i => $asset)
                <div class="asset-group border border-gray-200 rounded-2xl p-4 relative bg-gray-50">
                    <button type="button" class="hapus-asset absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full px-2 py-1 text-xs">❌</button>

                    <div class="flex flex-wrap md:flex-nowrap items-center gap-3">
                        <select name="assets[{{ $i }}][asset_id]" class="flex-1 min-w-[180px] border border-gray-300 rounded-xl p-2 asset-select" required>
                            <option value="">-- Pilih Fasilitas --</option>
                            @foreach($assets as $a)
                            <option value="{{ $a->id }}" data-kategori="{{ $a->kategori }}" {{ $a->id == $asset->id ? 'selected' : '' }}>
                                {{ $a->nama }}
                            </option>
                            @endforeach
                        </select>

                        <input type="number" name="assets[{{ $i }}][jumlah]" min="1" max="1" value="{{ $asset->pivot->jumlah }}" class="w-24 text-center border border-gray-300 rounded-xl p-2 jumlah-input" required placeholder="Maks 1">

                        <button type="button" class="bg-green-500 text-white px-3 py-2 rounded-xl hover:bg-green-600 transition filter-btn flex items-center justify-center">
                            <i class="fa-solid fa-filter"></i>
                        </button>
                    </div>
                    <p class="text-red-500 text-sm mt-1 hidden error-msg">Maksimal peminjaman hanya 1</p>
                </div>
                @endforeach
            </div>
            <button type="button" id="btnTambahAsset" class="bg-blue-500 text-white px-3 py-2 rounded-full mt-3 hover:bg-blue-600 transition">
                Tambah Fasilitas
            </button>
        </div>

        <!-- Submit -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('user.peminjamanruangan.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-full shadow">Batal</a>
            <button type="button" id="btnSubmit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2 rounded-full shadow">Simpan</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let index = {{ $peminjaman->assets->count() }};
    const wrapper = document.getElementById('asset-wrapper');
    const btnTambah = document.getElementById('btnTambahAsset');
    const btnSubmit = document.getElementById('btnSubmit');
    const form = document.getElementById('formRuangan');

    // ✅ Tambah fasilitas baru
    btnTambah.addEventListener('click', ()=> {
        const html = `
        <div class="asset-group border border-gray-200 rounded-2xl p-4 relative bg-gray-50">
            <button type="button" class="hapus-asset absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full px-2 py-1 text-xs">❌</button>

            <div class="flex flex-wrap md:flex-nowrap items-center gap-3">
                <select name="assets[${index}][asset_id]" class="flex-1 min-w-[180px] border border-gray-300 rounded-xl p-2 asset-select" required>
                    <option value="">-- Pilih Fasilitas --</option>
                    @foreach($assets as $a)
                    <option value="{{ $a->id }}" data-kategori="{{ $a->kategori }}">
                        {{ $a->nama }}
                    </option>
                    @endforeach
                </select>

                <input type="number" name="assets[${index}][jumlah]" min="1" max="1" value="1" class="w-24 text-center border border-gray-300 rounded-xl p-2 jumlah-input" required placeholder="Maks 1">

                <button type="button" class="bg-green-500 text-white px-3 py-2 rounded-xl hover:bg-green-600 transition filter-btn flex items-center justify-center">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
            <p class="text-red-500 text-sm mt-1 hidden error-msg">Maksimal peminjaman hanya 1</p>
        </div>`;
        wrapper.insertAdjacentHTML('beforeend', html);
        index++;
    });

    // ✅ Hapus fasilitas
    wrapper.addEventListener('click', function(e){
        if(e.target.classList.contains('hapus-asset')){
            const btn = e.target;
            Swal.fire({
                title:"Hapus Fasilitas?",
                text:"Fasilitas ini akan dihapus dari daftar.",
                icon:"warning",
                showCancelButton:true,
                confirmButtonColor:"#d33",
                cancelButtonColor:"#6c757d",
                confirmButtonText:"Ya, hapus",
                cancelButtonText:"Batal"
            }).then(res=>{
                if(res.isConfirmed){ btn.closest('.asset-group').remove(); }
            });
        }
    });

    // ✅ Validasi jumlah max 1
    wrapper.addEventListener('input', function(e){
        if(e.target.classList.contains('jumlah-input')){
            const errorMsg = e.target.closest('.asset-group').querySelector('.error-msg');
            if(parseInt(e.target.value) > 1){
                e.target.value = "";
                e.target.placeholder = "Maks 1";
                errorMsg.classList.remove('hidden');
            } else {
                errorMsg.classList.add('hidden');
            }
        }
    });

    // ✅ Filter kategori (sama seperti create)
    wrapper.addEventListener('click', function(e){
        if(e.target.closest('.filter-btn')){
            const assetSelect = e.target.closest('.asset-group').querySelector('.asset-select');
            if (!assetSelect.dataset.originalOptions) {
                assetSelect.dataset.originalOptions = assetSelect.innerHTML;
            }

            Swal.fire({
                title: 'Filter Kategori Fasilitas',
                html: `
                    <div class="text-left space-y-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                        <select id="filterKategori" class="w-full border rounded-xl p-2">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategoriList as $k)
                                <option value="{{ $k }}">{{ $k }}</option>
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
                    assetSelect.innerHTML = assetSelect.dataset.originalOptions;
                    if (kategori) {
                        Array.from(assetSelect.options).forEach(opt => {
                            const kategoriAttr = opt.getAttribute('data-kategori');
                            if (opt.value !== '' && kategoriAttr !== kategori) {
                                opt.remove();
                            }
                        });
                    }
                },
                preDeny: () => {
                    assetSelect.innerHTML = assetSelect.dataset.originalOptions;
                }
            });
        }
    });

    // ✅ Konfirmasi submit
    btnSubmit.addEventListener('click', async ()=>{
        const tanggalMulai = new Date(document.getElementById('tanggal_mulai').value);
        const tanggalSelesai = new Date(document.getElementById('tanggal_selesai').value);
        if(tanggalSelesai < tanggalMulai){
            Swal.fire({icon:'error',title:'Tanggal tidak valid',text:'Tanggal selesai tidak boleh lebih kecil dari tanggal mulai.'});
            return;
        }
        const result = await Swal.fire({
            title:"Simpan Perubahan?",
            text:"Pastikan semua data sudah benar.",
            icon:"question",
            showCancelButton:true,
            confirmButtonColor:"#3085d6",
            cancelButtonColor:"#6c757d",
            confirmButtonText:"Ya, Simpan",
            cancelButtonText:"Batal"
        });
        if(result.isConfirmed){ form.submit(); }
    });
</script>
</x-app-layout>