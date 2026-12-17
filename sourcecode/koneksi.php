<?php
/**
 * Koneksi database menggunakan MySQLi (object oriented).
 * Pengaturan bawaan XAMPP: user "root" dengan password kosong.
 */

// Setiap error MySQLi dilempar sebagai exception supaya bisa ditangani dengan try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_mahasiswa';

try {
    $koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Detail error dicatat di log server, tidak ditampilkan ke pengguna
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL di XAMPP sudah menyala dan database sudah diimport (lihat README).');
}
