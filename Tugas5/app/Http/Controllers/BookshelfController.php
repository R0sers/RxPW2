<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Bookshelf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BooksExport;
use App\Imports\BooksImport; 
use Illuminate\Support\Facades\Storage;

class BookshelfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $data['bookshelfs'] = Bookshelf::all();
        return view('bookshelf.index-bookshelf', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['bookshelf'] = Bookshelf::pluck('id', 'name');
        return view('bookshelf.create-bookshelf', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|max:255',
            'name' => 'required|max:255',
        ]);

        Bookshelf::create($request->all());
        return redirect()->route('bookshelves.index')->with('success', 'Rak Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['bookshelves'] = Bookshelf::findOrFail($id);
        return view('bookshelf.edit-bookshelf', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'code' => 'required|max:255',
            'name' => 'required|max:255',
        ]);

        $bookshelf = Bookshelf::findOrFail($id);
        $bookshelf->update($request->all());
        return redirect()->route('bookshelves.index')->with('success', 'Rak Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bookshelf = Bookshelf::findOrFail($id);
        $bookshelf->delete();
        return redirect()->route('bookshelves.index')->with('success', 'Rak Buku berhasil dihapus!');
    }
}
