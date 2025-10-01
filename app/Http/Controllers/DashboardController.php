<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Books;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';
        $booksCount = Books::count();

        $member = Member::where('user_id', Auth::id())->first();
        $borrowedCount = Loan::where('status', 'borrowed')
        ->where('members_id', optional($member)->id)
        ->count();
        return view('dashboard', compact('title', 'booksCount', 'borrowedCount'));
    }

    public function home()
    {
        $title = 'Home';
        if(Auth::check()) {
            if(Auth::user()->role === 'admin'){
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('user.dashboard');
        }
        return view('welcome', compact('title'));
    }

    public function search(Request $request)
    {
        $title = 'Search Results';
        $query = $request->input('search');
        $books = Books::with('category')
            ->where('title', 'like', '%' . $query . '%')
            ->orWhere('author', 'like', '%' . $query . '%')
            ->orWhere('publicher', 'like', '%' . $query . '%')
            ->latest()
            ->paginate(10);

        return view('users.books', compact('books', 'title'));
    }

    public function show()
    {
        $title = 'Book List';
        $books = Books::with(['category', 'loans'])->latest()->paginate(8);
        return view('users.books', compact('books', 'title'));
    }

    public function detail($id)
    {
        $book = Books::with('category')->findOrFail($id);

        if (!$book) {
            return redirect()->route('user.books')->with('error', 'Book not found.');
        }
        $member = Member::where('user_id', Auth::id())->first();
        // if (!$member) {
        //     return redirect()->route('user.books')->with('error', 'You must be a member to borrow books.');
        // }
        $alreadyBorrowed = Loan::where('book_id', $book->id)
        ->where('members_id', optional($member)->id)
        ->where('status', 'borrowed')
        ->exists();
        
        $title = 'Book Detail';
        return view('users.books_detail', compact('book', 'title', 'alreadyBorrowed'));
    }
}
