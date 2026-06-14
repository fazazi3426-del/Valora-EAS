<?php
session_start();

// 1. Keamanan: Cek apakah user sudah login sebagai penjual
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

require_once 'config.php';
/** @var PDO $pdo */

// 2. Ambil ID dari URL dan ID penjual dari Session untuk memastikan keamanan
$id_produk = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_penjual = $_SESSION['user_id'];

// 3. Ambil data gambar terlebih dahulu untuk dihapus file fisiknya
$stmt = $pdo->prepare("SELECT gambar_utama FROM produk WHERE id_produk = :id AND id_penjual = :id_penjual");
$stmt->execute(['id' => $id_produk, 'id_penjual' => $id_penjual]);
$data = $stmt->fetch();

if ($data) {
    // Hapus file gambar dari folder fisik jika ada
    if (!empty($data['gambar_utama'])) {
        $file = __DIR__ . '/uploads/' . basename($data['gambar_utama']);
        if (is_file($file)) {
            unlink($file); // Perintah untuk menghapus file gambar dari server
        }
    }

    // 4. Eksekusi hapus data dari database
    $delete = $pdo->prepare("DELETE FROM produk WHERE id_produk = :id AND id_penjual = :id_penjual");
    $delete->execute(['id' => $id_produk, 'id_penjual' => $id_penjual]);
}

// 5. Kembali ke Dashboard
header("Location: dashboard_penjual.php");
exit;