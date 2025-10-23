<aside id="sidebar"
    class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-pink-400 to-pink-600 
              backdrop-blur-md border-r border-pink-500 text-pink-50 transform -translate-x-full md:translate-x-0 
              transition-transform duration-300 shadow-2xl z-40">

    <!-- Header -->
    <div class="flex items-center justify-between p-4 border-b border-pink-500">
        <h2 class="text-xl font-bold tracking-wide text-white">Daftar Siswa</h2>
        <!-- Tombol Close mobile -->
        <button id="closeSidebar"
            class="md:hidden text-white hover:text-yellow-300 transition-transform transform hover:scale-125">
            ✖
        </button>
    </div>

    <!-- Menu -->
    <nav class="p-4 space-y-3">
        <a href="{{ route('dashboard') }}"
            class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                  hover:bg-pink-500/70 hover:pl-6 hover:shadow-lg
                  {{ request()->routeIs('dashboard') ? 'bg-pink-500/80 shadow-md text-white' : '' }}">
            <span class="mr-3"></span> Home
        </a>

        <a href="{{ route('siswa.index') }}"
            class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                  hover:bg-pink-500/70 hover:pl-6 hover:shadow-lg
                  {{ request()->routeIs('siswa.index') ? 'bg-pink-500/80 shadow-md text-white' : '' }}">
            <span class="mr-3"></span> Siswa
        </a>

        <a href="{{ route('inventory.index') }}"
            class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                  hover:bg-pink-500/70 hover:pl-6 hover:shadow-lg
                  {{ request()->routeIs('inventory.index') ? 'bg-pink-500/80 shadow-md text-white' : '' }}">
            <span class="mr-3"></span> Barang
        </a>

        <a href="{{ route('categories.index') }}"
            class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                  hover:bg-pink-500/70 hover:pl-6 hover:shadow-lg
                  {{ request()->routeIs('categories.index') ? 'bg-pink-500/80 shadow-md text-white' : '' }}">
            <span class="mr-3"></span> Category
        </a>
    </nav>
</aside>
