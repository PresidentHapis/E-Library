@extends('layouts.app')

@section('content')
<section class="bg-white py-16 px-6">
  <div class="max-w-3xl mx-auto">
    <h2 class="text-3xl font-bold mb-8 text-center">Edit Buku Perpustakaan</h2>
    <form action="{{ Route('category.update', $category->id) }}" method="POST" class="bg-gray-50 p-8 rounded-lg shadow-md space-y-6">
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
        <label class="block font-semibold mb-1" for="title">Title</label>
        <input type="text" id="title" name="title" placeholder="Judul Buku" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500" value="{{ old('title', $category->title) }}">
      </div>
      <div class="text-center">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md">Simpan Buku</button>
      </div>
    </form>
  </div>
</section>
@endsection
