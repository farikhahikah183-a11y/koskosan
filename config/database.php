<?php
/* ============================================================
 * Nama file    : config/database.php
 * Fungsi       : Membuat koneksi ke database MySQL menggunakan PDO.
 *                Koneksi ini dipakai bersama oleh seluruh aplikasi
 *                supaya tidak ada pembuatan koneksi baru yang menimbulkan
 *                konflik atau penggunaan sumber daya yang tidak terbatas.
 * Terhubung ke : S digunakan oleh includes/functions.php,
 *                includes/auth.php, login.php, dan halaman admin lainnya.
 * ============================================================ */

/* Konstanta mode aplikasi: 'local' untuk development, 'production' untuk hosting. */
define('APP_ENV', 'local');

/* Fungsi utama untuk mendapatkan koneksi database. */
function getPDO(): PDO {
    /* Variabel static supaya objek PDO hanya dibuat satu kali. */
    static $pdo = null;

    /* Jika koneksi sudah ada, langsung kembalikan objeknya. */
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    /* Konfigurasi database: host, nama database, user, dan password. */
    /* PERHATIAN HOSTING: Data berikut adalah kredensial database Ezyro
       yang harus dipakai saat aplikasi di-deploy ke hosting aktif. */
    $host = 'sql213.ezyro.com';
    $dbname = 'ezyro_43599383_horas';
    $user = 'ezyro_43599383';
    $pass = '1b78c3ab82';

    /* DSN PDO: driver mysql, host, nama database, charset utf8mb4. */
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try {
        /* Membuat koneksi ke database. */
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        /* Jika mode production, cat detail error ke log server untuk admin. */
        if (APP_ENV === 'production') {
            /* error_log menyimpan detail error ke file log, bukan ke user. */
            error_log('Database error: ' . $e->getMessage());
        }
        /* Lempar kembali exception agar pemanggil (misal halaman hello) bisa menangkapnya. */
        throw $e;
    }

    /* Kembalikan objek koneksi PDO. */
    return $pdo;
}
?>
