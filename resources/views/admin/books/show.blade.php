@extends('layouts.app')

@section('content')
<main class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Message -->
        @if(session('success'))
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

        <!-- Header Navigation -->
        <div class="mb-8 fade-in">
            <a href="{{ Route('books.index') }}" class="inline-flex items-center px-4 py-3 bg-white text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md border border-gray-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Buku
            </a>
        </div>

        <!-- Book Detail Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden fade-in" style="animation-delay: 0.1s;">
            <div class="md:flex">
                <!-- Book Cover -->
                <div class="md:w-2/5 p-8 bg-gradient-to-br from-gray-50 to-blue-50 flex items-center justify-center">
                    <div class="relative group">
                        <img 
                            src="{{ asset('cover_img/' . $book->cover_image) }}" 
                            alt="{{ $book->title }}" 
                            class="w-full max-w-sm h-auto rounded-2xl shadow-xl transform group-hover:scale-105 transition-transform duration-500"
                            onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDMwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIzMDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0xMDAgMTIwSDE5NVYxOTVIMTAwVjEyMFoiIGZpbGw9IiM5Q0E4QUYiLz4KPHBhdGggZD0iTTExMCAyNzBIMTkwTDE1MCAyMTBMMTEwIDI3MFoiIGZpbGw9IiM5Q0E4QUYiLz4KPC9zdmc+'"
                        >
                        <!-- Stock Badge -->
                        <div class="absolute top-4 left-4">
                            @if($book->stok > 0)
                            <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-semibold flex items-center shadow-lg">
                                <i class="fas fa-check mr-2"></i>
                                {{ $book->stok }} Tersedia
                            </span>
                            @else
                            <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-semibold flex items-center shadow-lg">
                                <i class="fas fa-times mr-2"></i>
                                Stok Habis
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Book Info -->
                <div class="md:w-3/5 p-8">
                    <div class="mb-6">
                        <h1 class="text-4xl font-bold text-gray-800 mb-3">{{ $book->title }}</h1>
                        <p class="text-xl text-gray-600 mb-4 flex items-center">
                            <i class="fas fa-user-edit text-purple-500 mr-3"></i>
                            {{ $book->author }}
                        </p>
                        
                        <!-- Price -->
                        <div class="text-3xl font-bold text-red-600 mb-6 bg-red-50 inline-block px-4 py-2 rounded-xl">
                            {{ 'Rp ' . number_format($book->price, 0, ',', '.') }}
                        </div>
                    </div>

                    <!-- Book Metadata Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <div class="flex items-center p-3 bg-gray-50 rounded-xl">
                            <i class="fas fa-building text-blue-500 w-6 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Penerbit</p>
                                <p class="font-semibold text-gray-800 uppercase">{{ $book->publicher ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-3 bg-gray-50 rounded-xl">
                            <i class="fas fa-boxes text-orange-500 w-6 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Stok</p>
                                <p class="font-semibold {{ $book->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    @if($book->stok > 0)
                                        {{ $book->stok }} tersedia
                                    @else
                                        Tidak Tersedia
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-3 bg-gray-50 rounded-xl">
                            <i class="fas fa-layer-group text-green-500 w-6 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Kategori</p>
                                <p class="font-semibold text-gray-800">{{ $book->category->title ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-3 bg-gray-50 rounded-xl">
                            <i class="fas fa-barcode text-purple-500 w-6 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">ISBN</p>
                                <p class="font-semibold text-gray-800">{{ $book->isbn ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-3 bg-gray-50 rounded-xl">
                            <i class="fas fa-language text-indigo-500 w-6 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Bahasa</p>
                                <p class="font-semibold text-gray-800">{{ $book->language ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-3 bg-gray-50 rounded-xl">
                            <i class="fas fa-calendar text-cyan-500 w-6 mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-500">Tanggal Input</p>
                                <p class="font-semibold text-gray-800">{{ $book->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="border-t pt-6">
                        <h3 class="font-semibold text-lg text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-align-left text-gray-500 mr-3"></i>
                            Deskripsi Buku
                        </h3>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            {{ $book->description ?? 'Tidak ada deskripsi yang tersedia untuk buku ini.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="border-t border-gray-200 px-8 py-6 bg-gray-50">
                <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ Route('books.index') }}" class="bg-white text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-50 transition-all duration-200 font-semibold border border-gray-300 shadow-sm hover:shadow-md flex items-center justify-center group">
                        <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform duration-200"></i>
                        Kembali
                    </a>
                    
                    <a href="{{ Route('books.edit', $book->id) }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                        <i class="fas fa-edit mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                        Edit Buku
                    </a>

                    <form id="delete-form-{{ $book->id }}" action="{{ route('books.delete', $book->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDelete({{ $book->id }})" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-8 py-3 rounded-xl hover:from-red-600 hover:to-red-700 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                            <i class="fas fa-trash mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                            Hapus Buku
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Additional Information Section -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 fade-in" style="animation-delay: 0.2s;">
            <!-- Book Statistics -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-blue-500 mr-3"></i>
                    Statistik Buku
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-xl">
                        <p class="text-2xl font-bold text-blue-600">{{ $book->stok }}</p>
                        <p class="text-sm text-gray-600">Stok Tersedia</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-xl">
                        <p class="text-2xl font-bold text-green-600">0</p>
                        <p class="text-sm text-gray-600">Sedang Dipinjam</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-3"></i>
                    Akses Cepat
                </h3>
                <div class="space-y-3">
                    <a href="{{ Route('books.edit', $book->id) }}" class="flex items-center p-3 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-100 transition-colors duration-200 group">
                        <i class="fas fa-edit mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium">Edit Informasi Buku</span>
                    </a>
                    <a href="{{ Route('books.index') }}" class="flex items-center p-3 bg-gray-50 text-gray-600 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                        <i class="fas fa-list mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium">Lihat Semua Buku</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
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

    // Auto hide success message after 5 seconds
    document.addEventListener('DOMContentLoaded', function () {
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            setTimeout(() => {
                hideMessage('success-message');
            }, 5000);
        }
    });

    // Delete confirmation
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data buku yang dihapus tidak dapat dikembalikan!",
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