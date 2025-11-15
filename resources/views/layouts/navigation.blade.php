<nav x-data="{ open: false }" class="border-b border-gray-100 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center">
            
            <!-- Profile Dropdown -->
            <div class="ml-auto flex items-center">
                <x-dropdown align="right" width="48" class="mr-3">
                    <x-slot name="trigger">
                        <button class="flex items-center focus:outline-none">
                            <div class="flex items-center space-x-3">
                                <!-- Foto Profil / Icon -->
                                <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center overflow-hidden">
                                    @if(Auth::user()->profile_photo_path ?? false)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" 
                                             alt="{{ Auth::user()->name }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" 
                                             class="h-6 w-6 text-gray-600" 
                                             fill="none" 
                                             viewBox="0 0 24 24" 
                                             stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                  d="M5.121 17.804A9.969 9.969 0 0112 15c2.21 0 4.236.72 5.879 1.922M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    @endif
                                </div>

                                <!-- Nama Pengguna -->
                                <span class="font-medium text-gray-800">
                                    {{ Auth::user()->name }}
                                </span>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                         this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
