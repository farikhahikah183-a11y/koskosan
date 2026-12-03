<?php
/* ============================================================
 * Nama file    : pembayaran/tambah.php
 * Fungsi       : Form tambah pembayaran sewa dan proses simpan data (dengan upload bukti).
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Inisialisasi variabel form dan pesan error. */
$error = '';
$penghuniId = '';
$periodeBulan = '';
$nominal = '';
$tanggalBayar = '';
$status = 'belum';
$keterangan = '';

/* Folder upload bukti bayar. */
$folderUpload = __DIR__ . '/../assets/uploads/bukti_bayar/';

/* ===== TAMPILKAN LIST PENGHUNGI UNTUK DROPDOWN ===== */
/* Query untuk mengambil semua penghuni sebagai opsi dropdown. */
$stmtPenghuni = getDB()->prepare('SELECT id, nama, nik FROM penghuni ORDER BY nama ASC');
$stmtPenghuni->execute();
$penghuniList = $stmtPenghuni->fetchAll();

/* ===== PROSES SIMPAN PEMBAYARAN ===== */
/* Jika form disimpan via POST, lakukan validasi, upload, dan simpan. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Validasi CSRF. */
    if (!validasiTokenCSRF()) {
        /* Token tidak valid. */
        $error = 'Token keamanan tidak valid.';
    } else {
        /* Ambil dan bersihkan input dari form. */
        $penghuniId = (int) ($_POST['penghuni_id'] ?? 0);
        $periodeBulan = bersih($_POST['periode_bulan'] ?? '');
        $nominal = bersih($_POST['nominal'] ?? '');
        $tanggalBayar = bersih($_POST['tanggal_bayar'] ?? '');
        $status = bersih($_POST['status'] ?? 'belum');
        $keterangan = bersih($_POST['keterangan'] ?? '');

        /* Variabel upload bukti bayar. */
        $namaFileBukti = '';
        $errorBukti = '';

        /* ===== PROSES UPLOAD BUKTI BAYAR (JIKA DIPILIH) ===== */
        /* Jika file bukti dikirim, validasi dan pindahkan ke folder upload. */
        if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] === UPLOAD_ERR_OK) {
            /* Ambil info ukuran dan tipe file. */
            $ukuranFile = (int) $_FILES['bukti_bayar']['size'];
            $tipeFile = $_FILES['bukti_bayar']['type'];

            /* Validasi tipe file harus jpg atau png. */
            $hasilGetImageSize = @getimagesize($_FILES['bukti_bayar']['tmp_name']);
            /* Validasi file adalah gambar. */
            if ($hasilGetImageSize === false) {
                /* File bukan gambar. */
                $errorBukti = 'Bukti bayar harus berupa gambar JPG atau PNG.';
            } elseif (!in_array($tipeFile, ['image/jpeg', 'image/png'], true)) {
                /* Tipe file tidak didukung. */
                $errorBukti = 'Bukti bayar harus berupa JPG atau PNG.';
            } elseif ($ukuranFile > (2 * 1024 * 1024)) {
                /* Ukuran file melebihi batas 2MB. */
                $errorBukti = 'Ukuran bukti bayar maksimal 2MB.';
            } else {
                /* Buat nama file baru yang unik. */
                $namaFileBukti = 'bukti_' . time() . '_' . basename($_FILES['bukti_bayar']['name']);
                /* Pindahkan file ke folder upload. */
                if (!move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $folderUpload . $namaFileBukti)) {
                    /* Gagal memindahkan file. */
                    $errorBukti = 'Gagal mengunggah bukti bayar. Silakan coba lagi.';
                }
            }
        }

        /* Validasi input server. */
        if ($error === '' && $errorBukti === '') {
            if ($penghuniId <= 0) {
                /* Penghuni wajib dipilih. */
                $error = 'Penghuni wajib dipilih.';
            } elseif ($periodeBulan === '') {
                /* Periode bulan wajib diisi. */
                $error = 'Periode bulan wajib diisi.';
            } elseif (!is_numeric($nominal) || (int) $nominal <= 0) {
                /* Nominal harus angka positif. */
                $error = 'Nominal harus angka positif.';
            } elseif (!in_array($status, ['lunas', 'belum', 'telat'], true)) {
                /* Status tidak valid. */
                $error = 'Status pembayaran tidak valid.';
            } else {
                /* Cek keberadaan tagihan yang sama (penghuni + periode) di database. */
                $stmtCek = getDB()->prepare('SELECT id FROM pembayaran WHERE penghuni_id = ? AND periode_bulan = ?');
                $stmtCek->execute([$penghuniId, $periodeBulan]);
                /* Jika sudah ada, beri error. */
                if ($stmtCek->fetch() !== false) {
                    /* Tagihan sudah ada. */
                    $error = 'Tagihan untuk penghuni dan periode ini sudah ada.';
                } else {
                    /* Simpan data pembayaran baru. */
                    $stmt = getDB()->prepare('INSERT INTO pembayaran (penghuni_id, periode_bulan, nominal, tanggal_bayar, status, bukti_bayar, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?)');
                    /* Eksekusi insert. */
                    $stmt->execute([$penghuniId, $periodeBulan, (int) $nominal, $tanggalBayar === '' ? null : $tanggalBayar, $status, $namaFileBukti, $keterangan]);
                    /* Redirect ke halaman daftar setelah berhasil. */
                    redirect('index.php');
                }
            }
        } else {
            /* Jika ada error validasi atau upload. */
            if ($errorBukti !== '') {
                /* Tampilkan error upload. */
                $error = $errorBukti;
            }
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== FORM TAMBAH PEMBAYARAN ===== -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h1 class="h4 card-title">Tambah Pembayaran</h1>
                <?php if ($error !== ''): ?>
                    <!-- Tampilkan pesan error. -->
                    <div class="alert alert-danger"><?= esc($error) ?></div>
                <?php endif; ?>
                <!-- Form tambah pembayaran. -->
                <form method="POST" action="tambah.php" enctype="multipart/form-data" novalidate>
                    <!-- Token CSRF. -->
                    <input type="hidden" name="csrf_token" value="<?= esc(buatTokenCSRF()) ?>">
                    <!-- Field penghuni. -->
                    <div class="mb-3">
                        <label for="penghuni_id" class="form-label">Penghuni</label>
                        <select class="form-select" id="penghuni_id" name="penghuni_id" required>
                            <option value="">Pilih Penghuni</option>
                            <?php foreach ($penghuniList as $p): ?>
                                <!-- Opsi penghuni untuk dropdown. -->
                                <option value="<?= (int) $p['id'] ?>" <?= $penghuniId == (int) $p['id'] ? 'selected' : '' ?>><?= esc((string) $p['nama']) ?> (<?= esc((string) $p['nik']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Field periode bulan. -->
                    <div class="mb-3">
                        <label for="periode_bulan" class="form-label">Periode Bulan</label>
                        <input type="date" class="form-control" id="periode_bulan" name="periode_bulan" value="<?= esc($periodeBulan) ?>" required>
                    </div>
                    <!-- Field nominal. -->
                    <div class="mb-3">
                        <label for="nominal" class="form-label">Nominal (Rp)</label>
                        <input type="number" class="form-control" id="nominal" name="nominal" value="<?= esc($nominal) ?>" min="1" required>
                    </div>
                    <!-- Field tanggal bayar. -->
                    <div class="mb-3">
                        <label for="tanggal_bayar" class="form-label">Tanggal Bayar (opsional)</label>
                        <input type="date" class="form-control" id="tanggal_bayar" name="tanggal_bayar" value="<?= esc($tanggalBayar) ?>">
                    </div>
                    <!-- Field status. -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="lunas" <?= $status === 'lunas' ? 'selected' : '' ?>>Lunas</option>
                            <option value="belum" <?= $status === 'belum' ? 'selected' : '' ?>>Belum</option>
                            <option value="telat" <?= $status === 'telat' ? 'selected' : '' ?>>Telat</option>
                        </select>
                    </div>
                    <!-- Field bukti bayar. -->
                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label">Bukti Bayar (JPG/PNG, maks 2MB)</label>
                        <input type="file" class="form-control" id="bukti_bayar" name="bukti_bayar" accept="image/jpeg,image/png">
                    </div>
                    <!-- Field keterangan. -->
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" value="<?= esc($keterangan) ?>">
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
