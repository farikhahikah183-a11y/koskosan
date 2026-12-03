<?php
/* ============================================================
 * Nama file    : includes/auth.php
 * Fungsi       : Cek status login admin dan memberikan proteksi halaman.
 * Terhubung ke : includes/functions.php, login.php, logout.php.
 * ============================================================ */
require_once __DIR__ . '/functions.php';

/* Fungsi untuk mengecek apakah admin sedang login. */
function isLoggedIn(): bool {
    /* isset() memeriksa keberadaan variabel admin_id di session. */
    return isset($_SESSION['admin_id']);
}

/* Fungsi proteksi halaman admin: redirect ke login jika belum login. */
function requireLogin(): void {
    /* Pastikan session berjalan sebelum mengecek login. */
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    /* Jika belum login, arahkan ke halaman login. */
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}
