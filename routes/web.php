<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanAdminController;
use App\Http\Controllers\LoanExportController;
Route::get('/', [DashboardController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/books', [DashboardController::class, 'show'])->name('user.books');
    Route::get('/books/search', [DashboardController::class, 'search'])->name('user.search');
    Route::get('/books/{id}', [DashboardController::class, 'detail'])->name('user.books.detail');
    //peminjaman routes
    Route::get('/books/{id}/borrow', [LoanController::class, 'create'])->name('user.books.borrow');
    Route::post('/books/{id}/borrow', [LoanController::class, 'store'])->name('user.books.borrow.store');
    Route::delete('/books/{id}/cancel', [LoanController::class, 'cancel'])->name('user.books.cancel');
    Route::delete('/books/{id}/delete', [LoanController::class, 'DeleteHistory'])->name('user.books.delete');
    // history routes
    Route::get('/history', [LoanController::class, 'history'])->name('user.history');
    //member routes
    Route::get('/members', [MembersController::class, 'userIndex'])->name('user.members.index');
    Route::get('/members/create', [MembersController::class, 'create'])->name('user.members.create');
    Route::post('/members/store', [MembersController::class, 'userStore'])->name('user.members.store');
    Route::get('/members/edit/{id}', [MembersController::class, 'userEdit'])->name('user.members.edit');
    Route::post('/members/update/{id}', [MembersController::class, 'userUpdate'])->name('user.members.update');
    Route::get('/members/delete/{id}', [MembersController::class, 'userDestroy'])->name('user.members.delete');
    //profile
    Route::get('/profile', [LoginController::class, 'profile'])->name('user.profile');
    Route::get('/profile/{id}/edit', [LoginController::class, 'edit'])->name('user.profile.edit');
    Route::put('/profile/{id}/update', [LoginController::class, 'update'])->name('user.profile.update');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    //category routes
    Route::get('/admin/category',[CategoryController::class, 'index'])->name('category.index');
    Route::get('/admin/category/create',[CategoryController::class, 'create'])->name('category.create');
    Route::post('/admin/category/store',[CategoryController::class, 'store'])->name('category.store');
    Route::get('/admin/category/{id}',[CategoryController::class, 'show'])->name('category.show');
    Route::post('/admin/category/{id}',[CategoryController::class, 'update'])->name('category.update');
    Route::get('/admin/category/delete/{id}',[CategoryController::class, 'delete'])->name('category.delete');

    //book routes
    Route::get('/admin/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/admin/books/show/{id}', [BookController::class, 'show'])->name('books.show');
    Route::get('/admin/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/admin/books/post', [BookController::class, 'store'])->name('books.store');
    Route::get('/admin/books/{id}', [BookController::class, 'edit'])->name('books.edit');
    Route::post('/admin/books/{id}', [BookController::class, 'update'])->name('books.update');
    Route::get('/admin/books/delete/{id}', [BookController::class, 'destroy'])->name('books.delete');
    // Member routes
    Route::get('/admin/members', [MembersController::class, 'index'])->name('members.index');
    Route::get('/admin/members/create', [MembersController::class, 'create'])->name('members.create');
    Route::post('/admin/members/store', [MembersController::class, 'store'])->name('members.store');
    Route::get('/admin/members/{id}', [MembersController::class, 'edit'])->name('members.edit');
    Route::post('/admin/members/{id}', [MembersController::class, 'update'])->name('members.update');
    Route::get('/admin/members/delete/{id}', [MembersController::class, 'destroy'])->name('members.delete');

    //loans routes
    Route::get('/admin/loans', [LoanAdminController::class, 'index'])->name('loans.index');
    Route::put('/admin/loans/returned/{id}', [LoanAdminController::class, 'returned'])->name('loans.returned');
    Route::put('/admin/loans/booking/{id}', [LoanAdminController::class, 'borrowed'])->name('loans.booking');
    //EXPORT TO PDF
    Route::get('/admin/{id}/export', [LoanAdminController::class, 'export'])->name('loans.export');
    //EXPORT TO EXCEL
    Route::get('/admin/loans/excel', [LoanExportController::class, 'index'])->name('export.excel');
    Route::get('/admin/export/excel', [LoanExportController::class, 'exportToday'])->name('loans.export.excel');
});
