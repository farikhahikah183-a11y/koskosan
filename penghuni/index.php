<?php
/* ============================================================
 * Nama file    : penghuni/index.php
 * Fungsi       : Halaman daftar penghuni dan aksi edit serta hapus.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* ===== TAMPILKAN DAFTAR PENGHUNDI ===== */
/* Query untuk mengambil semua data penghuni beserta data kamar. */
$stmt = getDB()->prepare('SELECT p.id, p.nama, p.nik, p.no_hp, p.tanggal_masuk, p.tanggal_keluar, k.id AS kamar_id, k.nomor_kamar AS nomor_kamar FROM penghuni p LEFT JOIN kamar k ON p.kamar_id = k.id ORDER BY p.tanggal_masuk DESC');
/* Jalankan query. */
$stmt->execute();
/* Ambil semua hasil query. */
$penghuniList = $stmt->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== TABEL DAFTAR PENGHUNDI ===== -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Manajemen Penghuni</h1>
    <!-- Tombol untuk membuka form tambah penghuni. -->
    <a href="tambah.php" class="btn btn-primary">Tambah Penghuni</a>
</div>
<!-- Kartu yang berisi tabel daftar penghuni. -->
<div class="card">
    <div class="card-body">
        <!-- Tabel daftar penghuni. -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>No HP</th>
                        <th>Kamar</th>
                        <th>Tgl Masuk</th>
                        <th>Tgl Keluar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($penghuniList)): ?>
                        <!-- Jika belum ada data penghuni. -->
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data penghuni.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($penghuniList as $p): ?>
                        <!-- Baris data penghuni. -->
                        <tr>
                            <td><?= esc((string) $p['id']) ?></td>
                            <td><?= esc((string) $p['nama']) ?></td>
                            <td><?= esc((string) $p['nik']) ?></td>
                            <td><?= esc((string) $p['no_hp']) ?></td>
                            <td><?= $p['nomor_kamar'] !== null ? esc((string) $p['nomor_kamar']) : '<span class="text-muted">Belum</span>' ?></td>
                            <td><?= esc((string) $p['tanggal_masuk']) ?></td>
                            <td><?= $p['tanggal_keluar'] !== null ? esc((string) $p['tanggal_keluar']) : '<span class="text-muted">-</span>' ?></td>
                            <td>
                                <!-- Link ke halaman detail. -->
                                <a href="detail.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <!-- Link ke halaman edit. -->
                                <a href="edit.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <!-- Form hapus dengan konfirmasi lewat POST. -->
                                <form method="POST" action="hapus.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data penghuni ini?');">
                                    <!-- Token CSRF untuk form hapus. -->
                                    <input type="hidden" name="csrf_token" value="<?= esc(buatTokenCSRF()) ?>">
                                    <!-- Id penghuni yang akan dihapus. -->
                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                    <!-- Tombol hapus. -->
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
