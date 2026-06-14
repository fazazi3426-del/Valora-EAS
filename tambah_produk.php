<?php
session_start();

// 1. Keamanan: Cek apakah user sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

require_once 'config.php';
/** @var PDO $pdo */

// 2. Ambil daftar kategori dari database untuk pilihan Dropdown
$stmtKategori = $pdo->query("SELECT * FROM kategori_produk ORDER BY nama_kategori ASC");
$kategori_list = $stmtKategori->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama_produk']);
    $id_kategori = (int) $_POST['id_kategori'];
    $deskripsi = trim($_POST['deskripsi']);
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    $id_penjual = $_SESSION['user_id']; // Menggunakan ID, bukan Username

    // Validasi input
    if ($nama === '' || $harga < 0 || $stok < 1 || empty($id_kategori) || $deskripsi === '') {
        $error = 'Data produk belum valid. Pastikan semua kolom terisi dengan benar.';
    } elseif (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Gambar produk wajib diupload.';
    } else {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {
            $error = 'Format gambar harus JPG, JPEG, PNG, atau WEBP.';
        } else {
            // Cek folder uploads
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            // Rename nama file gambar agar unik dan tidak bentrok
            $gambar = 'produk_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
            
            // Proses pindah gambar
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar)) {
                
                // 3. Insert ke database dengan kolom yang benar
                $stmt = $pdo->prepare("INSERT INTO produk (id_penjual, id_kategori, nama_produk, deskripsi, harga, stok, gambar_utama) VALUES (:id_penjual, :id_kategori, :nama, :deskripsi, :harga, :stok, :gambar_utama)");
                
                $stmt->execute([
                    'id_penjual' => $id_penjual,
                    'id_kategori' => $id_kategori,
                    'nama' => $nama,
                    'deskripsi' => $deskripsi,
                    'harga' => $harga,
                    'stok' => $stok,
                    'gambar_utama' => $gambar
                ]);
                
                header("Location: dashboard_penjual.php");
                exit;
            } else {
                $error = 'Gagal mengupload gambar produk. Pastikan folder uploads memiliki izin tulis.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - VALORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="valora.css">
    <style>
        /* CSS Tambahan khusus agar elemen baru terlihat rapi dan senada */
        .form-select, .form-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
            margin-top: 5px;
        }
        .form-row {
            display: flex;
            gap: 15px;
        }
        .form-row .form-group {
            flex: 1;
        }
    </style>
</head>
<body class="form-page seller-form-page">
    <div class="navbar">
        <img src="Logo.png" alt="VALORA Logo">
        <div class="navbar-title">Panel Penjual</div>
    </div>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Tambah Produk Pre-Loved</h2>
                <p>Lengkapi detail produk dan upload gambar asli barangmu.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert-error" style="color: white; background: #e74c3c; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-select" placeholder="Cth: Buku Kalkulus Bekas" required autocomplete="off">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        <?php foreach ($kategori_list as $kat): ?>
                            <option value="<?= $kat['id_kategori'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Deskripsi / Kondisi Barang</label>
                    <textarea name="deskripsi" class="form-textarea" rows="4" placeholder="Cth: Kondisi masih 90% bagus, ada sedikit coretan di halaman pertama..." required></textarea>
                </div>
                
                <div class="form-row" style="margin-bottom: 15px;">
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-select" min="0" step="100" placeholder="50000" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-select" min="1" step="1" value="1" required>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Gambar Produk</label>
                    <input type="file" name="gambar" class="form-select" accept="image/jpeg,image/png,image/webp" style="border: none; padding: 10px 0;" required>
                </div>
                
                <div class="btn-group" style="display: flex; gap: 10px;">
                    <a href="dashboard_penjual.php" class="btn-cancel" style="flex: 1; text-align: center; padding: 10px; background: #eee; text-decoration: none; color: #333; border-radius: 5px; font-weight: 500;">Batal</a>
                    <button type="submit" class="btn-submit" style="flex: 1; padding: 10px; background: #2e7d32; color: white; border: none; border-radius: 5px; cursor: pointer; font-family: 'Poppins', sans-serif; font-weight: 500;">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>