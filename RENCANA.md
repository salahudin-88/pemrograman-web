# Rencana Pengembangan SiBuku

## 1. Tujuan

Membangun aplikasi web katalog buku sederhana bernama **SiBuku** menggunakan Laravel 12. Aplikasi dipakai oleh satu operator lokal untuk mencatat dan mengelola data buku.

## 2. Cakupan Tahap Awal

### Termasuk

- Dashboard dengan ringkasan jumlah buku dan akses ke daftar buku.
- Melihat daftar buku dengan pagination.
- Menambah, melihat, mengubah, dan menghapus data buku.
- Mencari buku berdasarkan judul, kode buku, atau penulis.
- Memfilter daftar buku berdasarkan kategori.
- Validasi input dan konfirmasi sebelum penghapusan.

### Belum termasuk

- Login, hak akses, dan pengelolaan banyak operator.
- Peminjaman, pengembalian, atau denda.
- Unggah dan penyimpanan gambar sampul.
- Pengelolaan kategori secara terpisah.
- API publik, notifikasi, dan deployment.

## 3. Asumsi dan Teknologi

- Proyek menggunakan Laravel 12 dan PHP 8.2 atau lebih baru.
- Antarmuka dibuat dengan Blade dan komponen frontend yang sudah tersedia di proyek.
- Aplikasi berjalan secara lokal untuk satu operator; login tidak diperlukan pada tahap ini.
- Gunakan SQLite lokal yang disediakan scaffold Laravel sebagai pilihan awal. Jika proyek sudah dikonfigurasi memakai database lain, gunakan konfigurasi tersebut melalui `.env`.
- Kategori disimpan sebagai nilai pada data buku dan dikelola melalui pilihan yang konsisten di formulir. Fitur tambah/edit kategori tidak termasuk.

## 4. Rancangan Data Buku

Buat tabel `books` dengan kolom berikut:

| Kolom | Aturan |
|---|---|
| `id` | Primary key |
| `code` | Wajib dan unik |
| `title` | Wajib |
| `author` | Wajib |
| `publisher` | Opsional |
| `publication_year` | Opsional; jika diisi harus berupa tahun yang valid |
| `category` | Wajib; nilai dipilih dari kategori yang disediakan aplikasi |
| `created_at`, `updated_at` | Dikelola Laravel |

Tidak ada kolom stok atau status peminjaman karena alur sirkulasi buku berada di luar cakupan tahap awal.

## 5. Rencana Pelaksanaan

### Tahap 1 — Persiapan proyek

- [ ] Pastikan `.env` menunjuk ke database lokal yang akan digunakan.
- [ ] Pastikan migrasi bawaan Laravel dapat dijalankan.
- [ ] Tentukan daftar kategori awal yang konsisten untuk formulir tambah/edit dan filter daftar.

**Hasil:** proyek dapat dijalankan dan koneksi database siap.

### Tahap 2 — Data dan model buku

- [ ] Buat migration tabel `books` dengan kolom dan aturan pada bagian 4.
- [ ] Buat model `Book` dan izinkan hanya atribut yang diperlukan untuk disimpan.
- [ ] Jalankan migration dan verifikasi tabel terbentuk.

**Hasil:** data buku memiliki struktur penyimpanan yang siap dipakai.

### Tahap 3 — Daftar dan dashboard

- [ ] Buat controller untuk halaman katalog.
- [ ] Ganti halaman sambutan bawaan pada `routes/web.php` dengan dashboard SiBuku.
- [ ] Buat halaman daftar buku menggunakan Blade.
- [ ] Tampilkan jumlah buku dan pagination pada daftar.

**Hasil:** operator dapat membuka dashboard dan melihat katalog.

### Tahap 4 — Tambah, ubah, dan hapus buku

- [ ] Tambahkan route dan formulir untuk membuat buku.
- [ ] Tambahkan route dan formulir untuk mengubah buku.
- [ ] Validasi kode unik, judul, penulis, kategori, dan tahun terbit.
- [ ] Tambahkan aksi hapus dengan konfirmasi sebelum data dihapus.
- [ ] Tampilkan pesan keberhasilan dan kesalahan validasi kepada operator.

**Hasil:** operator dapat mengelola data buku melalui antarmuka.

### Tahap 5 — Pencarian dan filter

- [ ] Tambahkan pencarian yang mencocokkan judul, kode, atau penulis.
- [ ] Tambahkan filter kategori.
- [ ] Pertahankan kata pencarian dan kategori terpilih saat berpindah halaman.
- [ ] Pastikan pencarian dan filter dapat digunakan bersamaan.

**Hasil:** operator dapat menemukan buku dengan cepat, termasuk pada katalog yang memiliki banyak halaman.

### Tahap 6 — Verifikasi dan penyelesaian

- [ ] Uji alur tambah, ubah, dan hapus buku.
- [ ] Uji penolakan kode duplikat dan input wajib yang kosong.
- [ ] Uji pencarian pada masing-masing bidang: judul, kode, dan penulis.
- [ ] Uji filter kategori, kombinasi pencarian-filter, serta pagination.
- [ ] Periksa tampilan kosong ketika belum ada buku atau hasil pencarian tidak ditemukan.

**Hasil:** fungsi utama SiBuku bekerja sesuai kriteria penerimaan.

## 6. Rute yang Direncanakan

Gunakan pola resource Laravel untuk katalog buku, dengan nama route yang konsisten. Secara konseptual:

| Metode | Tujuan |
|---|---|
| `GET /` | Dashboard |
| `GET /books` | Daftar, pencarian, filter, pagination |
| `GET /books/create` | Form tambah buku |
| `POST /books` | Simpan buku baru |
| `GET /books/{book}/edit` | Form ubah buku |
| `PUT/PATCH /books/{book}` | Simpan perubahan buku |
| `DELETE /books/{book}` | Hapus buku |

## 7. Kriteria Penerimaan

- Operator dapat menambah buku dengan kode unik dan melihatnya di daftar.
- Operator dapat mengubah data buku dan perubahan tersimpan.
- Operator dapat menghapus buku setelah mengonfirmasi tindakan.
- Kode duplikat dan data wajib yang tidak valid ditolak dengan pesan yang jelas.
- Pencarian menemukan buku berdasarkan judul, kode, maupun penulis.
- Filter kategori dan pencarian bisa diterapkan bersamaan.
- Pagination tetap mempertahankan pencarian dan filter yang aktif.
- Dashboard dan daftar menampilkan kondisi yang jelas saat belum ada data atau hasil tidak ditemukan.

## 8. Struktur Laravel yang Diperkirakan

```text
app/
  Http/Controllers/BookController.php
  Models/Book.php
database/
  migrations/*_create_books_table.php
resources/views/
  dashboard.blade.php
  books/
    index.blade.php
    create.blade.php
    edit.blade.php
routes/
  web.php
tests/Feature/
  BookManagementTest.php
```

Struktur ini merupakan target implementasi; sesuaikan dengan pola yang ditemukan di proyek saat mulai mengerjakan tahap-tahap di atas.
