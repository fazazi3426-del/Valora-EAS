<?php
session_start();
require_once 'config.php';
/** @var PDO $pdo */

// 1. Keamanan: Hanya Admin yang bisa akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// 2. Validasi Input: Pastikan ID adalah angka
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // 3. Gunakan Prepared Statement untuk mencegah SQL Injection
    $stmt = $pdo->prepare("DELETE FROM layanan WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

// 4. Redirect kembali
header("Location: kelola_layanan.php"); // Sesuaikan dengan nama file tujuan Anda
exit;
?>