<?php
/* ============================================================
 * Nama file    : penghuni/hapus.php
 * Fungsi       : Proses hapus data penghuni dari database.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* ===== PROSES HAPUS PENGHUNI ===== */
/* Jika form hapus dikirim via POST, lakukan proses hapus. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Validasi CSRF. */
    if (validasiTokenCSRF()) {
        /* Ambil id penghuni dari form. */
        $id = (int) ($_POST['id'] ?? 0);

        /* Jika id valid, hapus penghuni dari database. */
        if ($id > 0) {
            $stmt = getDB()->prepare('DELETE FROM penghuni WHERE id = ?');
            /* Eksekusi query hapus. */
            $stmt->execute([$id]);
        }
    }
}

/* Arahkan kembali ke halaman daftar penghuni. */
redirect('index.php');
?>
