<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false }" class="antialiased" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('styles')
</head>
<body class="bg-gray-100 flex">
    {{-- Sidebar --}}
    @include('components.sidebar')

    {{-- Main content --}}
    <div :class="sidebarOpen ? 'blur-sm md:blur-0' : ''" class="flex-1 min-h-screen transition-all duration-300 md:ml-64 ml-0">
        <header class="bg-white shadow mb-6 p-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-semibold text-gray-800">Dashboard</h1>
            </div>
            <div>
                {{-- Placeholder for user profile or menu --}}
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-600 hover:text-gray-800 focus:outline-none md:hidden" aria-label="Toggle sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </header>
        @yield('content')
    </div>


    @yield('scripts') {{-- Ini WAJIB agar script QR code di halaman absensi jalan --}}
</body>
</html>
