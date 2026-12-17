<?php
/**
 * DELETE: menghapus data mahasiswa.
 * Hanya menerima POST + token CSRF, sehingga tidak bisa terpicu hanya lewat membuka link.
 */
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
csrf_check();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    set_flash('error', 'ID mahasiswa tidak valid.');
    redirect('index.php');
}

try {
    $stmt = $koneksi->prepare('DELETE FROM mahasiswa WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $terhapus = $stmt->affected_rows > 0;
    $stmt->close();

    if ($terhapus) {
        set_flash('success', 'Data mahasiswa berhasil dihapus.');
    } else {
        set_flash('error', 'Data tidak ditemukan atau sudah dihapus.');
    }
} catch (mysqli_sql_exception $e) {
    error_log('Gagal menghapus data: ' . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan saat menghapus data.');
}

redirect('index.php');
