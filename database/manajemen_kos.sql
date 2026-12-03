/*
 * Nama file    : database/manajemen_kos.sql
 * Fungsi       : Membuat database, tabel, relasi, data dummy, dan akun admin default
 *                untuk aplikasi Manajemen Kos.
 * Terhubung ke : Di-import lewat phpMyAdmin; digunakan oleh config/database.php
 *                saat aplikasi berjalan.
 *
 * Cara pakai:
 * 1. Buka phpMyAdmin.
 * 2. Pilih menu Import.
 * 3. Pilih file ini lalu klik Go/Kirim.
 *
 * PERHATIAN HOSTING:
 * - Di shared hosting (cPanel/InfinityFree), database biasanya sudah dibuatkan
 *   lewat panel hosting. Jika demikian, hapus atau beri komentar pada baris
 *   CREATE DATABASE dan USE, lalu import tabel ke database yang sudah disediakan.
 */

/* ===== PEMBUATAN DATABASE ===== */
/* Membuat database jika belum ada, lalu memilihnya untuk dipakai. */
CREATE DATABASE IF NOT EXISTS manajemen_kos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE manajemen_kos;

/* ============================================================
 * TABEL: admin
 * Fungsi: Menyimpan akun admin yang boleh login ke aplikasi.
 * Relasi: Tidak punya relasi ke tabel lain.
 * Catatan keamanan: kolom password menyimpan hash, bukan password asli.
 * ============================================================ */
CREATE TABLE admin (
    /* Primary key: penanda unik setiap admin, naik otomatis. */
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    /* Nama lengkap admin untuk ditampilkan di aplikasi. */
    nama VARCHAR(100) NOT NULL,
    /* Username untuk login, harus unik agar tidak ada akun kembar. */
    username VARCHAR(50) NOT NULL UNIQUE,
    /* Password dalam bentuk hash dari password_hash(); bukan teks asli. */
    password VARCHAR(255) NOT NULL,
    /* Waktu data dibuat, diisi otomatis oleh MySQL. */
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    /* Waktu data terakhir diubah, diperbarui otomatis oleh MySQL. */
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

/* ============================================================
 * TABEL: kamar
 * Fungsi: Menyimpan data kamar kos.
 * Relasi: Satu kamar bisa memiliki banyak penghuni (1-N ke tabel penghuni).
 * ============================================================ */
CREATE TABLE kamar (
    /* Primary key: penanda unik setiap kamar. */
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    /* Nomor atau kode kamar, harus unik agar tidak tertukar. */
    nomor_kamar VARCHAR(20) NOT NULL UNIQUE,
    /* Tipe kamar, contoh: Standar, Deluxe, VIP. */
    tipe VARCHAR(50) NOT NULL,
    /* Fasilitas kamar, ditulis bebas dalam teks. */
    fasilitas TEXT NULL,
    /* Harga sewa per bulan dalam rupiah, tanpa desimal. */
    harga_per_bulan INT UNSIGNED NOT NULL,
    /* Status kamar: kosong, terisi, atau perbaikan. */
    status ENUM('kosong', 'terisi', 'perbaikan') NOT NULL DEFAULT 'kosong',
    /* Waktu data dibuat. */
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    /* Waktu data terakhir diubah. */
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

/* ============================================================
 * TABEL: penghuni
 * Fungsi: Menyimpan data penghuni kos.
 * Relasi:
 * - kamar_id merujuk ke kamar.id (1 kamar bisa punya banyak penghuni dalam riwayat,
 *   tapi secara operasional satu kamar aktif diisi satu penghuni).
 * - Satu penghuni bisa memiliki banyak pembayaran (1-N ke tabel pembayaran).
 * ============================================================ */
CREATE TABLE penghuni (
    /* Primary key: penanda unik setiap penghuni. */
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    /* Foreign key ke tabel kamar: kamar yang ditempati penghuni. */
    kamar_id INT UNSIGNED NOT NULL,
    /* Nama lengkap penghuni. */
    nama VARCHAR(100) NOT NULL,
    /* NIK penghuni (16 digit), disimpan sebagai VARCHAR agar angka 0 di depan tidak hilang.
     * UNIQUE mencegah dua data penghuni dengan NIK yang sama. */
    nik VARCHAR(16) NOT NULL UNIQUE,
    /* Nomor HP/WhatsApp penghuni. */
    no_hp VARCHAR(20) NOT NULL,
    /* Alamat asal penghuni. */
    alamat_asal TEXT NOT NULL,
    /* Nama file foto penghuni; NULL jika belum ada foto. */
    foto VARCHAR(255) NULL,
    /* Tanggal penghuni mulai masuk kos. */
    tanggal_masuk DATE NOT NULL,
    /* Tanggal penghuni keluar; NULL jika masih tinggal. */
    tanggal_keluar DATE NULL,
    /* Waktu data dibuat. */
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    /* Waktu data terakhir diubah. */
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    /* Index untuk mempercepat pencarian berdasarkan kamar. */
    INDEX idx_penghuni_kamar (kamar_id),
    /* Relasi ke tabel kamar.
     * RESTRICT: kamar tidak boleh dihapus jika masih punya data penghuni,
     * agar riwayat data tidak rusak. */
    CONSTRAINT fk_penghuni_kamar
        FOREIGN KEY (kamar_id) REFERENCES kamar(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

/* ============================================================
 * TABEL: pembayaran
 * Fungsi: Menyimpan data pembayaran sewa bulanan penghuni.
 * Relasi: penghuni_id merujuk ke penghuni.id (1 penghuni punya banyak pembayaran).
 * ============================================================ */
CREATE TABLE pembayaran (
    /* Primary key: penanda unik setiap pembayaran. */
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    /* Foreign key ke tabel penghuni: siapa yang membayar. */
    penghuni_id INT UNSIGNED NOT NULL,
    /* Periode bulan sewa yang dibayar; disimpan sebagai tanggal hari pertama bulan. */
    periode_bulan DATE NOT NULL,
    /* Nominal pembayaran dalam rupiah. */
    nominal INT UNSIGNED NOT NULL,
    /* Tanggal uang diterima; NULL jika belum dibayar. */
    tanggal_bayar DATE NULL,
    /* Status pembayaran: lunas, belum, atau telat. */
    status ENUM('lunas', 'belum', 'telat') NOT NULL DEFAULT 'belum',
    /* Nama file bukti bayar; NULL jika belum ada bukti. */
    bukti_bayar VARCHAR(255) NULL,
    /* Keterangan tambahan, opsional. */
    keterangan TEXT NULL,
    /* Waktu data dibuat. */
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    /* Waktu data terakhir diubah. */
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    /* Index untuk mempercepat filter berdasarkan periode bulan. */
    INDEX idx_pembayaran_periode (periode_bulan),
    /* Satu penghuni hanya boleh punya satu tagihan untuk periode bulan yang sama.
     * UNIQUE gabungan ini juga otomatis menjadi index pencarian berdasarkan penghuni,
     * jadi tidak perlu index terpisah untuk kolom penghuni_id. */
    UNIQUE KEY uq_pembayaran_penghuni_periode (penghuni_id, periode_bulan),
    /* Relasi ke tabel penghuni.
     * RESTRICT: penghuni tidak boleh dihapus jika masih punya riwayat pembayaran. */
    CONSTRAINT fk_pembayaran_penghuni
        FOREIGN KEY (penghuni_id) REFERENCES penghuni(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

/* ===== DATA DUMMY ===== */

/* Akun admin default.
 * Username: admin
 * Password: admin123
 * PERHATIAN: Segera ganti password ini setelah login pertama.
 * Kolom password berisi hash dari password_hash(), bukan teks asli. */
INSERT INTO admin (nama, username, password) VALUES
('Administrator', 'admin', '$2y$12$KAxulPQvhrETyppN.lr1YebOhnAzV1Q7.Ty2JLTuqWE5YewvwaFje');

/* Data dummy kamar untuk uji coba tampilan. */
INSERT INTO kamar (nomor_kamar, tipe, fasilitas, harga_per_bulan, status) VALUES
('A01', 'Standar', 'Kasur, lemari, kipas angin, kamar mandi luar', 750000, 'terisi'),
('A02', 'Standar', 'Kasur, lemari, kipas angin, kamar mandi luar', 750000, 'kosong'),
('B01', 'Deluxe', 'Kasur, lemari, AC, kamar mandi dalam, WiFi', 1200000, 'terisi'),
('B02', 'Deluxe', 'Kasur, lemari, AC, kamar mandi dalam, WiFi', 1200000, 'perbaikan'),
('C01', 'VIP', 'Kasur king, lemari, AC, kamar mandi dalam, WiFi, TV', 1800000, 'kosong');

/* Data dummy penghuni.
 * kamar_id mengacu pada id kamar yang di-insert di atas (urutan 1-5). */
INSERT INTO penghuni (kamar_id, nama, nik, no_hp, alamat_asal, foto, tanggal_masuk, tanggal_keluar) VALUES
(1, 'Budi Santoso', '3201010101010001', '081234567890', 'Jl. Merdeka No. 10, Bandung', NULL, '2026-01-05', NULL),
(3, 'Siti Aminah', '3201010202020002', '082345678901', 'Jl. Kenanga No. 5, Yogyakarta', NULL, '2026-02-10', NULL);

/* Data dummy pembayaran.
 * penghuni_id 1 = Budi Santoso, penghuni_id 2 = Siti Aminah. */
INSERT INTO pembayaran (penghuni_id, periode_bulan, nominal, tanggal_bayar, status, bukti_bayar, keterangan) VALUES
(1, '2026-04-01', 750000, '2026-04-03', 'lunas', NULL, 'Bayar tunai'),
(1, '2026-05-01', 750000, NULL, 'belum', NULL, 'Menunggu pembayaran'),
(2, '2026-04-01', 1200000, '2026-04-10', 'telat', NULL, 'Bayar terlambat 5 hari'),
(2, '2026-05-01', 1200000, '2026-05-02', 'lunas', NULL, 'Transfer bank');

/* ===== RINGKASAN ALUR FILE INI =====
 * 1. Membuat database manajemen_kos lalu memilihnya.
 * 2. Membuat empat tabel: admin, kamar, penghuni, dan pembayaran.
 * 3. Menghubungkan kamar -> penghuni -> pembayaran memakai foreign key.
 * 4. Mengisi satu akun admin default dan data dummy untuk uji coba.
 * 5. Siap di-import langsung lewat phpMyAdmin di lokal maupun shared hosting.
 */
