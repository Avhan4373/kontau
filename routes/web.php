<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');

// Tautan lama dari halaman statis `katalog/<slug>.html` → URL bersih (301).
Route::get('/katalog/{slug}.html', fn (string $slug) => redirect('/katalog/' . $slug, 301))
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('catalog.legacy');

Route::get('/katalog/{slug}', [CatalogController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('catalog.show');
