<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $title = 'Kategori Buku';
        $datas = Category::latest()->paginate(10); // Assuming you have a Category model
        return view('admin.category.index', compact('datas', 'title'));
    }
    public function create()
    {
        $title = 'Tambah Kategori';
        return view('admin.category.create', compact('title'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Category::create([
            'title' => $request->title,
        ]);

        return redirect()->route('category.index')->with('success', 'Kategori berhasil ditambahkan!');
    }
    public function show($id)
    {
        $title = 'Edit Kategori';
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category', 'title'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'title' => $request->title,
        ]);

        return redirect()->route('category.index')->with('success', 'Kategori berhasil diperbarui!');
    }
    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
