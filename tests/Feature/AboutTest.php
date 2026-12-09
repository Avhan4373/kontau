<?php

use App\Models\Photo;
use App\Models\Section;
use App\Models\Video;

it('menampilkan halaman tentang', function () {
    Section::factory()->create([
        'page' => 'tentang',
        'key' => 'profil',
        'title' => '',
        'body' => '<p>Penerbit independen.</p>',
    ]);

    $this->get('/tentang')->assertOk()->assertSee('Tentang')->assertSee('Penerbit independen', false);
});

it('tetap rapi tanpa foto/video', function () {
    expect(Photo::count())->toBe(0)->and(Video::count())->toBe(0);

    $this->get('/tentang')->assertOk();
});
