@extends('layouts.app')

@section('content')
<section class="bg-white py-16 px-6">
  <div class="max-w-3xl mx-auto">
    <h2 class="text-3xl font-bold mb-8 text-center">Tambah Buku Perpustakaan</h2>
    <form action="{{ Route('books.store') }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 p-8 rounded-lg shadow-md space-y-6">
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
        <input type="text" id="title" name="title" placeholder="Judul Buku" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold mb-1" for="author">Penulis</label>
          <input type="text" id="author" name="author" placeholder="Nama Penulis" class="w-full border border-gray-300 rounded-md px-4 py-2">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="publisher">Penerbit</label>
          <input type="text" id="publicher" name="publicher" placeholder="Nama Penerbit" class="w-full border border-gray-300 rounded-md px-4 py-2">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold mb-1" for="year">Tahun Terbit</label>
          <input type="number" id="year" name="year" placeholder="2024" class="w-full border border-gray-300 rounded-md px-4 py-2">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="isbn">ISBN</label>
          <input type="text" id="isbn" name="isbn" placeholder="Kode ISBN" class="w-full border border-gray-300 rounded-md px-4 py-2">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold mb-1" for="category">Kategori</label>
          <select id="category" name="category" class="w-full border border-gray-300 rounded-md px-4 py-2">
            <option value="">Pilih Kategori</option>
            @foreach ($category as $item)
            <option value="{{ $item->id }}" {{ old('category_id') == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-semibold mb-1" for="stok">Stok Buku</label>
          <input type="number" id="stok" name="stok" placeholder="Jumlah Stok" class="w-full border border-gray-300 rounded-md px-4 py-2">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="stok">Bahasa</label>
          <input type="text" id="language" name="language" placeholder="Bahasa Buku" class="w-full border border-gray-300 rounded-md px-4 py-2">
        </div>
        <div>
          <label class="block font-semibold mb-1" for="stok">Harga Buku</label>
          <input type="number" id="price" name="price" placeholder="Harga Buku" class="w-full border border-gray-300 rounded-md px-4 py-2">
        </div>
      </div>

      <div>
        <label class="block font-semibold mb-1" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="4" placeholder="Deskripsi singkat tentang buku" class="w-full border border-gray-300 rounded-md px-4 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1" for="cover">Upload Cover Buku</label>
        <input type="file" id="cover_image" name="cover_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
      </div>

      <div class="text-center">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md">Simpan Buku</button>
      </div>

    </form>
  </div>
</section>
@endsection
