<?php

use App\Models\Book;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;

it('mengisi 8 buku dan 4 tulisan', function () {
    $this->seed();

    expect(Book::count())->toBe(8)
        ->and(Post::count())->toBe(4)
        ->and(User::count())->toBe(1)
        ->and(Setting::count())->toBeGreaterThan(0);
});
