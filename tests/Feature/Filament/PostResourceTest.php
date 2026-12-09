<?php

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

it('membuat tulisan lewat form admin', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreatePost::class)
        ->fillForm([
            'title' => 'Tulisan Baru',
            'slug' => 'tulisan-baru',
            'date' => '2026-11-18',
            'excerpt' => 'Ringkasan.',
            'body' => '<p>Isi tulisan.</p>',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Post::where('slug', 'tulisan-baru')->exists())->toBeTrue();
});
