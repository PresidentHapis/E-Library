<?php

namespace App\Exports;

use App\Models\Loan; // Ganti jika namamu berbeda
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class LoansTodayExport implements FromCollection, WithHeadings
{
    protected $date;

    // $date in format 'Y-m-d' or null
    public function __construct($date = null)
    {
        $this->date = $date ? Carbon::parse($date)->toDateString() : Carbon::today()->toDateString();
    }

    public function collection()
    {
        return Loan::with(['book', 'member'])
            ->whereDate('loan_date', $this->date)
            ->get()
            ->map(function ($loan) {
                return [
                    'ID'             => $loan->id,
                    'Judul Buku'     => optional($loan->book)->title,
                    'ISBN'           => optional($loan->book)->isbn,
                    'Nama Peminjam'  => optional($loan->member)->name,
                    'Email'          => optional($loan->member)->email,
                    'Tanggal Booking' => Carbon::parse($loan->created_at)->format('Y-m-d'),
                    'Tanggal Pinjam' => Carbon::parse($loan->loan_date)->format('Y-m-d'),
                    'Tanggal Kembali'=> $loan->return_date ? Carbon::parse($loan->return_date)->format('Y-m-d') : '-',
                    'Status'         => $loan->status,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul Buku',
            'ISBN',
            'Nama Peminjam',
            'Email',
            'Tanggal Booking',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status',
        ];
    }
}
