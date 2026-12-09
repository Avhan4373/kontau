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

  /* ---------- Form kontak: validasi ringan, server yang menyimpan ---------- */
  var form = doc.getElementById('contact-form');
  var statusEl = doc.getElementById('form-status');
  if (form) {
    var fields = {
      name: doc.getElementById('cf-name'),
      email: doc.getElementById('cf-email'),
      subject: doc.getElementById('cf-need'),
      body: doc.getElementById('cf-message')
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
      var name = fields.name.value.trim();
      var email = fields.email.value.trim();
      var body = fields.body.value.trim();
      var emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      markInvalid(fields.name, !name);
      markInvalid(fields.email, !emailValid);
      markInvalid(fields.body, !body);
      if (!name) {
        event.preventDefault();
        setStatus('Nama belum diisi.', 'error');
        fields.name.focus();
        return;
      }
      if (!emailValid) {
        event.preventDefault();
        setStatus('Alamat email belum benar.', 'error');
        fields.email.focus();
        return;
      }
      if (!body) {
        event.preventDefault();
        setStatus('Pesan masih kosong.', 'error');
        fields.body.focus();
        return;
      }
      setStatus('Mengirim...', '');
    });
  }
  /* ---------- Tahun footer ---------- */
  var yearEl = doc.getElementById('year');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());
})();
