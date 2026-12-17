<?php
/**
 * Fungsi bantu: escape output, CSRF, flash message, dan validasi input.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape output agar aman dari XSS. */
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Daftar jurusan yang diizinkan (juga dipakai untuk validasi di server). */
function daftar_jurusan(): array
{
    return [
        'Teknik Informatika',
        'Sistem Informasi',
        'Teknik Komputer',
        'Teknik Elektro',
        'Teknik Mesin',
        'Teknik Sipil',
        'Matematika',
        'Statistika',
    ];
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $dikirim = $_POST['csrf_token'] ?? '';
    if (!is_string($dikirim) || !hash_equals(csrf_token(), $dikirim)) {
        http_response_code(419);
        die('Sesi tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

/* ---------- Flash message ---------- */

function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------- Validasi ---------- */

/** Ambil nilai teks dari array input; selain string dianggap kosong. */
function ambil_teks(array $input, string $kunci): string
{
    return (isset($input[$kunci]) && is_string($input[$kunci])) ? trim($input[$kunci]) : '';
}

/**
 * Validasi data mahasiswa.
 * Mengembalikan [data_bersih, daftar_error].
 */
function validasi_mahasiswa(array $input): array
{
    $data = [
        'nrp'     => ambil_teks($input, 'nrp'),
        'nama'    => preg_replace('/\s+/', ' ', ambil_teks($input, 'nama')),
        'jurusan' => ambil_teks($input, 'jurusan'),
        'email'   => ambil_teks($input, 'email'),
    ];
    $errors = [];

    // NRP
    if ($data['nrp'] === '') {
        $errors['nrp'] = 'NRP wajib diisi.';
    } elseif (!preg_match('/^[0-9]{10}$/', $data['nrp'])) {
        $errors['nrp'] = 'NRP harus berupa 10 digit angka.';
    }

    // Nama
    if ($data['nama'] === '') {
        $errors['nama'] = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($data['nama']) < 3) {
        $errors['nama'] = 'Nama minimal 3 karakter.';
    } elseif (mb_strlen($data['nama']) > 100) {
        $errors['nama'] = 'Nama maksimal 100 karakter.';
    } elseif (!preg_match("/^[\\p{L} .'\\-]+\$/u", $data['nama'])) {
        $errors['nama'] = 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.';
    }

    // Jurusan (harus salah satu dari daftar, bukan sekadar tidak kosong)
    if ($data['jurusan'] === '') {
        $errors['jurusan'] = 'Pilih salah satu jurusan.';
    } elseif (!in_array($data['jurusan'], daftar_jurusan(), true)) {
        $errors['jurusan'] = 'Jurusan tidak valid.';
    }

    // Email
    if ($data['email'] === '') {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (mb_strlen($data['email']) > 100) {
        $errors['email'] = 'Email maksimal 100 karakter.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email belum benar.';
    }

    return [$data, $errors];
}

/** Cek apakah NRP sudah dipakai mahasiswa lain (prepared statement). */
function nrp_sudah_ada(mysqli $db, string $nrp, int $kecuali_id = 0): bool
{
    $stmt = $db->prepare('SELECT id FROM mahasiswa WHERE nrp = ? AND id <> ? LIMIT 1');
    $stmt->bind_param('si', $nrp, $kecuali_id);
    $stmt->execute();
    $ada = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    return $ada;
}
