<?php
/**
 * UPDATE: mengubah data mahasiswa.
 */
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/functions.php';

// ID dari URL harus bilangan bulat positif
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    set_flash('error', 'ID mahasiswa tidak valid.');
    redirect('index.php');
}

// Ambil data lama
$stmt = $koneksi->prepare('SELECT nrp, nama, jurusan, email FROM mahasiswa WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    set_flash('error', 'Data mahasiswa tidak ditemukan.');
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$data, $errors] = validasi_mahasiswa($_POST);

    // NRP boleh sama dengan miliknya sendiri, tetapi tidak dengan mahasiswa lain
    if (!$errors && nrp_sudah_ada($koneksi, $data['nrp'], $id)) {
        $errors['nrp'] = 'NRP ini sudah dipakai mahasiswa lain.';
    }

    if (!$errors) {
        try {
            $stmt = $koneksi->prepare('UPDATE mahasiswa SET nrp = ?, nama = ?, jurusan = ?, email = ? WHERE id = ?');
            $stmt->bind_param('ssssi', $data['nrp'], $data['nama'], $data['jurusan'], $data['email'], $id);
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Data ' . $data['nama'] . ' berhasil diperbarui.');
            redirect('index.php');
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1062) {
                $errors['nrp'] = 'NRP ini sudah dipakai mahasiswa lain.';
            } else {
                error_log('Gagal mengubah data: ' . $e->getMessage());
                $errors['umum'] = 'Terjadi kesalahan saat menyimpan perubahan. Coba lagi.';
            }
        }
    }
}

$judul_halaman = 'Edit Mahasiswa';
$menu_aktif = '';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Edit Mahasiswa</h1>
    <p>Ubah data yang diperlukan, lalu klik Update.</p>
  </div>
</div>

<div class="card card-form">
  <?php
  $aksi = 'edit.php?id=' . $id;
  $teks_tombol = 'Update';
  require __DIR__ . '/includes/form.php';
  ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
