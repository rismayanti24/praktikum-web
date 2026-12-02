# Rancangan Praktik Aplikasi Terintegrasi (Modul 13)

Katalog Buku Laboratorium, lanjutan proyek praktikum-web (Modul 12).

## 1. Kasus dan Pengguna

Petugas laboratorium (admin) mengelola katalog buku. Mahasiswa (pembaca) mencari buku tanpa mengubah data. Modul 12 sudah menyediakan login, dua peran, serta data buku dan kategori. Penambahan yang direncanakan adalah filter pencarian pada halaman daftar buku.

Cara pengumpulan kebutuhan: simulasi. Penulis membayangkan diri sebagai dua pengguna, yaitu petugas laboratorium (admin) dan mahasiswa (pembaca), lalu mencatat kebutuhan masing-masing terhadap katalog buku.

Simulasi sebagai admin: jumlah buku yang dikelola terus bertambah, sehingga daftar buku sulit ditelusuri saat akan mengubah atau menghapus satu buku. Admin membutuhkan pencarian judul dan filter kategori, namun fungsi tambah, ubah, dan hapus tetap harus tersedia.

Simulasi sebagai pembaca: pembaca ingin menemukan buku dengan cepat, misalnya dengan mengetik kata "Laravel". Pembaca hanya perlu melihat dan mencari buku. Pembaca tidak boleh mengubah data.

| Pengguna | Masalah | Kebutuhan terukur |
|---|---|---|
| Admin (petugas lab) | Daftar buku sulit ditelusuri | Cari judul dan filter kategori, tetap bisa tambah/ubah/hapus |
| Pembaca (mahasiswa) | Tidak cepat menemukan buku | Cari dan filter tanpa bisa mengubah data |

## 2. Use Case

| Aktor | Use case |
|---|---|
| Admin | Login, lihat daftar, cari judul, filter kategori, tambah, ubah, hapus, logout |
| Pembaca | Login, lihat daftar, cari judul, filter kategori, logout |

## 3. Matriks Kebutuhan dan Hak Akses

| Fitur | Admin | Pembaca | Kriteria penerimaan |
|---|---|---|---|
| Login/logout | Ya | Ya | Akun ber-hash; keluar mengakhiri sesi |
| Daftar dan cari | Ya | Ya | cari=Laravel menghasilkan BK002 |
| Filter kategori | Ya | Ya | Pemrograman menampilkan BK001 dan BK002 |
| Tambah/ubah/hapus | Ya | Tidak | Pembaca mendapat 403 walau mengetik URL langsung |

Batasan: HTML dan kontrol browser biasa tanpa CSS. Satu aplikasi dan satu repository individu lanjutan Modul 12. Tidak ada fitur peminjaman atau tabel baru di luar kebutuhan ini.

## 4. Skema Data

| Entitas | Atribut pokok | Relasi / aturan |
|---|---|---|
| users | id, name, email, password, role | Email unik; role admin/pembaca |
| kategoris | id, nama | Nama unik; satu kategori punya banyak buku |
| bukus | id, kode, judul, kategori_id | Kode unik; kategori_id FK ke kategoris.id |

Catatan: hanya atribut pokok yang dicantumkan. Kolom bawaan Laravel lainnya tidak ditulis.

## 5. Alur MVC (GET /buku?cari=Laravel)

| Langkah | Komponen | Hasil |
|---|---|---|
| 1. Pembaca memasukkan cari=Laravel | GET /buku -> BukuController@index | Query divalidasi |
| 2. Filter data | Model Buku dengan relasi Kategori | Hanya BK002 ditemukan |
| 3. Sajikan daftar | resources/views/buku/index.blade.php | Tabel satu baris tanpa aksi |
| 4. Pembaca coba /buku/create | auth -> can:kelola-buku | 403 sebelum controller CRUD |

## 6. Wireframe

Wireframe adalah rancangan tampilan untuk Modul 14, bukan hasil program yang sudah dikerjakan di Modul 13. File wireframe:

- docs/wireframe-pembaca.html
- docs/wireframe-admin.html

## 7. Backlog Praktik (untuk Modul 14)

| Urutan | Langkah praktik | Bukti selesai |
|---|---|---|
| 1 | Validasi cari (maks. 100 karakter) dan kategori_id yang ada | Input salah ditolak, input benar diterima |
| 2 | BukuController@index memfilter data dengan Eloquent | BK002 saja pada cari=Laravel |
| 3 | Blade daftar menampilkan filter dan tetap membedakan peran | Admin melihat aksi, pembaca tidak |
| 4 | Uji CRUD admin, larangan pembaca, dan relasi kategori | Matriks uji terisi dan issue ditutup |
| 5 | Commit perubahan dan susun laporan | Riwayat Git dan bukti browser asli |

## 8. Kriteria Penerimaan

| No | Kriteria |
|---|---|
| K1 | Diberikan akun pembaca dan BK001/BK002; ketika GET /buku?cari=Laravel; maka hanya BK002 tampil dan tidak ada kolom Aksi |
| K2 | Diberikan akun admin; ketika GET /buku?cari=Laravel; maka BK002 tampil beserta kolom Aksi dan tautan Tambah Buku |
| K3 | Diberikan kategori Pemrograman dipilih; ketika filter diterapkan; maka BK001 dan BK002 tampil |
| K4 | Diberikan kolom cari kosong dan kategori Semua; ketika filter diterapkan; maka semua buku tampil |
| K5 | Diberikan akun pembaca; ketika mengetik langsung /buku/create; maka muncul 403 dan form tidak terbuka |
| K6 | Diberikan cari lebih dari 100 karakter atau kategori_id yang tidak ada; ketika GET /buku; maka ditolak validasi |