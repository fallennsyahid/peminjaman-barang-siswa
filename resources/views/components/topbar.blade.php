<header class="relative z-50 flex items-center justify-between bg-gradient-to-r from-pink-400 via-pink-500 to-pink-600 shadow-2xl p-4 rounded-b-2xl">
    <!-- Tombol toggle untuk mobile -->
    <button class="md:hidden text-white text-2xl hover:text-yellow-300 transition-transform transform hover:scale-110" id="mobileMenuBtn">
        ☰
    </button>

    <!-- Search -->
    <form method="GET" action="{{ route('siswa.index') }}" class="flex-1 max-w-md mx-4">
        <input type="search" name="search" value="{{ request('search') }}"
               placeholder="Cari siswa..."
               class="w-full rounded-lg bg-pink-200/40 border border-pink-300 px-3 py-2 text-pink-900 placeholder-pink-700 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-300 transition-all duration-300 hover:bg-pink-300/50">
    </form>

    <!-- User Menu -->
    <div class="relative z-50">
        <button id="userMenuBtn" 
                class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-xl font-semibold shadow-lg transition transform hover:scale-105">
            {{ Auth::user()->name ?? 'Guest' }}
        </button>
        <div id="userMenuDropdown" 
             class="hidden absolute right-0 mt-2 w-48 bg-gradient-to-br from-pink-400 to-pink-600 text-white 
                    rounded-xl shadow-2xl overflow-hidden z-50 animate-fadeIn">
            <a href="{{ route('profile.edit') }}" 
               class="block px-4 py-2 hover:bg-yellow-400 hover:text-pink-900 transition-all">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="w-full text-left px-4 py-2 hover:bg-yellow-400 hover:text-pink-900 transition-all">Log Out</button>
            </form>
        </div>
    </div>
</header>

<script>
    // Toggle dropdown user menu
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userMenuDropdown = document.getElementById('userMenuDropdown');

    userMenuBtn?.addEventListener('click', () => {
        userMenuDropdown.classList.toggle('hidden');
    });

    // Tutup dropdown kalau klik di luar
    document.addEventListener('click', (e) => {
        if (!userMenuBtn.contains(e.target) && !userMenuDropdown.contains(e.target)) {
            userMenuDropdown.classList.add('hidden');
        }
    });
</script>
