@extends('layouts.app')

@section('content')
<section class="bg-white py-16 px-6">
  <button id="backButton" class="flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition duration-200">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
    </svg>
    Kembali
  </button>
  <div class="max-w-3xl mx-auto">
    <h2 class="text-3xl font-bold mb-8 text-center">Edit Buku Perpustakaan</h2>
    <form action="{{ Route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 p-8 rounded-lg shadow-md space-y-6">
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger mt-1  alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <li>{{ $error }}</li>
                    </ul>
                </div>
            @endforeach
         @endif
    @csrf
      <div>
        <label class="block font-semibold mb-1" for="title">Judul Buku</label>
        <input type="text" id="title" name="title" placeholder="Judul Buku" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500" value="{{ $book->title }}">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold mb-1" for="author">Penulis</label>
          <input type="text" id="author" name="author" placeholder="Nama Penulis" class="w-full border border-gray-300 rounded-md px-4 py-2" value="{{ $book->author }}">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="publisher">Penerbit</label>
          <input type="text" id="publicher" name="publicher" placeholder="Nama Penerbit" class="w-full border border-gray-300 rounded-md px-4 py-2" value="{{ $book->publicher }}">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold mb-1" for="year">Tahun Terbit</label>
          <input type="number" id="year" name="year" placeholder="2024" class="w-full border border-gray-300 rounded-md px-4 py-2" value="{{ $book->year }}">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="isbn">ISBN</label>
          <input type="text" id="isbn" name="isbn" placeholder="Kode ISBN" class="w-full border border-gray-300 rounded-md px-4 py-2" value="{{ $book->isbn }}">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold mb-1" for="category">Kategori</label>
          <select id="category" name="category" class="w-full border border-gray-300 rounded-md px-4 py-2">
            <option value="">Pilih Kategori</option>
            @foreach ($categories as $item)
            <option value="{{ $item->id }}" {{ old('category_id') == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-semibold mb-1" for="stok">Stok Buku</label>
          <input type="number" id="stok" name="stok" placeholder="Jumlah Stok" class="w-full border border-gray-300 rounded-md px-4 py-2" value="{{ $book->stok }}">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="stok">Bahasa</label>
          <input type="text" id="language" name="language" placeholder="Bahasa Buku" class="w-full border border-gray-300 rounded-md px-4 py-2" value="{{ $book->language }}">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="stok">Harga Buku</label>
          <input type="number" id="price" name="price" placeholder="Harga Buku" class="w-full border border-gray-300 rounded-md px-4 py-2" value="{{ $book->price }}">
        </div>
      </div>

      <div>
        <label class="block font-semibold mb-1" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="4" placeholder="Deskripsi singkat tentang buku" class="w-full border border-gray-300 rounded-md px-4 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1" for="cover">Upload Cover Buku</label>
        <input type="file" id="cover_image" name="cover_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" value="{{ $book->cover_image }}">
      </div>

      <div class="text-center">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md">Update Buku</button>
      </div>

    </form>
  </div>
</section>
<script>
  // Variabel untuk menandai ada perubahan yang belum disimpan
let hasUnsavedChanges = true; // Set true jika ada perubahan, false jika tidak

document.getElementById('backButton').addEventListener('click', function() {
    if (hasUnsavedChanges) {
        Swal.fire({
            title: 'Anda memiliki perubahan yang belum disimpan',
            text: "Perubahan yang belum disimpan akan hilang. Yakin ingin kembali?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Kembali',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.history.back();
            }
        });
    } else {
        window.history.back();
    }
});

// Contoh untuk mendeteksi perubahan form
document.querySelectorAll('input, textarea, select').forEach(element => {
    element.addEventListener('change', function() {
        hasUnsavedChanges = true;
    });
});
</script>
@endsection
