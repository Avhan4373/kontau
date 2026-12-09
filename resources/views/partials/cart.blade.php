{{-- Panel keranjang bersama (dipakai halaman katalog & halaman judul). --}}
<div class="cart-overlay" id="cart-overlay" hidden></div>
<aside class="cart-panel" id="cart-panel" hidden aria-label="Keranjang pesanan">
  <div class="cart-head">
    <h2>Keranjang</h2>
    <button type="button" class="cart-close" id="cart-close" aria-label="Tutup keranjang">&times;</button>
  </div>

  <ul class="cart-items" id="cart-items"></ul>

  <div class="cart-foot">
    <div class="cart-total"><span>Total</span><strong id="cart-total">Rp 0</strong></div>
    <button type="button" class="btn btn-primary btn-block" id="cart-checkout" disabled>Pesan via WhatsApp</button>
    <button type="button" class="btn btn-outline btn-block" id="cart-clear" disabled>Kosongkan keranjang</button>
    <p class="form-note">Tidak ada pembayaran online. Pesanan Anda dikirim sebagai ringkasan; pengiriman &amp; pembayaran dikonfirmasi di percakapan. Sisa stok dikonfirmasi tim.</p>
  </div>
</aside>
<p class="visually-hidden" id="cart-live" aria-live="polite"></p>
