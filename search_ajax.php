<?php
session_start();
require_once 'config.php';

// Proteksi keamanan dasar
if (!isset($_SESSION['user_id'])) {
    exit('Akses ditolak.');
}

// Menangkap parameter kata kunci pencarian
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

try {
    // Kueri dasar untuk menampilkan produk yang stoknya masih tersedia
    $query = "SELECT p.*, k.nama_kategori FROM produk p 
              LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
              WHERE p.stok > 0";
    
    // Jika user mengetikkan kata kunci, tambahkan filter pencarian (Mencegah SQL Injection via Prepared Statements)
    if ($keyword !== '') {
        $query .= " AND (p.nama_produk LIKE :keyword OR k.nama_kategori LIKE :keyword)";
    }
    
    $query .= " ORDER BY p.id_produk DESC";
    $stmt = $pdo->prepare($query);
    
    if ($keyword !== '') {
        $stmt->execute([':keyword' => '%' . $keyword . '%']);
    } else {
        $stmt->execute();
    }
    
    $daftar_produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Response Render HTML dinamis untuk di-inject oleh AJAX
    if (empty($daftar_produk)) {
        echo '<p style="grid-column: 1/-1; text-align: center; color: #737373; margin-top: 40px;">Produk pre-loved yang Anda cari tidak ditemukan.</p>';
    } else {
        foreach ($daftar_produk as $produk) {
            ?>
            <div class="product-card">
                <img src="uploads/<?php echo htmlspecialchars($produk['gambar_utama']); ?>" alt="Produk" class="product-image" onerror="this.src='Gambar/Logo.png'">
                <div class="product-info">
                    <span class="product-category"><?php echo htmlspecialchars($produk['nama_kategori'] ?? 'Umum'); ?></span>
                    <h3 class="product-name"><?php echo htmlspecialchars($produk['nama_produk']); ?></h3>
                    <div class="product-price">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></div>
                    <a href="dashboard_pembeli.php?action=add&id=<?php echo $produk['id_produk']; ?>" class="btn-buy">🛒 Masukkan Keranjang</a>
                </div>
            </div>
            <?php
        }
    }
} catch (\PDOException $e) {
    echo '<p style="grid-column: 1/-1; text-align: center; color: #cc2936;">Terjadi gangguan koneksi database.</p>';
}
?>