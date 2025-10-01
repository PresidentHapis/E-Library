<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk Peminjaman Buku</title>
    <style>
        /* DomPDF hanya mendukung CSS basic, jadi kita salin Tailwind yang penting secara manual */
        body {
            font-family: sans-serif;
            font-size: 14px;
            color: #1a202c;
            line-height: 1.4;
        }
        .border {
            border: 1px solid #cbd5e0;
        }
        .rounded {
            border-radius: 0.375rem;
        }
        .p-4 {
            padding: 1rem;
        }
        .mb-4 {
            margin-bottom: 1rem;
        }
        .text-center {
            text-align: center;
        }
        .text-sm {
            font-size: 0.875rem;
        }
        .text-lg {
            font-size: 1.125rem;
            font-weight: bold;
        }
        .text-gray {
            color: #4a5568;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            padding: 0.5rem;
            border: 1px solid #cbd5e0;
            text-align: left;
        }
        .bg-light {
            background-color: #f7fafc;
        }
    </style>
</head>
<body>
    <div class="p-4 border rounded">
        <h2 class="text-center text-lg mb-4">Struk Peminjaman Buku</h2>

        <div class="mb-4">
            <p><strong>Nama Peminjam:</strong> {{ $borrow->member->user->name }}</p>
            <p><strong>Email:</strong> {{ $borrow->member->user->email }}</p>
            <p><strong>Tanggal Pinjam:</strong>{{ \Carbon\Carbon::parse($borrow->loan_date)->translatedFormat('d F Y')}}</p>
            <p><strong>Batas Pengembalian:</strong> {{ \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d F Y')}}</p>
            <p><strong>Status:</strong> {{ ucfirst($borrow->status) }}</p>
        </div>

        <table>
            <thead class="bg-light">
                <tr>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>ISBN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $borrow->book->title }}</td>
                    <td>{{ $borrow->book->author }}</td>
                    <td>{{ $borrow->book->isbn }}</td>
                </tr>
            </tbody>
        </table>

        <p class="text-sm text-gray text-center mt-6">Harap mengembalikan buku sebelum tanggal jatuh tempo</p>
        <p class="text-sm text-gray text-center mt-6">Jangan Hilangkan Struk Atau membayar denda sebesar 3.000</p>
    </div>
</body>
</html>
