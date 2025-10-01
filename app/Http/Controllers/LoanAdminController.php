<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\PDF;

class LoanAdminController extends Controller
{
    public function index()
    {
        $title = 'kelola peminjaman';
        $borrows= Loan::with(['book', 'member.user'])->latest()->get();
        return view('admin.loans.index', compact('borrows', 'title'));
    }

    public function returned($id)
    {
        $borrow = Loan::findOrFail($id);

        if($borrow->status == 'returned'){
            return redirect()->back()->with('error', 'Peminjaman sudah dikembalikan');
        }

        $borrow->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        $borrow->book->increment('stok');
        return redirect()->back()->with('success', 'Peminjaman berhasil dikembalikan');
    }

    public function borrowed($id)
    {
        $borrow = Loan::findOrFail($id);

        if ($borrow->status !== 'booking') {
            return redirect()->back()->with('error', 'Peminjaman tidak dalam status booking');
            }
        $borrow->update([
            'status' => 'borrowed',
        ]);

        return redirect()->back()->with('success', 'Peminjaman berhasil ditandai sebagai dipinjam');
    }

    public function export($id)
    {
        $borrow = Loan::with('book', 'member.user')->findOrFail($id);
        
        if($borrow->status !== 'borrowed') {
            return back()->with('error', 'Peminjaman tidak dalam status dipinjam');
        }

        $pdf = app('dompdf.wrapper')->loadView('admin.loans.pdf', compact('borrow'));
        $filename = 'Struk_Peminjaman_' . $borrow->member->user->name . '.pdf';

        return $pdf->download($filename);
    }
}
