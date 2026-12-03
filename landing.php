<?php
/* ============================================================
 * Nama file    : landing.php
 * Fungsi       : Halaman beranda publik sebelum login.
 * Terhubung ke : includes/header.php, includes/footer.php.
 * ============================================================ */
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<!-- ===== HERO BERANDA SEBELUM LOGIN ===== -->
<section class="py-5 my-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <!-- Headline utama beranda. -->
                <h1 class="display-4 fw-bold">Manajemen Kos</h1>
                <!-- Sub headline. -->
                <p class="lead mt-3">Catat kamar, penghuni, dan pembayaran sewa bulanan dalam satu sistem.</p>
                <!-- Tombol masuk ke dashboard. -->
                <div class="mt-4">
                    <a href="login.php" class="btn btn-primary btn-lg">Masuk ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
