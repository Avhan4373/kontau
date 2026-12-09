# Kontau Publishing — CMS

Situs Kontau Publishing versi Laravel + Filament. Semua konten (buku, tulisan, video, foto, teks halaman, pengaturan, pesan kontak) diubah dari panel admin, tanpa menyentuh file.

## Menjalankan

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`, panel admin di `/admin`.

## Panel admin

- Login: `/admin/login` (akun dibuat lewat `php artisan db:seed`, sandi ditampilkan sekali saat seeding; ganti dengan `php artisan tinker` bila lupa).
- Menu: Buku, Tulisan, Video, Foto, Bagian Halaman (teks beranda/tentang), Pengaturan Situs (hero, kontak, meta), Pesan (inbox formulir kontak).
- Slug dipakai di URL publik: `/katalog/{slug}`, `/blog/{slug}`. Bila judul diubah, slug ikut berubah kecuali diisi manual.
- `Bagian Halaman` mengatur teks per bagian. Daftar butir (ketentuan, proses) disimpan di repeater `items`.

## Konten publik

- `/` beranda, `/tentang`, `/katalog`, `/katalog/{slug}`, `/blog`, `/blog/{slug}`.
- URL lama tetap jalan: `/katalog/{slug}.html` dan `/YYYY/MM/DD/{slug}/` dialihkan 301.
- `/sitemap.xml` dan `/robots.txt` dibuat dari data.
- Keranjang di sisi browser (localStorage); checkout = ringkasan pesanan ke WhatsApp. Tidak ada pembayaran online.
- Formulir kontak menyimpan pesan ke database (inbox admin). Notifikasi email menunggu SMTP.

## Deployment (systemd user unit)

Unit: `deploy/kontau-cms.service` → `php artisan serve --host=127.0.0.1 --port=8000`.

```bash
php artisan filament:assets   # CSS/JS Filament (tidak disimpan di git)
php artisan storage:link
php artisan migrate --force
php artisan optimize
systemctl --user daemon-reload
systemctl --user disable --now kontau-site   # server static lama
systemctl --user enable --now kontau-cms
```

Di shared hosting, web root domain perlu symlink: `index.php`, `.htaccess`, `assets`, `storage`, `css`, `js`, `fonts` → ke folder `public/` (dan `storage/app/public`) aplikasi. Jalankan ulang `php artisan filament:assets` bila aset admin hilang setelah deploy.

Cloudflare Tunnel tidak berubah (`demo.avhanapp.my.id` → `127.0.0.1:8000`).

## Perintah berguna

```bash
php artisan test          # Pest
php artisan migrate:fresh --seed   # reset data + konten awal
php artisan optimize:clear
```