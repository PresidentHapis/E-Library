@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Navigation -->
        <div class="mb-8 fade-in">
            <a href="{{ Route('user.dashboard') }}" class="inline-flex items-center px-4 py-3 bg-white text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md border border-gray-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Profile Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden fade-in" style="animation-delay: 0.1s;">
            <!-- Profile Header -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-8">
                <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6">
                    <div class="relative">
                        <img class="w-28 h-28 rounded-2xl border-4 border-white/80 shadow-xl"
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=667eea&color=fff&size=128&font-size=0.5&bold=true"
                            alt="Profile Avatar">
                        <div class="absolute -bottom-2 -right-2 bg-green-500 text-white p-2 rounded-full shadow-lg">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <div class="text-white text-center md:text-left">
                        <h1 class="text-3xl font-bold mb-2">{{ Auth::user()->name }}</h1>
                        <div class="flex items-center justify-center md:justify-start space-x-4 text-sm text-blue-200">
                            <span class="flex items-center">
                                <i class="fas fa-user-circle mr-1"></i>
                                Anggota Perpustakaan
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                Bergabung {{ Auth::user()->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="p-8">
                <!-- Information Section -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-user-circle text-blue-500 mr-3"></i>
                        Informasi Profil
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-id-card text-purple-500 mr-2"></i>
                                Data Pribadi
                            </h3>
                            
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 text-blue-600 rounded-lg p-2 mr-3">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Nama Lengkap</p>
                                        <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-500 transition-colors duration-200"></i>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <div class="bg-green-100 text-green-600 rounded-lg p-2 mr-3">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Email</p>
                                        <p class="font-semibold text-gray-800">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400 group-hover:text-green-500 transition-colors duration-200"></i>
                            </div>
                        </div>

                        <!-- Account Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                                Informasi Akun
                            </h3>
                            
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <div class="bg-purple-100 text-purple-600 rounded-lg p-2 mr-3">
                                        <i class="fas fa-fingerprint"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">User ID</p>
                                        <p class="font-semibold text-gray-800">#{{ Auth::user()->id }}</p>
                                    </div>
                                </div>
                                <i class="fas fa-copy text-gray-400 group-hover:text-purple-500 transition-colors duration-200 cursor-pointer" onclick="copyToClipboard('{{ Auth::user()->id }}')"></i>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <div class="bg-orange-100 text-orange-600 rounded-lg p-2 mr-3">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Bergabung Sejak</p>
                                        <p class="font-semibold text-gray-800">{{ Auth::user()->created_at->format('d F Y') }}</p>
                                    </div>
                                </div>
                                <i class="fas fa-history text-gray-400 group-hover:text-orange-500 transition-colors duration-200"></i>
                            </div>
                        </div>
                    </div>
                </div>
                    
                  

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-between space-y-4 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ Route('user.profile.edit', Auth::user()->id) }}" 
                       class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                        <i class="fas fa-edit mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                        Edit Profil
                    </a>
                    
                    <button onclick="confirmLogout()" 
                            class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-8 py-3 rounded-xl hover:from-red-600 hover:to-pink-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                        <i class="fas fa-sign-out-alt mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                        Logout
                    </button>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 fade-in" style="animation-delay: 0.2s;">
            <!-- Account Security -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                    Keamanan Akun
                </h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Akun terverifikasi</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope text-blue-500 mr-3"></i>
                        <span>Email terkonfirmasi</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-clock text-yellow-500 mr-3"></i>
                        <span>Sesi aktif</span>
                    </li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-link text-blue-500 mr-3"></i>
                    Tautan Cepat
                </h3>
                <div class="space-y-2">
                    <a href="{{ Route('user.dashboard') }}" class="flex items-center p-3 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                        <i class="fas fa-tachometer-alt mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                    <a href="{{ Route('user.books') }}" class="flex items-center p-3 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                        <i class="fas fa-book mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium">Koleksi Buku</span>
                    </a>
                    <a href="{{ Route('user.history') }}" class="flex items-center p-3 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                        <i class="fas fa-history mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium">Riwayat</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            Swal.fire({
                title: 'Berhasil!',
                text: 'User ID berhasil disalin',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false,
                background: '#fff',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl'
                }
            });
        });
    }

    // Add hover effects to interactive elements
    document.addEventListener('DOMContentLoaded', function() {
        const interactiveCards = document.querySelectorAll('.bg-gray-50');
        interactiveCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>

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
    
    .fade-in {
        animation: fadeIn 0.6s ease-out forwards;
    }
    
    /* Smooth transitions for all interactive elements */
    .bg-gray-50 {
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection