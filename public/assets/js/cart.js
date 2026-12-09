/* ============================================================
   Kontau Publishing — keranjang bersama
   Dipakai oleh katalog.html dan semua halaman di katalog/<slug>.html.
   Satu sumber logika: localStorage, panel, tombol jumlah, checkout.

   Checkout = menyusun ringkasan pesanan ke WhatsApp.
   TIDAK ada pembayaran online, stok, atau akun.
   ============================================================ */
window.KontauCart = (function () {
  'use strict';

  var doc = document;
  var BOOKS = window.KONTAU_BOOKS || [];
  var STORAGE_KEY = 'kontau.cart.v1';

  // GANTI: nomor WhatsApp tujuan pesanan (format internasional, tanpa +)
  var ORDER_WHATSAPP = '620000000000';

  /* ---------- util ---------- */
  function esc(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function rupiah(amount) {
    return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
  }

  function isForSale(book) {
    return !!book && typeof book.price === 'number';
  }

  function discountPercent(book) {
    if (!isForSale(book) || typeof book.oldPrice !== 'number' || book.oldPrice <= book.price) return 0;
    return Math.round((1 - book.price / book.oldPrice) * 100);
  }

  /* Terima id maupun slug, supaya tautan lama tetap jalan. */
  function find(key) {
    for (var i = 0; i < BOOKS.length; i += 1) {
      if (BOOKS[i].id === key || BOOKS[i].slug === key) return BOOKS[i];
    }
    return null;
  }

  /* Halaman judul berada di katalog/<slug>.html. Dari dalam folder itu
     tautannya cukup nama berkas; dari halaman root perlu prefiks katalog/. */
  function inKatalogFolder() {
    return /\/katalog\//.test(window.location.pathname);
  }

  function urlFor(book) {
    var prefix = inKatalogFolder() ? '' : 'katalog/';
    return prefix + encodeURIComponent(book.slug || book.id) + '.html';
  }

  /* ---------- penyimpanan ---------- */
  function read() {
    try {
      var raw = window.localStorage.getItem(STORAGE_KEY);
      var parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function write(items) {
    try {
      window.localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
    } catch (e) { /* localStorage penuh atau diblokir */ }
  }

  function totals() {
    var items = [];
    var count = 0;
    var total = 0;

    read().forEach(function (entry) {
      var book = find(entry.id);
      if (!isForSale(book)) return;
      var qty = Math.max(1, parseInt(entry.qty, 10) || 1);
      items.push({ book: book, qty: qty, lineTotal: book.price * qty });
      count += qty;
      total += book.price * qty;
    });

    return { items: items, count: count, total: total };
  }

  /* ---------- aksi ---------- */
  function announce(message) {
    var live = doc.getElementById('cart-live');
    if (live) live.textContent = message;
  }

  function add(id, qty) {
    var book = find(id);
    if (!isForSale(book)) return;

    var amount = Math.max(1, parseInt(qty, 10) || 1);
    var cart = read();

    for (var i = 0; i < cart.length; i += 1) {
      if (cart[i].id === book.id) {
        cart[i].qty += amount;
        write(cart);
        render();
        announce('"' + book.title + '" ditambahkan. Jumlah ' + cart[i].qty + '.');
        return;
      }
    }

    cart.push({ id: book.id, qty: amount });
    write(cart);
    render();
    announce('"' + book.title + '" ditambahkan ke keranjang.');
  }

  function setQty(id, qty) {
    var next = Math.max(0, parseInt(qty, 10) || 0);
    var cart = read();

    for (var i = 0; i < cart.length; i += 1) {
      if (cart[i].id === id) {
        if (next === 0) cart.splice(i, 1);
        else cart[i].qty = next;
        break;
      }
    }

    write(cart);
    render();
  }

  function remove(id) {
    write(read().filter(function (item) { return item.id !== id; }));
    render();
  }

  function clear() {
    write([]);
    render();
  }

  /* ---------- render panel ---------- */
  function render() {
    var data = totals();

    var badge = doc.getElementById('cart-count');
    if (badge) {
      badge.textContent = String(data.count);
      badge.hidden = data.count === 0;
    }

    var list = doc.getElementById('cart-items');
    if (list) {
      if (!data.items.length) {
        list.innerHTML = '<li class="cart-empty">Keranjang masih kosong.</li>';
      } else {
        list.innerHTML = data.items.map(function (it) {
          var title = esc(it.book.title);
          var id = esc(it.book.id);
          return '<li class="cart-row" data-id="' + id + '">' +
            '<div class="cart-row-main">' +
              '<p class="cart-row-title"><a href="' + urlFor(it.book) + '">' + title + '</a></p>' +
              '<p class="cart-row-meta">' + rupiah(it.book.price) + ' / buku</p>' +
              '<div class="qty">' +
                '<button type="button" class="qty-btn" data-qty-minus="' + id + '" aria-label="Kurangi jumlah ' + title + '">−</button>' +
                '<input class="qty-input" type="number" min="1" value="' + it.qty + '" data-qty="' + id + '" aria-label="Jumlah ' + title + '">' +
                '<button type="button" class="qty-btn" data-qty-plus="' + id + '" aria-label="Tambah jumlah ' + title + '">+</button>' +
              '</div>' +
            '</div>' +
            '<div class="cart-row-side">' +
              '<p class="cart-row-line">' + rupiah(it.lineTotal) + '</p>' +
              '<button type="button" class="cart-remove" data-remove="' + id + '" aria-label="Hapus ' + title + '">Hapus</button>' +
            '</div>' +
          '</li>';
        }).join('');
      }
    }

    var totalEl = doc.getElementById('cart-total');
    if (totalEl) totalEl.textContent = rupiah(data.total);

    var checkoutEl = doc.getElementById('cart-checkout');
    if (checkoutEl) checkoutEl.disabled = data.items.length === 0;

    var clearEl = doc.getElementById('cart-clear');
    if (clearEl) clearEl.disabled = data.items.length === 0;
  }

  /* ---------- panel buka/tutup ---------- */
  var panel = doc.getElementById('cart-panel');
  var overlay = doc.getElementById('cart-overlay');
  var toggleBtn = doc.getElementById('cart-toggle');

  function isOpen() {
    return !!panel && !panel.hidden;
  }

  function open() {
    if (!panel || !overlay) return;
    panel.hidden = false;
    overlay.hidden = false;
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
    render();
  }

  function close() {
    if (!panel || !overlay) return;
    panel.hidden = true;
    overlay.hidden = true;
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
  }

  function checkout() {
    var data = totals();
    if (!data.items.length) return;

    var lines = data.items.map(function (it, i) {
      return (i + 1) + '. ' + it.book.title + ' × ' + it.qty + ' — ' + rupiah(it.lineTotal);
    });

    var message =
      'Halo Kontau Publishing, saya ingin memesan:\n\n' +
      lines.join('\n') + '\n\n' +
      'Total: ' + rupiah(data.total) + '\n\n' +
      'Nama & tujuan kirim: ...\n' +
      'Alamat / kontak: ...';

    window.open('https://wa.me/' + ORDER_WHATSAPP + '?text=' + encodeURIComponent(message), '_blank', 'noopener');
  }

  /* ---------- pasang event sekali ---------- */
  var ready = false;

  function init() {
    if (ready) return;
    ready = true;

    if (toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        if (isOpen()) close(); else open();
      });
    }

    var closeBtn = doc.getElementById('cart-close');
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (overlay) overlay.addEventListener('click', close);

    doc.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && isOpen()) close();
    });

    /* Delegasi: berlaku untuk tombol yang dirender belakangan. */
    doc.addEventListener('click', function (event) {
      var addBtn = event.target.closest('[data-add]');
      if (addBtn) {
        add(addBtn.getAttribute('data-add'), 1);
        open();
        return;
      }

      var minusBtn = event.target.closest('[data-qty-minus]');
      if (minusBtn) {
        var minusId = minusBtn.getAttribute('data-qty-minus');
        var minusItem = read().filter(function (it) { return it.id === minusId; })[0];
        if (minusItem) setQty(minusId, minusItem.qty - 1);
        return;
      }

      var plusBtn = event.target.closest('[data-qty-plus]');
      if (plusBtn) {
        var plusId = plusBtn.getAttribute('data-qty-plus');
        var plusItem = read().filter(function (it) { return it.id === plusId; })[0];
        if (plusItem) setQty(plusId, plusItem.qty + 1);
        return;
      }

      var removeBtn = event.target.closest('[data-remove]');
      if (removeBtn) remove(removeBtn.getAttribute('data-remove'));
    });

    doc.addEventListener('change', function (event) {
      var input = event.target.closest('[data-qty]');
      if (input) setQty(input.getAttribute('data-qty'), input.value);
    });

    var clearBtn = doc.getElementById('cart-clear');
    if (clearBtn) clearBtn.addEventListener('click', clear);

    var checkoutBtn = doc.getElementById('cart-checkout');
    if (checkoutBtn) checkoutBtn.addEventListener('click', checkout);

    /* Sinkron antar-tab: keranjang di tab lain ikut tampil. */
    window.addEventListener('storage', function (event) {
      if (event.key === STORAGE_KEY) render();
    });

    render();
  }

  return {
    init: init,
    render: render,
    add: add,
    open: open,
    close: close,
    totals: totals,
    find: find,
    urlFor: urlFor,
    isForSale: isForSale,
    discountPercent: discountPercent,
    rupiah: rupiah,
    esc: esc
  };
})();

/* Pasang sendiri saat halaman siap. Halaman yang butuh render khusus
   (katalog.js) memanggil window.KontauCart.init() lebih awal; init()
   aman dipanggil berkali-kali. */
(function () {
  var boot = function () {
    if (window.KontauCart) window.KontauCart.init();
  };
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
