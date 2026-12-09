/* ============================================================
   Kontau Publishing — data tulisan blog
   ------------------------------------------------------------
   Setiap entri menghasilkan satu halaman statis:
       /YYYY/MM/DD/<slug>/index.html

   GANTI: empat tulisan di bawah masih contoh. Ganti judul, tanggal,
   slug, dan isi dengan kegiatan yang benar-benar dilaksanakan.
   Setelah mengubah berkas ini jalankan:
       node tools/build-buku.mjs
   ============================================================ */
window.KONTAU_POSTS = [
  {
    slug: 'pelatihan-penulisan-artikel-ilmiah',
    date: '2026-11-18',
    title: 'Pelatihan penulisan artikel ilmiah',
    excerpt: 'Pendampingan penyusunan artikel dari kerangka riset sampai siap dikirim ke jurnal.',
    body: [
      '<p>Kontau Publishing mengadakan pelatihan penulisan artikel ilmiah untuk penulis dan akademisi. Materi dimulai dari menyusun kerangka riset, memilih jurnal tujuan, sampai merapikan naskah sesuai gaya selingkung jurnal.</p>',
      '<h2>Yang dibahas</h2>',
      '<p>Peserta mempelajari struktur artikel: judul, abstrak, pendahuluan, metode, hasil, pembahasan, dan kesimpulan. Setiap bagian dibahas dengan contoh naskah yang sudah terbit.</p>',
      '<p>Sesi kedua membahas etika publikasi: larangan plagiasi, penulisan sitasi, dan penentuan penulis. Peserta diminta membawa draf abstrak untuk ditinjau bersama.</p>',
      '<p>Pendampingan lanjutan tersedia bagi peserta yang ingin menyiapkan naskah sampai siap dikirim ke jurnal.</p>'
    ]
  },
  {
    slug: 'bedah-naskah-buku-ajar',
    date: '2026-10-26',
    title: 'Bedah naskah buku ajar',
    excerpt: 'Peninjauan struktur bab, keterbacaan, dan kesesuaian naskah dengan kebutuhan pembelajaran.',
    body: [
      '<p>Bedah naskah buku ajar dilakukan bersama penulis untuk meninjau kesiapan naskah sebelum masuk tahap penyuntingan. Peninjauan mencakup struktur bab, keterbacaan, dan kesesuaian isi dengan capaian pembelajaran.</p>',
      '<h2>Struktur bab</h2>',
      '<p>Setiap bab diperiksa urutannya: tujuan pembelajaran, uraian materi, contoh, latihan, dan ringkasan. Bagian yang terlalu panjang dipecah agar mudah diikuti pembaca.</p>',
      '<p>Peninjauan juga mencakup tabel, gambar, dan keterangan sumber. Semua elemen harus mendukung materi, bukan sekadar hiasan.</p>',
      '<p>Hasil peninjauan dipakai penulis untuk merevisi naskah sebelum diajukan untuk pengurusan ISBN.</p>'
    ]
  },
  {
    slug: 'diskusi-isbn-dan-doi',
    date: '2026-09-12',
    title: 'Diskusi ISBN dan DOI',
    excerpt: 'Penjelasan perbedaan ISBN untuk buku dan DOI untuk artikel jurnal, serta cara mengurusnya.',
    body: [
      '<p>Diskusi terbuka tentang ISBN dan DOI diadakan untuk menjawab pertanyaan penulis soal identitas terbitan. Keduanya sering dianggap sama, padahal dipakai untuk jenis terbitan yang berbeda.</p>',
      '<h2>ISBN untuk buku</h2>',
      '<p>ISBN diberikan kepada buku dan terbitan monografis. Pengajuan dilakukan sebelum buku dicetak, karena nomor tersebut tercetak di halaman hak cipta dan sampul belakang.</p>',
      '<h2>DOI untuk artikel</h2>',
      '<p>DOI diberikan kepada artikel jurnal yang sudah terbit. Fungsinya sebagai penanda permanen yang bisa dipakai untuk sitasi, bukan pengganti ISBN.</p>',
      '<p>Pertanyaan seputar berkas yang perlu disiapkan dan lama proses pengajuan dibahas di akhir sesi.</p>'
    ]
  },
  {
    slug: 'workshop-tata-letak-buku',
    date: '2026-08-23',
    title: 'Workshop tata letak buku',
    excerpt: 'Praktik mengatur margin, tipografi, dan halaman buku agar nyaman dibaca.',
    body: [
      '<p>Workshop tata letak buku membahas pengaturan halaman yang nyaman dibaca: ukuran kertas, margin, jenis huruf, jarak baris, dan posisi nomor halaman.</p>',
      '<h2>Praktik langsung</h2>',
      '<p>Peserta mengatur satu bab contoh dengan ukuran A5, huruf Palatino Linotype 12pt, dan margin 2 × 2 cm. Pengaturan ini sama dengan ketentuan naskah yang dipakai Kontau Publishing.</p>',
      '<p>Bagian lain membahas penempatan gambar, tabel, dan keterangan. Semua elemen diatur agar tidak memotong teks dan tetap terbaca saat dicetak.</p>',
      '<p>Berkas hasil latihan bisa dipakai sebagai contoh format untuk naskah berikutnya.</p>'
    ]
  }
];