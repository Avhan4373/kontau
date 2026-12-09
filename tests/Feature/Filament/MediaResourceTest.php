<?php

use App\Filament\Resources\Photos\Pages\CreatePhoto;
use App\Filament\Resources\Videos\Pages\CreateVideo;
use App\Models\Photo;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('admin membuka resource video dan foto', function () {
    $u = User::factory()->create();
    $this->actingAs($u)->get('/admin/videos')->assertOk();
    $this->actingAs($u)->get('/admin/photos')->assertOk();
});

it('membuat video', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateVideo::class)
        ->fillForm([
            'title' => 'Video Uji',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Video::where('title', 'Video Uji')->exists())->toBeTrue();
});

it('menolak upload bukan gambar', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    $file = UploadedFile::fake()->create('x.txt', 10, 'text/plain');

    Livewire::test(CreatePhoto::class)
        ->fillForm(['image' => $file])
        ->call('create')
        ->assertHasFormErrors(['image']);

    expect(Photo::count())->toBe(0);
});