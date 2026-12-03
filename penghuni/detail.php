<?php
/* ============================================================
 * Nama file    : penghuni/detail.php
 * Fungsi       : Halaman detail penghuni dan riwayat pembayaran.
 * Terhubungi ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Ambil id penghuni dari URL. */
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/* Query detail penghuni beserta data kamar. */
$stmt = getDB()->prepare('SELECT p.id, p.nama, p.nik, p.no_hp, p.alamat_asal, p.foto, p.tanggal_masuk, p.tanggal_keluar, k.id AS kamar_id, k.nomor_kamar, k.tipe AS kamar_tipe, k.harga_per_bulan FROM penghuni p LEFT JOIN kamar k ON p.kamar_id = k.id WHERE p.id = ?');
$stmt->execute([$id]);
$penghuni = $stmt->fetch();

/* Query riwayat pembayaran penghuni. */
$stmtBayar = getDB()->prepare('SELECT id, periode_bulan, nominal, tanggal_bayar, status, bukti_bayar FROM pembayaran WHERE penghuni_id = ? ORDER BY periode_bulan DESC');
$stmtBayar->execute([$id]);
$riwayatBayar = $stmtBayar->fetchAll();

/* Jika penghuni tidak ditemukan, tampilkan pesan. */
$penghuniTidakAda = ($penghuni === false);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== TAMPILAN DETAIL PENGHUNI ===== -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Detail Penghuni</h1>
    <a href="index.php" class="btn btn-outline-secondary">Kembali ke Daftar</a>
</div>

<?php if ($penghuniTidakAda): ?>
    <!-- Tampilan jika penghuni tidak ditemukan. -->
    <div class="alert alert-warning">Penghuni tidak ditemukan. Mungkin sudah dihapus.</div>
<?php else: ?>
    <!-- Kartu data penghuni. -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h2 class="h5"><?= esc((string) $penghuni['nama']) ?></h2>
                    <p class="text-muted mb-1">NIK: <?= esc((string) $penghuni['nik']) ?></p>
                    <p class="text-muted mb-1">No HP: <?= esc((string) $penghuni['no_hp']) ?></p>
                    <p class="text-muted mb-0">Alamat Asal: <?= esc((string) ($penghuni['alamat_asal'] ?? '')) ?></p>
                </div>
                <div class="col-md-4">
                    <!-- Tampilkan foto penghuni jika ada. -->
                    <?php if (!empty($penghuni['foto'])): ?>
                        <img src="assets/uploads/penghuni/<?= esc((string) $penghuni['foto']) ?>" alt="Foto penghuni" class="img-fluid rounded">
                    <?php else: ?>
                        <!-- Jika belum ada foto, tampilkan titik awal. -->
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px;">?</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu informasi kamar yang ditempati. -->
    <div class="card mb-4">
        <div class="card-header">Kamar</div>
        <div class="card-body">
            <?php if ($penghuni['kamar_id'] === null): ?>
                <p class="text-muted mb-0">Belum ditempatkan di kamar.</p>
            <?php else: ?>
                <p class="mb-0">Nomor Kamar: <strong><?= esc((string) $penghuni['nomor_kamar']) ?></strong> (<?= esc((string) $penghuni['kamar_tipe']) ?>)</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kartu riwayat pembayaran. -->
    <div class="card">
        <div class="card-header">Riwayat Pembayaran</div>
        <div class="card-body">
            <?php if (empty($riwayatBayar)): ?>
                <p class="text-muted mb-0">Belum ada riwayat pembayaran.</p>
            <?php endif; ?>
            <?php if (!empty($riwayatBayar)): ?>
                <!-- Tabel riwayat pembayaran. -->
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Nominal</th>
                                <th>Tanggal Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayatBayar as $b): ?>
                                <!-- Baris riwayat pembayaran. -->
                                <tr>
                                    <td><?= esc((string) $b['periode_bulan']) ?></td>
                                    <td><?= number_format((int) $b['nominal'], 0, '.', '.') ?></td>
                                    <td><?= $b['tanggal_bayar'] !== null ? esc((string) $b['tanggal_bayar']) : '-' ?></td>
                                    <td><?= esc((string) $b['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
