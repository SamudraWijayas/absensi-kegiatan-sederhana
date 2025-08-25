<div>
    <div class="fixed inset-0 bg-black/50 z-20 md:hidden" x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-50" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-50" x-transition:leave-end="opacity-0" style="display: none;"></div>
    <div class="fixed md:w-64 w-56 bg-white h-full z-30 transition-transform duration-300"
        :class="{'-translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen, 'md:translate-x-0': true}">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <img src="{{ asset('storage/assets/logo.png') }}" alt="Foto" class="w-10 h-10 object-contain sm:w-12 sm:h-12">
                <div class="flex flex-col">
                    <span class="font-bold text-sm sm:text-base">Absensi CAI</span>
                    <span class="text-gray-500 text-xs sm:text-sm">Bandar Lampung</span>
                </div>
            </div>

            <button class="md:hidden" @click="sidebarOpen = false" aria-label="Close sidebar">
                ✕
            </button>
        </div>
        <nav class="px-4 py-2 space-y-2 text-sm">
            <a href="/" class="block px-4 py-2 rounded hover:bg-gray-100">Dashboard</a>
            <a href="/list-peserta" class="block px-4 py-2 rounded hover:bg-gray-100">Daftar Peserta</a>
            <a href="/panitia" class="block px-4 py-2 rounded hover:bg-gray-100">Daftar Panitia</a>
            <a href="/sesi" class="block px-4 py-2 rounded hover:bg-gray-100">Tambah Sesi</a>
        </nav>
    </div>
</div>
