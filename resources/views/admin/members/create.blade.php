@extends('layouts.app')
@section('content')
<main class="flex-1 p-8">
    <div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Tambah Anggota</h2>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger mt-1  alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <li>{{ $error }}</li>
                    </ul>
                </div>
            @endforeach
         @endif
    <form action="{{ route('members.store') }}" method="POST" class="space-y-4">
        @csrf
        <input name="name" class="w-full border p-2 rounded" placeholder="Nama Lengkap" required>
        <input name="email" type="email" class="w-full border p-2 rounded" placeholder="Email" required>
        <input name="phone" class="w-full border p-2 rounded" placeholder="No. HP" required>
        <input name="user_id" class="w-full border p-2 rounded" placeholder="User ID" required>
        <textarea name="address" class="w-full border p-2 rounded" placeholder="Alamat"></textarea>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
</main>
@endsection