<?php
/**
 * koneksi.php – koneksi ke database MySQL memakai PDO.
 *
 * Sesuaikan 5 nilai di bawah dengan server Anda. Di hosting, nilai juga bisa
 * diisi lewat variabel lingkungan DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
 *
 * Hasilnya variabel $pdo yang dipakai semua halaman lewat includes/fungsi.php.
 * Selalu gunakan prepared statement (tanda ?) agar aman dari SQL injection.
 */

$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_PORT = getenv('DB_PORT') ?: '3306';
$DB_NAME = getenv('DB_NAME') ?: 'catat_servis';
$DB_USER = getenv('DB_USER') ?: 'root';   // XAMPP / Laragon: root
$DB_PASS = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';   // XAMPP / Laragon: kosong

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    error_log('Koneksi database gagal: ' . $e->getMessage());
    exit('Koneksi database gagal. Pastikan MySQL berjalan, database.sql sudah diimpor, dan pengaturan di koneksi.php benar.');
}
