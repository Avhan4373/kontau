<?php

use App\Filament\Pages\ManageSettings;
use App\Models\Message;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;

it('admin membuka resource bagian dan pesan', function () {
    $u = User::factory()->create();
    $this->actingAs($u)->get('/admin/sections')->assertOk();
    $this->actingAs($u)->get('/admin/messages')->assertOk();
    $this->actingAs($u)->get('/admin/manage-settings')->assertOk();
});

it('menyimpan pengaturan situs', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(ManageSettings::class)
        ->fillForm([
            'site_title' => 'Kontau Publishing',
            'contact_email' => 'halo@kontau.example',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Setting::where('key', 'site_title')->value('value'))->toBe('Kontau Publishing');
});

it('menyimpan daftar item bagian', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(\App\Filament\Resources\Sections\Pages\CreateSection::class)
        ->fillForm([
            'page' => 'tentang',
            'key' => 'ketentuan-baru',
            'title' => 'Ketentuan Baru',
            'position' => 9,
            'is_visible' => true,
            'items' => [
                ['title' => null, 'text' => 'Butir satu.'],
                ['title' => null, 'text' => 'Butir dua.'],
            ],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $items = \App\Models\Section::where('key', 'ketentuan-baru')->first()->items;

    expect($items)->toHaveCount(2)
        ->and($items[1]['text'])->toBe('Butir dua.');
});

it('menandai pesan dibaca', function () {
    $u = User::factory()->create();
    $m = Message::factory()->create(['read_at' => null]);

    expect(Message::whereNull('read_at')->count())->toBe(1);

    $this->actingAs($u)->get('/admin/messages')->assertOk();

    Livewire::test(\App\Filament\Resources\Messages\Pages\ListMessages::class)
        ->callTableAction('tandaiDibaca', $m);

    expect($m->fresh()->read_at)->not->toBeNull();
});