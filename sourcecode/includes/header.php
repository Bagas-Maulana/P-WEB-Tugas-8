<?php
$judul_halaman = $judul_halaman ?? 'Data Mahasiswa';
$menu_aktif    = $menu_aktif ?? '';
$flash         = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul_halaman) ?> · Data Mahasiswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

  <header class="navbar">
    <div class="navbar__inner">
      <a href="index.php" class="brand"><span class="brand__mark">M</span> Data Mahasiswa</a>
      <nav class="menu">
        <a href="index.php" class="<?= $menu_aktif === 'data' ? 'active' : '' ?>">Daftar</a>
        <a href="tambah.php" class="<?= $menu_aktif === 'tambah' ? 'active' : '' ?>">Tambah</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['tipe']) ?>" role="status"><?= e($flash['pesan']) ?></div>
    <?php endif; ?>
