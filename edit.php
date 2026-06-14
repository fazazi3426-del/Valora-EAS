<?php
session_start();
// Keamanan: Pastikan hanya Admin yang bisa edit
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once 'config.php'; // Pastikan ini menggunakan PDO
/** @var PDO $pdo */

// 1. Validasi ID (Pastikan ID adalah integer)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Ambil data dengan Prepared Statement
$stmt = $pdo->prepare("SELECT * FROM layanan WHERE id = :id");
$stmt->execute(['id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: index.php");
    exit;
}

// 3. Update dengan Prepared Statement
if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_layanan']);
    $kategori = trim($_POST['kategori']);
    $status = $_POST['status'];

    $update = $pdo->prepare("UPDATE layanan SET nama_layanan = :nama, kategori = :kategori, status = :status WHERE id = :id");
    $update->execute([
        'nama' => $nama,
        'kategori' => $kategori,
        'status' => $status,
        'id' => $id
    ]);
    
    header("Location: index.php");
    exit;
}
?>