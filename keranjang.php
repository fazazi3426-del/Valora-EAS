<?php
session_start();
require_once 'config.php'; // Memanggil koneksi database PDO

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id_pembeli = $_SESSION['user_id'];
$pesan_sukses = "";
$error_db = "";
$id_tx_baru = 0;

// ======================================================
// JALUR 1: LOGIKA TAMBAH KE KERANJANG
// ======================================================
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id_produk = (int)$_GET['id'];
    
    $cek = $pdo->prepare("SELECT id_keranjang FROM keranjang WHERE id_user = :id_user AND id_produk = :id_produk");
    $cek->execute([':id_user' => $id_pembeli, ':id_produk' => $id_produk]);
    
    if ($cek->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE keranjang SET jumlah = jumlah + 1 WHERE id_user = :id_user AND id_produk = :id_produk");
        $update->execute([':id_user' => $id_pembeli, ':id_produk' => $id_produk]);
    } else {
        $insert = $pdo->prepare("INSERT INTO keranjang (id_user, id_produk, jumlah) VALUES (:id_user, :id_produk, 1)");
        $insert->execute([':id_user' => $id_pembeli, ':id_produk' => $id_produk]);
    }
    header("Location: keranjang.php");
    exit();
}

// ======================================================
// JALUR 2: LOGIKA HAPUS BARANG DARI KERANJANG
// ======================================================
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id_keranjang'])) {
    $id_keranjang = (int)$_GET['id_keranjang'];
    $delete = $pdo->prepare("DELETE FROM keranjang WHERE id_keranjang = :id AND id_user = :id_user");
    $delete->execute([':id' => $id_keranjang, ':id_user' => $id_pembeli]);
    header("Location: keranjang.php");
    exit();
}

// ======================================================
// JALUR 3: LOGIKA PROSES CHECKOUT COD (DATABASE REAL)
// ======================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['proses_checkout'])) {
    try {
        $pdo->beginTransaction();

        // Ambil semua barang dari keranjang milik pembeli ini beserta id_user penjualnya
        $stmt_cart = $pdo->prepare("SELECT k.*, p.harga, p.id_user as id_penjual FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_user = :id_user");
        $stmt_cart->execute([':id_user' => $id_pembeli]);
        $cart_items = $stmt_cart->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($cart_items)) {
            $total_final = 0;
            foreach ($cart_items as $item) {
                $total_final += ($item['harga'] * $item['jumlah']);
            }

            // A. Catat ke tabel induk transaksi dengan status 'Belum Bayar' (Karena COD)
            $stmt_tx = $pdo->prepare("INSERT INTO transaksi (id_pembeli, total_harga, status_pesanan, created_at) VALUES (:id_pembeli, :total, 'Belum Bayar', NOW())");
            $stmt_tx->execute([
                ':id_pembeli' => $id_pembeli,
                ':total'       => $total_final
            ]);
            $id_transaksi = $pdo->lastInsertId();

            // Prepared statement rincian & pengurangan stok produk jualan
            $stmt_detail = $pdo->prepare("INSERT INTO detail_transaksi (id_transaksi, id_produk, id_penjual, jumlah, harga_satuan) VALUES (:id_tx, :id_prod, :id_penjual, :jml, :harga)");
            $stmt_stock  = $pdo->prepare("UPDATE produk SET stok = stok - :jml WHERE id_produk = :id_prod");

            // B. Pindahkan item & potong stok otomatis di server
            foreach ($cart_items as $item) {
                $stmt_detail->execute([
                    ':id_tx'      => $id_transaksi,
                    ':id_prod'    => $item['id_produk'],
                    ':id_penjual' => $item['id_penjual'],
                    ':jml'        => $item['jumlah'],
                    ':harga'      => $item['harga']
                ]);

                $stmt_stock->execute([
                    ':jml'     => $item['jumlah'],
                    ':id_prod' => $item['id_produk']
                ]);
            }

            // C. Bersihkan isi keranjang belanja
            $stmt_clear = $pdo->prepare("DELETE FROM keranjang WHERE id_user = :id_user");
            $stmt_clear->execute([':id_user' => $id_pembeli]);

            $pdo->commit();
            
            // Redirect agar memicu notifikasi sukses hijau
            header("Location: keranjang.php?status=success&id_tx=" . $id_transaksi);
            exit();
        } else {
            $error_db = "Keranjang belanja Anda kosong!";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        // Menampilkan pesan error asli jika ada masalah pada database
        $error_db = "Gagal memproses transaksi: " . $e->getMessage();
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $id_tx_baru = (int)$_GET['id_tx'];
    $pesan_sukses = "Transaksi Berhasil! Pesanan dengan metode COD telah tercatat di sistem (Status: Belum Bayar). Silakan hubungi penjual untuk serah terima barang.";
}

// ======================================================
// JALUR 4: AMBIL DATA TERBARU UNTUK RENDER HALAMAN
// ======================================================
$query = "SELECT k.`id_keranjang`, k.`jumlah`, p.`nama_produk`, p.`harga` 
          FROM `keranjang` k 
          JOIN `produk` p ON k.`id_produk` = p.`id_produk` 
          WHERE k.`id_user` = :id_user";
$stmt = $pdo->prepare($query);
$stmt->execute([':id_user' => $id_pembeli]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_belanja = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - VALORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #f6f9f6; padding: 40px 20px; color: #2c3e2e; }
        .container { max-width: 750px; margin: 0 auto; background: #ffffff; border: 1px solid #e1ebe1; border-radius: 12px; padding: 35px; box-shadow: 0 4px 15px rgba(59, 130, 62, 0.02); }
        h2 { margin-bottom: 25px; color: #3b823e; font-weight: 700; border-bottom: 2px solid #f0f5f0; padding-bottom: 12px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 18px 0; border-bottom: 1px solid #f0f5f0; }
        .btn-delete { color: #ed4956; text-decoration: none; font-size: 0.82rem; font-weight: 600; padding: 5px 10px; background: #fff1f2; border-radius: 6px; transition: 0.2s; }
        .btn-delete:hover { background: #ffe4e6; }
        
        .checkout-options-box { margin-top: 25px; padding: 15px; background: #f4faf4; border: 1px solid #c2dec2; border-radius: 8px; text-align: left; }
        .checkout-options-box h4 { font-size: 0.85rem; font-weight: 600; margin-bottom: 8px; color: #2c632e; text-transform: uppercase; letter-spacing: 0.5px; }
        .radio-group { display: flex; align-items: center; gap: 10px; font-size: 0.88rem; font-weight: 600; color: #1e3320; }
        .radio-group input { width: 16px; height: 16px; accent-color: #3b823e; }

        .total-section { margin-top: 25px; background: #f9f9f9; padding: 25px; border-radius: 8px; border: 1px dashed #dbdbdb; display: flex; justify-content: space-between; align-items: center; }
        .total-price { font-size: 1.5rem; font-weight: 700; color: #3b823e; }
        .btn-checkout { padding: 12px 30px; background-color: #3b823e; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: background-color 0.2s; }
        .btn-checkout:hover { background-color: #2c632e; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #737373; text-decoration: none; font-size: 0.9rem; font-weight: 500; }
        
        /* Box Notifikasi Berwarna Hijau Sukses */
        .alert-box { padding: 18px; border-radius: 8px; margin-bottom: 25px; font-weight: 500; font-size: 0.92rem; border: 1px solid #c2dec2; background: #eef7ee; color: #1e5222; line-height: 1.5; }
        .alert-danger { padding: 18px; border-radius: 8px; margin-bottom: 25px; font-weight: 500; font-size: 0.92rem; border: 1px solid #ffccd1; background: #fff5f5; color: #cc2936; }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard_pembeli.php" class="btn-back">← Kembali Belanja</a>
    <h2>Keranjang Belanja Kamu</h2>

    <?php if (!empty($pesan_sukses)): ?>
        <div class="alert-box">
            🎉 <strong>Transaksi Berhasil!</strong> <?php echo $pesan_sukses; ?>
            <br><br>
            <a href="transaksi_sukses.php?id_tx=<?= $id_tx_baru ?>" style="color: #1e5222; font-weight: 700; text-decoration: underline;">Klik di sini untuk memberi Ulasan & Rating Penjual &rarr;</a>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_db)): ?>
        <div class="alert-box alert-danger">❌ <?php echo $error_db; ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <p style="text-align: center; color: #737373; margin: 30px 0;">Keranjang kamu masih kosong, yuk cari barang dulu!</p>
    <?php else: ?>
        <?php foreach ($items as $item): 
            $subtotal = $item['harga'] * $item['jumlah'];
            $total_belanja += $subtotal;
        ?>
            <div class="cart-item">
                <div>
                    <h4 style="font-size: 1rem; font-weight: 600; color: #1e3320;"><?= htmlspecialchars($item['nama_produk']) ?></h4>
                    <p style="font-size: 0.85rem; color: #617363;"><?= $item['jumlah'] ?> pcs &times; Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                </div>
                <div style="text-align: right;">
                    <span style="font-weight: 700; display: block; margin-bottom: 5px; color: #1e3320;">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                    <a href="keranjang.php?action=delete&id_keranjang=<?= $item['id_keranjang'] ?>" class="btn-delete btn-hapus-valora">Hapus</a>
                </div>
            </div>
        <?php endforeach; ?>

        <form id="formCheckout" method="POST" action="">
            <input type="hidden" name="proses_checkout" value="1">
            
            <div class="checkout-options-box">
                <h4>Metode Pembayaran</h4>
                <label class="radio-group">
                    <input type="radio" name="payment_method" value="COD" checked required>
                    <span>🤝 COD (Ketemuan di Kampus / Bayar di Tempat)</span>
                </label>
            </div>

            <div class="total-section">
                <div>
                    <p style="color: #617363; font-size: 0.85rem; font-weight: 500;">TOTAL TAGIHAN:</p>
                    <div class="total-price">Rp <?= number_format($total_belanja, 0, ',', '.') ?></div>
                </div>
                <button type="submit" class="btn-checkout">Checkout Sekarang</button>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. POP-UP CANTIK UNTUK HAPUS PRODUK
    const tombolHapus = document.querySelectorAll('.btn-hapus-valora');
    tombolHapus.forEach(tombol => {
        tombol.addEventListener('click', function (e) {
            e.preventDefault(); 
            const urlTujuan = this.getAttribute('href'); 

            Swal.fire({
                title: 'Hapus Produk?',
                text: "Apakah Anda yakin ingin mengeluarkan barang ini dari keranjang belanja Valora?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3b823e', 
                cancelButtonColor: '#ed4956',  
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                borderRadius: '12px'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = urlTujuan; 
                }
            });
        });
    });

    // 2. POP-UP CANTIK UNTUK KONFIRMASI CHECKOUT
    const formCheckout = document.getElementById('formCheckout');
    if(formCheckout) {
        formCheckout.addEventListener('submit', function(e) {
            e.preventDefault(); 

            Swal.fire({
                title: 'Konfirmasi Pesanan',
                text: "Apakah Anda yakin ingin memproses pesanan ini dengan metode COD Kampus?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b823e',
                cancelButtonColor: '#737373',
                confirmButtonText: 'Ya, Selesai!',
                cancelButtonText: 'Kembali',
                borderRadius: '12px'
            }).then((result) => {
                if (result.isConfirmed) {
                    formCheckout.submit(); 
                }
            });
        });
    }
});
</script>

</body>
</html>