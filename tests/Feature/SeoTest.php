<?php

use App\Models\Book;
use App\Models\Post;

it('sitemap memuat halaman dan judul', function () {
    Book::factory()->create(['slug' => 'b1', 'is_published' => true]);
    Post::factory()->create(['slug' => 'p1', 'is_published' => true]);

    $r = $this->get('/sitemap.xml')->assertOk();
    $r->assertSee('/katalog/b1', false)->assertSee('/blog/p1', false);
});

it('robots menunjuk sitemap', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
});

it('menampilkan 404 yang ramah', function () {
    $this->get('/halaman-tidak-ada')->assertNotFound()->assertSee('404');
});

it('mengalihkan URL html lama', function () {
    $this->get('/index.html')->assertRedirect('/');
    $this->get('/tentang.html')->assertRedirect('/tentang');
    $this->get('/katalog.html')->assertRedirect('/katalog');
});
