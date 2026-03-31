<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::orderByDesc('created_at')->get();
        $editBook = null;

        if ($request->filled('edit')) {
            $editBook = Book::findOrFail((int) $request->query('edit'));
        }

        return view('books', compact('books', 'editBook'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['to_read', 'reading', 'completed'])],
        ]);

        Book::create($validated);
        return redirect()->route('books.index')->with('success', 'Book added.');
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['to_read', 'reading', 'completed'])],
        ]);

        $book->update($validated);
        return redirect()->route('books.index')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }
}
