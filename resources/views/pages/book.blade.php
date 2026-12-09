@extends('layouts.app')

@php
    $isJournal = $book->kind === 'jurnal';
    $forSale = is_numeric($book->price);
    $disc = ($forSale && is_numeric($book->old_price) && $book->old_price > $book->price)
        ? round((1 - $book->price / $book->old_price) * 100) : 0;
    $cat = $book->category ?: ($isJournal ? 'Jurnal' : 'Buku');
    $desc = $book->synopsis ?: ($book->title . ' oleh ' . $book->author . ', diterbitkan Kontau Publishing.');
@endphp

@section('title', $book->title . ' — Katalog Kontau Publishing')
@section('description', \Illuminate\Support\Str::limit($desc, 300, ''))
@section('canonical', url($book->url()))
@section('body-class', 'page-buku')

@section('content')

  <section class="page-head page-head--book">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Beranda</a><span aria-hidden="true">&rarr;</span>
        <a href="/katalog">Katalog</a><span aria-hidden="true">&rarr;</span>
        <a href="/katalog">{{ $cat }}</a><span aria-hidden="true">&rarr;</span>
        <span aria-current="page">{{ $book->title }}</span>
      </nav>
    </div>
  </section>

  <section class="book-page" aria-label="Detail judul">
    <div class="wrap">
      <div class="book-page-grid">
        <div class="book-page-cover">
          <x-book-cover :book="$book" />
        </div>

        <div class="book-page-info">
          <p class="book-kind">{{ $cat }}{{ $book->year ? ' · ' . $book->year : '' }}{{ $isJournal ? ' · Akses terbuka' : '' }}</p>
          <h1 class="book-page-title">{{ $book->title }}</h1>
          <p class="book-page-author">{{ $isJournal ? 'Jurnal ilmiah akses terbuka' : $book->author }}</p>

          @if ($forSale)
            <p class="book-detail-price">
              @if (is_numeric($book->old_price) && $book->old_price > $book->price)
                <del class="price-old">Rp {{ number_format($book->old_price, 0, ',', '.') }}</del>
              @endif
              <strong>Rp {{ number_format($book->price, 0, ',', '.') }}</strong>
              @if ($disc) <span class="sale-tag">Hemat {{ $disc }}%</span>@endif
            </p>
          @elseif ($isJournal)
            <p class="book-detail-price is-pending">Segera hadir</p>
          @else
            <p class="book-detail-price is-pending">Belum dijual di sini</p>
          @endif

          <dl class="book-spec">
            @if ($isJournal)
              <div><dt>e-ISSN</dt><dd>{{ preg_replace('/^e-ISSN\s*/i', '', $book->author) }}</dd></div>
              @if ($book->field) <div><dt>Bidang</dt><dd>{{ $book->field }}</dd></div> @endif
              <div><dt>Akses</dt><dd>Terbuka</dd></div>
            @else
              <div><dt>Penulis</dt><dd>{{ $book->author }}</dd></div>
              @if ($book->isbn) <div><dt>ISBN</dt><dd>{{ $book->isbn }}</dd></div> @endif
              @if ($book->category) <div><dt>Kategori</dt><dd>{{ $book->category }}</dd></div> @endif
            @endif
            @if ($book->year) <div><dt>Tahun</dt><dd>{{ $book->year }}</dd></div> @endif
            <div><dt>Penerbit</dt><dd>Kontau Publishing</dd></div>
          </dl>

          @if ($book->synopsis)
            <h2 class="book-page-subhead">Sinopsis</h2>
            <p class="book-page-synopsis">{{ $book->synopsis }}</p>
          @endif

          <div class="hero-actions book-page-actions">
            @if ($forSale)
              <button type="button" class="btn btn-primary" data-add="{{ $book->id }}">Tambah ke keranjang</button>
            @endif
            <a class="btn btn-outline" href="/katalog">Lihat judul lain</a>
          </div>

          @if ($forSale)
            <p class="form-note">Pesanan dikirim sebagai ringkasan ke WhatsApp. Pembayaran dan pengiriman dikonfirmasi di percakapan.</p>
          @elseif ($isJournal)
            <p class="form-note">Jurnal belum tayang. Pantau <a href="/katalog#jurnal">halaman katalog</a> untuk kabar terbitnya.</p>
          @endif

          <noscript>
            <p class="form-note">Keranjang memerlukan JavaScript. Untuk memesan langsung, hubungi <a href="https://wa.me/{{ preg_replace('/\D/', '', setting('contact_whatsapp', '620000000000')) }}">WhatsApp Kontau Publishing</a> dan sebutkan judul ini.</p>
          </noscript>
        </div>
      </div>
    </div>
  </section>

  @if ($related->isNotEmpty())
    <section class="catalog catalog--related" aria-labelledby="judul-lain-title">
      <div class="wrap">
        <header class="section-head section-head--flat">
          <h2 id="judul-lain-title">Judul lain</h2>
        </header>
        <div class="catalog-grid">
          @foreach ($related as $r)
            <article class="book">
              <a class="book-cover-btn" href="{{ $r->url() }}" aria-label="Halaman katalog {{ $r->title }}">
                <x-book-cover :book="$r" :badge="false" />
              </a>
              <div class="book-meta">
                <p class="book-kind">{{ $r->category ?: 'Buku' }}@if($r->year) · {{ $r->year }}@endif</p>
                <h3 class="book-title"><a class="book-title-btn" href="{{ $r->url() }}">{{ $r->title }}</a></h3>
                <p class="book-author">{{ $r->author }}</p>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif

@endsection

@push('scripts')
  @include('partials.cart')
  @php $orderWa = preg_replace('/\D/', '', setting('contact_whatsapp', '620000000000')); @endphp
  <script>window.KONTAU_BOOKS = @json($booksJson);
    window.KONTAU_ORDER_WHATSAPP = @json($orderWa);</script>
  <script src="{{ asset_v('assets/js/cover.js') }}"></script>
  <script src="{{ asset_v('assets/js/cart.js') }}"></script>
@endpush
