@extends('layouts.app')

@section('content')
<main class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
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

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-8 fade-in" style="animation-delay: 0.1s;">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2 flex items-center">
                    <div class="bg-gradient-to-r from-purple-500 to-blue-500 text-white p-3 rounded-2xl mr-4">
                        <i class="fas fa-tags text-xl"></i>
                    </div>
                    Daftar Kategori Buku
                </h1>
                <p class="text-gray-600">Kelola kategori buku untuk mengorganisir koleksi perpustakaan</p>
            </div>
            <a href="{{ Route('category.create') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-indigo-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl font-semibold flex items-center group">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform duration-200"></i>
                Tambah Kategori
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 fade-in" style="animation-delay: 0.2s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Kategori</p>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $datas->total() }}</h2>
                    </div>
                    <div class="bg-blue-50 text-blue-600 rounded-xl p-3">
                        <i class="fas fa-layer-group text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Kategori Aktif</p>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $datas->count() }}</h2>
                    </div>
                    <div class="bg-green-50 text-green-600 rounded-xl p-3">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Halaman</p>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $datas->currentPage() }}</h2>
                    </div>
                    <div class="bg-purple-50 text-purple-600 rounded-xl p-3">
                        <i class="fas fa-file-alt text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Per Halaman</p>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $datas->perPage() }}</h2>
                    </div>
                    <div class="bg-orange-50 text-orange-600 rounded-xl p-3">
                        <i class="fas fa-list text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden fade-in" style="animation-delay: 0.3s;">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-blue-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-list-ol text-blue-500 mr-3"></i>
                        Daftar Kategori
                    </h3>
                    <div class="text-sm text-gray-500">
                        Menampilkan {{ $datas->firstItem() ?? 0 }} - {{ $datas->lastItem() ?? 0 }} dari {{ $datas->total() }} kategori
                    </div>
                </div>
            </div>

            <!-- Table Content -->
            @if($datas->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-hashtag text-gray-400 mr-2"></i>
                                    No
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-heading text-gray-400 mr-2"></i>
                                    Nama Kategori
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                    Dibuat
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-cogs text-gray-400 mr-2"></i>
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($datas as $data)
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900 bg-blue-50 rounded-full w-8 h-8 flex items-center justify-center">
                                    {{ $loop->iteration + ($datas->currentPage() - 1) * $datas->perPage() }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="bg-gradient-to-r from-purple-500 to-blue-500 text-white rounded-lg p-2 mr-3">
                                        <i class="fas fa-tag text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $data->title }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $data->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $data->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $data->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ Route('category.show', $data->id) }}" class="bg-blue-50 text-blue-600 px-4 py-2 rounded-xl hover:bg-blue-100 transition-all duration-200 font-medium flex items-center group transform hover:scale-105">
                                        <i class="fas fa-edit mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                                        Edit
                                    </a>
                                    <form id="delete-form-{{ $data->id }}" action="{{ Route('category.delete', $data->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $data->id }}, '{{ $data->title }}')" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl hover:bg-red-100 transition-all duration-200 font-medium flex items-center group transform hover:scale-105">
                                            <i class="fas fa-trash mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tags text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum ada kategori</h3>
                <p class="text-gray-600 mb-6">Mulai tambahkan kategori pertama Anda untuk mengorganisir buku</p>
                <a href="{{ Route('category.create') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-indigo-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 inline-flex items-center font-semibold">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Kategori Pertama
                </a>
            </div>
            @endif

            <!-- Table Footer -->
            @if($datas->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        Menampilkan {{ $datas->count() }} dari {{ $datas->total() }} kategori
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $datas->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>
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
    function confirmDelete(id, title) {
        Swal.fire({
            title: 'Hapus Kategori?',
            html: `Anda akan menghapus kategori: <strong>"${title}"</strong><br><span class="text-sm text-gray-600">Data yang dihapus tidak dapat dikembalikan!</span>`,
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

    // Add hover effects to table rows
    document.addEventListener('DOMContentLoaded', function() {
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(4px)';
            });
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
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
    
    /* Smooth transitions for table rows */
    tbody tr {
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection