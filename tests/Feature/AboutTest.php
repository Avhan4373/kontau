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

it('menampilkan foto hasil unggahan dari disk public', function () {
    \Illuminate\Support\Facades\Storage::fake('public');
    \Illuminate\Support\Facades\Storage::disk('public')->put('photos/uji.jpg', 'dummy');

    Photo::factory()->create([
        'image' => 'photos/uji.jpg',
        'caption' => 'Foto uji',
        'is_published' => true,
    ]);

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('/storage/photos/uji.jpg', false);
});

it('menampilkan judul foto di bawah gambar', function () {
    \Illuminate\Support\Facades\Storage::fake('public');
    \Illuminate\Support\Facades\Storage::disk('public')->put('photos/berjudul.jpg', 'dummy');

    Photo::factory()->create([
        'image' => 'photos/berjudul.jpg',
        'caption' => 'Kegiatan editor',
        'is_published' => true,
    ]);

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('<figcaption>Kegiatan editor</figcaption>', false);
});
