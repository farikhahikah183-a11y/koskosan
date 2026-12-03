<?php
/* ============================================================
 * Nama file    : index.php
 * Fungsi       : Halaman hello untuk mengecek koneksi database.
 * Terhubung ke : config/database.php, includes/header.php, includes/footer.php.
 * ============================================================ */
require_once __DIR__ . '/includes/functions.php';

/* ===== TES KONEKSI DATABASE ===== */
/* Inisialisasi status koneksi dan pesan error. */
$statusKoneksi = 'Terhubung';
$pesanError = '';

try {
    /* Ambil koneksi database. */
    $pdo = getDB();
    /* Query untuk mengetest apakah koneksi database berhasil. */
    $stmt = $pdo->query('SELECT 1');
    /* Ambil satu baris hasil query. */
    $stmt->fetch();
} catch (PDOException $e) {
    /* Jika query gagal, ubah status menjadi gagal dan simpan pesannya. */
    $statusKoneksi = 'Tidak Terhubung';
    $pesanError = $e->getMessage();
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<!-- ===== TAMPILAN HASIL TES KONEKSI DATABASE ===== -->
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <!-- Kartu status koneksi database. -->
        <div class="card">
            <div class="card-header">Status Koneksi Database</div>
            <div class="card-body">
                <?php if ($statusKoneksi === 'Terhubung'): ?>
                    <!-- Tampilan jika koneksi berhasil. -->
                    <div class="alert alert-success mb-0">Koneksi database berhasil. Selamat, database Anda terhubung.</div>
                <?php else: ?>
                    <!-- Tampilan jika koneksi gagal. -->
                    <div class="alert alert-danger mb-0">Gagal terhubung ke database. <?php echo esc($pesanError); ?></div>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <!-- Tombol untuk lanjut ke halaman login. -->
                <a href="login.php" class="btn btn-primary">Ke Halaman Login</a>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
