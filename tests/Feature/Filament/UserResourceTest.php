<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

it('admin bisa membuka daftar pengguna', function () {
    $this->actingAs(User::factory()->create())->get('/admin/users')->assertOk();
});

it('membuat pengguna lewat form admin', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Staf Baru',
            'email' => 'staf@kontau.example',
            'password' => 'rahasia123',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $created = User::where('email', 'staf@kontau.example')->firstOrFail();
    expect($created->name)->toBe('Staf Baru')
        ->and(Hash::check('rahasia123', $created->password))->toBeTrue();
});

it('menolak duplikat email', function () {
    $this->actingAs(User::factory()->create());
    User::factory()->create(['email' => 'sudah@kontau.example']);

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'sudah@kontau.example', 'password' => 'rahasia123'])
        ->call('create')
        ->assertHasFormErrors(['email']);
});

it('menolak duplikat email huruf besar', function () {
    $this->actingAs(User::factory()->create());
    User::factory()->create(['email' => 'sudah@kontau.example']);

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'SUDAH@kontau.example', 'password' => 'rahasia123'])
        ->call('create')
        ->assertHasFormErrors(['email']);
});

it('menolak password terlalu pendek', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'pendek@kontau.example', 'password' => '123'])
        ->call('create')
        ->assertHasFormErrors(['password']);
});

it('membutuhkan password saat membuat akun', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'tanpasandi@kontau.example'])
        ->call('create')
        ->assertHasFormErrors(['password']);
});

it('menolak email akun lain saat edit', function () {
    $this->actingAs(User::factory()->create());
    $target = User::factory()->create(['email' => 'satu@kontau.example']);
    User::factory()->create(['email' => 'dua@kontau.example']);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm(['email' => 'dua@kontau.example'])
        ->call('save')
        ->assertHasFormErrors(['email']);
});

it('edit tanpa password tidak menimpa password lama', function () {
    $this->actingAs(User::factory()->create());
    $target = User::factory()->create(['password' => Hash::make('rahasia123')]);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm(['name' => 'Nama Baru'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Hash::check('rahasia123', $target->fresh()->password))->toBeTrue()
        ->and($target->fresh()->name)->toBe('Nama Baru');
});
