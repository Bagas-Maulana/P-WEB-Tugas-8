<?php
/**
 * CREATE: menambah data mahasiswa.
 */
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/functions.php';

$data   = ['nrp' => '', 'nama' => '', 'jurusan' => '', 'email' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$data, $errors] = validasi_mahasiswa($_POST);

    // Cek duplikasi NRP
    if (!$errors && nrp_sudah_ada($koneksi, $data['nrp'])) {
        $errors['nrp'] = 'NRP ini sudah terdaftar.';
    }

    if (!$errors) {
        try {
            $stmt = $koneksi->prepare('INSERT INTO mahasiswa (nrp, nama, jurusan, email) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $data['nrp'], $data['nama'], $data['jurusan'], $data['email']);
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Data ' . $data['nama'] . ' berhasil ditambahkan.');
            redirect('index.php');
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1062) {      // duplicate entry (UNIQUE nrp)
                $errors['nrp'] = 'NRP ini sudah terdaftar.';
            } else {
                error_log('Gagal menambah data: ' . $e->getMessage());
                $errors['umum'] = 'Terjadi kesalahan saat menyimpan data. Coba lagi.';
            }
        }
    }
}

$judul_halaman = 'Tambah Mahasiswa';
$menu_aktif = 'tambah';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Tambah Mahasiswa</h1>
    <p>Isi semua kolom, lalu klik Simpan.</p>
  </div>
</div>

<div class="card card-form">
  <?php
  $aksi = 'tambah.php';
  $teks_tombol = 'Simpan';
  require __DIR__ . '/includes/form.php';
  ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
