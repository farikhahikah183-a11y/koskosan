<?php
/* ============================================================
 * Nama file    : dashboard.php
 * Fungsi       : Halaman dashboard berisi statistik dan daftar penghuni belum bayar.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* ===== STATISTIK KAMAR ===== */
/* Query untuk mendapatkan jumlah total kamar. */
$stmtTotalKamar = getDB()->query('SELECT COUNT(*) AS total FROM kamar');
/* Ambil hasil jumlah kamar. */
$totalKamar = (int) $stmtTotalKamar->fetch()['total'];

/* Query untuk jumlah kamar dengan status kosong. */
$stmtKosong = getDB()->query("SELECT COUNT(*) AS total FROM kamar WHERE status = 'kosong'");
/* Ambil hasil jumlah kamar kosong. */
$jumlahKamarKosong = (int) $stmtKosong->fetch()['total'];

/* Query untuk jumlah kamar dengan status terisi. */
$stmtTerisi = getDB()->query("SELECT COUNT(*) AS total FROM kamar WHERE status = 'terisi'");
/* Ambil hasil jumlah kamar terisi. */
$jumlahKamarTerisi = (int) $stmtTerisi->fetch()['total'];

/* Query untuk jumlah kamar dengan status perbaikan. */
$stmtPerbaikan = getDB()->query("SELECT COUNT(*) AS total FROM kamar WHERE status = 'perbaikan'");
/* Ambil hasil jumlah kamar perbaikan. */
$jumlahKamarPerbaikan = (int) $stmtPerbaikan->fetch()['total'];

/* ===== STATISTIK PENGHAPUSAN ===== */
/* (Dikira: Statistik penghungan — maksudnya jumlah kamar terisi sudah dihitung di atas.) */

/* ===== STATISTIK PEMBAYARAN BULAN INI ===== */
/* Query untuk menghitung total pembayaran lunas pada bulan berjalan. */
$stmtPendapatan = getDB()->prepare("SELECT COALESCE(SUM(nominal), 0) AS total FROM pembayaran WHERE status = 'lunas' AND periode_bulan >= ? AND periode_bulan < ?");
/* Jalankan query untuk bulan ini. */
$stmtPendapatan->execute([date('Y-m-01'), date('Y-m-01', strtotime('+1 month'))]);
/* Ambil hasil total pendapatan. */
$pendapatanBulanIni = (int) $stmtPendapatan->fetch()['total'];

/* ===== DAFTAR PENGHUNGI BELUM BAYAR ===== */
/* Query untuk mengambil pembayaran dengan status belum atau telat. */
$stmtBelumBayar = getDB()->prepare("SELECT pb.id, pen.nama AS penghuni_nama, k.nomor_kamar, pb.periode_bulan, pb.nominal, pb.status FROM pembayaran pb LEFT JOIN penghuni pen ON pb.penghuni_id = pen.id LEFT JOIN kamar k ON pen.kamar_id = k.id WHERE pb.status IN ('belum', 'telat') ORDER BY pb.periode_bulan DESC");
/* Jalankan query. */
$stmtBelumBayar->execute();
/* Ambil hasil query. */
$belumBayarList = $stmtBelumBayar->fetchAll();

/* Fungsi untuk format angka rupiah. */
function formatRupiah(int $angka): string {
    /* number_format untuk menformat angka ribuan menjadi titik. */
    return number_format($angka, 0, '.', '.');
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== DASHBOARD ADMIN ===== -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Dashboard</h1>
</div>

<!-- ===== GRID STATISTIK KAMAR ===== -->
<div class="row g-3 mb-4">
    <!-- Kartu total kamar. -->
    <div class="col-6 col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="fs-4 fw-bold"><?= esc((string) $totalKamar) ?></div>
                <div class="text-muted">Total Kamar</div>
            </div>
        </div>
    </div>
    <!-- Kartu jumlah kamar kosong. -->
    <div class="col-6 col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="fs-4 fw-bold"><?= esc((string) $jumlahKamarKosong) ?></div>
                <div class="text-muted">Kamar Kosong</div>
            </div>
        </div>
    </div>
    <!-- Kartu jumlah kamar terisi. -->
    <div class="col-6 col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="fs-4 fw-bold"><?= esc((string) $jumlahKamarTerisi) ?></div>
                <div class="text-muted">Kamar Terisi</div>
            </div>
        </div>
    </div>
    <!-- Kartu jumlah kamar perbaikan. -->
    <div class="col-6 col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="fs-4 fw-bold"><?= esc((string) $jumlahKamarPerbaikan) ?></div>
                <div class="text-muted">Kamar Perbaikan</div>
            </div>
        </div>
    </div>
    <!-- Kartu pendapatan bulan ini. -->
    <div class="col-6 col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="fs-4 fw-bold"><?= formatRupiah($pendapatanBulanIni) ?></div>
                <div class="text-muted">Pendapatan Bulan Ini (Lunas)</div>
            </div>
        </div>
    </div>
</div>

<!-- ===== TABEL PENGHUNGI BELUM BAYAR ===== -->
<div class="card">
    <div class="card-header">Penghuni Belum Bayar</div>
    <div class="card-body">
        <!-- Tabel daftar penghuni belum bayar. -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode Bulan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($belumBayarList)): ?>
                        <!-- Jika tidak ada penghuni belum bayar. -->
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data penghuni yang belum bayar.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($belumBayarList as $b): ?>
                        <!-- Baris penghuni belum bayar. -->
                        <tr>
                            <td><?= esc((string) $b['id']) ?></td>
                            <td><?= esc((string) ($b['penghuni_nama'] ?? '')) ?></td>
                            <td><?= $b['nomor_kamar'] !== null ? esc((string) $b['nomor_kamar']) : '<span class="text-muted">Belum</span>' ?></td>
                            <td><?= esc((string) $b['periode_bulan']) ?></td>
                            <td><?= formatRupiah((int) $b['nominal']) ?></td>
                            <td><?= esc((string) $b['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
