<?php
/* ============================================================
 * Nama file    : pembayaran/kuitansi.php
 * Fungsi       : Halaman kuitansi pembayaran sewa dan tombol cetak.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Ambil id pembayaran dari URL. */
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/* Query detail pembayaran beserta data penghuni. */
$stmt = getDB()->prepare('SELECT pb.id, pb.penghuni_id, pen.nama AS penghuni_nama, pen.nik AS penghuni_nik, k.nomor_kamar, pb.periode_bulan, pb.nominal, pb.tanggal_bayar, pb.status, pb.keterangan FROM pembayaran pb LEFT JOIN penghuni pen ON pb.penghuni_id = pen.id LEFT JOIN kamar k ON pen.kamar_id = k.id WHERE pb.id = ?');
/* Jalankan query. */
$stmt->execute([$id]);
/* Ambil satu baris. */
$pembayaran = $stmt->fetch();

/* Jika pembayaran tidak ditemukan, tampilkan pesan. */
$pembayaranTidakAda = ($pembayaran === false);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== HALAMAN KUTIANSI ===== -->
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h1 class="h3 mb-0">Kuitansi Pembayaran</h1>
    <div>
        <!-- Tombol cetak kuitansi. -->
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
        <a href="index.php" class="btn btn-outline-secondary">Kembali ke Daftar</a>
    </div>
</div>

<?php if ($pembayaranTidakAda): ?>
    <!-- Tampilan jika pembayaran tidak ditemukan. -->
    <div class="alert alert-warning">Pembayaran tidak ditemukan. Mungkin sudah dihapus.</div>
<?php else: ?>
    <!-- Kartu kuitansi. -->
    <div class="card">
        <div class="card-body">
            <div class="text-center mb-3">
                <h2 class="h4 mb-0">KUITANSI PEMBAYARAN SEWA</h2>
                <div class="text-muted">Nomor: <?= esc((string) $pembayaran['id']) ?></div>
            </div>
            <dl class="row">
                <dt class="col-sm-3">Penghuni</dt>
                <dd class="col-sm-9"><?= esc((string) ($pembayaran['penghuni_nama'] ?? '')) ?></dd>
                <dt class="col-sm-3">NIK</dt>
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
        </div>
    </div>
<?php endif; ?>

<!-- ===== STYLE CETAK ===== -->
<style>
    @media print {
        /* Sembunyikan elemen yang tidak perlu saat cetak. */
        .no-print { display: none !important; }
    }
</style>
<?php include __DIR__ . '/../includes/footer.php'; ?>
