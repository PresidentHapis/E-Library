<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $title = 'Admin Dashboard';
        $book = Books::count();
        $member = Member::count();
        $load = Loan::where('status', 'borrowed')->count();
        return view('admin.dashboard', compact('title', 'book', 'member', 'load'));
    }
}
