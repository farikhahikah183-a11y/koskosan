<?php
/* ============================================================
 * Nama file    : pembayaran/index.php
 * Fungsi       : Halaman daftar pembayaran sewa dan aksi edit serta hapus.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* ===== TAMPILKAN DAFTAR PEMBAYARAN ===== */
/* Inisialisasi variabel pencarian dan filter status. */
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$statusFilter = isset($_GET['status']) ? bersih($_GET['status']) : '';

/* Bangun query dengan kondisi pencarian dan filter. */
$sql = 'SELECT pb.id, pb.penghuni_id, pen.nama AS penghuni_nama, pen.nik AS penghuni_nik, k.nomor_kamar, pb.periode_bulan, pb.nominal, pb.tanggal_bayar, pb.status, pb.bukti_bayar FROM pembayaran pb LEFT JOIN penghuni pen ON pb.penghuni_id = pen.id LEFT JOIN kamar k ON pen.kamar_id = k.id WHERE 1=1';
$params = [];
/* Jika ada kata kunci pencarian, tambahkan kondisi LIKE. */
if ($keyword !== '') {
    /* Tambahkan kondisi pencarian nama atau NIK. */
    $sql = $sql . ' AND (pen.nama LIKE ? OR pen.nik LIKE ?)';
    /* Masukkan parameter pencarian. */
    $params[] = '%' . $keyword . '%';
    $params[] = '%' . $keyword . '%';
}
/* Jika ada filter status, tambahkan kondisi status. */
if ($statusFilter !== '') {
    /* Tambahkan kondisi filter status. */
    $sql = $sql . ' AND pb.status = ?';
    /* Masukkan parameter status. */
    $params[] = $statusFilter;
}
/* Tambahkan pengurutan hasil. */
$sql = $sql . ' ORDER BY pb.periode_bulan DESC, pb.id DESC';

/* Siapkan query dengan kondisi dan parameter. */
$stmt = getDB()->prepare($sql);
/* Eksekusi query dengan parameter. */
$stmt->execute($params);
/* Ambil semua hasil query. */
$pembayaranList = $stmt->fetchAll();

/* Fungsi untuk format angka rupiah. */
function formatRupiah(int $angka): string {
    /* number_format untuk menformat angka ribuan menjadi titik. */
    return number_format($angka, 0, '.', '.');
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== TABEL DAFTAR PEMBAYARAN ===== -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Manajemen Pembayaran</h1>
    <!-- Tombol untuk membuka form tambah pembayaran. -->
    <a href="tambah.php" class="btn btn-primary">Tambah Pembayaran</a>
</div>

<!-- ===== FORM PENCARIAN / FILTER ===== -->
<form method="GET" action="index.php" class="row g-2 mb-3">
    <div class="col-auto">
        <input type="text" class="form-control" name="q" placeholder="Cari penghuni / NIK..." value="<?= esc($keyword) ?>">
    </div>
    <div class="col-auto">
        <select class="form-select" name="status">
            <option value="">Semua Status</option>
            <option value="lunas" <?= $statusFilter === 'lunas' ? 'selected' : '' ?>>Lunas</option>
            <option value="belum" <?= $statusFilter === 'belum' ? 'selected' : '' ?>>Belum</option>
            <option value="telat" <?= $statusFilter === 'telat' ? 'selected' : '' ?>>Telat</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
<!-- Kartu yang berisi tabel daftar pembayaran. -->
<div class="card">
    <div class="card-body">
        <!-- Tabel daftar pembayaran. -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode Bulan</th>
                        <th>Nominal</th>
                        <th>Tgl Bayar</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pembayaranList)): ?>
                        <!-- Jika belum ada data pembayaran. -->
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data pembayaran.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($pembayaranList as $p): ?>
                        <!-- Baris data pembayaran. -->
                        <tr>
                            <td><?= esc((string) $p['id']) ?></td>
                            <td><?= esc((string) ($p['penghuni_nama'] ?? '')) ?></td>
                            <td><?= $p['nomor_kamar'] !== null ? esc((string) $p['nomor_kamar']) : '<span class="text-muted">Belum</span>' ?></td>
                            <td><?= esc((string) $p['periode_bulan']) ?></td>
                            <td><?= formatRupiah((int) $p['nominal']) ?></td>
                            <td><?= $p['tanggal_bayar'] !== null ? esc((string) $p['tanggal_bayar']) : '-' ?></td>
                            <td>
                                <?php
                                /* Tampilan badge status pembayaran. */
                                $badgeClass = '';
                                $labelStatus = (string) $p['status'];
                                if ($p['status'] === 'lunas') {
                                    $badgeClass = 'bg-success';
                                    $labelStatus = 'Lunas';
                                } elseif ($p['status'] === 'belum') {
                                    $badgeClass = 'bg-warning text-dark';
                                    $labelStatus = 'Belum';
                                } else {
                                    $badgeClass = 'bg-danger';
                                    $labelStatus = 'Telat';
                                }
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= esc($labelStatus) ?></span>
                            </td>
                            <td>
                                <?php if (!empty($p['bukti_bayar'])): ?>
                                    <!-- Link ke bukti bayar di folder uploads. -->
                                    <a href="assets/uploads/bukti_bayar/<?= esc((string) $p['bukti_bayar']) ?>" target="_blank" rel="noopener">Lihat</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Link ke halaman detail. -->
                                <a href="detail.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <!-- Link ke halaman edit. -->
                                <a href="edit.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <!-- Form hapus dengan konfirmasi lewat POST. -->
                                <form method="POST" action="hapus.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?');">
                                    <!-- Token CSRF untuk form hapus. -->
                                    <input type="hidden" name="csrf_token" value="<?= esc(buatTokenCSRF()) ?>">
                                    <!-- Id pembayaran yang akan dihapus. -->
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
