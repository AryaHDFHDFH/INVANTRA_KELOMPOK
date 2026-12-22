# Dokumentasi Penggunaan AI: INVENTRA

Dokumen ini mencatat bagian proyek yang dikerjakan dengan bantuan AI, cara hasilnya diperiksa, dan bagian yang dikerjakan sendiri.

| Bagian | Penanggung jawab |
|---|---|
| Backend: database, PDO, Model | Hisyam |
| Frontend: Controller, View | Arya |

---

## Backend (Hisyam)

**Alat AI:** Claude (Anthropic), model Claude Opus 5.6
**Waktu:** 22-23 Desember 2026
**Peran AI:** mentor, pembuat draf kode, dan pemeriksa kode

### Cara penggunaan

1. Saya memberikan konteks proyek, ketentuan dosen, dan kontrak method yang dibutuhkan Controller.
2. AI memeriksa repository terlebih dahulu tanpa mengubah file. Setelah itu saya menyetujui rancangannya.
3. Backend dikerjakan bertahap, satu file setiap tahap, disertai penjelasan kode.
4. Saya memasang kode di laptop, menguji hasilnya di XAMPP, lalu melakukan commit sendiri.
5. Pada setiap tahap saya menjawab pertanyaan pemahaman, lalu AI mengoreksi jawaban yang belum tepat.

### Rincian per file

| File | Bantuan AI | Yang saya kerjakan |
|---|---|---|
| `database/db_inventra.sql` | Rancangan tabel dan kode SQL | Menyetujui rancangan, mengimpor, menguji foreign key |
| `config/database.php` | Kode | Memasang dan menguji koneksi |
| `config/.htaccess`, `database/.htaccess` | Usulan dan isi file | Membuat file dan menguji akses ditolak (403) |
| `models/User.php` | Kode | Memasang dan menguji login |
| `models/Kategori.php` | Kode | Memasang dan menguji CRUD |
| `models/Supplier.php` | Review dan kode `countAll()` | Menulis constructor dan lima method CRUD dengan mengikuti pola `Kategori.php` |
| `models/Barang.php` | Kode CRUD, JOIN, statistik, pencarian, dan pagination | Memasang dan menguji setiap tahap |
| `index.php` | Menemukan lima baris `require_once` yang hilang dan memberi perbaikannya | Menerapkan perbaikan path |
| `AI_USAGE.md` | Draf dokumen ini | Memeriksa isinya |

AI juga membuat skrip uji sementara (`uji_*.php`). Skrip tersebut tidak termasuk dalam aplikasi.

### Contoh permintaan ke AI

- "Lakukan audit terhadap repository terlebih dahulu", tanpa membuat atau mengubah file.
- Meminta penjelasan tujuan file, hubungan dengan komponen lain, dan alasan pemilihan sintaks.
- Mengirim kode `Supplier.php` yang saya tulis untuk diperiksa.
- Mengirim pesan error `Call to undefined method Supplier::countAll()` untuk dicari penyebabnya.

### Pengujian yang saya lakukan

| Pengujian | Hasil |
|---|---|
| Menghapus kategori yang masih dipakai barang | Ditolak, kode 1451 |
| Koneksi PDO ke `db_inventra` | Berhasil |
| Membuka folder yang dilindungi lewat browser | 403 Forbidden |
| Login | Berhasil |
| CRUD kategori | Berhasil |
| Skrip uji `Barang`: JOIN, CRUD, dan kategori yang tidak ada | Sesuai, data tidak valid ditolak dengan kode 1452 |
| Statistik dashboard | Sesuai |
| Fitur barang lewat aplikasi, dari tambah sampai hapus | Berhasil |

AI juga menguji kode di lingkungan terpisah sebelum memberikannya kepada saya.

### Masalah yang ditemukan dan diperbaiki

| Masalah | Penyelesaian |
|---|---|
| Path `index.php` masih menuju `../backend/` | Diubah ke folder di root |
| Lima baris `require_once` terhapus saat memperbaiki path | Ditambahkan kembali |
| `Supplier.php` belum memiliki `countAll()` | Method ditambahkan |
| File SQL dapat dibuka lewat browser | Akses ditolak dengan `.htaccess` |

### Yang saya pelajari

- `bindParam()` membuat input diperlakukan sebagai nilai, bukan perintah SQL.
- `password_verify()` diperlukan karena hash dari password yang sama selalu berbeda.
- Session diatur oleh Controller, sedangkan Model berfokus pada data.
- Kolom `id` pada query JOIN harus ditulis lengkap, misalnya `barang.id`, agar tidak ambigu.
- `kategori_id` disimpan di tabel barang agar nama kategori tidak berulang.
- `ORDER BY` tidak dapat memakai `bindParam()`, sehingga pilihannya dibatasi dengan daftar tetap.

### Pernyataan

Sebagian besar kode backend awalnya dibuat oleh AI, kemudian saya pasang, uji, dan pelajari. Saya bertanggung jawab atas kode backend yang dikumpulkan.

---

## Frontend (Arya)

*Diisi oleh Arya.*