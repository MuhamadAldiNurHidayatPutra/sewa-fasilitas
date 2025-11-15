<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white flex flex-col">
    <div class="h-16 flex items-center justify-center border-b border-gray-700">
        <span class="text-xl font-bold text-yellow-500">CIMAHI <span class="text-white">Techno</span> <span class="text-yellow-500">Park</span></span>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase mb-2">Main</p>
            <a href="
                @if(Auth::user()->role === 'admin')
                    {{ route('admin.dashboard') }}
                @elseif(Auth::user()->role === 'pengelola')
                    {{ route('pengelola.dashboard') }}
                @elseif(Auth::user()->role === 'staff')
                    {{ route('staff.dashboard') }}
                @else
                    {{ route('user.dashboard') }}
                @endif
            " class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                <i class="fa-solid fa-gauge-high text-blue-400 w-5 h-5"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div>
            @if(Auth::user()->role === 'admin')
            <p class="text-xs font-semibold text-gray-400 uppercase mb-2">Manajemen Asset</p>
                <a href="{{ route('admin.fasilitas.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-building text-blue-400 w-5 h-5"></i>
                    <span>Ruangan</span>
                </a>            
                <a href="{{ route('admin.barang.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-box text-green-400 w-5 h-5"></i>
                    <span>Barang</span>
                </a>
            @endif

            @if(Auth::user()->role === 'pengelola')
            <p class="text-xs font-semibold text-gray-400 uppercase mb-2">Manajemen Asset</p>           
                <a href="{{ route('pengelola.barang.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-box text-green-400 w-5 h-5"></i>
                    <span>Barang</span>
                </a>
            @endif
        </div>

        <div>
            @if(Auth::user()->role === 'admin')
            <p class="text-xs font-semibold text-gray-400 uppercase mb-2">Daftar Peminjaman Asset</p>           
                <a href="{{ route('admin.peminjamanruangan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-door-open text-blue-400 w-5 h-5"></i>
                    <span>Ruangan</span>
                </a>
                <a href="{{ route('admin.peminjamanbarang.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-box-open text-green-400 w-5 h-5"></i>
                    <span>Barang</span>
                </a>
            @endif
        </div>

        <div>            
            @if(Auth::user()->role === 'staff')
            <p class="text-xs font-semibold text-gray-400 uppercase mb-2">Peminjaman Asset</p>
                <a href="{{ route('staff.peminjamanruangan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-door-open text-blue-400 w-5 h-5"></i>
                    <span>Ruangan</span>
                </a>
                <a href="{{ route('staff.peminjamanbarang.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-box-open text-green-400 w-5 h-5"></i>
                    <span>Barang</span>
                </a>
            @endif
        </div>

        <div>            
            @if(Auth::user()->role === 'user')
            <p class="text-xs font-semibold text-gray-400 uppercase mb-2">Peminjaman Asset</p>
                <a href="{{ route('user.peminjamanruangan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-door-open text-blue-400 w-5 h-5"></i>
                    <span>Ruangan</span>
                </a>
                <a href="{{ route('user.peminjamanbarang.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-box-open text-green-400 w-5 h-5"></i>
                    <span>Barang</span>
                </a>
            @endif
        </div>

        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase mb-2">Manajemen Sistem</p>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.kategori_fasilitas.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-layer-group text-purple-400 w-5 h-5"></i>
                    <span>Kategori Peminjaman</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-user-gear text-yellow-400 w-5 h-5"></i>
                    <span>Daftar User</span>
                </a>

                <a href="{{ route('admin.kerusakan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-triangle-exclamation text-red-400 w-5 h-5"></i>
                    <span>Daftar Kerusakan</span>
                </a>
            @endif

            @if(Auth::user()->role === 'staff')
                <a href="{{ route('staff.kerusakan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-triangle-exclamation text-red-400 w-5 h-5"></i>
                    <span>Laporan Kerusakan</span>
                </a>
            @endif
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                <i class="fa-solid fa-gear text-gray-400 w-5 h-5"></i>
                <span>Settings</span>
            </a>
        </div>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="px-4 py-2 mt-auto">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 text-left">
            <i class="fa-solid fa-right-from-bracket text-red-500 w-5 h-5"></i>
            <span>Logout</span>
        </button>
    </form>
</aside>
