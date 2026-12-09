<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $books = Book::query()->published()
            ->orderByDesc('year')->orderBy('position')->get();

        return view('pages.catalog', [
            'books' => $books,
            'booksJson' => $books->map(fn (Book $b) => $b->catalogData())->values()->all(),
        ]);
    }

    public function show(string $slug): View
    {
        $book = Book::query()->published()->where('slug', $slug)->firstOrFail();

        $related = Book::query()->published()
            ->whereKeyNot($book->getKey())
            ->orderByDesc('year')->orderBy('position')
            ->take(4)->get();

        $all = Book::query()->published()->orderByDesc('year')->orderBy('position')->get();

        return view('pages.book', [
            'book' => $book,
            'related' => $related,
            'booksJson' => $all->map(fn (Book $b) => $b->catalogData())->values()->all(),
        ]);
    }
}
