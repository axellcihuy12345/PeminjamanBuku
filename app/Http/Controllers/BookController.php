<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $books = Book::with('category')->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $request->validate([
        'category_id' => 'required',
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'stok' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->all();

    // cek jika ada gambar
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $path = $file->store('books', 'public');
        $data['gambar'] = $path;
    }

    Book::create($data);

    return redirect()->route('books.index')
            ->with('success','Buku berhasil ditambahkan');
}

    public function edit(Book $book)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $categories = Category::all();
        return view('admin.books.edit', compact('book','categories'));
    }

    public function update(Request $request, Book $book)
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $request->validate([
        'category_id' => 'required',
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'stok' => 'required|integer',
        'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {

        // hapus gambar lama kalau ada
        if ($book->gambar && \Storage::disk('public')->exists($book->gambar)) {
            \Storage::disk('public')->delete($book->gambar);
        }

        $file = $request->file('gambar');
        $path = $file->store('books', 'public');
        $data['gambar'] = $path;
    }

    $book->update($data);

    return redirect()->route('books.index')
            ->with('success','Buku berhasil diupdate');
}

    public function destroy(Book $book)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $book->delete();

        return redirect()->route('books.index')
                ->with('success','Buku berhasil dihapus');
    }

    public function listForSiswa(Request $request)
{
    $query = Book::with('category');

    if ($request->search) {
        $query->where('judul','like','%'.$request->search.'%');
    }

    if ($request->kategori) {
        $query->where('category_id',$request->kategori);
    }

    $books = $query->get();
    $categories = Category::all();

    return view('siswa.buku.index', compact('books','categories'));
}
}
