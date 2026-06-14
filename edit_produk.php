<?php
session_start();

// 1. Keamanan: Cek login dan role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

require_once 'config.php';
/** @var PDO $pdo */

$id_produk = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_penjual = $_SESSION['user_id'];
$error = '';

// 2. Query Ambil Data (Menggunakan kolom baru: id_produk, gambar_utama)
$stmt = $pdo->prepare("
    SELECT p.*, k.nama_kategori 
    FROM produk p 
    LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
    WHERE p.id_produk = :id AND p.id_penjual = :id_penjual
");
$stmt->execute(['id' => $id_produk, 'id_penjual' => $id_penjual]);
$data = $stmt->fetch();

// Jika produk tidak ditemukan atau bukan milik penjual yang login
if (!$data) {
    header("Location: dashboard_penjual.php");
    exit;
}

// 3. Proses Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    if ($harga < 0 || $stok < 0) {
        $error = 'Harga dan stok tidak boleh minus.';
    } else {
        $update = $pdo->prepare("
            UPDATE produk 
            SET harga = :harga, stok = :stok 
            WHERE id_produk = :id AND id_penjual = :id_penjual
        ");
        $update->execute([
            'harga' => $harga, 
            'stok' => $stok, 
            'id' => $id_produk, 
            'id_penjual' => $id_penjual
        ]);
        header("Location: dashboard_penjual.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - VALORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="valora.css">
    <style>
        .edit-preview { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 8px; }
        .edit-preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 5px; }
        .form-select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-group { flex: 1; }
    </style>
</head>
<body class="form-page edit-page seller-form-page">
    <div class="navbar"><img src="Logo.png" alt="VALORA Logo"><div class="navbar-title">Panel Penjual</div></div>
    <div class="container"><div class="card">
        <div class="card-header"><h2>Edit Harga & Stok</h2><p><?= htmlspecialchars($data['nama_produk']) ?></p></div>
        <?php if ($error): ?><div class="alert-error" style="color: red; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        
        <div class="edit-preview">
            <?php if (!empty($data['gambar_utama']) && file_exists(__DIR__ . '/uploads/' . $data['gambar_utama'])): ?>
                <img src="uploads/<?= htmlspecialchars($data['gambar_utama']) ?>" alt="<?= htmlspecialchars($data['nama_produk']) ?>">
            <?php endif; ?>
            <div>
                <span><?= htmlspecialchars($data['nama_kategori'] ?: 'Tanpa kategori') ?></span>
                <br><strong><?= htmlspecialchars($data['nama_produk']) ?></strong>
            </div>
        </div>

        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-select" min="0" step="100" value="<?= (int)$data['harga'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-select" min="0" step="1" value="<?= (int)$data['stok'] ?>" required>
                </div>
            </div>
            <div class="btn-group">
                <a href="dashboard_penjual.php" class="btn-cancel" style="padding: 10px 20px; background: #eee; text-decoration: none; border-radius: 5px; color: #333;">Batal</a>
                <button type="submit" class="btn-submit" style="padding: 10px 20px; background: #2e7d32; border: none; border-radius: 5px; color: white; cursor: pointer;">Update Produk</button>
            </div>
        </form>
    </div></div>
</body>
</html>