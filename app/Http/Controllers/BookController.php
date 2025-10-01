<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Daftar Buku';
        $books = Books::with('category')->latest()->paginate(10);
        return view('admin.books.index', compact('books', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::all();
        $title = 'Tambah Buku';
        return view('admin.books.create', compact('title', 'category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publicher' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'year' => 'required|integer',
            'stok' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|integer|min:0',
            'language' => 'nullable|string|max:50',
            'isbn' => 'string|max:20', // Added validation for ISBN
        ]);
        
        if($request->file('cover_image')) {
            $file = $request->file('cover_image');
            $time = now()->format('YmdHis');
            $ext = $file->getClientOriginalExtension();
            $attacement_name = $time . '.' . $ext;
            $file->move(public_path('cover_img'), $attacement_name);
        }
        Books::create([
            'title' => $request->title,
            'author' => $request->author,
            'publicher' => $request->publicher,
            'category_id' => $request->category, // Use category_id for foreign key
            'year' => $request->year,
            'stok' => $request->stok,
            'description' => $request->description,
            'cover_image' => $attacement_name ?? null,
            'price' => $request->price,
            'language' => $request->language ?? 'English',
            'isbn' => $request->isbn, // Store ISBN
        ]);
        
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Books::with('category')->findOrFail($id);
        if (!$book) {
            return redirect()->route('books.index')->with('error', 'Buku tidak ditemukan.');
        }
        $title = 'Detail Buku';
        return view('admin.books.show', compact('book', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Books::findOrFail($id);
        $categories = Category::all();
        if (!$book) {
            return redirect()->route('books.index')->with('error', 'Buku tidak ditemukan.');
        }
        // Ensure the book has a category relationship loaded
        $title = 'Edit Buku';
        return view('admin.books.edit', compact('book', 'title', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publicher' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'year' => 'required|integer',
            'stok' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|integer|min:0',
            'language' => 'nullable|string|max:50',
            'isbn' => 'string|max:20', // Added validation for ISBN
        ]);
        
        $book = Books::findOrFail($id);
        if($file = $request->file('cover_image')) {
            $time = now()->format('YmdHis');
            $ext = $file->getClientOriginalExtension();
            $attacement_name = $time . '.' . $ext;
                $oldFilePath = public_path('cover_img/' . $book->cover_image);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
                $file->move(public_path('cover_img'), $attacement_name);
                $book->cover_image = $attacement_name;
            }
        

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'publicher' => $request->publicher,
            'category_id' => $request->category, // Use category_id for foreign key
            'year' => $request->year,
            'stok' => $request->stok,
            'description' => $request->description,
            'price' => $request->price,
            'language' => $request->language ?? 'English',
            'isbn' => $request->isbn, // Update ISBN
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Books::findOrFail($id);
        if($book->cover_image !== null){
            $attacement = public_path('cover_img/'.$book->cover_image);
            if(file_exists($attacement)){
                unlink($attacement);
            }
        }
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
