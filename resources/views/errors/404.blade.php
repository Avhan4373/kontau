@extends('layouts.app')

@section('title', '404 — Halaman tidak ditemukan')
@section('body-class', 'page-404')

@section('content')
  <section class="page-head reveal">
    <div class="wrap">
      <p class="eyebrow">404</p>
      <h1 class="display display-sm">Halaman tidak ditemukan</h1>
      <p class="lead">Alamat yang Anda buka tidak ada atau sudah dipindahkan.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="/">Ke Beranda</a>
        <a class="btn btn-outline" href="/katalog">Lihat Katalog</a>
      </div>
    </div>
  </section>
@endsection
