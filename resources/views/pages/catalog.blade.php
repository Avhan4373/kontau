@extends('layouts.app')

@section('title', 'Katalog Buku — Kontau Publishing')
@section('description', 'Katalog buku terbitan Kontau Publishing. Semua judul, termasuk jurnal kami. Keranjang pesanan sederhana, dikirim sebagai ringkasan pesanan.')
@section('canonical', url('/katalog'))
@section('body-class', 'page-katalog')

@section('content')

  <section class="page-head reveal" aria-labelledby="katalog-title">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Beranda</a><span aria-hidden="true">&rarr;</span><span aria-current="page">Katalog</span>
      </nav>
      <h1 id="katalog-title" class="display display-sm">Katalog</h1>
      <p class="lead">Buku dan jurnal terbitan Kontau Publishing. Pilih judul untuk melihat penulis, ISBN, dan sinopsisnya.</p>
    </div>
  </section>

  <section class="catalog reveal" id="terbitan" aria-labelledby="katalog-title">
    <div class="wrap">
      <div class="catalog-toolbar">
        <div class="catalog-filters" id="catalog-filters" role="group" aria-label="Saring terbitan">
          <button class="chip is-active" type="button" data-filter="semua" aria-pressed="true">Semua</button>
          <button class="chip" type="button" data-filter="buku" aria-pressed="false">Buku</button>
          <button class="chip" type="button" data-filter="jurnal" aria-pressed="false">Jurnal</button>
        </div>

        <div class="catalog-tools">
          <p class="catalog-count" aria-live="polite" id="catalog-result">Menampilkan 0 terbitan</p>
          <div class="sort">
            <label for="catalog-sort">Urutkan</label>
            <select id="catalog-sort">
              <option value="default">Pilihan</option>
              <option value="terbaru">Terbaru</option>
              <option value="judul">Judul A–Z</option>
              <option value="termurah">Harga terendah</option>
              <option value="termahal">Harga tertinggi</option>
            </select>
          </div>
        </div>
      </div>

      <div class="catalog-grid" id="catalog-grid">
        <noscript>
          <p>Katalog memerlukan JavaScript. Hubungi kami untuk daftar buku.</p>
        </noscript>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  @include('partials.cart')
  @php $orderWa = preg_replace('/\D/', '', setting('contact_whatsapp', '620000000000')); @endphp
  <script>window.KONTAU_BOOKS = @json($booksJson);
    window.KONTAU_ORDER_WHATSAPP = @json($orderWa);</script>
  <script src="{{ asset_v('assets/js/cover.js') }}"></script>
  <script src="{{ asset_v('assets/js/cart.js') }}"></script>
  <script src="{{ asset_v('assets/js/katalog.js') }}"></script>
@endpush
