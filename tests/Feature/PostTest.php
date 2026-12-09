<?php

use App\Models\Post;

it('menampilkan daftar dan detail tulisan', function () {
    $p = Post::factory()->create(['slug' => 'kegiatan-1', 'date' => '2026-11-18']);
    $this->get('/blog')->assertOk()->assertSee($p->title);
    $this->get('/blog/kegiatan-1')->assertOk()->assertSee($p->title);
});

it('mengalihkan URL tanggal lama 301', function () {
    Post::factory()->create(['slug' => 'kegiatan-1', 'date' => '2026-11-18']);
    $this->get('/2026/11/18/kegiatan-1/')->assertRedirect('/blog/kegiatan-1');
    $this->get('/2026/11/19/kegiatan-1/')->assertNotFound();
});

it('404 untuk tulisan tidak terbit', function () {
    Post::factory()->draft()->create(['slug' => 'belum', 'date' => '2026-11-18']);
    $this->get('/blog/belum')->assertNotFound();
});
