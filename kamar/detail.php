<?php
/* ============================================================
 * Nama file    : kamar/detail.php
 * Fungsi       : Halaman detail kamar dan daftar penghuni aktif.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Ambil id kamar dari URL. */
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/* Query detail kamar beserta data penghuni yang aktif di kamar itu. */
$stmt = getDB()->prepare('SELECT k.id, k.nomor_kamar, k.tipe, k.fasilitas, k.harga_per_bulan, k.status, p.id AS penghuni_id, p.nama AS penghuni_nama FROM kamar k LEFT JOIN penghuni p ON p.kamar_id = k.id AND p.tanggal_keluar IS NULL WHERE k.id = ?');
/* Jalankan query dengan id kamar. */
$stmt->execute([$id]);
/* Ambil satu baris hasil query. */
$kamar = $stmt->fetch();

/* Jika kamar tidak ditemukan, tampilkan pesan. */
$kamarTidakAda = ($kamar === false);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== TAMPILAN DETAIL KAMAR ===== -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Detail Kamar</h1>
    <a href="index.php" class="btn btn-outline-secondary">Kembali ke Daftar</a>
</div>

<?php if ($kamarTidakAda): ?>
    <!-- Tampilan jika kamar tidak ditemukan. -->
    <div class="alert alert-warning">Kamar tidak ditemukan. Mungkin sudah dihapus.</div>
<?php else: ?>
    <!-- Kartu informasi kamar. -->
    <div class="card mb-4">
        <div class="card-header">Informasi Kamar</div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Nomor Kamar</dt>
                <dd class="col-sm-9"><?= esc((string) $kamar['nomor_kamar']) ?></dd>
                <dt class="col-sm-3">Tipe Kamar</dt>
                <dd class="col-sm-9"><?= esc((string) $kamar['tipe']) ?></dd>
                <dt class="col-sm-3">Fasilitas</dt>
                <dd class="col-sm-9"><?= esc((string) ($kamar['fasilitas'] ?? '')) ?></dd>
                <dt class="col-sm-3">Harga per Bulan</dt>
                <dd class="col-sm-9"><?= number_format((int) $kamar['harga_per_bulan'], 0, '.', '.') ?></dd>
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><?= esc((string) $kamar['status']) ?></dd>
            </dl>
        </div>
        <div class="card-footer">
            <!-- Tombol ke halaman edit. -->
            <a href="edit.php?id=<?= (int) $kamar['id'] ?>" class="btn btn-primary">Edit Kamar</a>
        </div>
    </div>

    <!-- Kartu daftar penghuni aktif. -->
    <div class="card">
        <div class="card-header">Penghuni Aktif</div>
        <div class="card-body">
            <?php if (empty($kamar['penghuni_nama'])): ?>
                <!-- Jika belum ada penghuni aktif. -->
                <p class="text-muted mb-0">Belum ada penghuni aktif di kamar ini.</p>
            <?php endif; ?>
            <?php if (!empty($kamar['penghuni_nama'])): ?>
                <!-- Tampilkan data penghuni aktif. -->
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Penghuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?= esc((string) $kamar['penghuni_id']) ?></td>
                                <td><?= esc((string) $kamar['penghuni_nama']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
