<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <a class="wordmark" href="/" aria-label="Kontau Publishing — beranda">
        <span class="wordmark-mark" aria-hidden="true">K</span>
        <span class="wordmark-text">Kontau <em>Publishing</em></span>
      </a>
      <p>Penerbit buku dan jurnal ilmiah.</p>
    </div>

    <nav class="footer-col" aria-label="Jelajahi">
      <h3>Jelajahi</h3>
      <ul>
        <li><a href="/">Beranda</a></li>
        <li><a href="/tentang">Tentang</a></li>
        <li><a href="/katalog">Katalog</a></li>
        <li><a href="/#kontak">Kontak</a></li>
      </ul>
    </nav>

    <div class="footer-col">
      <h3>Terbitan</h3>
      <ul>
        <li><a href="/katalog">Katalog buku</a></li>
        @php $journalUrl = \App\Models\Setting::get('journal_url'); @endphp
        @if($journalUrl)
          <li><a href="{{ $journalUrl }}">Jurnal KONTAU</a></li>
        @else
          <li><span class="is-pending">Jurnal KONTAU <span class="badge">Segera hadir</span></span></li>
        @endif
      </ul>
    </div>

    <div class="footer-col">
      <h3>Kontak</h3>
      <ul>
        <li><a href="mailto:{{ \App\Models\Setting::get('contact_email', 'halo@kontau.example') }}">{{ \App\Models\Setting::get('contact_email', 'halo@kontau.example') }}</a></li>
        @php $wa = preg_replace('/\D/', '', \App\Models\Setting::get('contact_whatsapp', '620000000000')); @endphp
        <li><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a></li>
      </ul>
    </div>
  </div>

  <div class="wrap footer-bottom">
    <p>&copy; <span id="year">{{ now()->year }}</span> Kontau Publishing.</p>
    <p>Penerbit buku dan jurnal ilmiah.</p>
  </div>
</footer>
