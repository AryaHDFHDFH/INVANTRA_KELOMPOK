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
| Tampilan harga jual dan CSS halaman supplier | Menemukan masalah tampilan dan memberi perbaikannya | Menambahkan harga jual di database dan MVC, lalu memasang perbaikan |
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

**Alat AI:** ChatGPT (OpenAI), Gemini (Google)  
**Waktu:** Desember 2026  
**Peran AI:** Asisten perancangan UI/UX, pembuat draf kode, pemberi rekomendasi, dan pemeriksa kode.

### Cara penggunaan

1. Saya memberikan struktur repository, ketentuan tugas dosen, serta kebutuhan tampilan aplikasi INVENTRA kepada AI.
2. AI membantu menganalisis struktur frontend dan memberikan rekomendasi perbaikan tanpa mengubah ketentuan maupun alur kerja backend.
3. Saya menggunakan AI untuk membantu menyusun rancangan desain melalui dokumentasi `DESIGN.md` dan prompt implementasi UI.
4. Perubahan tampilan dilakukan secara bertahap, mulai dari halaman login, dashboard, barang, kategori, hingga supplier.
5. Saya memastikan perubahan tampilan tidak merusak fungsi PHP, Controller, dan integrasi dengan Model yang dikerjakan anggota backend.
6. Saya memeriksa hasil perubahan pada aplikasi secara langsung dan melakukan perbaikan apabila ditemukan masalah.
7. Saya mengelola perubahan frontend menggunakan Git agar pembaruan dapat dilacak melalui commit.

### Rincian per file

| File/Bagian | Bantuan AI | Yang saya kerjakan |
|---|---|---|
| `views/auth/login.php` | Rekomendasi desain, struktur UI, dan perbaikan tampilan | Menentukan dan menerapkan tampilan login |
| `views/dashboard/` | Rekomendasi tata letak dan penyajian informasi | Menyesuaikan tampilan dashboard dengan kebutuhan aplikasi |
| `views/barang/` | Rekomendasi desain tabel, form, dan komponen UI | Mengintegrasikan tampilan dengan data barang |
| `views/kategori/` | Rekomendasi desain halaman dan form CRUD | Menyesuaikan tampilan kategori |
| `views/supplier/` | Rekomendasi desain halaman dan form CRUD | Menyesuaikan tampilan supplier |
| `views/layouts/` | Rekomendasi konsistensi komponen layout | Menyesuaikan header, navigasi, dan footer |
| `assets/css/style.css` | Draf dan rekomendasi styling, responsive design, serta animasi | Memeriksa dan menerapkan perubahan CSS |
| `assets/js/script.js` | Bantuan penyusunan dan perbaikan interaksi antarmuka | Mengintegrasikan dan menguji interaksi JavaScript |
| `DESIGN.md` | Membantu menyusun dokumentasi standar desain UI | Meninjau dan menentukan kebutuhan desain |
| `AI_USAGE.md` | Membantu penyusunan dokumentasi penggunaan AI | Memeriksa dan menyesuaikan isi dokumentasi |

### Contoh permintaan ke AI

- Meminta AI menganalisis struktur frontend INVENTRA sebelum memberikan rekomendasi perubahan.
- Meminta rancangan ulang tampilan seluruh halaman agar memiliki konsistensi visual.
- Meminta desain login yang lebih rapi dan profesional.
- Meminta rekomendasi desain tabel, form, dashboard, navigasi, dan komponen lainnya.
- Meminta perbaikan responsive design agar aplikasi nyaman digunakan melalui perangkat mobile.
- Meminta agar perubahan UI tidak mengubah logika PHP, Controller, dan integrasi backend.
- Meminta pemeriksaan terhadap kemungkinan error setelah perubahan CSS dan JavaScript.
- Meminta bantuan menyusun dokumentasi `DESIGN.md` sebagai pedoman implementasi desain.

### Pengujian yang saya lakukan

| Pengujian | Hasil |
|---|---|
| Tampilan halaman login | Diperiksa melalui aplikasi |
| Tampilan dashboard | Diperiksa melalui aplikasi |
| Tampilan halaman barang | Diperiksa melalui aplikasi |
| Tampilan halaman kategori dan supplier | Diperiksa melalui aplikasi |
| Navigasi antarhalaman | Perlu pengujian akhir |
| Tampilan pada perangkat mobile | Diperiksa dan dilakukan perbaikan |
| Integrasi form dengan Controller | Perlu pengujian akhir |
| Konsistensi tampilan setelah perubahan CSS | Diperiksa melalui aplikasi |

### Masalah yang ditemukan dan diperbaiki

| Masalah | Penyelesaian |
|---|---|
| Tampilan ant halaman belum konsisten | Dilakukan penyesuaian desain pada seluruh halaman |
| Desain sebelumnya menggunakan pendekatan Bauhaus yang tidak lagi diinginkan | Mengubah arah desain menjadi lebih sederhana dan profesional |
| Tampilan mobile mengalami masalah scrolling | Dilakukan perbaikan pada CSS dan JavaScript |
| Beberapa komponen UI belum memiliki konsistensi visual | Menyesuaikan styling komponen |
| Perubahan frontend berisiko memengaruhi struktur backend | Mempertahankan logika PHP dan fokus pada bagian antarmuka |

### Yang saya pelajari

- Memisahkan tanggung jawab View, Controller, dan Model dalam arsitektur MVC.
- Memahami hubungan antara tampilan HTML dengan data yang dikirim oleh Controller.
- Menggunakan CSS untuk membangun tampilan yang konsisten dan responsive.
- Menggunakan JavaScript untuk menambahkan interaksi pada antarmuka.
- Memahami pentingnya menjaga integrasi frontend dan backend ketika melakukan perubahan UI.
- Menggunakan Git untuk mengelola perubahan dan riwayat pengembangan frontend.
- Menyusun dokumentasi desain agar proses pengembangan antarmuka memiliki pedoman yang jelas.

### Pernyataan

AI digunakan sebagai alat bantu dalam proses perancangan, implementasi, dan pemeriksaan frontend. Saya tetap bertanggung jawab dalam menentukan kebutuhan tampilan, meninjau hasil yang diberikan AI, menerapkan perubahan pada repository, menguji aplikasi, serta memastikan perubahan frontend tidak merusak fungsionalitas aplikasi INVENTRA.

Saya memahami bahwa bantuan AI tidak menggantikan tanggung jawab saya sebagai pengembang. Setiap perubahan yang digunakan dalam proyek harus diperiksa dan disesuaikan dengan kebutuhan serta ketentuan tugas perkuliahan.