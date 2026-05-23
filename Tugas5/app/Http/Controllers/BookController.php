<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Bookshelf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BooksExport;
use App\Imports\BooksImport; // ← PERBAIKAN 1: import yang hilang
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $data['books'] = Book::with('bookshelf')->get();
        return view('books.index', $data);
    }

    public function create()
    {
        $data['bookshelf'] = Bookshelf::pluck('name', 'id');
        return view('books.create-book', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|max:255',
            'author'       => 'required|max:255',
            'year'         => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            'publisher'    => 'required|max:255',
            'city'         => 'required|max:255',
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bookshelf_id' => 'required',
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::create($validated);

        // PERBAIKAN 2: logika redirect sebelumnya terbalik ($request->save tidak reliable)
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        // PERBAIKAN 3: findOrFail agar tidak crash jika ID tidak ada
        $data['book']      = Book::findOrFail($id);
        $data['bookshelf'] = Bookshelf::pluck('name', 'id');
        return view('books.edit-book', $data);
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id); // PERBAIKAN 3

        $validated = $request->validate([
            'title'        => 'required|max:255',
            'author'       => 'required|max:255',
            'year'         => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            'publisher'    => 'required|max:255',
            'city'         => 'required|max:255',
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bookshelf_id' => 'required',
        ]);

        if ($request->hasFile('cover')) {
            // PERBAIKAN 4: hapus cover lama sebelum simpan yang baru
            if ($book->cover) {
                Storage::disk('public')->delete('cover_buku/' . $book->cover);
            }

            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id); // PERBAIKAN 3

        // PERBAIKAN 4: hapus file cover saat buku dihapus
        if ($book->cover) {
            Storage::disk('public')->delete('cover_buku/' . $book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }

    public function print()
    {
        $books = Book::all();
        $pdf   = Pdf::loadView('books.print-book', ['books' => $books]);
        return $pdf->stream('cetakbuku.pdf');
    }

    public function export()
    {
        return Excel::download(new BooksExport, 'books.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new BooksImport, $request->file('file')); // PERBAIKAN 1

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diimpor!');
    }
}
