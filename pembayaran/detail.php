<?php
/* ============================================================
 * Nama file    : pembayaran/detail.php
 * Fungsi       : Halaman detail pembayaran sewa.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Ambil id pembayaran dari URL. */
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/* Query detail pembayaran beserta data penghuni. */
$stmt = getDB()->prepare('SELECT pb.id, pb.penghuni_id, pen.nama AS penghuni_nama, pen.nik AS penghuni_nik, k.nomor_kamar, pb.periode_bulan, pb.nominal, pb.tanggal_bayar, pb.status, pb.bukti_bayar, pb.keterangan FROM pembayaran pb LEFT JOIN penghuni pen ON pb.penghuni_id = pen.id LEFT JOIN kamar k ON pen.kamar_id = k.id WHERE pb.id = ?');
/* Jalankan query. */
$stmt->execute([$id]);
/* Ambil satu baris. */
$pembayaran = $stmt->fetch();

/* Jika pembayaran tidak ditemukan, tampilkan pesan. */
$pembayaranTidakAda = ($pembayaran === false);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== TAMPILAN DETAIL PEMBAYARAN ===== -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Detail Pembayaran</h1>
    <a href="index.php" class="btn btn-outline-secondary">Kembali ke Daftar</a>
</div>

<?php if ($pembayaranTidakAda): ?>
    <!-- Tampilan jika pembayaran tidak ditemukan. -->
    <div class="alert alert-warning">Pembayaran tidak ditemukan. Mungkin sudah dihapus.</div>
<?php else: ?>
    <!-- Kartu detail pembayaran. -->
    <div class="card mb-4">
        <div class="card-header">Data Pembayaran</div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Penghuni</dt>
                <dd class="col-sm-9"><?= esc((string) ($pembayaran['penghuni_nama'] ?? '')) ?></dd>
                <dt class="col-sm-3">NIK Penghuni</dt>
                <dd class="col-sm-9"><?= esc((string) ($pembayaran['penghuni_nik'] ?? '')) ?></dd>
                <dt class="col-sm-3">Kamar</dt>
                <dd class="col-sm-9"><?= $pembayaran['nomor_kamar'] !== null ? esc((string) $pembayaran['nomor_kamar']) : 'Belum' ?></dd>
                <dt class="col-sm-3">Periode Bulan</dt>
                <dd class="col-sm-9"><?= esc((string) $pembayaran['periode_bulan']) ?></dd>
                <dt class="col-sm-3">Nominal</dt>
                <dd class="col-sm-9"><?= number_format((int) $pembayaran['nominal'], 0, '.', '.') ?></dd>
                <dt class="col-sm-3">Tanggal Bayar</dt>
                <dd class="col-sm-9"><?= $pembayaran['tanggal_bayar'] !== null ? esc((string) $pembayaran['tanggal_bayar']) : '-' ?></dd>
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><?= esc((string) $pembayaran['status']) ?></dd>
                <dt class="col-sm-3">Keterangan</dt>
                <dd class="col-sm-9"><?= esc((string) ($pembayaran['keterangan'] ?? '')) ?></dd>
            </dl>
            <div class="mt-3">
                <?php if (!empty($pembayaran['bukti_bayar'])): ?>
                    <!-- Tampilkan link ke bukti bayar. -->
                    <a href="assets/uploads/bukti_bayar/<?= esc((string) $pembayaran['bukti_bayar']) ?>" target="_blank" rel="noopener">Lihat Bukti Bayar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
