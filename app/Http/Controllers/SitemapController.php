<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $base = rtrim(setting('site_url', config('app.url')), '/');

        $paths = ['/', '/tentang', '/katalog', '/blog'];

        foreach (Book::query()->published()->orderBy('position')->pluck('slug') as $slug) {
            $paths[] = '/katalog/' . $slug;
        }

        foreach (Post::query()->published()->orderByDesc('date')->pluck('slug') as $slug) {
            $paths[] = '/blog/' . $slug;
        }

        return response()
            ->view('sitemap', ['base' => $base, 'paths' => $paths])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
