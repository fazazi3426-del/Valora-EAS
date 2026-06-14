<?php
// Pengaturan Database
$host = 'localhost';
$db   = 'valora_db'; // Nama database yang baru saja Anda buat
$user = 'root';      // Username default XAMPP
$pass = '';          // Password default XAMPP (kosongkan saja)
$charset = 'utf8mb4';

// Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opsi Keamanan PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mengubah error database menjadi Exception agar mudah dilacak
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Menarik data dalam bentuk Array
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Mencegah SQL Injection dengan lebih ketat
];

// Membuat Koneksi
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Jika gagal terhubung ke database, tampilkan pesan error
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>