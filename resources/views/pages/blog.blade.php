@extends('layouts.app')

@section('title', 'Blog — Kontau Publishing')
@section('description', 'Catatan dan kegiatan terbaru Kontau Publishing.')
@section('canonical', url('/blog'))
@section('body-class', 'page-blog')

@section('content')

  <section class="page-head reveal" aria-labelledby="blog-title">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Beranda</a><span aria-hidden="true">&rarr;</span><span aria-current="page">Blog</span>
      </nav>
      <h1 id="blog-title" class="display display-sm">Blog</h1>
      <p class="lead">Catatan dan kegiatan terbaru Kontau Publishing.</p>
    </div>
  </section>

  <section class="reveal" aria-labelledby="blog-title">
    <div class="wrap blog-block">
      @if ($posts->isEmpty())
        <p class="section-sub">Belum ada tulisan.</p>
      @else
        <div class="post-list">
          @foreach ($posts as $post)
            <article class="post-card">
              <time datetime="{{ $post->date->format('Y-m-d') }}">{{ $post->date->locale('id')->translatedFormat('d F Y') }}</time>
              <h3><a href="{{ $post->url() }}">{{ $post->title }}</a></h3>
              <p>{{ $post->excerpt }}</p>
              <a class="text-link post-more" href="{{ $post->url() }}">Baca</a>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>

@endsection
