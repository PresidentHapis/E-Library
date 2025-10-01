@extends('layouts.app') {{-- atau layouts.app --}}

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Export Laporan Peminjaman</h1>

    <p class="text-sm text-gray-600 mb-6">
        Pilih tanggal untuk mengekspor semua peminjaman pada hari tersebut.
    </p>

    <form action="{{ route('loans.export.excel') }}" method="GET" class="flex flex-wrap gap-3 items-center">
        <div>
            <label class="block text-sm text-gray-700 mb-1">Tanggal</label>
            <input type="date" name="date" value="{{ request('date', \Carbon\Carbon::today()->toDateString()) }}"
                class="border px-3 py-2 rounded">
        </div>

        <div class="mt-6 sm:mt-8">
            <button type="submit"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Export Excel
            </button>
        </div>
    </form>

    <div class="mt-6 text-sm text-gray-500">
        <p>Default: hari ini. Setelah klik, file .xlsx akan didownload.</p>
    </div>
</div>
@endsection
