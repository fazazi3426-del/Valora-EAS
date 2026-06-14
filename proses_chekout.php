<?php
// Nama File: proses_checkout.php
session_start();
require_once 'config.php'; // Memanggil koneksi PDO ($pdo)

// 1. Keamanan: Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
    exit;
}

// Menangkap data request
$id_pembeli = $_SESSION['user_id'];
$id_produk  = isset($_POST['id_produk']) ? $_POST['id_produk'] : 0; 

try {
    // 2. Memulai Database Transaction (Keamanan Tinggi)
    $pdo->beginTransaction();

    // 3. Cek ketersediaan stok produk dan kunci baris (FOR UPDATE)
    $stmt_produk = $pdo->prepare("SELECT id_penjual, harga, stok, nama_produk FROM produk WHERE id_produk = :id_produk FOR UPDATE");
    $stmt_produk->execute(['id_produk' => $id_produk]);
    $produk = $stmt_produk->fetch(PDO::FETCH_ASSOC);

    if (!$produk || $produk['stok'] <= 0) {
        throw new Exception('Maaf, produk ini sudah habis atau tidak ditemukan.');
    }

    $harga_satuan = $produk['harga'];
    $kode_invoice = "INV-" . strtoupper(uniqid());

    // 4. INSERT ke tabel Transaksi (Sesuai Struktur Database Valora Baru)
    $stmt_transaksi = $pdo->prepare("
        INSERT INTO transaksi (kode_invoice, id_pembeli, id_produk, jumlah_beli, harga_satuan, total_harga, metode_pembayaran, status_pesanan) 
        VALUES (:invoice, :pembeli, :produk, 1, :harga, :total, 'COD', 'Belum Bayar')
    ");
    $stmt_transaksi->execute([
        'invoice' => $kode_invoice,
        'pembeli' => $id_pembeli,
        'produk'  => $id_produk,
        'harga'   => $harga_satuan,
        'total'   => $harga_satuan
    ]);

    // 5. UPDATE STOK: Kurangi stok produk secara otomatis
    $stmt_update_stok = $pdo->prepare("UPDATE produk SET stok = stok - 1 WHERE id_produk = :id_produk");
    $stmt_update_stok->execute(['id_produk' => $id_produk]);

    // 6. Hapus barang dari keranjang setelah berhasil checkout
    $stmt_hapus_keranjang = $pdo->prepare("DELETE FROM keranjang WHERE id_user = :pembeli AND id_produk = :produk");
    $stmt_hapus_keranjang->execute(['pembeli' => $id_pembeli, 'produk' => $id_produk]);

    // Kunci data secara permanen
    $pdo->commit();

    // Beri sinyal SUKSES ke Frontend AJAX
    echo json_encode([
        'status' => 'success',
        'message' => 'Transaksi Berhasil!',
        'redirect_url' => 'transaksi_berhasil.php'
    ]);

} catch (Exception $e) {
    // Jika gagal, kembalikan semua data ke awal (Rollback)
    $pdo->rollBack();
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
    ]);
}
?>