<x-app-layout>
    <div class="max-w-full mx-auto p-6 bg-white rounded-xl shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-gray-700 flex items-center gap-2">
            <i class="fa fa-edit text-yellow-500"></i> Edit User
        </h1>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-lg px-3 py-2" />
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Username --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full border rounded-lg px-3 py-2" />
                @error('username') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-lg px-3 py-2" />
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">Role</label>
                <select name="role" class="w-full border rounded-lg px-3 py-2">
                    <option value="admin" {{ old('role', $user->role)=='admin'?'selected':'' }}>Admin</option>
                    <option value="staff" {{ old('role', $user->role)=='staff'?'selected':'' }}>Staff</option>
                    <option value="user" {{ old('role', $user->role)=='user'?'selected':'' }}>User</option>
                    <option value="pengelola" {{ old('role', $user->role)=='pengelola'?'selected':'' }}>Pengelola</option>
                </select>
                @error('role') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">Password <small>(kosongkan jika tidak diubah)</small></label>
                <input type="password" name="password" class="w-full border rounded-lg px-3 py-2" />
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full border rounded-lg px-3 py-2" />
            </div>

            {{-- NIK --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">NIK</label>
                <input type="text" name="nik" value="{{ old('nik', $user->nik) }}" class="w-full border rounded-lg px-3 py-2" />
                @error('nik') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- No HP --}}
            <div>
                <label class="block text-sm font-medium text-gray-600">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full border rounded-lg px-3 py-2" />
                @error('no_hp') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Alamat --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-600">Alamat</label>
                <textarea name="alamat" class="w-full border rounded-lg px-3 py-2">{{ old('alamat', $user->alamat) }}</textarea>
                @error('alamat') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tombol --}}
            <div class="md:col-span-2 flex justify-end gap-4 mt-6">
                <a href="{{ route('admin.users.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-2 rounded-full shadow hover:from-gray-600 hover:to-gray-700 transition duration-200">
                    Kembali
                </a>
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-2 rounded-full shadow hover:from-blue-600 hover:to-blue-700 transition duration-200">
                    Simpan
                </button>
            </div>
        </form>

        {{-- SweetAlert2 --}}
        @if(session('success'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')) });
            </script>
        @endif
    </div>
</x-app-layout>