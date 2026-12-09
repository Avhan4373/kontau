<?php

use App\Filament\Resources\Books\Pages\CreateBook;
use App\Models\Book;
use App\Models\User;
use Livewire\Livewire;

it('membuat buku lewat form admin', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateBook::class)
        ->fillForm([
            'title' => 'Buku Baru',
            'slug' => 'buku-baru',
            'author' => 'Penulis Uji',
            'kind' => 'buku',
            'cover_variant' => 'cover--navy',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Book::where('slug', 'buku-baru')->exists())->toBeTrue();
});

it('mengisi slug otomatis dari judul', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateBook::class)
        ->fillForm(['title' => 'Judul Otomatis', 'author' => 'X'])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Book::where('slug', 'judul-otomatis')->exists())->toBeTrue();
});

it('menolak slug duplikat', function () {
    $this->actingAs(User::factory()->create());
    Book::factory()->create(['slug' => 'sudah-ada']);

    Livewire::test(CreateBook::class)
        ->fillForm(['title' => 'Dobel', 'slug' => 'sudah-ada', 'author' => 'X'])
        ->call('create')
        ->assertHasFormErrors(['slug']);
});
