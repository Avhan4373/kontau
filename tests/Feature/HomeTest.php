<?php

use App\Models\Book;

it('menampilkan beranda dengan buku', function () {
    $this->get('/')->assertOk()->assertSee('Buku Terbitan Terbaru');

    $book = Book::factory()->create(['title' => 'Judul Uji Beranda', 'is_published' => true]);

    $this->get('/')->assertOk()->assertSee('Judul Uji Beranda');
});

it('tetap rapi saat DB kosong', function () {
    expect(Book::count())->toBe(0);

    $this->get('/')->assertOk();
});

it('menampilkan logo di header', function () {
    \Illuminate\Support\Facades\Storage::fake('public');
    \Illuminate\Support\Facades\Storage::disk('public')->put('site/logo.jpg', 'dummy');

    \App\Models\Setting::updateOrCreate(['key' => 'site_logo'], ['value' => 'site/logo.jpg']);

    $this->get('/')
        ->assertOk()
        ->assertSee('class="wordmark-logo"', false)
        ->assertSee('/storage/site/logo.jpg', false);
});
