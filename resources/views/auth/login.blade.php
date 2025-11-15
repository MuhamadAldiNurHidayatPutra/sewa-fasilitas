<x-guest-layout>
    @once
    @if($errors->any())
        <script>
            @foreach ($errors->all() as $error)
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: '{{ $error }}',
                    timer: 2500,
                    showConfirmButton: false
                });
            @endforeach
        </script>
    @endif

    @if(session('register_success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Register Berhasil!',
                text: '{{ session("register_success") }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
    @endonce

    @if(session('register_success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Register Berhasil!',
            text: '{{ session("register_success") }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif

    <form method="POST" action="{{ route('login') }}" class="w-full max-w-md mx-auto p-4">
    @csrf
    <div class="w-full text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Login</h2>
    </div>

    <div class="mb-4">
        <label for="login" class="block text-sm font-medium text-gray-700">Email atau Username</label>
        <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <x-input-error :messages="$errors->get('login')" class="mt-2" />
    </div>

    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <div class="relative flex items-center mt-1">
            <input id="password" name="password" type="password" required
                class="block w-full rounded-md border-gray-300 shadow-sm pr-12 focus:ring-indigo-500 focus:border-indigo-500">
            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 px-2 text-gray-400 hover:text-gray-600">
                <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 011.863-3.09m3.11-2.423A9.969 9.969 0 0112 5c4.477 0 8.268 2.943 9.542 7a10.05 10.05 0 01-1.634 2.805M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
            <label for="remember" class="ml-2 block text-sm text-gray-900">Remember me</label>
        </div>
        <div class="text-sm">
            <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Lupa password?</a>
        </div>
    </div>

    <button type="submit" style="background-color:#2563EB; color:white;" class="w-full py-2 px-4 border border-transparent text-sm font-medium rounded-md hover:opacity-90">
        Log In
    </button>

    <div class="mt-4 text-center">
        <a href="{{ route('welcome') }}" 
           class="inline-block px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition">
            Kembali
        </a>
    </div>

    <div class="mt-3 text-center text-sm text-gray-600">Belum punya akun? 
        <a href="{{ route('register') }}" class="underline font-medium text-indigo-600 hover:text-indigo-500">Daftar sekarang</a>
    </div>
</form>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyeOpen = document.querySelector('#eyeOpen');
        const eyeClosed = document.querySelector('#eyeClosed');

        togglePassword.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeOpen.classList.toggle('hidden');
            eyeClosed.classList.toggle('hidden');
        });
    </script>
</x-guest-layout>