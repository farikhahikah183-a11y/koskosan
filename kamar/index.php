<?php
/* ============================================================
 * Nama file    : kamar/index.php
 * Fungsi       : Halaman daftar kamar dan aksi edit serta hapus.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* ===== TAMPILKAN DAFTAR KAMAR ===== */
/* Query untuk mengambil semua data kamar. */
$stmt = getDB()->query('SELECT id, nomor_kamar, tipe, fasilitas, harga_per_bulan, status FROM kamar ORDER BY nomor_kamar ASC');
/* Simpan hasil query ke dalam array. */
$kamarList = $stmt->fetchAll();

/* Fungsi untuk format angka rupiah. */
function formatRupiah(int $angka): string {
    /* number_format untuk menformat angka ribuan menjadi titik. */
    return number_format($angka, 0, '.', '.');
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== TABEL DAFTAR KAMAR ===== -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Manajemen Kamar</h1>
    <!-- Tombol untuk membuka form tambah kamar. -->
    <a href="tambah.php" class="btn btn-primary">Tambah Kamar</a>
</div>
<!-- Kartu yang berisi tabel daftar kamar. -->
<div class="card">
    <div class="card-body">
        <!-- Tabel daftar kamar. -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Kamar</th>
                        <th>Tipe</th>
                        <th>Fasilitas</th>
                        <th>Harga per Bulan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kamarList)): ?>
                        <!-- Jika belum ada data kamar. -->
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data kamar.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($kamarList as $k): ?>
                        <!-- Baris data kamar. -->
                        <tr>
                            <td><?= esc((string) $k['id']) ?></td>
                            <td><?= esc((string) $k['nomor_kamar']) ?></td>
                            <td><?= esc((string) $k['tipe']) ?></td>
                            <td><?= esc((string) ($k['fasilitas'] ?? '')) ?></td>
                            <td><?= formatRupiah((int) $k['harga_per_bulan']) ?></td>
                            <td>
                                <?php
                                /* Tampilan badge status kamar. */
                                $badgeClass = '';
                                $labelStatus = (string) $k['status'];
                                if ($k['status'] === 'kosong') {
                                    $badgeClass = 'bg-success';
                                    $labelStatus = 'Kosong';
                                } elseif ($k['status'] === 'terisi') {
                                    $badgeClass = 'bg-primary';
                                    $labelStatus = 'Terisi';
                                } else {
                                    $badgeClass = 'bg-warning text-dark';
                                    $labelStatus = 'Perbaikan';
                                }
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= esc($labelStatus) ?></span>
                                <?php if ($k['status'] === 'terisi'): ?>
                                    <!-- Jika kamar sedang terisi, beri aksi untuk menampilkan penghuni. -->
                                    <a href="detail.php?id=<?= (int) $k['id'] ?>" class="btn btn-sm btn-outline-primary">Lihat Penghuni</a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Link ke halaman detail. -->
                                <a href="detail.php?id=<?= (int) $k['id'] ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <!-- Link ke halaman edit. -->
                                <a href="edit.php?id=<?= (int) $k['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <!-- Form hapus dengan konfirmasi lewat POST. -->
                                <form method="POST" action="hapus.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kamar ini?');">
                                    <!-- Token CSRF untuk form hapus. -->
                                    <input type="hidden" name="csrf_token" value="<?= esc(buatTokenCSRF()) ?>">
                                    <!-- Id kamar yang akan dihapus. -->
                                    <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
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
