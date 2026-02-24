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
            'stok' => 'required|integer'
        ]);

        Book::create($request->all());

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

        $book->update($request->all());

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
}
