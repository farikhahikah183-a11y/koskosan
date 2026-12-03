<?php
/* ============================================================
 * Nama file    : login.php
 * Fungsi       : Halaman login admin dan proses verifikasi login.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/includes/auth.php';

/* Jika sudah login, langsung ke halaman utama. */
if (isLoggedIn()) {
    redirect('index.php');
}

/* Inisialisasi variabel error untuk menampilkan notifikasi. */
$error = '';

/* ===== SETUP TOKEN CSRF ===== */
/* Buat token CSRF dan simpan di session. */
$tokenCSRF = buatTokenCSRF();

/* ===== PROSES FORM LOGIN ===== */
/* Jika form disubmit via POST, lakukan proses verifikasi. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* ===== VALIDASI CSRF ===== */
    /* Validasi token CSRF dari form. */
    if (!validasiTokenCSRF()) {
        /* Token tidak valid, beri error. */
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman lalu coba lagi.';
    } else {
        /* ===== AMBIL DAN BERSIHKAN INPUT ===== */
        /* Bersihkan username dari input pengguna. */
        $username = bersih($_POST['username'] ?? '');
        /* Ambil password dari input pengguna. */
        $password = $_POST['password'] ?? '';

        /* ===== VALIDASI INPUT SERVER ===== */
        /* Username dan password wajib diisi. */
        if ($username === '' || $password === '') {
            /* Error jika form kosong. */
            $error = 'Username dan password wajib diisi.';
        } else {
            /* ===== CARI ADMIN DI DATABASE ===== */
            /* Query untuk mencari data admin berdasarkan username. */
            $stmt = getDB()->prepare('SELECT id, username, password FROM admin WHERE username = ?');
            /* Binding username sebagai parameter prepared statement. */
            $stmt->execute([$username]);
            /* Ambil satu baris data admin. */
            $admin = $stmt->fetch();

            /* ===== VERIFIKASI PASSWORD ===== */
            /* password_verify memeriksa password aman terhadap hash database. */
            if ($admin !== false && password_verify($password, $admin['password'])) {
                /* Set id admin dan nama admin di session. */
                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['admin_nama'] = $admin['username'];
                /* Regenerate session id untuk memperkuat keamanan session. */
                session_regenerate_id(true);
                /* Hapus token CSRF setelah token dipakai. */
                unset($_SESSION['csrf_token']);
                /* Redirect ke halaman utama admin. */
                redirect('dashboard.php');
            } else {
                /* Username atau password salah. */
                $error = 'Username atau password salah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Kos</title>
    <!-- Memuat Bootstrap 5 CSS dari CDN. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Container pusat untuk menampilkan card login. -->
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-4">
            <!-- Card login. -->
            <div class="card shadow">
                <div class="card-body">
                    <h1 class="h4 card-title text-center mb-1">Manajemen Kos</h1>
                    <p class="text-center text-muted">Login admin untuk mengelola data kos.</p>

                    <!-- Tampilkan pesan error jika ada. -->
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger"><?= esc($error) ?></div>
                    <?php endif; ?>

                    <!-- Form login dengan token CSRF. -->
                    <form method="POST" action="login.php" novalidate>
                        <!-- Token CSRF. -->
                        <input type="hidden" name="csrf_token" value="<?= esc($tokenCSRF) ?>">
                        <!-- Field username. -->
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <!-- Field password. -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <!-- Tombol submit login. -->
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
