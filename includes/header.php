<?php
/* ============================================================
 * Nama file    : includes/header.php
 * Fungsi       : Menampilkan bagian head HTML beserta navbar admin.
 * Terhubung ke : Session admin (admin_id) untuk menampilkan menu.
 * ============================================================ */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kos</title>
    <!-- Memuat Bootstrap 5 CSS dari CDN. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<!-- Navbar admin: berisi brand, menu navigasi, dan aksi login/logout. -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= isset($_SESSION['admin_id']) ? 'dashboard.php' : 'landing.php' ?>">Manajemen Kos</a>
        <!-- Tombol toggle untuk menu di HP. -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto">
                <!-- Menu Dashboard. -->
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <!-- Menu Kamar. -->
                <li class="nav-item"><a class="nav-link" href="kamar/index.php">Kamar</a></li>
                <!-- Menu Penghuni. -->
                <li class="nav-item"><a class="nav-link" href="penghuni/index.php">Penghuni</a></li>
                <!-- Menu Pembayaran. -->
                <li class="nav-item"><a class="nav-link" href="pembayaran/index.php">Pembayaran</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <!-- Form logout via POST. -->
                    <li class="nav-item">
                        <form method="POST" action="logout.php" class="d-flex">
                            <!-- Token CSRF untuk form logout. -->
                            <input type="hidden" name="csrf_token" value="<?= esc($_SESSION['csrf_token'] ?? '') ?>">
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <!-- Link menu login. -->
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!-- Buka area utama konten halaman admin. -->
<main class="container">
