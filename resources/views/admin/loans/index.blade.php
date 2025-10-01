@extends('layouts.app') {{-- Gunakan layout admin yang kamu punya --}}

@section('content')
<div class="p-6">
    <div class="flex flex-wrap justify-between">
        <h1 class="text-2xl font-bold mb-4">Kelola Peminjaman Buku</h1>
        <a href="{{ Route('export.excel') }}" class="text-xl font-semibold mb-4 bg-blue-600 py-1 px-1 rounded-lg text-white">
            Export Excel
        </a>
    </div>

    @if(session('success'))
        <div id="success-message" class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded-lg overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Member</th>
                    <th class="p-3 text-left">Buku</th>
                    <th class="p-3 text-left">Tanggal Booking</th>
                    <th class="p-3 text-left">Tanggal Pinjam</th>
                    <th class="p-3 text-left">Tanggal Kembali</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrows as $borrow)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $borrow->member->user->name ?? '-' }}</td>
                    <td class="p-3">{{ $borrow->book->title }}</td>
                    <td class="p-3">{{ $borrow->created_at }}</td>
                    <td class="p-3">{{ $borrow->loan_date }}</td>
                    <td class="p-3">
                        {{ $borrow->return_date ? $borrow->return_date : '-' }}
                    </td>
                    <td class="p-3">
                        @if ($borrow->status == 'booking')
                            <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded text-sm">Di boking</span>
                        @elseif($borrow->status == 'borrowed')
                            <span class="px-2 py-1 bg-blue-200 text-blue-800 rounded text-sm">Dipinjam</span>
                        @else
                            <span class="px-2 py-1 bg-green-200 text-green-800 rounded text-sm">Dikembalikan</span>
                        @endif
                    </td>
                    <td class="p-3">
                        @if ($borrow->status == 'booking')
                        <form action="{{ Route('loans.booking', $borrow->id) }}" method="POST" onsubmit="return confirm('Tandai sudah dikembalikan?')">
                            @csrf
                            @method('PUT')
                            <button class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                Tandai Pinjam
                            </button>
                        </form>
                        @elseif($borrow->status == 'borrowed')
                        <div class="flex justify-center">
                            <form action="{{ Route('loans.returned', $borrow->id) }}" method="POST" onsubmit="return confirm('Hapus data peminjaman ini?')">
                                @csrf
                                @method('PUT')
                                    <button class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                        Tandai Kembali
                                    </button>
                                    <a href="{{ route('loans.export', $borrow->id) }}"
                                        class="px-3 py-1 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-800"
                                        target="_blank">
                                        Export PDF
                                    </a>
                                </div>
                        @else
                            <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-4 text-center text-gray-500">Belum ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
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
</script>
@endsection
