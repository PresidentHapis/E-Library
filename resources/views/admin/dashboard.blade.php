<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    
    @include('components.navbar')

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="mb-10 fade-in">
            <div class="flex items-center justify-between">
                <div>
                    
                    <p class="text-gray-600 text-lg">
                        Kelola sistem perpustakaan dengan mudah dan efisien melalui dashboard admin.
                    </p>
                </div>
                
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 fade-in" style="animation-delay: 0.1s;">
            <!-- Total Buku -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 card-hover group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Buku</p>
                        <h2 class="text-4xl font-bold text-gray-800">{{ $book }}</h2>
                        <p class="text-xs text-gray-400 mt-1">Koleksi tersedia</p>
                    </div>
                    <div class="bg-blue-50 text-blue-600 rounded-xl p-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                        <span>+5% dari bulan lalu</span>
                    </div>
                </div>
            </div>

            <!-- Total Anggota -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 card-hover group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Anggota</p>
                        <h2 class="text-4xl font-bold text-gray-800">{{ $member }}</h2>
                        <p class="text-xs text-gray-400 mt-1">Anggota terdaftar</p>
                    </div>
                    <div class="bg-green-50 text-green-600 rounded-xl p-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                        <span>+12 anggota baru</span>
                    </div>
                </div>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 card-hover group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Peminjaman Aktif</p>
                        <h2 class="text-4xl font-bold text-gray-800">{{ $load }}</h2>
                        <p class="text-xs text-gray-400 mt-1">Sedang dipinjam</p>
                    </div>
                    <div class="bg-yellow-50 text-yellow-600 rounded-xl p-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-exchange-alt text-2xl"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-clock text-yellow-500 mr-1"></i>
                        <span>{{ $load }} perlu pengembalian</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Grid -->
        <div class="fade-in" style="animation-delay: 0.2s;">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-3"></i>
                Akses Cepat
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Kelola Buku -->
                <a href="{{ Route('books.index') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 card-hover group relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-3xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Kelola Buku</h3>
                        <p class="text-blue-100 text-sm">Tambah, edit, dan kelola koleksi buku</p>
                    </div>
                   
                    <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>

                <!-- Kategori -->
                <a href="{{ Route('category.index') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 card-hover group relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-3xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-tags"></i>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Kategori</h3>
                        <p class="text-purple-100 text-sm">Kelola kategori dan genre buku</p>
                    </div>
                    <div class="absolute bottom-4 right-4 opacity-20">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>

                <!-- Kelola Members -->
                <a href="{{ Route('members.index') }}" class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-2xl p-6 card-hover group relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-3xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Kelola Members</h3>
                        <p class="text-green-100 text-sm">Kelola data anggota perpustakaan</p>
                    </div>
                   
                    <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>

                <!-- Kelola Peminjaman -->
                <a href="{{ Route('loans.index') }}" class="bg-gradient-to-br from-yellow-500 to-orange-500 text-white rounded-2xl p-6 card-hover group relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-3xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <h3 class="font-semibold text-lg mb-2">Kelola Peminjaman</h3>
                        <p class="text-yellow-100 text-sm">Kelola proses peminjaman dan pengembalian</p>
                    </div>
                   
                    <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="mt-12 fade-in" style="animation-delay: 0.3s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-history text-purple-500 mr-3"></i>
                        Aktivitas Terbaru
                    </h2>
                    <a href="#" class="text-purple-600 hover:text-purple-500 font-medium text-sm">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <div class="space-y-4">
                    <!-- Activity Item 1 -->
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                        <div class="bg-blue-100 text-blue-600 rounded-lg p-3 mr-4">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">Buku baru ditambahkan</p>
                            <p class="text-sm text-gray-500">"Pemrograman Laravel" telah ditambahkan ke koleksi</p>
                        </div>
                        <span class="text-sm text-gray-400">2 jam lalu</span>
                    </div>

                    <!-- Activity Item 2 -->
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                        <div class="bg-green-100 text-green-600 rounded-lg p-3 mr-4">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">Anggota baru bergabung</p>
                            <p class="text-sm text-gray-500">Ahmad Rizki mendaftar sebagai anggota</p>
                        </div>
                        <span class="text-sm text-gray-400">5 jam lalu</span>
                    </div>

                    <!-- Activity Item 3 -->
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                        <div class="bg-yellow-100 text-yellow-600 rounded-lg p-3 mr-4">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">Peminjaman buku</p>
                            <p class="text-sm text-gray-500">Siti Nurhaliza meminjam "Design Patterns"</p>
                        </div>
                        <span class="text-sm text-gray-400">1 hari lalu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add click effects to cards
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach(card => {
                card.addEventListener('mousedown', function() {
                    this.style.transform = 'translateY(-2px) scale(0.98)';
                });
                
                card.addEventListener('mouseup', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Animate statistics counters (optional - if you want counting animation)
            const counters = document.querySelectorAll('.text-4xl');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 30);
            });
        });
    </script>
</body>
</html>