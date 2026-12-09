<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// URL lama situs statis: /index.html, /tentang.html, /katalog.html → halaman baru (301).
Route::get('/index.html', fn () => redirect('/', 301))->name('legacy.home');
Route::get('/tentang.html', fn () => redirect('/tentang', 301))->name('legacy.about');
Route::get('/katalog.html', fn () => redirect('/katalog', 301))->name('legacy.catalog');

Route::get('/', HomeController::class)->name('home');

Route::get('/tentang', AboutController::class)->name('about');

Route::post('/kontak', ContactController::class)
    ->middleware('throttle:10,1')
    ->name('kontak.store');

Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');

// Tautan lama dari halaman statis `katalog/<slug>.html` → URL bersih (301).
Route::get('/katalog/{slug}.html', fn (string $slug) => redirect('/katalog/' . $slug, 301))
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('catalog.legacy');

Route::get('/katalog/{slug}', [CatalogController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('catalog.show');

Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [PostController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('blog.show');

// URL tanggal lama dari situs statis: /YYYY/MM/DD/<slug>/ → /blog/<slug> (301).
Route::get('/{year}/{month}/{day}/{slug}', [PostController::class, 'legacy'])
    ->where(['year' => '\d{4}', 'month' => '\d{2}', 'day' => '\d{2}', 'slug' => '[A-Za-z0-9\-]+'])
    ->name('blog.legacy');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
