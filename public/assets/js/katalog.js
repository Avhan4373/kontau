/* ============================================================
   Kontau Publishing — katalog.html
   Merender daftar buku + filter + sorting.
   Tiap judul punya halaman statis sendiri (katalog/<slug>.html) supaya
   bisa dipakai sebagai "tautan katalog judul" saat pengajuan ISBN.
   Logika keranjang ada di cart.js (window.KontauCart).
   ============================================================ */
(function () {
  'use strict';

  var doc = document;
  var BOOKS = window.KONTAU_BOOKS || [];
  var Cart = window.KontauCart;

  var gridEl = doc.getElementById('catalog-grid');
  if (!gridEl || !Cart) return;

  var esc = Cart.esc;
  var rupiah = Cart.rupiah;
  var isForSale = Cart.isForSale;
  var urlFor = Cart.urlFor;

  var state = { filter: 'semua', sort: 'default' };

  var resultEl = doc.getElementById('catalog-result');
  var sortEl = doc.getElementById('catalog-sort');
  var chipsWrap = doc.getElementById('catalog-filters');

  /* ---------- kategori otomatis dari data ---------- */
  function categories() {
    var seen = [];
    BOOKS.forEach(function (book) {
      if (book.category && seen.indexOf(book.category) === -1) seen.push(book.category);
    });
    return seen;
  }

  function sortBooks(list) {
    var copy = list.slice();

    if (state.sort === 'terbaru') {
      copy.sort(function (a, b) { return (b.year || 0) - (a.year || 0); });
    } else if (state.sort === 'termurah') {
      copy.sort(function (a, b) {
        var pa = isForSale(a) ? a.price : Infinity;
        var pb = isForSale(b) ? b.price : Infinity;
        return pa - pb;
      });
    } else if (state.sort === 'termahal') {
      copy.sort(function (a, b) {
        var pa = isForSale(a) ? a.price : -Infinity;
        var pb = isForSale(b) ? b.price : -Infinity;
        return pb - pa;
      });
    } else if (state.sort === 'judul') {
      copy.sort(function (a, b) { return String(a.title).localeCompare(String(b.title), 'id'); });
    }

    return copy;
  }

  function visibleBooks() {
    var list = BOOKS.filter(function (book) {
      if (state.filter === 'semua') return true;
      if (state.filter === 'buku') return book.kind !== 'jurnal';
      if (state.filter === 'jurnal') return book.kind === 'jurnal';
      return book.category === state.filter;
    });
    return sortBooks(list);
  }

  /* ---------- potongan tampilan ---------- */
  var Cover = window.KontauCover;

  function cover(book) {
    return Cover.html(book, { extra: 'book-cover' });
  }

  function priceHtml(book) {
    if (book.kind === 'jurnal') return '<p class="book-price is-pending">Segera hadir</p>';
    if (!isForSale(book)) return '<p class="book-price is-pending">Belum dijual di sini</p>';

    var out = '<p class="book-price">';
    if (typeof book.oldPrice === 'number' && book.oldPrice > book.price) {
      out += '<del class="price-old">' + rupiah(book.oldPrice) + '</del> ';
    }
    out += '<span class="price-now">' + rupiah(book.price) + '</span></p>';
    return out;
  }

  function bookCard(book) {
    var isJournal = book.kind === 'jurnal';
    var url = urlFor(book);

    return '<article class="book" data-kategori="' + (isJournal ? 'jurnal' : 'buku') + '"' +
        (isJournal ? ' id="jurnal"' : '') + ' data-id="' + esc(book.id) + '">' +
      '<a class="book-cover-btn" href="' + url + '" aria-label="Halaman katalog ' + esc(book.title) + '">' +
        cover(book) +
      '</a>' +
      '<div class="book-meta">' +
        '<p class="book-kind">' + esc(book.category || (isJournal ? 'Jurnal' : 'Buku')) +
          (isJournal ? ' · Akses terbuka' : (book.year ? ' · ' + book.year : '')) + '</p>' +
        '<h3 class="book-title"><a class="book-title-btn" href="' + url + '">' + esc(book.title) + '</a></h3>' +
        '<p class="book-author">' + esc(book.author) + '</p>' +
        priceHtml(book) +
        (!isJournal && isForSale(book)
          ? '<button type="button" class="btn btn-primary btn-add" data-add="' + esc(book.id) + '">Tambah ke keranjang</button>'
          : '<a class="btn btn-outline btn-add" href="' + url + '">Lihat detail</a>') +
      '</div>' +
    '</article>';
  }

  /* ---------- render ---------- */
  function renderCatalog() {
    var list = visibleBooks();

    gridEl.innerHTML = list.length
      ? list.map(bookCard).join('')
      : '<p class="catalog-empty">Tidak ada terbitan pada kategori ini.</p>';

    if (resultEl) {
      resultEl.textContent = list.length
        ? 'Menampilkan ' + list.length + ' dari ' + BOOKS.length + ' terbitan'
        : 'Tidak ada hasil';
    }

    if (chipsWrap) {
      chipsWrap.querySelectorAll('[data-filter]').forEach(function (chip) {
        var active = chip.getAttribute('data-filter') === state.filter;
        chip.classList.toggle('is-active', active);
        chip.setAttribute('aria-pressed', String(active));
      });
    }
  }

  /* ---------- init ---------- */
  function init() {
    if (chipsWrap) {
      var chips = [
        '<button class="chip is-active" type="button" data-filter="semua" aria-pressed="true">Semua</button>',
        '<button class="chip" type="button" data-filter="buku" aria-pressed="false">Buku</button>',
        '<button class="chip" type="button" data-filter="jurnal" aria-pressed="false">Jurnal</button>'
      ];

      categories().forEach(function (cat) {
        if (cat === 'Jurnal') return;
        chips.push('<button class="chip" type="button" data-filter="' + esc(cat) + '" aria-pressed="false">' + esc(cat) + '</button>');
      });

      chipsWrap.innerHTML = chips.join('');

      chipsWrap.addEventListener('click', function (event) {
        var chip = event.target.closest('[data-filter]');
        if (!chip) return;
        state.filter = chip.getAttribute('data-filter');
        renderCatalog();
      });
    }

    if (sortEl) {
      sortEl.addEventListener('change', function () {
        state.sort = sortEl.value;
        renderCatalog();
      });
    }

    renderCatalog();

    /* Tautan "Jurnal" menuju katalog.html#jurnal; kartu jurnal baru ada
       setelah render, jadi lompatan hash dilakukan manual. */
    function revealJournal() {
      if (window.location.hash !== '#jurnal') return;
      var card = doc.getElementById('jurnal');
      if (!card) return;
      card.scrollIntoView({ block: 'center', behavior: 'smooth' });
      card.classList.add('is-highlight');
      window.setTimeout(function () { card.classList.remove('is-highlight'); }, 2200);
    }

    revealJournal();
    window.addEventListener('hashchange', revealJournal);

    Cart.init();
  }

  init();
})();
