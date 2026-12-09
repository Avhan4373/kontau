<header class="site-header" id="top">
  @php
    $logo = setting('site_logo') ?: \App\Models\Section::query()
      ->where('page', 'beranda')->where('key', 'tentang')->value('image');
  @endphp
  <div class="wrap header-inner">
    <a class="wordmark" href="/" aria-label="Kontau Publishing — beranda">
      @if ($logo)
        <img class="wordmark-logo" src="{{ media_v($logo) }}" alt="Logo Kontau Publishing" width="40" height="40">
      @else
        <span class="wordmark-mark" aria-hidden="true">K</span>
      @endif
      <span class="wordmark-text">Kontau <em>Publishing</em></span>
    </a>

    <nav class="nav" id="primary-nav" aria-label="Navigasi utama">
      <ul>
        <li><a href="/" @if(request()->is('/'))aria-current="page"@endif>Beranda</a></li>
        <li><a href="/tentang" @if(request()->is('tentang'))aria-current="page"@endif>Tentang</a></li>
        <li><a href="/katalog" @if(request()->is('katalog', 'katalog/*'))aria-current="page"@endif>Katalog</a></li>
        {{-- GANTI: arahkan ke URL OJS saat Jurnal KONTAU online --}}
        <li><a href="{{ setting('journal_url') ?: '/katalog#jurnal' }}">Jurnal</a></li>
        <li><a href="/#kontak">Kontak</a></li>
      </ul>
    </nav>

    @if (request()->routeIs('catalog.*'))
      <div class="header-right">
        <button class="cart-toggle" id="cart-toggle" type="button" aria-expanded="false" aria-controls="cart-panel" aria-label="Keranjang pesanan">
          <span class="cart-toggle-label">Keranjang</span>
          <span class="cart-badge" id="cart-count" hidden>0</span>
        </button>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
          <span class="nav-toggle-bar" aria-hidden="true"></span>
          <span class="nav-toggle-bar" aria-hidden="true"></span>
          <span class="visually-hidden">Buka menu</span>
        </button>
      </div>
    @else
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
        <span class="nav-toggle-bar" aria-hidden="true"></span>
        <span class="nav-toggle-bar" aria-hidden="true"></span>
        <span class="visually-hidden">Buka menu</span>
      </button>
    @endif
  </div>
</header>
