<?php

it('menampilkan header dan footer', function () {
    $html = view('layouts.app')->render();

    expect($html)->toContain('primary-nav')
        ->toContain('Kontau')
        ->toContain('site-footer');
});

it('memberi versi pada tautan aset', function () {
    expect(asset_v('assets/css/style.css'))->toContain('assets/css/style.css?v=');
});
