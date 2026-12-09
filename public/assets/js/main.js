/* ============================================================
   Kontau Publishing — main.js
   Vanilla JS. Semua fitur gagal-aman: tanpa JS halaman tetap terbaca.
   ============================================================ */
(function () {
  'use strict';

  var doc = document;

  /* ---------- Header: garis saat discroll ---------- */
  var header = doc.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Navigasi mobile ---------- */
  var navToggle = doc.querySelector('.nav-toggle');
  var nav = doc.getElementById('primary-nav');
  if (navToggle && nav) {
    var closeNav = function () {
      navToggle.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
    };

    navToggle.addEventListener('click', function () {
      var isOpen = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!isOpen));
      nav.classList.toggle('is-open', !isOpen);
    });

    nav.addEventListener('click', function (event) {
      if (event.target.closest('a')) closeNav();
    });

    doc.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeNav();
    });

    doc.addEventListener('click', function (event) {
      if (!nav.contains(event.target) && !navToggle.contains(event.target)) closeNav();
    });
  }

  /* ---------- Tautan berstatus "Segera hadir" ---------- */
  doc.addEventListener('click', function (event) {
    var pending = event.target.closest('[aria-disabled="true"]');
    if (pending) event.preventDefault();
  });

  /* ---------- Reveal saat discroll ---------- */
  var reveals = doc.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

    reveals.forEach(function (el) { observer.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* ---------- Form kontak -> mailto ---------- */
  var form = doc.getElementById('contact-form');
  var statusEl = doc.getElementById('form-status');

  if (form) {
    // GANTI: alamat email tujuan form (samakan dengan yang tampil di halaman)
    var CONTACT_EMAIL = 'halo@kontau.example';

    var fields = {
      nama: doc.getElementById('cf-name'),
      email: doc.getElementById('cf-email'),
      kebutuhan: doc.getElementById('cf-need'),
      pesan: doc.getElementById('cf-message')
    };

    var setStatus = function (message, kind) {
      if (!statusEl) return;
      statusEl.textContent = message;
      statusEl.className = 'form-status' + (kind ? ' is-' + kind : '');
    };

    var markInvalid = function (field, invalid) {
      if (!field) return;
      field.classList.toggle('is-invalid', invalid);
      field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
    };

    Object.keys(fields).forEach(function (key) {
      var field = fields[key];
      if (!field) return;
      field.addEventListener('input', function () {
        markInvalid(field, false);
        setStatus('', '');
      });
    });

    form.addEventListener('submit', function (event) {
      event.preventDefault();

      var nama = fields.nama.value.trim();
      var email = fields.email.value.trim();
      var kebutuhan = fields.kebutuhan.value;
      var pesan = fields.pesan.value.trim();
      var emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      markInvalid(fields.nama, !nama);
      markInvalid(fields.email, !emailValid);
      markInvalid(fields.pesan, !pesan);

      if (!nama) {
        setStatus('Nama belum diisi.', 'error');
        fields.nama.focus();
        return;
      }
      if (!emailValid) {
        setStatus('Alamat email belum benar.', 'error');
        fields.email.focus();
        return;
      }
      if (!pesan) {
        setStatus('Pesan masih kosong.', 'error');
        fields.pesan.focus();
        return;
      }

      var subject = '[' + kebutuhan + '] Pesan dari ' + nama;
      var body = 'Nama: ' + nama + '\n' +
        'Email: ' + email + '\n' +
        'Kebutuhan: ' + kebutuhan + '\n\n' +
        pesan;

      window.location.href = 'mailto:' + CONTACT_EMAIL +
        '?subject=' + encodeURIComponent(subject) +
        '&body=' + encodeURIComponent(body);

      setStatus('Aplikasi email Anda akan terbuka dengan pesan yang sudah terisi. Kirim dari sana untuk menyelesaikan.', 'ok');
    });
  }

  /* ---------- Tahun footer ---------- */
  var yearEl = doc.getElementById('year');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());
})();
