<?php
/* ============================================================
 * Nama file    : kamar/hapus.php
 * Fungsi       : Proses hapus kamar dari database.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* ===== PROSES HAPUS KAMAR ===== */
/* Jika form hapus dikirim via POST, lakukan proses hapus. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Validasi CSRF. */
    if (validasiTokenCSRF()) {
        /* Ambil id kamar dari form. */
        $id = (int) ($_POST['id'] ?? 0);

        /* Jika id valid, hapus kamar dari database. */
        if ($id > 0) {
            $stmt = getDB()->prepare('DELETE FROM kamar WHERE id = ?');
            /* Eksekusi query hapus. */
            $stmt->execute([$id]);
        }
    }
}

/* Arahkan kembali ke halaman daftar kamar. */
redirect('index.php');
?>
