@extends('layouts.app')

@section('title', setting('site_title', 'Kontau Publishing'))
@section('description', setting('site_description', ''))
@section('canonical', url('/'))
@section('body-class', 'page-home')

@section('content')

  {{-- Hero: satu gambar penuh, teks terpusat, satu tombol --}}
  <section class="hero hero--bg" aria-labelledby="hero-title">
    <div class="hero-bg" aria-hidden="true">
      <img src="{{ asset_v(setting('hero_image') ?: 'assets/img/hero-bg.svg') }}" alt="" width="1600" height="1000" fetchpriority="high">
    </div>

    <div class="wrap hero-inner">
      <p class="eyebrow">{{ setting('hero_eyebrow', 'Kontau Publishing') }}</p>
      <h1 id="hero-title" class="display">{{ setting('hero_title', 'Penerbit buku dan jurnal') }}</h1>
      <p class="hero-sub">{{ setting('hero_sub') }}</p>
      <div class="hero-actions">
        <a class="btn btn-on-photo" href="{{ setting('hero_button_url', '/katalog') }}">{{ setting('hero_button_label', 'Katalog Buku') }}</a>
      </div>
    </div>
  </section>

  {{-- Buku terbitan terbaru --}}
  <section class="catalog reveal" id="katalog" aria-labelledby="katalog-title">
    <div class="wrap">
      <header class="section-head section-head--row">
        <div>
          <h2 id="katalog-title">{{ setting('catalog_title', 'Buku Terbitan Terbaru') }}</h2>
          <p class="section-sub">{{ setting('catalog_sub') }}</p>
        </div>
        <a class="btn btn-outline" href="/katalog">{{ setting('catalog_button_label', 'Lihat semua buku') }}</a>
      </header>

      @if ($books->isEmpty())
        <p class="section-sub">Belum ada judul yang ditampilkan.</p>
      @else
        <div class="teaser-grid">
          @foreach ($books as $book)
            <a class="teaser-card" href="{{ $book->url() }}" aria-label="Halaman katalog {{ $book->title }}">
              <x-book-cover :book="$book" :badge="false" />
            </a>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- Tentang (ringkas) --}}
  @if ($about)
    <section class="about reveal" id="tentang" aria-labelledby="about-title">
      <div class="wrap about-grid">
        <figure class="about-figure">
          <img src="{{ asset_v($about->image ?: 'assets/img/foto-placeholder.svg') }}" alt="Kegiatan Kontau Publishing" width="800" height="600" loading="lazy">
        </figure>

        <header class="about-head">
          <h2 id="about-title">{{ $about->title }}</h2>
          {!! $about->body !!}
          <p class="about-more"><a class="text-link" href="/tentang">Tentang, ketentuan naskah, dan lama proses</a></p>
        </header>
      </div>
    </section>
  @endif

  {{-- Layanan --}}
  @if ($services && $services->items)
    <section class="services reveal" id="layanan" aria-labelledby="services-title">
      <div class="wrap">
        <header class="section-head">
          <h2 id="services-title">{{ $services->title }}</h2>
        </header>

        <div class="service-grid">
          @foreach ($services->items as $item)
            <div>
              <h3>{{ $item['title'] }}</h3>
              <p>{{ $item['text'] }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- Pengiriman naskah --}}
  <section class="cta-band reveal" aria-labelledby="kirim-title">
    <div class="wrap">
      <p class="eyebrow">{{ setting('cta_eyebrow', 'Naskah') }}</p>
      <h2 id="kirim-title">{{ setting('cta_title', 'Pengiriman naskah') }}</h2>
      <p class="section-sub">{{ setting('cta_sub') }}</p>
      <div class="band-action">
        <a class="btn btn-on-dark" href="{{ setting('cta_button_url', '#kontak') }}">{{ setting('cta_button_label', 'Kirim naskah') }}</a>
      </div>
    </div>
  </section>

  {{-- Kontak --}}
  <section class="contact reveal" id="kontak" aria-labelledby="contact-title">
    <div class="wrap contact-grid">
      <div class="contact-copy">
        <h2 id="contact-title">Kontak</h2>
        <p class="lead">{{ setting('contact_intro') }}</p>

        <dl class="contact-list">
          <div>
            <dt>Email</dt>
            <dd><a href="mailto:{{ setting('contact_email', 'halo@kontau.example') }}">{{ setting('contact_email', 'halo@kontau.example') }}</a></dd>
          </div>
          <div>
            <dt>WhatsApp</dt>
            @php $wa = preg_replace('/\D/', '', setting('contact_whatsapp', '620000000000')); @endphp
            <dd><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">{{ setting('contact_whatsapp') }}</a></dd>
          </div>
          <div>
            <dt>Alamat</dt>
            <dd>{{ setting('contact_address') }}</dd>
          </div>
        </dl>
      </div>

      <form class="contact-form" id="contact-form" method="post" action="{{ route('kontak.store') }}" novalidate>
        @csrf
        {{-- Honeypot: sembunyikan dari manusia, jangan diisi. --}}
        <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
          <label for="cf-website">Website</label>
          <input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>
        <div class="field">
          <label for="cf-name">Nama</label>
          <input id="cf-name" name="name" type="text" autocomplete="name" maxlength="120" required>
        </div>
        <div class="field">
          <label for="cf-email">Email</label>
          <input id="cf-email" name="email" type="email" autocomplete="email" maxlength="160" required>
        </div>
        <div class="field">
          <label for="cf-need">Kebutuhan</label>
          <select id="cf-need" name="subject" required>
            <option value="Naskah buku">Naskah buku</option>
            <option value="Artikel jurnal">Artikel jurnal</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>
        <div class="field">
          <label for="cf-message">Pesan</label>
          <textarea id="cf-message" name="body" rows="5" maxlength="5000" required></textarea>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Kirim pesan</button>
        <p class="form-note">Pesan tersimpan dan akan kami balas lewat email.</p>
        @if (session('status'))
          <p class="form-status is-ok" id="form-status" role="status" aria-live="polite">{{ session('status') }}</p>
        @else
          <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
        @endif
        @error('email')
          <p class="form-status is-error">Alamat email belum benar.</p>
        @enderror
      </form>
    </div>
  </section>

@endsection
