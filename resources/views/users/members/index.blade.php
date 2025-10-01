@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Navigation -->
        <div class="mb-8 fade-in">
            <a href="{{ Route('user.dashboard') }}" class="inline-flex items-center px-4 py-3 bg-white text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md border border-gray-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Success & Error Messages -->
        @if (session('success'))
        <div id="success-message" class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-8 shadow-sm transition-all duration-300 transform translate-y-0 opacity-100 fade-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="hideMessage('success-message')" class="text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div id="error-message" class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-8 shadow-sm transition-all duration-300 transform translate-y-0 opacity-100 fade-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button onclick="hideMessage('error-message')" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        <!-- Main Content -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden fade-in" style="animation-delay: 0.1s;">
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="bg-white/20 text-white rounded-2xl p-3 mr-4">
                        <i class="fas fa-id-card text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Profil Member</h1>
                        <p class="text-blue-100">Kelola informasi profil anggota perpustakaan</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                @if ($member)
                <!-- Existing Member Profile -->
                <div class="space-y-6">
                    <!-- Profile Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="flex items-center p-4 bg-blue-50 rounded-xl">
                            <div class="bg-blue-100 text-blue-600 rounded-lg p-3 mr-4">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Nama Member</p>
                                <p class="font-semibold text-gray-800">{{ $member->name }}</p>
                            </div>
                        </div>

                        <div class="flex items-center p-4 bg-green-50 rounded-xl">
                            <div class="bg-green-100 text-green-600 rounded-lg p-3 mr-4">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Nomor Telepon</p>
                                <p class="font-semibold text-gray-800">{{ $member->phone }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mb-6">
                        <div class="flex items-center p-4 bg-purple-50 rounded-xl">
                            <div class="bg-purple-100 text-purple-600 rounded-lg p-3 mr-4">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-500 mb-1">Alamat</p>
                                <p class="font-semibold text-gray-800">{{ $member->address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="bg-gray-100 text-gray-600 rounded-lg p-3 inline-flex mb-2">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <p class="text-sm text-gray-500">Terdaftar Sejak</p>
                            <p class="font-semibold text-gray-800">{{ $member->created_at->format('d M Y') }}</p>
                        </div>
                        
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="bg-gray-100 text-gray-600 rounded-lg p-3 inline-flex mb-2">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                            <p class="text-sm text-gray-500">Terakhir Diperbarui</p>
                            <p class="font-semibold text-gray-800">{{ $member->updated_at->format('d M Y') }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200">
                        <a href="{{ Route('user.members.edit', $member->id) }}" 
                           class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                            <i class="fas fa-edit mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                            Edit Profil
                        </a>
                        
                        <button type="button" onclick="confirmDelete({{ $member->id }}, '{{ $member->name }}')" 
                                class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-8 py-3 rounded-xl hover:from-red-600 hover:to-pink-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                            <i class="fas fa-trash mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                            Hapus Profil
                        </button>
                    </div>
                </div>
                @else
                <!-- Registration Form -->
                <div class="space-y-6">
                    <!-- Error Messages -->
                    @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            <span class="font-medium">Perhatikan error berikut:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ Route('user.members.store') }}" class="space-y-6">
                        @csrf

                        <!-- Name Field -->
                        <div class="space-y-2">
                                <i class="fas fa-user text-blue-500 mr-2"></i>
                                Nama Lengkap
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    name="name" 
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                    placeholder="Masukkan nama lengkap Anda"
                                    required
                                    value="{{ old('name') }}"
                                >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-id-card text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Address Field -->
                        <div class="space-y-2">
                                <i class="fas fa-map-marker-alt text-green-500 mr-2"></i>
                                Alamat Lengkap
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <textarea 
                                    name="address" 
                                    rows="3"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none"
                                    placeholder="Masukkan alamat lengkap Anda"
                                    required
                                >{{ old('address') }}</textarea>
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none">
                                    <i class="fas fa-home text-gray-400 mt-1"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Phone Field -->
                        <div class="space-y-2">
                                <i class="fas fa-phone text-purple-500 mr-2"></i>
                                Nomor Telepon
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    name="phone" 
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                    placeholder="Contoh: 081234567890"
                                    required
                                    value="{{ old('phone') }}"
                                >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-mobile-alt text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-6 border-t border-gray-200">
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-green-500 to-blue-600 text-white py-3 px-4 rounded-xl hover:from-green-600 hover:to-blue-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                                <i class="fas fa-user-plus mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                                Daftar sebagai Member
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <!-- Additional Information -->
        @if($member)
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 fade-in" style="animation-delay: 0.2s;">
            <!-- Benefits -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-gift text-yellow-500 mr-3"></i>
                    Keuntungan Member
                </h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Dapat meminjam buku hingga 7 hari</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Akses ke seluruh koleksi buku</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Prioritas dalam peminjaman buku baru</span>
                    </li>
                </ul>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-blue-500 mr-3"></i>
                    Statistik Member
                </h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex justify-between">
                        <span>Status Member:</span>
                        <span class="font-medium text-green-600">Aktif</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Terdaftar sejak:</span>
                        <span class="font-medium">{{ $member->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>ID Member:</span>
                        <span class="font-medium">#{{ $member->id }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Hidden Delete Form -->
@if($member)
<form id="delete-form-{{ $member->id }}" action="{{ route('user.members.delete', $member->id) }}" method="POST" class="hidden">
    @csrf 
    @method('DELETE')
</form>
@endif

<script>
    // Message handling
    function hideMessage(messageId) {
        const message = document.getElementById(messageId);
        if (message) {
            message.style.transform = 'translateY(-10px)';
            message.style.opacity = '0';
            setTimeout(() => {
                message.style.display = 'none';
            }, 300);
        }
    }

    // Auto hide messages after 5 seconds
    document.addEventListener('DOMContentLoaded', function () {
        const successMessage = document.getElementById('success-message');
        const errorMessage = document.getElementById('error-message');
        
        if (successMessage) {
            setTimeout(() => {
                hideMessage('success-message');
            }, 5000);
        }
        
        if (errorMessage) {
            setTimeout(() => {
                hideMessage('error-message');
            }, 5000);
        }
    });

    // Delete confirmation
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Profil Member?',
            html: `Anda akan menghapus profil member: <strong>"${name}"</strong><br><span class="text-sm text-gray-600">Data yang dihapus tidak dapat dikembalikan!</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#fff',
            color: '#374151',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                confirmButton: 'rounded-lg px-6 py-2 font-semibold',
                cancelButton: 'rounded-lg px-6 py-2 font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    // Add focus effects to form inputs
    document.querySelectorAll('input, textarea').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-blue-200', 'border-blue-500');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-blue-200', 'border-blue-500');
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
</style>
@endsection