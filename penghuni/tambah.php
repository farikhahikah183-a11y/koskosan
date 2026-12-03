<?php
/* ============================================================
 * Nama file    : penghuni/tambah.php
 * Fungsi       : Form tambah penghuni baru dan proses simpan data (dengan upload foto).
 * Terhubung ke : config/database.php, includes/auth.php, includes/functions.php.
 * ============================================================ */
require_once __DIR__ . '/../includes/auth.php';

/* Proteksi halaman admin. */
requireLogin();

/* Inisialisasi variabel form dan pesan error. */
$error = '';
$namaLengkap = '';
$nik = '';
$noHp = '';
$alamatAsal = '';
$namaFileFoto = '';
$tanggalMasuk = '';
$kamarId = '';
$tanggalKeluar = '';

/* Konstanta folder upload foto penghuni. */
$folderUpload = __DIR__ . '/../assets/uploads/penghuni/';

/* ===== TAMPILKAN LIST KAMAR UNTUK DROPDOWN ===== */
/* Query untuk mengambil semua kamar sebagai opsi dropdown. */
$stmtKamar = getDB()->query('SELECT id, nomor_kamar, tipe FROM kamar ORDER BY nomor_kamar ASC');
$kamarList = $stmtKamar->fetchAll();

/* ===== PROSES SIMPAN PENGHUNI ===== */
/* Jika form disimpan via POST, lakukan validasi, upload, dan simpan. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Validasi CSRF. */
    if (!validasiTokenCSRF()) {
        /* Token tidak valid. */
        $error = 'Token keamanan tidak valid.';
    } else {
        /* Ambil dan bersihkan input dari form. */
        $namaLengkap = bersih($_POST['nama_lengkap'] ?? '');
        $nik = bersih($_POST['nik'] ?? '');
        $noHp = bersih($_POST['no_hp'] ?? '');
        $alamatAsal = bersih($_POST['alamat_asal'] ?? '');
        $tanggalMasuk = bersih($_POST['tanggal_masuk'] ?? '');
        $tanggalKeluar = bersih($_POST['tanggal_keluar'] ?? '');
        $kamarId = (int) ($_POST['kamar_id'] ?? 0);

        /* Variabel upload foto. */
        $namaFileFoto = '';
        $errorFoto = '';

        /* ===== PROSES UPLOAD FOTO (JIKA DIPILIH) ===== */
        /* Jika file foto dikirim, validasi dan pindahkan ke folder upload. */
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            /* Ambil info ukuran dan tipe file. */
            $ukuranFile = (int) $_FILES['foto']['size'];
            $tipeFile = $_FILES['foto']['type'];

            /* Validasi tipe file harus jpg atau png. */
            $hasilGetImageSize = @getimagesize($_FILES['foto']['tmp_name']);
            /* Validasi bahwa file benar-benar gambar. */
            if ($hasilGetImageSize === false) {
                /* File bukan gambar. */
                $errorFoto = 'File foto harus berupa gambar JPG atau PNG.';
            } elseif (!in_array($tipeFile, ['image/jpeg', 'image/png'], true)) {
                /* Tipe file tidak didukung. */
                $errorFoto = 'File foto harus berupa JPG atau PNG.';
            } elseif ($ukuranFile > (2 * 1024 * 1024)) {
                /* Ukuran file melebihi batas 2MB. */
                $errorFoto = 'Ukuran foto maksimal 2MB.';
            } else {
                /* Buat nama file baru yang unik. */
                $namaFileFoto = 'penghuni_' . time() . '_' . basename($_FILES['foto']['name']);
                /* Pindahkan file ke folder upload. */
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $folderUpload . $namaFileFoto)) {
                    /* Gagal memindahkan file. */
                    $errorFoto = 'Gagal mengunggah foto. Silakan coba lagi.';
                }
            }
        }

        /* Validasi input server. */
        if ($error === '' && $errorFoto === '') {
            if ($namaLengkap === '' || $nik === '' || $noHp === '' || $alamatAsal === '' || $tanggalMasuk === '' || $kamarId === 0) {
                /* Field wajib belum lengkap. */
                $error = 'Nama, NIK, No HP, Alamat, Tanggal Masuk, dan Kamar wajib diisi.';
            } elseif ($tanggalKeluar !== '' && $tanggalKeluar < $tanggalMasuk) {
                /* Tanggal keluar tidak boleh sebelum tanggal masuk. */
                $error = 'Tanggal keluar tidak boleh sebelum tanggal masuk.';
            } else {
                /* Cek keberadaan NIK di database (unik). */
                $stmtCekNik = getDB()->prepare('SELECT id FROM penghuni WHERE nik = ?');
                $stmtCekNik->execute([$nik]);
                /* Jika NIK sudah ada, beri error. */
                if ($stmtCekNik->fetch() !== false) {
                    /* NIK sudah terdaftar. */
                    $error = 'NIK sudah terdaftar. Silakan gunakan NIK berbeda.';
                } else {
                    /* Simpan data penghuni baru. */
                    $stmt = getDB()->prepare('INSERT INTO penghuni (kamar_id, nama, nik, no_hp, alamat_asal, foto, tanggal_masuk, tanggal_keluar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                    /* Eksekusi insert. */
                    $stmt->execute([$kamarId, $namaLengkap, $nik, $noHp, $alamatAsal, $namaFileFoto, $tanggalMasuk, $tanggalKeluar === '' ? null : $tanggalKeluar]);
                    /* Redirect ke halaman daftar setelah berhasil. */
                    redirect('index.php');
                }
            }
        } else {
            /* Jika ada error validasi atau upload. */
            if ($errorFoto !== '') {
                /* Tampilkan error upload. */
                $error = $errorFoto;
            }
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- ===== FORM TAMBAH PENGHUNI ===== -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h1 class="h4 card-title">Tambah Penghuni</h1>
                <?php if ($error !== ''): ?>
                    <!-- Tampilkan pesan error. -->
                    <div class="alert alert-danger"><?= esc($error) ?></div>
                <?php endif; ?>
                <!-- Form tambah penghuni. -->
                <form method="POST" action="tambah.php" enctype="multipart/form-data" novalidate>
                    <!-- Token CSRF. -->
                    <input type="hidden" name="csrf_token" value="<?= esc(buatTokenCSRF()) ?>">
                    <!-- Field nama lengkap. -->
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= esc($namaLengkap) ?>" required>
                    </div>
                    <!-- Field NIK. -->
                    <div class="mb-3">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" class="form-control" id="nik" name="nik" value="<?= esc($nik) ?>" required>
                    </div>
                    <!-- Field no HP. -->
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= esc($noHp) ?>" required>
                    </div>
                    <!-- Field alamat asal. -->
                    <div class="mb-3">
                        <label for="alamat_asal" class="form-label">Alamat Asal</label>
                        <input type="text" class="form-control" id="alamat_asal" name="alamat_asal" value="<?= esc($alamatAsal) ?>" required>
                    </div>
                    <!-- Field foto penghuni. -->
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Penghuni (JPG/PNG, maks 2MB)</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png">
                    </div>
                    <!-- Field kamar. -->
                    <div class="mb-3">
                        <label for="kamar_id" class="form-label">Kamar</label>
                        <select class="form-select" id="kamar_id" name="kamar_id" required>
                            <option value="">Pilih Kamar</option>
                            <?php foreach ($kamarList as $k): ?>
                                <!-- Opsi kamar untuk dropdown. -->
                                <option value="<?= (int) $k['id'] ?>" <?= $kamarId == (int) $k['id'] ? 'selected' : '' ?>><?= esc((string) $k['nomor_kamar']) ?> - <?= esc((string) $k['tipe']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Field tanggal masuk. -->
                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?= esc($tanggalMasuk) ?>" required>
                    </div>
                    <!-- Field tanggal keluar. -->
                    <div class="mb-3">
                        <label for="tanggal_keluar" class="form-label">Tanggal Keluar (opsional)</label>
                        <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" value="<?= esc($tanggalKeluar) ?>">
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
