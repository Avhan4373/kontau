/* ============================================================
   Kontau Publishing — cover.js
   Satu-satunya tempat markup sampul buku dibuat.
   Dipakai oleh:
     - assets/js/katalog.js  (kartu di halaman katalog)
     - assets/js/teaser.js   (sampul di beranda)
     - tools/build-buku.mjs  (halaman statis per judul)
   Skrip ini tidak menyentuh DOM saat dimuat, jadi aman dijalankan
   juga di Node oleh generator.
   ============================================================ */
(function (root) {
  'use strict';

  function esc(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function discountPercent(book) {
    if (!book || typeof book.price !== 'number') return 0;
    if (typeof book.oldPrice !== 'number' || book.oldPrice <= book.price) return 0;
    return Math.round((1 - book.price / book.oldPrice) * 100);
  }

  /* opts.badge  — tampilkan lencana diskon / "Segera hadir"
     opts.extra  — kelas tambahan untuk elemen pembungkus */
  function html(book, opts) {
    opts = opts || {};
    var isJournal = book.kind === 'jurnal';
    var disc = discountPercent(book);
    var badge = '';

    if (opts.badge !== false) {
      if (isJournal) badge = '<span class="cover-badge">Segera hadir</span>';
      else if (disc) badge = '<span class="cover-badge cover-badge--sale">\u2212' + disc + '%</span>';
    }

    return '<div class="cover ' + esc(book.cover || 'cover--paper') +
        (opts.extra ? ' ' + esc(opts.extra) : '') + '" aria-hidden="true">' +
      '<span class="cover-kicker">Kontau Publishing</span>' +
      '<span class="cover-title">' + esc(book.title) + '</span>' +
      '<span class="cover-author">' + esc(isJournal ? 'Vol. 1 No. 1' : book.author) + '</span>' +
      badge +
    '</div>';
  }

  var api = { html: html, esc: esc, discountPercent: discountPercent };

  if (typeof module === 'object' && module.exports) module.exports = api;
  root.KontauCover = api;
})(typeof window !== 'undefined' ? window : globalThis);
