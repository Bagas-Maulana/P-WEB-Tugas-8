<?php
/**
 * Formulir yang dipakai bersama oleh tambah.php dan edit.php.
 * Variabel yang dibutuhkan: $data, $errors, $aksi, $teks_tombol
 */
$errors = $errors ?? [];
?>
<form method="post" action="<?= e($aksi) ?>" novalidate>
  <?= csrf_field() ?>

  <?php if (!empty($errors['umum'])): ?>
    <div class="alert alert-error"><?= e($errors['umum']) ?></div>
  <?php endif; ?>

  <div class="field <?= isset($errors['nrp']) ? 'invalid' : '' ?>">
    <label for="nrp">NRP</label>
    <input type="text" id="nrp" name="nrp" value="<?= e($data['nrp']) ?>" maxlength="10"
           inputmode="numeric" placeholder="10 digit angka" autocomplete="off">
    <?php if (isset($errors['nrp'])): ?><small class="error"><?= e($errors['nrp']) ?></small><?php endif; ?>
  </div>

  <div class="field <?= isset($errors['nama']) ? 'invalid' : '' ?>">
    <label for="nama">Nama lengkap</label>
    <input type="text" id="nama" name="nama" value="<?= e($data['nama']) ?>" maxlength="100"
           placeholder="Nama sesuai KTM" autocomplete="off">
    <?php if (isset($errors['nama'])): ?><small class="error"><?= e($errors['nama']) ?></small><?php endif; ?>
  </div>

  <div class="field <?= isset($errors['jurusan']) ? 'invalid' : '' ?>">
    <label for="jurusan">Jurusan</label>
    <select id="jurusan" name="jurusan">
      <option value="">Pilih jurusan</option>
      <?php foreach (daftar_jurusan() as $j): ?>
        <option value="<?= e($j) ?>" <?= $data['jurusan'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['jurusan'])): ?><small class="error"><?= e($errors['jurusan']) ?></small><?php endif; ?>
  </div>

  <div class="field <?= isset($errors['email']) ? 'invalid' : '' ?>">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" maxlength="100"
           placeholder="nama@student.its.ac.id" autocomplete="off">
    <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><?= e($teks_tombol) ?></button>
    <a href="index.php" class="btn btn-ghost">Batal</a>
  </div>
</form>
