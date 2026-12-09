/* ============================================================
   Kontau Publishing — data katalog
   Maintenance buku = edit array ini saja. Semua konten contoh
   ditandai. Struktur:
     id      : pengenal unik untuk keranjang (string)
     slug    : bagian URL halaman katalog judul (huruf kecil, tanda hubung)
     title   : judul
     author  : penulis
     kind    : 'buku' | 'jurnal'
     year    : tahun
     category: kategori tampil di kartu (mis. 'Pendidikan')
     field   : khusus jurnal — bidang kajian yang tampil di halaman judul
     price   : harga rupiah (angka), null = tidak dijual di sini
     oldPrice: harga sebelum diskon (angka) atau null
     isbn    : ISBN, string kosong jika belum ada
     synopsis: ringkasan untuk panel detail
     cover   : varian warna: cover--navy|cover--paper|cover--gold|
               cover--rust|cover--ink|cover--journal
     note    : keterangan singkat (opsional)
   ============================================================ */
window.KONTAU_BOOKS = [
  // GANTI: seluruh data di bawah adalah contoh. Sesuaikan judul, penulis, harga,
  // ISBN, kategori, dan sinopsis dengan data terbitan sebenarnya.
  {
    id: 'buku-1',
    slug: 'pendidikan-yang-membebaskan',   // dipakai untuk URL halaman katalog judul
    title: 'Pendidikan yang Membebaskan',
    author: 'Tim Penyunting',
    kind: 'buku',
    category: 'Pendidikan',
    year: 2026,
    price: 85000,            // GANTI
    oldPrice: 100000,        // GANTI: harga sebelum diskon; null jika tidak diskon
    isbn: '978-000-0000-00-0',
    cover: 'cover--navy',
    note: 'Antologi kritik pendidikan.',
    synopsis: 'Kumpulan tulisan tentang praktik pendidikan yang menempatkan murid sebagai subjek belajar, bukan objek penilaian.'
  },
  {
    id: 'buku-2',
    slug: 'menulis-ilmiah-tanpa-takut',   // dipakai untuk URL halaman katalog judul
    title: 'Menulis Ilmiah Tanpa Takut',
    author: 'Panduan Penulis',
    kind: 'buku',
    category: 'Pendidikan',
    year: 2026,
    price: 92000,
    oldPrice: null,
    isbn: '978-000-0000-00-1',
    cover: 'cover--paper',
    note: 'Panduan menulis artikel, proposal, dan skripsi.',
    synopsis: 'Langkah praktis menyusun artikel ilmiah: dari merumuskan masalah, menyusun argumen, sampai menata rujukan.'
  },
  {
    id: 'buku-3',
    slug: 'humaniora-di-era-mesin',   // dipakai untuk URL halaman katalog judul
    title: 'Humaniora di Era Mesin',
    author: 'Editor: Tim Kontau',
    kind: 'buku',
    category: 'Humaniora',
    year: 2025,
    price: 78000,
    oldPrice: 95000,
    isbn: '978-000-0000-00-2',
    cover: 'cover--rust',
    note: 'Esai tentang bahasa, budaya, dan teknologi.',
    synopsis: 'Esai-esai tentang bahasa, budaya, dan cara teknologi artifisial mengubah pekerjaan manusia.'
  },
  {
    id: 'buku-4',
    slug: 'teknologi-artifisial-dan-manusia',   // dipakai untuk URL halaman katalog judul
    title: 'Teknologi Artifisial dan Manusia',
    author: 'Nama Penulis',
    kind: 'buku',
    category: 'Teknologi',
    year: 2025,
    price: 110000,
    oldPrice: null,
    isbn: '978-000-0000-00-3',
    cover: 'cover--ink',
    note: 'Perspektif kritis tentang AI.',
    synopsis: 'Perspektif kritis atas otomasi, etika algoritma, dan batas antara keputusan manusia dan mesin.'
  },
  {
    id: 'buku-5',
    slug: 'catatan-dari-ruang-kelas',   // dipakai untuk URL halaman katalog judul
    title: 'Catatan dari Ruang Kelas',
    author: 'Antologi Guru',
    kind: 'buku',
    category: 'Pendidikan',
    year: 2025,
    price: 75000,
    oldPrice: 90000,
    isbn: '978-000-0000-00-4',
    cover: 'cover--gold',
    note: 'Praktik baik pendidik.',
    synopsis: 'Cerita guru tentang cara-cara kecil yang mengubah suasana kelas.'
  },
  {
    id: 'buku-6',
    slug: 'metodologi-penelitian-kualitatif',   // dipakai untuk URL halaman katalog judul
    title: 'Metodologi Penelitian Kualitatif',
    author: 'Nama Penulis',
    kind: 'buku',
    category: 'Pendidikan',
    year: 2024,
    price: 98000,
    oldPrice: null,
    isbn: '978-000-0000-00-5',
    cover: 'cover--navy',
    note: 'Panduan penelitian lapangan.',
    synopsis: 'Panduan merancang, menjalankan, dan melaporkan penelitian kualitatif di ruang pendidikan.'
  },
  {
    id: 'buku-7',
    slug: 'kurikulum-yang-hidup',   // dipakai untuk URL halaman katalog judul
    title: 'Kurikulum yang Hidup',
    author: 'Nama Penulis',
    kind: 'buku',
    category: 'Pendidikan',
    year: 2024,
    price: 88000,
    oldPrice: null,
    isbn: '978-000-0000-00-6',
    cover: 'cover--paper',
    note: 'Rancangan kurikulum kontekstual.',
    synopsis: 'Cara menyusun kurikulum yang berangkat dari persoalan nyata di sekitar sekolah.'
  },
  {
    id: 'jurnal-kontau',
    slug: 'jurnal-kontau',   // dipakai untuk URL halaman katalog judul
    title: 'Jurnal KONTAU',
    author: 'e-ISSN 2988-1234',
    kind: 'jurnal',
    category: 'Jurnal',
    field: 'Pendidikan, humaniora, teknologi artifisial',   // GANTI: bidang kajian jurnal
    year: 2026,
    price: null,             // akses terbuka; tidak ditambahkan ke keranjang
    oldPrice: null,
    isbn: '',
    cover: 'cover--journal',
    note: 'Jurnal akses terbuka. Saat ini segera hadir.',
    synopsis: 'Jurnal akses terbuka dengan tinjauan sejawat untuk bidang kependidikan, humaniora, dan teknologi artifisial.'
  }
];
