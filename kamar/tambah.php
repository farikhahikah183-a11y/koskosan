<?php
/* ============================================================
 * Nama file    : kamar/tambah.php
 * Fungsi       : Form tambah kamar baru dan proses simpan data.
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Inisialisasi variabel form dan pesan error. */
$error = '';
$nomorKamar = '';
$tipe = '';
$fasilitas = '';
$hargaPerBulan = '';
$status = 'kosong';

/* ===== PROSES SIMPAN KAMAR ===== */
/* Jika form disimpan via POST, lakukan validasi dan simpan. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Validasi CSRF. */
    if (!validasiTokenCSRF()) {
        /* Token tidak valid. */
        $error = 'Token keamanan tidak valid.';
    } else {
        /* Ambil dan bersihkan input dari form. */
        $nomorKamar = bersih($_POST['nomor_kamar'] ?? '');
        $tipe = bersih($_POST['tipe'] ?? '');
        $fasilitas = bersih($_POST['fasilitas'] ?? '');
        $hargaPerBulan = bersih($_POST['harga_per_bulan'] ?? '');
        $status = bersih($_POST['status'] ?? 'kosong');

        /* Validasi input server. */
        if ($nomorKamar === '' || $tipe === '' || $hargaPerBulan === '') {
            /* Field wajib belum diisi. */
            $error = 'Nomor kamar, tipe, dan harga wajib diisi.';
        } elseif (!is_numeric($hargaPerBulan) || (int) $hargaPerBulan <= 0) {
            /* Harga harus angka positif. */
            $error = 'Harga per bulan harus angka positif.';
        } elseif (!in_array($status, ['kosong', 'terisi', 'perbaikan'], true)) {
            /* Status tidak valid. */
            $error = 'Status kamar tidak valid.';
        } else {
            /* Simpan data kamar baru ke database. */
            $stmt = getDB()->prepare('INSERT INTO kamar (nomor_kamar, tipe, fasilitas, harga_per_bulan, status) VALUES (?, ?, ?, ?, ?)');
            /* Eksekusi query dengan prepared statement. */
            $stmt->execute([$nomorKamar, $tipe, $fasilitas, (int) $hargaPerBulan, $status]);
            /* Arahkan ke halaman daftar setelah berhasil. */
            redirect('index.php');
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== FORM TAMBAH KAMAR ===== -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h1 class="h4 card-title">Tambah Kamar</h1>
                <?php if ($error !== ''): ?>
                    <!-- Tampilkan pesan error validasi. -->
                    <div class="alert alert-danger"><?= esc($error) ?></div>
                <?php endif; ?>
                <!-- Form tambah kamar. -->
                <form method="POST" action="tambah.php" novalidate>
                    <!-- Token CSRF. -->
                    <input type="hidden" name="csrf_token" value="<?= esc(buatTokenCSRF()) ?>">
                    <!-- Field nomor kamar. -->
                    <div class="mb-3">
                        <label for="nomor_kamar" class="form-label">Nomor Kamar</label>
                        <input type="text" class="form-control" id="nomor_kamar" name="nomor_kamar" value="<?= esc($nomorKamar) ?>" required>
                    </div>
                    <!-- Field tipe kamar. -->
                    <div class="mb-3">
                        <label for="tipe" class="form-label">Tipe Kamar</label>
                        <input type="text" class="form-control" id="tipe" name="tipe" value="<?= esc($tipe) ?>" required>
                    </div>
                    <!-- Field fasilitas kamar. -->
                    <div class="mb-3">
                        <label for="fasilitas" class="form-label">Fasilitas</label>
                        <input type="text" class="form-control" id="fasilitas" name="fasilitas" value="<?= esc($fasilitas) ?>" placeholder="Contoh: AC, WiFi, TV">
                    </div>
                    <!-- Field harga per bulan. -->
                    <div class="mb-3">
                        <label for="harga_per_bulan" class="form-label">Harga per Bulan (Rp)</label>
                        <input type="number" class="form-control" id="harga_per_bulan" name="harga_per_bulan" value="<?= esc($hargaPerBulan) ?>" min="1" required>
                    </div>
                    <!-- Field status kamar. -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="kosong" <?= $status === 'kosong' ? 'selected' : '' ?>>Kosong</option>
                            <option value="terisi" <?= $status === 'terisi' ? 'selected' : '' ?>>Terisi</option>
                            <option value="perbaikan" <?= $status === 'perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                        </select>
                    </div>
                    <!-- Tombol simpan dan batal. -->
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
