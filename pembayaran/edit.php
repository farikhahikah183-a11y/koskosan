<?php
/* ============================================================
 * Nama file    : pembayaran/edit.php
 * Fungsi       : Form edit pembayaran dan proses update data (dengan upload bukti baru).
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Inisialisasi variabel. */
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = '';
$penghuniId = '';
$periodeBulan = '';
$nominal = '';
$tanggalBayar = '';
$status = 'belum';
$keterangan = '';

/* Folder upload bukti bayar. */
$folderUpload = __DIR__ . '/../assets/uploads/bukti_bayar/';

/* Jika form disimpan via POST, lakukan update data. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Validasi CSRF. */
    if (!validasiTokenCSRF()) {
        /* Token tidak valid. */
        $error = 'Token keamanan tidak valid.';
    } else {
        /* Ambil id dari form POST. */
        $id = (int) ($_POST['id'] ?? 0);

        /* Ambil dan bersihkan input dari form. */
        $penghuniId = (int) ($_POST['penghuni_id'] ?? 0);
        $periodeBulan = bersih($_POST['periode_bulan'] ?? '');
        $nominal = bersih($_POST['nominal'] ?? '');
        $tanggalBayar = bersih($_POST['tanggal_bayar'] ?? '');
        $status = bersih($_POST['status'] ?? 'belum');
        $keterangan = bersih($_POST['keterangan'] ?? '');

        /* Variabel upload bukti. */
        $namaFileBukti = '';

        /* Jika ada bukti baru diupload, validasi dan pindahkan file. */
        if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] === UPLOAD_ERR_OK) {
            /* Ambil info ukuran dan tipe file. */
            $ukuranFile = (int) $_FILES['bukti_bayar']['size'];
            $tipeFile = $_FILES['bukti_bayar']['type'];
            /* Validasi tipe file harus jpg atau png. */
            $hasilGetImageSize = @getimagesize($_FILES['bukti_bayar']['tmp_name']);
            /* Validasi file adalah gambar. */
            if ($hasilGetImageSize === false) {
                /* File bukan gambar. */
                $error = 'Bukti bayar harus berupa gambar JPG atau PNG.';
            } elseif (!in_array($tipeFile, ['image/jpeg', 'image/png'], true)) {
                /* Tipe file tidak didukung. */
                $error = 'Bukti bayar harus berupa JPG atau PNG.';
            } elseif ($ukuranFile > (2 * 1024 * 1024)) {
                /* Ukuran file melebihi batas 2MB. */
                $error = 'Ukuran bukti bayar maksimal 2MB.';
            } else {
                /* Buat nama file baru yang unik. */
                $namaFileBukti = 'bukti_' . time() . '_' . basename($_FILES['bukti_bayar']['name']);
                /* Pindahkan file ke folder upload. */
                if (!move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $folderUpload . $namaFileBukti)) {
                    /* Gagal memindahkan file. */
                    $error = 'Gagal mengunggah bukti bayar. Silakan coba lagi.';
                }
            }
        }

        /* Jika tidak upload bukti baru, ambil nama file lama dari database. */
        if ($error === '' && empty($namaFileBukti)) {
            /* Query untuk mengambil nama file bukti lama. */
            $stmtBuktiLama = getDB()->prepare('SELECT bukti_bayar FROM pembayaran WHERE id = ?');
            $stmtBuktiLama->execute([$id]);
            /* Ambil hasilnya. */
            $barisBukti = $stmtBuktiLama->fetch();
            /* Simpan nama file bukti lama. */
            $namaFileBukti = $barisBukti !== false ? (string) ($barisBukti['bukti_bayar'] ?? '') : '';
        }

        /* Validasi input server. */
        if ($error === '') {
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
                /* Update data pembayaran di database. */
                $stmt = getDB()->prepare('UPDATE pembayaran SET penghuni_id = ?, periode_bulan = ?, nominal = ?, tanggal_bayar = ?, status = ?, bukti_bayar = ?, keterangan = ? WHERE id = ?');
                /* Eksekusi query update. */
                $stmt->execute([$penghuniId, $periodeBulan, (int) $nominal, $tanggalBayar === '' ? null : $tanggalBayar, $status, $namaFileBukti, $keterangan, $id]);
                /* Redirect ke halaman daftar setelah berhasil. */
                redirect('index.php');
            }
        }
    }
}

/* Jika halaman edit dibuka via GET, ambil data pembayaran untuk ditampilkan. */
if ($error === '' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    /* Query untuk mengambil data pembayaran berdasarkan id. */
    $stmt = getDB()->prepare('SELECT id, penghuni_id, periode_bulan, nominal, tanggal_bayar, status, bukti_bayar, keterangan FROM pembayaran WHERE id = ?');
    /* Jalankan query. */
    $stmt->execute([$id]);
    /* Ambil satu baris. */
    $pembayaran = $stmt->fetch();

    /* Jika pembayaran ditemukan, isi variabel form. */
    if ($pembayaran !== false) {
        $penghuniId = (int) $pembayaran['penghuni_id'];
        $periodeBulan = (string) $pembayaran['periode_bulan'];
        $nominal = (string) $pembayaran['nominal'];
        $tanggalBayar = $pembayaran['tanggal_bayar'] !== null ? (string) $pembayaran['tanggal_bayar'] : '';
        $status = (string) $pembayaran['status'];
        $keterangan = (string) ($pembayaran['keterangan'] ?? '');
    }
}

/* Ambil list penghuni untuk dropdown. */
$stmtPenghuni = getDB()->prepare('SELECT id, nama, nik FROM penghuni ORDER BY nama ASC');
$stmtPenghuni->execute();
$penghuniList = $stmtPenghuni->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== FORM EDIT PEMBAYARAN ===== -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h1 class="h4 card-title">Edit Pembayaran</h1>
                <?php if ($error !== ''): ?>
                    <!-- Tampilkan pesan error. -->
                    <div class="alert alert-danger"><?= esc($error) ?></div>
                <?php endif; ?>
                <!-- Form edit pembayaran. -->
                <form method="POST" action="edit.php" enctype="multipart/form-data" novalidate>
                    <!-- Token CSRF. -->
                    <input type="hidden" name="csrf_token" value="<?= esc(buatTokenCSRF()) ?>">
                    <!-- Id pembayaran yang diedit. -->
                    <input type="hidden" name="id" value="<?= (int) $id ?>">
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
