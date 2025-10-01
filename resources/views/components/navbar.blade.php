<div>
  <nav class="bg-white shadow-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-2 rounded-xl shadow-lg group-hover:scale-105 transition-transform duration-200">
                        <i class="fas fa-book-open text-lg"></i>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">PerpustakaanKu</span>
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" type="button" class="text-gray-600 hover:text-blue-600 focus:outline-none transition-colors duration-200 p-2 rounded-lg hover:bg-gray-100">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Desktop Menu Items -->
            <div class="hidden md:flex space-x-1 items-center">
                @auth
                @if (Auth::user()->role == 'admin')
                <!-- Admin Menu -->
                <a href="{{ Route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-tachometer-alt mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Dashboard
                </a>
                <a href="{{ Route('books.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-book mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Data Buku
                </a>
                <a href="{{ Route('loans.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-exchange-alt mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Peminjaman
                </a>
                <a href="{{ Route('members.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-users mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Anggota
                </a>
                <a href="{{ Route('category.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-tags mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Kategori
                </a>
                @else
                <!-- User Menu -->
                <a href="{{ Route('user.dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-home mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Beranda
                </a>
                <a href="{{ Route('user.books') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-book mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Koleksi Buku
                </a>
                <a href="{{ Route('user.history') }}" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-history mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Riwayat
                </a>
                @endif

                <!-- User Dropdown -->
                <div class="relative group ml-2" id="user-dropdown">
                    <button type="button" class="flex items-center px-4 py-2 text-gray-700 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-semibold mr-2 group-hover:scale-110 transition-transform duration-200">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="font-medium">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down ml-2 text-gray-400 group-hover:text-blue-600 transition-colors duration-200"></i>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div class="absolute right-0 top-full mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-2 group-hover:translate-y-0 z-50" id="dropdown-menu">
                        <div class="p-2">
                            @if (Auth::user()->role == 'admin')
                            <a href="{{ Route('admin.dashboard') }}" class="flex items-center px-3 py-2 text-gray-700 hover:bg-blue-50 rounded-lg transition-colors duration-200 group">
                                <i class="fas fa-tachometer-alt mr-2 text-blue-500"></i>
                                Dashboard
                            </a>
                            @else
                            <a href="{{ Route('user.profile') }}" class="flex items-center px-3 py-2 text-gray-700 hover:bg-blue-50 rounded-lg transition-colors duration-200 group">
                                <i class="fas fa-user-circle mr-2 text-green-500"></i>
                                Profil Saya
                            </a>
                            @endif
                            <div class="border-t border-gray-100 my-1"></div>
                            <button type="button" onclick="confirmLogout()" class="flex items-center w-full px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200 group">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
                @endauth    
                
                @guest
                <!-- Guest Menu -->
                <a href="/login" class="flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition-all duration-200 group">
                    <i class="fas fa-sign-in-alt mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Masuk
                </a>
                <a href="/register" class="bg-gradient-to-r from-green-500 to-blue-600 text-white px-6 py-2 rounded-xl hover:from-green-600 hover:to-blue-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center group">
                    <i class="fas fa-user-plus mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                    Daftar
                </a>
                @endguest
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden py-4 space-y-2 border-t border-gray-100">
            @auth
            @if(Auth::user()->role == 'admin')
            <!-- Admin Mobile Menu -->
            <a href="{{ Route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-tachometer-alt mr-3 text-blue-500"></i>
                Dashboard
            </a>
            <a href="{{ Route('books.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-book mr-3 text-green-500"></i>
                Data Buku
            </a>
            <a href="{{ Route('loans.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-exchange-alt mr-3 text-purple-500"></i>
                Peminjaman
            </a>
            <a href="{{ Route('members.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-users mr-3 text-orange-500"></i>
                Anggota
            </a>
            <a href="{{ Route('category.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-tags mr-3 text-indigo-500"></i>
                Kategori
            </a>
            @else
            <!-- User Mobile Menu -->
            <a href="{{ Route('user.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-home mr-3 text-blue-500"></i>
                Beranda
            </a>
            <a href="{{ Route('user.books') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-book mr-3 text-green-500"></i>
                Koleksi Buku
            </a>
            <a href="{{ Route('user.history') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-history mr-3 text-purple-500"></i>
                Riwayat
            </a>
            <a href="{{ Route('user.profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-user-circle mr-3 text-orange-500"></i>
                Profil Saya
            </a>
            @endif
            
            <!-- Mobile Logout -->
            <button type="button" onclick="confirmLogout()" class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-sign-out-alt mr-3"></i>
                Logout
            </button>
            @endauth
            
            @guest
            <!-- Guest Mobile Menu -->
            <a href="/login" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-sign-in-alt mr-3 text-blue-500"></i>
                Masuk
            </a>
            <a href="/register" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-xl transition-all duration-200 group">
                <i class="fas fa-user-plus mr-3 text-green-500"></i>
                Daftar
            </a>
            @endguest
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function (e) {
            e.stopPropagation();
            const menu = document.getElementById('mobile-menu');
            const icon = this.querySelector('i');
            
            menu.classList.toggle('hidden');
            
            if (menu.classList.contains('hidden')) {
                icon.className = 'fas fa-bars text-xl';
            } else {
                icon.className = 'fas fa-times text-xl';
            }
        });

        // User dropdown functionality
        const userDropdown = document.getElementById('user-dropdown');
        const dropdownMenu = document.getElementById('dropdown-menu');
        
        if (userDropdown) {
            // Toggle dropdown on click
            userDropdown.querySelector('button').addEventListener('click', function(e) {
                e.stopPropagation();
                const isVisible = dropdownMenu.classList.contains('opacity-100');
                
                if (isVisible) {
                    hideDropdown();
                } else {
                    showDropdown();
                }
            });

            // Show dropdown function
            function showDropdown() {
                dropdownMenu.classList.remove('opacity-0', 'invisible', 'translate-y-2');
                dropdownMenu.classList.add('opacity-100', 'visible', 'translate-y-0');
            }

            // Hide dropdown function
            function hideDropdown() {
                dropdownMenu.classList.remove('opacity-100', 'visible', 'translate-y-0');
                dropdownMenu.classList.add('opacity-0', 'invisible', 'translate-y-2');
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!userDropdown.contains(event.target)) {
                    hideDropdown();
                }
            });

            // Close dropdown when pressing Escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    hideDropdown();
                }
            });
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileButton = document.getElementById('mobile-menu-button');
            
            if (mobileMenu && !mobileMenu.contains(event.target) && !mobileButton.contains(event.target)) {
                mobileMenu.classList.add('hidden');
                if (mobileButton.querySelector('i')) {
                    mobileButton.querySelector('i').className = 'fas fa-bars text-xl';
                }
            }
        });

        // Logout confirmation
        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: "Anda akan keluar dari sesi saat ini.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                background: '#fff',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl',
                    confirmButton: 'rounded-lg px-6 py-2 font-semibold',
                    cancelButton: 'rounded-lg px-6 py-2 font-semibold'
                },
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/logout";
                }
            });
        }

        // Prevent dropdown from closing when clicking inside
        if (dropdownMenu) {
            dropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    </script>
  </nav>
</div>