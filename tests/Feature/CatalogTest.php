<?php

use App\Models\Book;

it('menampilkan katalog dan halaman judul', function () {
    $b = Book::factory()->create(['slug' => 'kontau-1', 'is_published' => true]);
    $this->get('/katalog')->assertOk()->assertSee($b->title);
    $this->get('/katalog/kontau-1')->assertOk()->assertSee($b->title);
});

it('404 untuk judul tidak terbit / slug aneh', function () {
    Book::factory()->create(['slug' => 'rahasia', 'is_published' => false]);
    $this->get('/katalog/rahasia')->assertNotFound();
    $this->get('/katalog/tidak-ada')->assertNotFound();
});

it('mengalihkan tautan lama .html ke URL bersih', function () {
    Book::factory()->create(['slug' => 'kontau-1', 'is_published' => true]);
    $this->get('/katalog/kontau-1.html')->assertRedirect('/katalog/kontau-1');
});

it('data keranjang memakai id string dan harga angka', function () {
    $b = Book::factory()->create(['price' => 85000, 'old_price' => 100000]);
    $d = $b->catalogData();

    expect($d['id'])->toBeString()
        ->and($d['price'])->toBeInt()
        ->and($d['oldPrice'])->toBeInt();
});

it('tidak menyediakan filter jurnal di katalog', function () {
    $this->get('/katalog')->assertOk()->assertDontSee('data-filter="jurnal"', false);

    $js = file_get_contents(public_path('assets/js/katalog.js'));
    expect($js)->not->toContain('data-filter="jurnal"');
});
