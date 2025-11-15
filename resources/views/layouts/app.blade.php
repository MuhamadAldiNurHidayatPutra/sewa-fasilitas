<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ asset('images/logo_ctp2.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net"> 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" x-data="pageLoader()" x-init="init()">

    <!-- Loader -->
    <div x-show="loading" x-cloak class="fixed inset-0 z-[999] flex justify-center items-center bg-black/40 transition-opacity">
        <div class="w-16 h-16 border-4 border-blue-500 border-t-transparent border-b-transparent rounded-full animate-spin"></div>
    </div>

    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen bg-gray-100">

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white overflow-y-auto transform transition-transform duration-300"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
            @include('layouts.sidebar')
        </aside>

        <!-- Overlay (mobile only) -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
             class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden" x-transition.opacity>
        </div>

        <!-- Main content -->
        <div class="flex-1 flex flex-col transition-all duration-300" :class="{ 'ml-64': sidebarOpen }">

            <!-- Header -->
            <div class="sticky top-0 z-30 bg-white flex items-center px-4 py-2 md:ml-64">
                <button @click="sidebarOpen = !sidebarOpen"
                        class="p-2 rounded-lg bg-gray-200 hover:bg-gray-300 transition md:hidden">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="flex-1 ml-4">
                    @include('layouts.navigation')
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1 px-6 pt-4 overflow-y-auto md:ml-64">
                <div class="max-w-7xl mx-auto w-full">
                    {{ $slot }}
                </div>
            </main>

        </div>
    </div>

    <script>
        function pageLoader() {
            return {
                loading: true,
                init() {
                    window.addEventListener('load', () => this.loading = false);
                    document.querySelectorAll('form').forEach(form => {
                        form.addEventListener('submit', () => { this.loading = true; });
                    });
                    const originalFetch = window.fetch;
                    window.fetch = (...args) => {
                        this.loading = true;
                        return originalFetch(...args).finally(() => { this.loading = false; });
                    };
                }
            }
        }
    </script>
</body>
</html>