<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Books;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function create($id){
        $title = 'Borrow books';
        $book = Books::findOrFail($id);
        $member = Member::where('user_id', Auth::id())->first();
        
        if(!$member){
            return redirect()->back()->with('error', 'Akun Anda belum terdaftar sebagai member');
        }

        return view('users.borrow.index', compact('member', 'book', 'title'));
    }

    public function store(Request $request, $id){
        $request->validate([
            'loan_date' => 'required|date|after_or_equal:today',
            'return_date' => 'nullable|date|after_or_equal:loan_date',
        ]);

        $book = Books::findOrFail($id);
        if(!$book){
            return redirect()->back()->with('error', 'Buku tidak ditemukan');
        }
        $stok = $book->stok - 1;
        $book->stok = $stok;
        $book->save();

        $member = Member::where('user_id', Auth::id())->first();
        if(!$member){
            return redirect()->back()->with('error', 'Anda harus menjadi anggota untuk meminjam buku');
        }

         $alreadyBorrowed = Loan::where('book_id', $book->id)
        ->where('members_id', $member->id)
        ->where('status', 'borrowed')
        ->exists();

        if ($alreadyBorrowed) {
            return redirect()->back()->with('error', 'Anda sudah meminjam buku ini');
        }

        Loan::create([
            'book_id' => $book->id,
            'members_id' => $member->id,
            'loan_date' => $request->loan_date,
            'return_date' => $request->return_date,
            'status' => 'booking',
        ]);


        // Optionally, you can update the book's status to 'borrowed' if you have such a field
        return redirect()->route('user.dashboard')->with('success', 'Buku berhasil dipinjam');
    }

    public function history()
    {
    $title = 'Borrow History';
    $member = Member::where('user_id', Auth::id())->first();

    if (!$member) {
        return redirect()->route('user.members.index')->with('error', 'Kamu belum menjadi member.');
    }

    $borrowings = Loan::with('book')
        ->where('members_id', $member->id)
        ->orderBy('loan_date', 'desc')
        ->get();

    return view('users.borrow.history', compact('borrowings', 'title'));
    }

    

    public function cancel($id)
    {
        $borrow = Loan::findOrFail($id);
        
        if($borrow->status === 'returned'){
            return back()->with('error', 'Buku telah di kembalikan');
        }
        $borrow->book->increment('stok');

        $borrow->delete();

        return redirect()->back()->with('success', 'Peminjaman dibatalkan');
    }

    public function DeleteHistory($id){

        $borrow = Loan::findOrFail($id);
        $borrow->delete();

        return back()->with('success', 'history Telah Dihapus');
    }

    
}
