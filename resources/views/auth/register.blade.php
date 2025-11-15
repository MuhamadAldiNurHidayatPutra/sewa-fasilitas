<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="w-full max-w-md text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Daftar</h2>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="username" :value="__('username')" />
                <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('username')" class="mt-2" />
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="nik" :value="__('NIK')" />
                <x-text-input id="nik" class="block mt-1 w-full" type="text" name="nik" :value="old('nik')" required />
                <x-input-error :messages="$errors->get('nik')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="alamat" :value="__('Alamat')" />
            <textarea id="alamat" name="alamat" rows="3"
                class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('alamat') }}</textarea>
            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="no_hp" :value="__('No HP')" />
            <x-text-input id="no_hp" class="block mt-1 w-full" type="text" name="no_hp" :value="old('no_hp')" required />
            <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative flex items-center mt-1">
                <input id="password" name="password" type="password" required
                    class="block w-full rounded-md border-gray-300 shadow-sm pr-12 focus:ring-indigo-500 focus:border-indigo-500"
                    autocomplete="new-password">
                <button type="button" id="togglePassword"
                    class="absolute inset-y-0 right-0 px-2 text-gray-400 hover:text-gray-600">
                    <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19
                            c-4.477 0-8.268-2.943-9.542-7
                            a10.05 10.05 0 011.863-3.09m3.11-2.423
                            A9.969 9.969 0 0112 5
                            c4.477 0 8.268 2.943 9.542 7
                            a10.05 10.05 0 01-1.634 2.805M15 12
                            a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>

                    <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5
                            c4.477 0 8.268 2.943 9.542 7
                            -1.274 4.057-5.065 7-9.542 7
                            -4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div class="relative flex items-center mt-1">
                <input id="password_confirmation" name="password_confirmation" type="password" required
                    class="block w-full rounded-md border-gray-300 shadow-sm pr-12 focus:ring-indigo-500 focus:border-indigo-500"
                    autocomplete="new-password">
                <button type="button" id="togglePasswordConfirm"
                    class="absolute inset-y-0 right-0 px-2 text-gray-400 hover:text-gray-600">
                    <svg id="eyeClosedConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19
                            c-4.477 0-8.268-2.943-9.542-7
                            a10.05 10.05 0 011.863-3.09m3.11-2.423
                            A9.969 9.969 0 0112 5
                            c4.477 0 8.268 2.943 9.542 7
                            a10.05 10.05 0 01-1.634 2.805M15 12
                            a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>

                    <svg id="eyeOpenConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5
                            c4.477 0 8.268 2.943 9.542 7
                            -1.274 4.057-5.065 7-9.542 7
                            -4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4 max-w-md mx-auto"> 
            <div class="text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="underline font-medium text-indigo-600 hover:text-indigo-500">
                    klik disini.
                </a>
            </div>

            <x-primary-button style="background-color:#2563EB; color:white;">
                {{ __('Daftar') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyeClosed = document.querySelector('#eyeClosed');
        const eyeOpen = document.querySelector('#eyeOpen');

        togglePassword.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeClosed.classList.toggle('hidden');
            eyeOpen.classList.toggle('hidden');
        });

        const togglePasswordConfirm = document.querySelector('#togglePasswordConfirm');
        const passwordConfirm = document.querySelector('#password_confirmation');
        const eyeClosedConfirm = document.querySelector('#eyeClosedConfirm');
        const eyeOpenConfirm = document.querySelector('#eyeOpenConfirm');

        togglePasswordConfirm.addEventListener('click', () => {
            const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirm.setAttribute('type', type);
            eyeClosedConfirm.classList.toggle('hidden');
            eyeOpenConfirm.classList.toggle('hidden');
        });
    </script>
</x-guest-layout>