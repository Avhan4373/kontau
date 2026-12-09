<?php

use App\Models\Book;
use App\Models\Post;
use Illuminate\Database\QueryException;

it('menolak slug buku duplikat', function () {
    Book::factory()->create(['slug' => 'sama']);
    expect(fn () => Book::factory()->create(['slug' => 'sama']))
        ->toThrow(QueryException::class);
});

it('membuat URL buku dan tulisan', function () {
    expect(Book::factory()->make(['slug' => 'abc'])->url())->toBe('/katalog/abc');
    expect(Post::factory()->make(['slug' => 'xyz'])->url())->toBe('/blog/xyz');
});
