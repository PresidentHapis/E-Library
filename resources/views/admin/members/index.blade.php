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
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 fade-in" style="animation-delay: 0.1s;">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-3xl font-bold text-gray-800 mb-2 flex items-center">
                    <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-3 rounded-2xl mr-4">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    Daftar Anggota Perpustakaan
                </h1>
                <p class="text-gray-600">Kelola data anggota yang terdaftar di perpustakaan</p>
            </div>
            <a href="{{ route('members.create') }}" class="bg-gradient-to-r from-green-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:from-green-600 hover:to-blue-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl font-semibold flex items-center group">
                <i class="fas fa-user-plus mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                Tambah Anggota
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 fade-in" style="animation-delay: 0.2s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Anggota</p>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $members->total() }}</h2>
                    </div>
                    <div class="bg-blue-50 text-blue-600 rounded-xl p-3">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Aktif Bulan Ini</p>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $members->count() }}</h2>
                    </div>
                    <div class="bg-green-50 text-green-600 rounded-xl p-3">
                        <i class="fas fa-user-check text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Halaman</p>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $members->currentPage() }}</h2>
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
                        <h2 class="text-3xl font-bold text-gray-800">{{ $members->perPage() }}</h2>
                    </div>
                    <div class="bg-orange-50 text-orange-600 rounded-xl p-3">
                        <i class="fas fa-list text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Members Table -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden fade-in" style="animation-delay: 0.3s;">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-blue-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-list-ol text-blue-500 mr-3"></i>
                        Daftar Anggota
                    </h3>
                    <div class="text-sm text-gray-500">
                        Menampilkan {{ $members->firstItem() ?? 0 }} - {{ $members->lastItem() ?? 0 }} dari {{ $members->total() }} anggota
                    </div>
                </div>
            </div>

            <!-- Table Content -->
            @if($members->count() > 0)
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
                                    <i class="fas fa-user text-gray-400 mr-2"></i>
                                    Informasi Anggota
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                    Kontak
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-user-circle text-gray-400 mr-2"></i>
                                    Akun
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
                        @foreach($members as $member)
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900 bg-blue-50 rounded-full w-8 h-8 flex items-center justify-center">
                                    {{ $loop->iteration + ($members->currentPage() - 1) * $members->perPage() }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="bg-gradient-to-r from-purple-500 to-blue-500 text-white rounded-lg p-2 mr-3">
                                        <i class="fas fa-user text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $member->name }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $member->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="flex items-center text-sm text-gray-900">
                                        <i class="fas fa-envelope text-gray-400 mr-2 w-4"></i>
                                        {{ $member->email }}
                                    </div>
                                    <div class="flex items-center text-sm text-gray-900">
                                        <i class="fas fa-phone text-gray-400 mr-2 w-4"></i>
                                        {{ $member->phone ?? '-' }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white rounded-lg p-2 mr-3">
                                        <i class="fas fa-user-circle text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $member->user->name }}</div>
                                        <div class="text-xs text-gray-500">Username</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('members.edit', $member->id) }}" class="bg-blue-50 text-blue-600 px-4 py-2 rounded-xl hover:bg-blue-100 transition-all duration-200 font-medium flex items-center group transform hover:scale-105">
                                        <i class="fas fa-edit mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                                        Edit
                                    </a>
                                    <form id="delete-form-{{ $member->id }}" action="{{ route('members.delete', $member->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $member->id }}, '{{ $member->name }}')" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl hover:bg-red-100 transition-all duration-200 font-medium flex items-center group transform hover:scale-105">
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
                    <i class="fas fa-users text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum ada anggota</h3>
                <p class="text-gray-600 mb-6">Mulai tambahkan anggota pertama ke perpustakaan</p>
                <a href="{{ route('members.create') }}" class="bg-gradient-to-r from-green-500 to-blue-600 text-white px-8 py-3 rounded-xl hover:from-green-600 hover:to-blue-700 transform hover:scale-105 transition-all duration-200 inline-flex items-center font-semibold">
                    <i class="fas fa-user-plus mr-2"></i>
                    Tambah Anggota Pertama
                </a>
            </div>
            @endif

            <!-- Table Footer -->
            @if($members->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        Menampilkan {{ $members->count() }} dari {{ $members->total() }} anggota
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $members->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 fade-in" style="animation-delay: 0.4s;">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-3"></i>
                    Akses Cepat
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('members.create') }}" class="flex items-center p-3 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-100 transition-colors duration-200 group">
                        <i class="fas fa-user-plus mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium">Tambah Anggota Baru</span>
                    </a>
                    <a href="{{ Route('admin.dashboard') }}" class="flex items-center p-3 bg-gray-50 text-gray-600 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                        <i class="fas fa-tachometer-alt mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium">Kembali ke Dashboard</span>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                    Informasi Anggota
                </h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Total {{ $members->total() }} anggota terdaftar</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-sync-alt text-blue-500 mr-2"></i>
                        <span>Data diperbarui secara real-time</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-shield-alt text-purple-500 mr-2"></i>
                        <span>Data anggota terlindungi</span>
                    </li>
                </ul>
            </div>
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
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Anggota?',
            html: `Anda akan menghapus anggota: <strong>"${name}"</strong><br><span class="text-sm text-gray-600">Data yang dihapus tidak dapat dikembalikan!</span>`,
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