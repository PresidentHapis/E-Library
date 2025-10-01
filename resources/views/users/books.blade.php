@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Navigation -->
        <div class="mb-8 fade-in">
            <a href="{{ Route('user.dashboard') }}" class="inline-flex items-center px-4 py-3 bg-white text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md border border-gray-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Page Header -->
        <div class="mb-8 fade-in" style="animation-delay: 0.1s;">
            <div class="flex items-center mb-4">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-3 rounded-2xl mr-4">
                    <i class="fas fa-book-open text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Koleksi Buku</h1>
                    <p class="text-gray-600 mt-2">Jelajahi daftar buku yang tersedia dan ajukan peminjaman langsung.</p>
                </div>
            </div>
        </div>

        <!-- Search Form -->
        <div class="mb-8 fade-in" style="animation-delay: 0.2s;">
            <form method="GET" action="{{ route('user.search') }}" class="relative max-w-2xl">
                <div class="relative">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari judul, penulis, atau kategori..." 
                        value="{{ request('search') }}"
                        class="w-full pl-12 pr-4 py-4 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 shadow-sm hover:shadow-md"
                    >
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 text-lg"></i>
                    </div>
                    @if(request('search'))
                    <a href="{{ route('user.books') }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors duration-200">
                        <i class="fas fa-times"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Results Info -->
        @if(request('search'))
        <div class="mb-6 fade-in" style="animation-delay: 0.3s;">
            <p class="text-gray-600">
                Menampilkan hasil pencarian untuk "<span class="font-semibold text-gray-800">{{ request('search') }}</span>"
                <span class="text-sm bg-blue-100 text-blue-800 px-2 py-1 rounded-full ml-2">
                    {{ $books->total() }} buku ditemukan
                </span>
            </p>
        </div>
        @endif

        <!-- Book Grid -->
        @if($books->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8 fade-in" style="animation-delay: 0.3s;">
            @foreach($books as $book)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 overflow-hidden group">
                <!-- Book Cover -->
                <div class="relative overflow-hidden bg-gray-100">
                    <img 
                        src="{{ asset('cover_img/' . $book->cover_image) }}" 
                        alt="{{ $book->title }}" 
                        class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-110"
                        onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjI1MCIgdmlld0JveD0iMCAwIDIwMCAyNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjUwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik03NSA3NUgxMjVWMTI1SDc1Vjc1WiIgZmlsbD0iIzlDQThBRiIvPgo8cGF0aCBkPSJNODAgMTcwSDEyMEwxMDAgMTM1TDgwIDE3MFoiIGZpbGw9IiM5Q0E4QUYiLz4KPC9zdmc+'"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Stock Badge -->
                    <div class="absolute top-3 left-3">
                        @if($book->stok > 0)
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold flex items-center">
                            <i class="fas fa-check mr-1"></i>
                            Tersedia
                        </span>
                        @else
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold flex items-center">
                            <i class="fas fa-times mr-1"></i>
                            Habis
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Book Info -->
                <div class="p-5">
                    <h3 class="font-semibold text-gray-800 text-lg mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200 min-h-[3.5rem]">
                        {{ $book->title }}
                    </h3>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user-edit mr-3 text-purple-500 w-4"></i>
                            <span class="line-clamp-1">{{ $book->author ?? 'Penulis tidak diketahui' }}</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-tag mr-3 text-blue-500 w-4"></i>
                            <span class="line-clamp-1">{{ $book->category->title ?? 'Tidak berkategori' }}</span>
                        </div>
                        
                        @if($book->published_year)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-calendar mr-3 text-green-500 w-4"></i>
                            <span>Tahun {{ $book->published_year }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Action Button -->
                    <div class="pt-4 border-t border-gray-100">
                        @if($book->stok > 0)
                        <a href="{{ Route('user.books.detail', $book->id) }}" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white text-center py-3 px-4 rounded-xl hover:from-blue-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 font-medium flex items-center justify-center group">
                            <i class="fas fa-eye mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                            Lihat Detail
                        </a>
                        @else
                        <button class="w-full bg-gray-300 text-gray-600 text-center py-3 px-4 rounded-xl cursor-not-allowed font-medium flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i>
                            Tidak Tersedia
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center fade-in" style="animation-delay: 0.3s;">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-book-open text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">
                    @if(request('search'))
                    Buku tidak ditemukan
                    @else
                    Belum ada buku
                    @endif
                </h3>
                <p class="text-gray-600 mb-6">
                    @if(request('search'))
                    Coba gunakan kata kunci lain atau lihat semua koleksi buku yang tersedia.
                    @else
                    Silakan hubungi administrator untuk informasi lebih lanjut.
                    @endif
                </p>
                @if(request('search'))
                <a href="{{ route('user.books') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 inline-flex items-center font-semibold">
                    <i class="fas fa-book-open mr-2"></i>
                    Lihat Semua Buku
                </a>
                @endif
            </div>
        </div>
        @endif

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="mt-8 fade-in" style="animation-delay: 0.4s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                {{ $books->withQueryString()->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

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
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Custom pagination styles */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
    }
    
    .pagination .page-link {
        padding: 0.5rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        color: #6b7280;
        transition: all 0.2s;
    }
    
    .pagination .page-link:hover {
        background-color: #f3f4f6;
        color: #374151;
    }
    
    .pagination .active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white;
    }
</style>
@endsection