<?php
/**
 * READ: menampilkan daftar mahasiswa, dengan pencarian.
 */
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/functions.php';

$cari = isset($_GET['cari']) && is_string($_GET['cari']) ? trim($_GET['cari']) : '';

if ($cari !== '') {
    // Karakter % dan _ milik pengguna di-escape agar tidak dianggap wildcard
    $kata = '%' . addcslashes($cari, '%_\\') . '%';
    $stmt = $koneksi->prepare(
        'SELECT id, nrp, nama, jurusan, email FROM mahasiswa
         WHERE nrp LIKE ? OR nama LIKE ? OR jurusan LIKE ? OR email LIKE ?
         ORDER BY id DESC'
    );
    $stmt->bind_param('ssss', $kata, $kata, $kata, $kata);
} else {
    $stmt = $koneksi->prepare('SELECT id, nrp, nama, jurusan, email FROM mahasiswa ORDER BY id DESC');
}
$stmt->execute();
$hasil = $stmt->get_result();
$jumlah = $hasil->num_rows;

$judul_halaman = 'Daftar Mahasiswa';
$menu_aktif = 'data';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Daftar Mahasiswa</h1>
    <p><?= $jumlah ?> data<?= $cari !== '' ? ' ditemukan untuk &ldquo;' . e($cari) . '&rdquo;' : ' tersimpan' ?></p>
  </div>
  <a href="tambah.php" class="btn btn-primary">+ Tambah mahasiswa</a>
</div>

<div class="card">
  <form method="get" action="index.php" class="search">
    <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari NRP, nama, jurusan, atau email" aria-label="Cari mahasiswa">
    <button type="submit" class="btn btn-ghost">Cari</button>
    <?php if ($cari !== ''): ?><a href="index.php" class="btn btn-ghost">Reset</a><?php endif; ?>
  </form>

  <?php if ($jumlah === 0): ?>
    <div class="empty">
      <p><?= $cari !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada data mahasiswa.' ?></p>
    </div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>NRP</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Email</th>
            <th class="col-aksi">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = $hasil->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td class="nrp"><?= e($row['nrp']) ?></td>
              <td class="nama"><?= e($row['nama']) ?></td>
              <td><span class="tag"><?= e($row['jurusan']) ?></span></td>
              <td class="email"><?= e($row['email']) ?></td>
              <td class="aksi">
                <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-ghost">Edit</a>
                <form method="post" action="hapus.php" class="inline" data-konfirmasi data-nama="<?= e($row['nama']) ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php
$stmt->close();
require __DIR__ . '/includes/footer.php';
