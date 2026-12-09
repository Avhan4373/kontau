<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Section;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'books' => Book::query()->published()
                ->orderByDesc('year')->orderBy('position')
                ->take(4)->get(),
            'about' => Section::query()->where('page', 'beranda')->where('key', 'tentang')->first(),
            'services' => Section::query()->where('page', 'beranda')->where('key', 'layanan')->first(),
        ]);
    }
}
