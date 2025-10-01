@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">
    @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger mt-1  alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <li>{{ $error }}</li>
                    </ul>
                </div>
            @endforeach
         @endif
    <h2 class="text-xl font-bold mb-4">Konfirmasi Peminjaman Buku</h2>

    <p class="mb-2"><strong>Judul:</strong> {{ $book->title }}</p>
    <p class="mb-4"><strong>Penulis:</strong> {{ $book->author }}</p>

    <form method="POST" action="{{ route('user.books.borrow.store', $book->id) }}">
        @csrf

        <div class="mb-4">
            <label for="loan_date" class="block font-medium">Tanggal Pinjam</label>
            <input type="date" name="loan_date" id="loan_date" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="return_date" class="block font-medium">Tanggal Kembali</label>
            <input type="date" name="return_date" id="return_date" class="w-full border p-2 rounded" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Konfirmasi Pinjam
        </button>
    </form>
</div>
@endsection
