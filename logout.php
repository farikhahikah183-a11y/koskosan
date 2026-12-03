<?php
/* ============================================================
 * Nama file    : logout.php
 * Fungsi       : Memproses logout admin dengan menghancurkan session.
 * Terhubung ke : includes/functions.php, includes/auth.php.
 * ============================================================ */
require_once __DIR__ . '/includes/functions.php';

/* ===== PROSES LOGOUT ===== */
/* Logout hanya diproses jika form dikirim via POST. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* ===== VALIDASI CSRF ===== */
    /* Ambil token dari form, bandingkan dengan token di session. */
    if (isset($_POST['csrf_token']) && $_POST['csrf_token'] === ($_SESSION['csrf_token'] ?? '')) {
        /* Hapus semua isi session. */
        $_SESSION = [];

        /* ===== PENGHENTIAN SESSION COOKIE ===== */
        /* Jika session menggunakan cookie, hapus cookie lewat setcookie. */
        if (ini_get('session.use_cookies')) {
            /* Ambil parameter session cookie. */
            $params = session_get_cookie_params();
            /* Hapus cookie dengan masa expired. */
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        /* Hancurkan session di server. */
        session_destroy();

        /* Hapus token CSRF dari session. */
        unset($_SESSION['csrf_token']);
    }
}

/* ===== REDIRECT KE HALAMAN LOGIN ===== */
/* Kirim ke halaman login setelah logout. */
redirect('login.php');
?>
