@extends('layouts.app')
@section('content')
<main class="flex-1 p-8">
    <a href="{{ Route('members.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition duration-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
        Kembali
    </a>
    <div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Edit Anggota</h2>

    <form action="{{ route('members.update', $member->id) }}" method="POST" class="space-y-4">
        @csrf 
        <input name="name" class="w-full border p-2 rounded" value="{{ $member->name }}" required>
        <input name="email" type="email" class="w-full border p-2 rounded" value="{{ $member->email }}" required>
        <input name="phone" class="w-full border p-2 rounded" value="{{ $member->phone }}" required>
        <input name="user_id" class="w-full border p-2 rounded" value   ="{{ $member->user_id }}" required>
        <textarea name="address" class="w-full border p-2 rounded">{{ $member->address }}</textarea>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Perbarui</button>
    </form>
</div>
</main>
@endsection