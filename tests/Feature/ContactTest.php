<?php

use App\Models\Message;

it('menyimpan pesan kontak', function () {
    $this->post('/kontak', ['name' => 'Ana', 'email' => 'ana@x.id', 'body' => 'Halo'])
        ->assertRedirect();
    expect(Message::count())->toBe(1);
});

it('menolak pesan tanpa email valid', function () {
    $this->post('/kontak', ['name' => 'Ana', 'email' => 'bukan', 'body' => 'Halo'])
        ->assertSessionHasErrors('email');
    expect(Message::count())->toBe(0);
});

it('mengabaikan pesan yang mengisi honeypot', function () {
    $this->post('/kontak', ['name' => 'Bot', 'email' => 'bot@x.id', 'body' => 'spam', 'website' => 'http://spam'])
        ->assertRedirect();
    expect(Message::count())->toBe(0);
});
