<?php
/* ============================================================
 * Nama file    : pembayaran/hapus.php
 * Fungsi       : Proses hapus data pembayaran dari database.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* ===== PROSES HAPUS PEMBAYARAN ===== */
/* Jika form hapus dikirim via POST, lakukan proses hapus. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Validasi CSRF. */
    if (validasiTokenCSRF()) {
        /* Ambil id pembayaran dari form. */
        $id = (int) ($_POST['id'] ?? 0);

        /* Jika id valid, hapus pembayaran dari database. */
        if ($id > 0) {
            $stmt = getDB()->prepare('DELETE FROM pembayaran WHERE id = ?');
            /* Eksekusi query hapus. */
            $stmt->execute([$id]);
        }
    }
}

/* Arahkan kembali ke halaman daftar pembayaran. */
redirect('index.php');
?>
