# CRUD Data Mahasiswa - PHP Native + MySQL (MySQLi)

Tugas Pertemuan 8 - Pemrograman Web.

## Cara menjalankan di XAMPP
1. Buka **XAMPP Control Panel**, klik **Start** pada **Apache** dan **MySQL**.
2. Salin folder `crud-mahasiswa` ke `C:\xampp\htdocs\` (di macOS/Linux: `/opt/lampp/htdocs/`).
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih file `database.sql`, lalu klik **Import**.
   Database `db_mahasiswa` dan tabel `mahasiswa` (beserta 5 data contoh) akan terbuat.
4. Buka `http://localhost/crud-mahasiswa/` di browser.

Jika user/password MySQL-mu bukan bawaan XAMPP (`root` tanpa password), ubah di `koneksi.php`.

## Struktur file
| File | Fungsi |
|---|---|
| `database.sql` | Membuat database, tabel, dan data contoh |
| `koneksi.php` | Koneksi MySQLi |
| `functions.php` | Escape output, CSRF, flash message, validasi, cek NRP duplikat |
| `index.php` | **Read**: daftar data + pencarian |
| `tambah.php` | **Create**: formulir tambah data |
| `edit.php` | **Update**: formulir ubah data |
| `hapus.php` | **Delete**: hapus data (POST + token CSRF) |
| `includes/` | Potongan tampilan: header, footer, form |
| `assets/style.css` | Tampilan |

## Keamanan
- **Prepared statement** (`prepare`, `bind_param`, `execute`) di semua query, sehingga input pengguna tidak bisa menyisipkan SQL (SQL injection).
- **Validasi input di server**: NRP 10 digit angka, nama 3-100 karakter (huruf/spasi/titik/apostrof/tanda hubung), jurusan harus salah satu dari daftar, email format valid dan maksimal 100 karakter.
- **Cek NRP duplikat** di PHP, ditambah `UNIQUE KEY` di database sebagai pengaman kedua.
- **Escape output** dengan `htmlspecialchars` (fungsi `e()`) untuk mencegah XSS.
- **Hapus lewat POST + token CSRF**, bukan link biasa, sehingga data tidak bisa terhapus hanya karena sebuah link dibuka.
- **Pesan error database tidak ditampilkan** ke pengguna; hanya dicatat di log PHP.
- ID dari URL divalidasi sebagai bilangan bulat positif.

## Daftar uji manual
- [ ] Halaman daftar menampilkan 5 data contoh
- [ ] Tambah data valid: muncul pesan sukses dan data ada di daftar
- [ ] Tambah dengan NRP yang sudah ada: muncul pesan "NRP ini sudah terdaftar."
- [ ] Tambah dengan kolom kosong, NRP bukan 10 digit, atau email salah: muncul pesan error per kolom dan isian tidak hilang
- [ ] Edit: formulir terisi data lama, ubah lalu Update, data di daftar berubah
- [ ] Edit dengan NRP milik mahasiswa lain: ditolak
- [ ] Hapus: muncul konfirmasi, lalu data hilang
- [ ] Cari "dewi", "statistika", atau sebagian NRP: tabel menyaring hasil
- [ ] Buka `edit.php?id=9999` atau `edit.php?id=abc`: kembali ke daftar dengan pesan error
- [ ] Coba isi nama dengan `<script>alert(1)</script>`: ditolak oleh validasi
- [ ] Coba cari `' OR '1'='1`: tidak error dan tidak menampilkan semua data

## Kebutuhan
PHP 8.0 atau lebih baru (bawaan XAMPP terbaru) dengan ekstensi `mysqli`/`mysqlnd` dan `mbstring` yang aktif secara default.
