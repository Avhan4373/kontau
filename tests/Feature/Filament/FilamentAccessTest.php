<?php

use App\Models\User;

it('admin bisa membuka panel dan daftar buku', function () {
    $u = User::factory()->create();
    $this->actingAs($u)->get('/admin')->assertOk();
    $this->actingAs($u)->get('/admin/books')->assertOk();
    $this->actingAs($u)->get('/admin/posts')->assertOk();
});

it('tamu dialihkan ke login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});
