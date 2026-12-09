<?php

it('menampilkan beranda', function () {
    $this->get('/')->assertOk();
});
