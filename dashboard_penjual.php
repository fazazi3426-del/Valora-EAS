<?php
session_start();

// 1. Keamanan: Cek apakah user sudah login dan role-nya 'mahasiswa'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

require_once 'config.php';
/** @var PDO $pdo */

// 2. Mengambil data user yang sedang login
$user_id = $_SESSION['user_id'];
$nama_penjual = $_SESSION['nama_lengkap'];

// 3. LOGIKA NOTIFIKASI: Cek pesanan baru yang belum diproses penjual
$stmt_notif = $pdo->prepare("
    SELECT t.*, p.nama_produk, u.nama_lengkap as pembeli 
    FROM transaksi t 
    JOIN produk p ON t.id_produk = p.id_produk 
    JOIN users u ON t.id_pembeli = u.id_user 
    WHERE p.id_penjual = :id_penjual AND t.status_pesanan = 'Pesanan Baru'
");
$stmt_notif->execute(['id_penjual' => $user_id]);
$notifikasi = $stmt_notif->fetchAll();

// 4. Query Tampil Produk (Level Enterprise dengan JOIN Kategori)
$stmt = $pdo->prepare("
    SELECT p.id_produk, p.nama_produk, k.nama_kategori, p.harga, p.stok, p.gambar_utama, p.created_at 
    FROM produk p
    LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori
    WHERE p.id_penjual = :id_penjual 
    ORDER BY p.id_produk DESC
");
$stmt->execute(['id_penjual' => $user_id]);
$daftar_produk = $stmt->fetchAll();
$total_produk = count($daftar_produk);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - VALORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="valora.css">
    <style>
        .notif-box { background: #fff3cd; border: 1px solid #ffeeba; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body class="seller-page">
    <div class="navbar seller-navbar">
        <img src="Gambar/Logo.png" alt="VALORA Logo">
        <div class="seller-nav-actions">
            <span>Halo, <?= htmlspecialchars($nama_penjual) ?></span>
            <a href="dashboard_pembeli.php" class="btn-link" style="color: #9c27b0; font-weight: bold; margin-right: 15px;">Beralih ke Pembeli</a>
            <a href="logout.php" class="btn-link danger">Logout</a>
        </div>
    </div>
    
    <main class="seller-container">
        <?php if (count($notifikasi) > 0): ?>
            <section class="notif-box">
                <strong><i class="fa-solid fa-bell"></i> Pesanan Baru!</strong>
                <ul style="margin-top: 10px;">
                    <?php foreach ($notifikasi as $n): ?>
                        <li>Produk <strong><?= htmlspecialchars($n['nama_produk']) ?></strong> dibeli oleh <?= htmlspecialchars($n['pembeli']) ?>. Segera siapkan barang!</li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <section class="seller-header">
            <div>
                <p class="eyebrow">Panel Penjual</p>
                <h1>Dashboard Toko Mahasiswa</h1>
                <p>Kelola barang pre-loved jualanmu, stok, harga, dan gambar dari satu tempat.</p>
            </div>
            <a href="tambah_produk.php" class="btn-primary">Tambah Produk</a>
        </section>
        
        <section class="summary-grid">
            <div class="summary-card"><span>Total Produk</span><strong><?= $total_produk ?></strong></div>
            <div class="summary-card"><span>Status Toko</span><strong>Aktif</strong></div>
        </section>
        
        <section class="product-panel">
            <div class="panel-title">
                <h2>Daftar Produk</h2>
                <span><?= $total_produk ?> item</span>
            </div>
            
            <?php if ($total_produk > 0): ?>
                <div class="product-grid">
                    <?php foreach ($daftar_produk as $row): ?>
                        <article class="product-card">
                            <div class="product-image">
                                <?php if (!empty($row['gambar_utama']) && file_exists(__DIR__ . '/uploads/' . $row['gambar_utama'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['gambar_utama']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                                <?php else: ?>
                                    <span style="display: flex; justify-content: center; align-items: center; background: #eee; height: 150px; color: #999;">Tidak ada gambar</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?= htmlspecialchars($row['nama_kategori'] ?: 'Tanpa kategori') ?></span>
                                <h3><?= htmlspecialchars($row['nama_produk']) ?></h3>
                                <p>Rp <?= number_format((float)$row['harga'], 0, ',', '.') ?></p>
                                <small>Stok: <?= (int)$row['stok'] ?></small>
                            </div>
                            <div class="product-actions">
                                <a href="edit_produk.php?id=<?= (int)$row['id_produk'] ?>" class="btn-small">Edit</a>
                                <a href="hapus_produk.php?id=<?= (int)$row['id_produk'] ?>" class="btn-small danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini? (Data akan hilang selamanya)')">Hapus</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state" style="text-align: center; padding: 40px; border: 1px dashed #ccc; border-radius: 8px;">
                    <h3>Belum ada produk jualan</h3>
                    <p style="color: #777; margin-bottom: 20px;">Mulai isi etalase tokomu dengan menambahkan produk pre-loved pertamamu.</p>
                    <a href="tambah_produk.php" class="btn-primary">Tambah Produk</a>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>