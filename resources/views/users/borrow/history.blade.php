@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">📚 Riwayat Peminjaman Buku</h2>

    @if (session('success'))
        <div id="success-message" class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @elseif (session('error'))
        <div id="success-message" class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($borrowings->isEmpty())
        <div class="text-center py-20 text-gray-500">
            <p class="text-xl">Kamu belum meminjam buku apa pun 📭</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($borrowings as $borrow)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300">
                <div class="p-5 space-y-3">
                    <h3 class="text-lg font-semibold text-gray-800 truncate">{{ $borrow->book->title }}</h3>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium">Dipinjam:</span> {{ $borrow->loan_date }}<br>
                        <span class="font-medium">Dikembalikan:</span> {{ $borrow->return_date ?? '-' }}
                    </p>
                    <div>
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $borrow->status === 'booking' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                            {{ ucfirst($borrow->status) }}
                        </span>
                    </div>

                    @if ( $borrow->status === 'borrowed')
                    <button         
                        class="px-3 py-1 text-sm bg-yellow-600 hover:bg-yellow-700 text-white rounded-md transition">
                            Sedang dipinjam
                    </button>
                    @elseif($borrow->status === 'booking')
                    <div class="pt-3 space-x-2">
                        <form id="delete-form-{{ $borrow->id }}" action="{{ Route('user.books.cancel', $borrow->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                            <button 
                                onclick="confirmDelete('{{ $borrow->id }}')"
                                class="px-3 py-1 text-sm bg-red-600 hover:bg-red-700 text-white rounded-md transition">
                                Batalkan
                            </button>
                    </div>
                    @else
                    <p class="text-sm text-gray-500 pt-2">📘 Peminjaman selesai</p>
                    <form id="return-form-{{ $borrow->id }}" action="{{ Route('user.books.delete', $borrow->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                    </form>
                            <button 
                                onclick="return confirmReturn('{{ $borrow->id }}')"
                                class="px-3 py-1 text-sm bg-red-600 hover:bg-red-700 text-white rounded-md transition">
                                Hapus History
                            </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 3000);
        }
    });

    function confirmDelete(id) {
        Swal.fire({
        title: 'Yakin ingin membatalkanya?',
        text: "Buku tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
    }
        });
    }

    function confirmReturn(id) {
        Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data akan dihapus permanent!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Kembalikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('return-form-' + id).submit();
    }
        });
    }
</script>
@endsection
