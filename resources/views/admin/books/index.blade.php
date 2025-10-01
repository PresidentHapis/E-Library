@extends('layouts.app')

@section('content')
<main class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Navigation -->
        <div class="mb-8 fade-in">
            <a href="{{ Route('admin.dashboard') }}" class="inline-flex items-center px-4 py-3 bg-white text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md border border-gray-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-8 fade-in" style="animation-delay: 0.1s;">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2 flex items-center">
                    <div class="bg-gradient-to-r from-purple-500 to-blue-500 text-white p-3 rounded-2xl mr-4">
                        <i class="fas fa-book-open text-xl"></i>
                    </div>
                    Daftar Koleksi Buku
                </h1>
                <p class="text-gray-600">Kelola semua buku yang tersedia di perpustakaan</p>
            </div>
            <a href="{{ Route('books.create') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-indigo-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl font-semibold flex items-center group">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform duration-200"></i>
                Tambah Buku Baru
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div id="success-message" class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-8 shadow-sm transition-all duration-300 transform translate-y-0 opacity-100 fade-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="hideSuccessMessage()" class="text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        <!-- Books Grid -->
        @if($books->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8 fade-in" style="animation-delay: 0.2s;">
            @foreach($books as $book)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 overflow-hidden group">
                <!-- Book Cover -->
                <div class="relative overflow-hidden bg-gray-100">
                    <img 
                        src="{{ asset('cover_img/' . $book->cover_image) }}" 
                        alt="{{ $book->title }}" 
                        class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110"
                        onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjI1MCIgdmlld0JveD0iMCAwIDIwMCAyNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjUwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik03NSA3NUgxMjVWMTI1SDc1Vjc1WiIgZmlsbD0iIzlDQThBRiIvPgo8cGF0aCBkPSJNODAgMTcwSDEyMEwxMDAgMTM1TDgwIDE3MFoiIGZpbGw9IiM5Q0E4QUYiLz4KPC9zdmc+'"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Quick Actions Overlay -->
                    <div class="absolute top-3 right-3 flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <a href="{{ Route('books.edit', $book->id) }}" class="bg-white/90 text-blue-600 p-2 rounded-lg hover:bg-white transition-colors duration-200">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete({{ $book->id }})" class="bg-white/90 text-red-600 p-2 rounded-lg hover:bg-white transition-colors duration-200">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Book Info -->
                <div class="p-5">
                    <h3 class="font-semibold text-gray-800 text-lg mb-2 line-clamp-2 group-hover:text-purple-600 transition-colors duration-200">
                        {{ $book->title }}
                    </h3>
                    
                    <div class="space-y-2 mb-4">
                        @if($book->author)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user-edit mr-2 text-purple-500"></i>
                            <span class="line-clamp-1">{{ $book->author }}</span>
                        </div>
                        @endif
                        
                        @if($book->category)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-tag mr-2 text-blue-500"></i>
                            <span class="line-clamp-1">{{ $book->category->name }}</span>
                        </div>
                        @endif
                        
                        @if($book->published_year)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-calendar mr-2 text-green-500"></i>
                            <span>Tahun {{ $book->published_year }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-2 pt-4 border-t border-gray-100">
                        <a href="{{ Route('books.show', $book->id) }}" class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 text-white text-center py-2 px-4 rounded-lg hover:from-purple-600 hover:to-blue-600 transform hover:scale-105 transition-all duration-200 text-sm font-medium flex items-center justify-center group">
                            <i class="fas fa-eye mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center fade-in">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-book-open text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum ada buku</h3>
                <p class="text-gray-600 mb-6">Mulai tambahkan buku pertama Anda ke koleksi perpustakaan</p>
                <a href="{{ Route('books.create') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-indigo-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 inline-flex items-center font-semibold">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Buku Pertama
                </a>
            </div>
        </div>
        @endif

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="mt-8 fade-in" style="animation-delay: 0.3s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                {{ $books->links() }}
            </div>
        </div>
        @endif
    </div>
</main>

<script>
    // Success message handling
    function hideSuccessMessage() {
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            successMessage.style.transform = 'translateY(-10px)';
            successMessage.style.opacity = '0';
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 300);
        }
    }

    // Auto hide success message after 5 seconds
    document.addEventListener('DOMContentLoaded', function () {
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            setTimeout(() => {
                hideSuccessMessage();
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
                confirmButton: 'rounded-lg px-6 py-2',
                cancelButton: 'rounded-lg px-6 py-2'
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