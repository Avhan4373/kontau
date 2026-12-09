@extends('layouts.app')

@section('title', 'Tentang — Kontau Publishing')
@section('description', 'Kontau Publishing adalah penerbit independen untuk buku, jurnal, dan karya akademik.')
@section('canonical', url('/tentang'))
@section('body-class', 'page-tentang')

@section('content')

  <section class="about-doc reveal" aria-labelledby="tentang-title">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Breadcrumb" style="margin-bottom: clamp(28px, 4vw, 44px);">
        <a href="/">Beranda</a><span aria-hidden="true">&rarr;</span><span aria-current="page">Tentang</span>
      </nav>

      @isset($sections['profil'])
        <div class="doc-row">
          <div class="doc-side">
            <h1 id="tentang-title">Tentang</h1>
          </div>
          <div class="doc-body">
            {!! $sections['profil']->body !!}
          </div>
        </div>
      @endisset

      @isset($sections['cara-menerbitkan'])
        <div class="doc-row">
          <div class="doc-side">
            <h2 id="sistem-title">{{ $sections['cara-menerbitkan']->title }}</h2>
          </div>
          <div class="doc-body" aria-labelledby="sistem-title">
            {!! $sections['cara-menerbitkan']->body !!}

            @foreach (['royalti', 'self-publishing'] as $subKey)
              @isset($sections[$subKey])
                <h3>{{ $sections[$subKey]->title }}</h3>
                <ol>
                  @foreach (($sections[$subKey]->items ?? []) as $item)
                    <li>{{ $item['text'] }}</li>
                  @endforeach
                </ol>
                @if ($sections[$subKey]->body)
                  <p class="doc-note">{!! $sections[$subKey]->body !!}</p>
                @endif
              @endisset
            @endforeach
          </div>
        </div>
      @endisset

      @isset($sections['ketentuan'])
        <div class="doc-row">
          <div class="doc-side">
            <h2 id="ketentuan-title">{{ $sections['ketentuan']->title }}</h2>
          </div>
          <div class="doc-body" aria-labelledby="ketentuan-title">
            <ol>
              @foreach (($sections['ketentuan']->items ?? []) as $item)
                <li>{{ $item['text'] }}</li>
              @endforeach
            </ol>
          </div>
        </div>
      @endisset

      @isset($sections['proses'])
        <div class="doc-row">
          <div class="doc-side">
            <h2 id="proses-title">{{ $sections['proses']->title }}</h2>
          </div>
          <div class="doc-body" aria-labelledby="proses-title">
            <ol>
              @foreach (($sections['proses']->items ?? []) as $item)
                <li>{{ $item['text'] }}</li>
              @endforeach
            </ol>
          </div>
        </div>
      @endisset

      @isset($sections['kontak'])
        <div class="doc-row">
          <div class="doc-side">
            <h2 id="tentang-kontak-title">{{ $sections['kontak']->title }}</h2>
          </div>
          <div class="doc-body" aria-labelledby="tentang-kontak-title">
            {!! $sections['kontak']->body !!}
            <p><a class="text-link" href="mailto:{{ setting('contact_email', 'halo@kontau.example') }}">{{ setting('contact_email', 'halo@kontau.example') }}</a></p>
            <p class="doc-note"><a class="btn btn-primary" href="/#kontak">Hubungi Kami</a></p>
          </div>
        </div>
      @endisset

      <div class="doc-media">
        @forelse ($photos as $photo)
          <figure>
            <img src="{{ media_v($photo->image) }}" alt="{{ $photo->caption ?: 'Foto kegiatan Kontau Publishing' }}" width="800" height="600" loading="lazy">
            @if ($photo->caption)
              <figcaption>{{ $photo->caption }}</figcaption>
            @endif
          </figure>
        @empty
          <img src="{{ asset_v('assets/img/foto-placeholder.svg') }}" alt="Foto kegiatan Kontau Publishing" width="800" height="600" loading="lazy">
          <img src="{{ asset_v('assets/img/foto-placeholder.svg') }}" alt="" width="800" height="600" loading="lazy">
          <img src="{{ asset_v('assets/img/foto-placeholder.svg') }}" alt="" width="800" height="600" loading="lazy">
        @endforelse
      </div>

      @if ($posts->isNotEmpty())
        <div class="blog-block">
          <h2 id="blog-title">Blog</h2>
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
        </div>
      @endif

      <div class="video-block">
        <h2 id="youtube-title">YouTube</h2>
        @if ($videos->isEmpty())
          <div class="video-embed video-embed--empty" role="img" aria-label="Video belum tersedia">
            <p>Belum ada video.</p>
          </div>
        @else
          @foreach ($videos as $video)
            @php $embed = $video->embedUrl(); @endphp
            @if ($embed)
              <div class="video-embed">
                <iframe src="{{ $embed }}" title="{{ $video->title }}" loading="lazy" allowfullscreen></iframe>
              </div>
            @endif
          @endforeach
        @endif
      </div>
    </div>
  </section>

@endsection
