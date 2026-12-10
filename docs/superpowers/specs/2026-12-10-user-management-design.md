# Desain: Kelola Pengguna di Panel Admin

## Intent

Admin perlu mengelola akun pengguna CMS langsung dari panel `/admin`, tanpa menyentuh database atau kode. Saat ini tabel `users` hanya berisi `name`, `email`, `password`, dan `email_verified_at`; `canAccessPanel()` selalu `true`; belum ada menu Pengguna.

## Goals

- Menu "Pengguna" dengan daftar akun, tambah, ubah, dan hapus.
- `email` unik (kecuali akun yang sedang diedit); `password` wajib saat buat, opsional saat edit, tersimpan ter-hash.
- Pengaman: admin tidak dapat menghapus akunnya sendiri atau akun terakhir yang tersisa.
- Diuji dengan Pest + Livewire mengikuti pola tes resource yang sudah ada.

## Non-goals

- Sistem peran / hak akses (admin vs editor) — tidak diminta.
- Registrasi publik, undangan, atau reset password lewat email (SMTP belum tersedia).
- Mengubah `canAccessPanel()` atau perilaku login.

## Anti-goals

- Panel terkunci karena akun terakhir terhapus.
- Password lama tertimpa saat admin mengubah field lain tanpa mengisi password.
- Password tersimpan plaintext.

## Constraints

- Laravel 13, Filament 5, PHP 8.3.
- Mengikuti konvensi proyek: `app/Filament/Resources/<Plural>/` berisi `Resource.php`, `Pages/`, `Schemas/`, `Tables/`; label Bahasa Indonesia; auto-discovery lewat `discoverResources` (tidak mengubah `AdminPanelProvider`).
- Tidak menambah dependency. AGENTS.md menyarankan Laravel Boost, tetapi saat ini belum terpasang; karena tidak diperlukan untuk fitur ini, saya tidak memasangnya (keputusan saya — bisa diminta jika diinginkan).
- Tidak perlu migrasi: `name`, `email`, `password` sudah `fillable` dan `password` sudah memakai cast `hashed`.

## Approaches

1. **Dipilih:** `UserResource` dengan halaman dan kelas Schema/Table terpisah, mengikuti pola `BookResource`. Satu-satunya pendekatan yang konsisten dengan proyek.
2. **Ditolak:** resource satu file dengan form/table inline — lebih sedikit file, tapi keluar dari konvensi dan menyulitkan pengembangan berikutnya.
3. **Ditolak:** sistem peran — di luar ruang lingkup yang diputuskan pengguna dan menyentuh migrasi serta akses panel.

## How (decided)

- File baru:
  - `app/Filament/Resources/Users/UserResource.php`
  - `app/Filament/Resources/Users/Pages/ListUsers.php`
  - `app/Filament/Resources/Users/Pages/CreateUser.php`
  - `app/Filament/Resources/Users/Pages/EditUser.php`
  - `app/Filament/Resources/Users/Schemas/UserForm.php`
  - `app/Filament/Resources/Users/Tables/UsersTable.php`
- `UserResource`: model `App\Models\User`, label "Pengguna", ikon `Heroicon::OutlinedUsers`, tiga route (index/create/edit).
- Form: `name` required, `email` format email + `unique(ignoreRecord: true)`, `password` bertipe password, `required` hanya saat create, `dehydratedWhenNotEmpty()` agar kosong tidak menimpa password lama; bantuan teks sesuai konteks.
- Tabel: `name` dan `email` searchable, kolom waktu tersembunyi secara default. Aksi baris: Edit + Delete dengan pengaman `hidden()` bila record adalah user yang sedang login atau jumlah user ≤ 1. `DeleteBulkAction` sengaja tidak dipakai agar tidak ada jalur hapus tanpa pengaman.
- Tes baru `tests/Feature/Filament/UserResourceTest.php`: halaman `/admin/users` dapat dibuka, buat user lewat form (password ter-hash), duplikat email ditolak, edit tanpa password tidak mengubah password, hapus akun sendiri dan akun terakhir diblokir.

## What's left to builder

- Buat file-file di atas, jalankan `php artisan test`, perbaiki bila ada yang gagal, dan laporkan file yang berubah beserta hasil verifikasi.
