<?php
/* ============================================================
 * Nama file    : includes/functions.php
 * Fungsi       : Menyediakan helper umum untuk aplikasi.
 *          Termasuk: mulai session, koneksi database, redirect,
 *          pembersihan input, dan escape output.
 * Terhubung ke : config/database.php, includes/auth.php, login.php.
 * ============================================================ */

/* Memuat file koneksi database. */
require_once __DIR__ . '/../config/database.php';

/* Mulai session jika belum berjalan. Wajib untuk fitur login admin. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Mendapatkan koneksi database untuk dipakai pada query. */
function getDB(): PDO {
    /* Fungsi getPDO() didefinisikan di config/database.php. */
    return getPDO();
}

/* Redirect ke URL tujuan lalu menghentikan script. */
function redirect(string $url): void {
    /* header() mengirim HTTP header untuk perpindahan halaman. */
    header('Location: ' . $url);
    /* exit menghentikan seluruh eksekusi script. */
    exit;
}

/* Membersihkan input dari pengguna dengan trim dan pemaksaan string. */
function bersih($data): string {
    /* Jika input berupa array, gabungkan menjadi satu string. */
    if (is_array($data)) {
        $data = implode(' ', $data);
    }
    /* trim membuang spasi di awal dan akhir, (string) memaksa jadi string. */
    return trim((string) $data);
}

/* Escape data sebelum ditampilkan ke HTML (melindungi dari XSS). */
function esc(string $data): string {
    /* htmlspecialchars mengubah karakter berbahaya menjadi entitas HTML. */
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/* Membuat token CSRF baru dan menyimpannya di session. */
function buatTokenCSRF(): string {
    /* Jika token belum ada, buat token baru. */
    if (empty($_SESSION['csrf_token'])) {
        /* Buat token acak berupa 32 byte hex. */
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    /* Kembalikan token untuk dipakai di form. */
    return $_SESSION['csrf_token'];
}

/* Memvalidasi token CSRF dari input POST. */
function validasiTokenCSRF(): bool {
    /* Token valid jika ada di input dan sama dengan token di session. */
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        /* Token tidak valid. */
        return false;
    }
    /* Token valid. */
    return true;
}
