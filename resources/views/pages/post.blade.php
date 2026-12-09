@extends('layouts.app')

@section('title', $post->title . ' — Kontau Publishing')
@section('description', \Illuminate\Support\Str::limit($post->excerpt, 300, ''))
@section('canonical', url($post->url()))
@section('body-class', 'page-post')

@section('content')

  <article class="post">
    <header class="wrap post-head">
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Beranda</a><span aria-hidden="true">&rarr;</span><a href="/tentang">Tentang</a><span aria-hidden="true">&rarr;</span><span aria-current="page">Blog</span>
      </nav>
      <time class="post-date" datetime="{{ $post->date->format('Y-m-d') }}">{{ $post->date->locale('id')->translatedFormat('d F Y') }}</time>
      <h1 class="post-title">{{ $post->title }}</h1>
      <p class="post-lede">{{ $post->excerpt }}</p>
    </header>

    <div class="wrap post-body">
      {!! $post->body !!}
    </div>

    <p class="wrap post-back"><a class="text-link" href="/tentang#blog-title">Kembali ke Tentang</a></p>
  </article>

@endsection
