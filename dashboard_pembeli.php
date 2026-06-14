<?php
session_start();
require_once 'config.php';

// Proteksi Keamanan Dashboard (Session Check)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. LOGIKA HANDLE AKSI (POST REQUEST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- AKSI A: TAMBAH KE KERANJANG ---
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah_keranjang') {
        $id_produk = $_POST['id_produk']; 
        
        $stmt = $pdo->prepare("SELECT id_keranjang FROM keranjang WHERE id_user = :id_user AND id_produk = :id_produk");
        $stmt->execute(['id_user' => $user_id, 'id_produk' => $id_produk]);
        
        if (!$stmt->fetch()) {
            $insert = $pdo->prepare("INSERT INTO keranjang (id_user, id_produk, jumlah) VALUES (:id_user, :id_produk, 1)");
            $insert->execute(['id_user' => $user_id, 'id_produk' => $id_produk]);
        }
        header("Location: dashboard_pembeli.php?view=keranjang");
        exit();
    }

    // --- AKSI B: HAPUS PRODUK DARI KERANJANG ---
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'hapus_keranjang') {
        $id_keranjang = $_POST['id_keranjang'];
        
        $del = $pdo->prepare("DELETE FROM keranjang WHERE id_keranjang = :id_keranjang AND id_user = :id_user");
        $del->execute(['id_keranjang' => $id_keranjang, 'id_user' => $user_id]);
        
        header("Location: dashboard_pembeli.php?view=keranjang");
        exit();
    }

    // --- AKSI C: PROSES CHECKOUT DAN POTONG STOK ---
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'proses_checkout') {
        try {
            $stmt = $pdo->prepare("SELECT k.*, p.harga, p.id_penjual FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_user = :id_user");
            $stmt->execute(['id_user' => $user_id]);
            $items = $stmt->fetchAll();

            if (count($items) > 0) {
                $pdo->beginTransaction();

                foreach ($items as $item) {
                    $kode_invoice = "INV-" . strtoupper(uniqid());
                    $total_harga = $item['harga'] * $item['jumlah'];

                    $ins_trans = $pdo->prepare("INSERT INTO transaksi (kode_invoice, id_pembeli, id_produk, jumlah_beli, harga_satuan, total_harga, metode_pembayaran, status_pesanan) VALUES (:invoice, :pembeli, :produk, :jumlah, :harga, :total, 'COD (Ketemuan Kampus)', 'Pesanan Baru')");
                    $ins_trans->execute([
                        'invoice' => $kode_invoice,
                        'pembeli' => $user_id,
                        'produk'  => $item['id_produk'],
                        'jumlah'  => $item['jumlah'],
                        'harga'   => $item['harga'],
                        'total'   => $total_harga
                    ]);

                    $up_stok = $pdo->prepare("UPDATE produk SET stok = 0 WHERE id_produk = :id_produk");
                    $up_stok->execute(['id_produk' => $item['id_produk']]);
                }

                $del_cart = $pdo->prepare("DELETE FROM keranjang WHERE id_user = :id_user");
                $del_cart->execute(['id_user' => $user_id]);

                $pdo->commit();
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack(); 
            }
            die("Error SQL Asli: " . $e->getMessage());
        }
        header("Location: dashboard_pembeli.php?view=sukses");
        exit();
    }
}

$view = isset($_GET['view']) ? $_GET['view'] : 'katalog';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>VALORA - Dashboard Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        .navbar-valora { background-color: #ffffff; border-bottom: 1px solid #dbdbdb; }
        .text-green { color: #3b823e !important; }
        .btn-green { background-color: #3b823e; color: white; }
        .btn-green:hover { background-color: #2c632e; color: white; }
        .product-card { background: white; border: 1px solid #dbdbdb; border-radius: 8px; transition: transform 0.2s; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-valora sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-green" href="dashboard_pembeli.php"><i class="fa-solid fa-leaf me-2"></i>VALORA Campus Hub</a>
        <div class="d-flex align-items-center gap-3">
            <a href="dashboard_pembeli.php?view=keranjang" class="btn position-relative btn-light">
                <i class="fa-solid fa-cart-shopping text-green fs-5"></i>
                <?php
                $c_cart = $pdo->prepare("SELECT COUNT(*) FROM keranjang WHERE id_user = :id_user");
                $c_cart->execute(['id_user' => $user_id]);
                $count = $c_cart->fetchColumn();
                if ($count > 0) { echo "<span class='position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger'>$count</span>"; }
                ?>
            </a>
            <a href="dashboard_penjual.php" class="btn btn-outline-success btn-sm fw-bold"><i class="fa-solid fa-store me-1"></i>Beralih ke Toko</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i></a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <?php if ($view === 'katalog'): ?>
        
        <div class="row mb-4">
            <div class="col-md-8 mx-auto text-center">
                <h2 class="fw-bold mb-3">Cari Barang Pre-loved Kampus</h2>
                <form method="GET" action="dashboard_pembeli.php">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="q" class="form-control border-start-0" placeholder="Ketik nama barang..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                        <button type="submit" class="btn btn-green fw-bold px-4">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <?php
            $search_q = isset($_GET['q']) ? $_GET['q'] : '';
            $sql_produk = "SELECT p.*, u.nama_lengkap AS nama_penjual FROM produk p JOIN users u ON p.id_penjual = u.id_user WHERE p.stok > 0";
            $params_produk = [];

            if ($search_q !== '') {
                // PERBAIKAN: Memisahkan :q_nama dan :q_desk agar tidak bentrok
                $sql_produk .= " AND (p.nama_produk LIKE :q_nama OR p.deskripsi LIKE :q_desk)";
                $params_produk['q_nama'] = "%$search_q%";
                $params_produk['q_desk'] = "%$search_q%";
            }
            
            $stmt_produk = $pdo->prepare($sql_produk);
            $stmt_produk->execute($params_produk);
            $produks = $stmt_produk->fetchAll();

            if (count($produks) == 0):
                echo "<div class='col-12 text-center text-muted my-5'><i class='fa-solid fa-box-open d-block display-4 mb-3'></i>Barang tidak ditemukan.</div>";
            else:
                foreach ($produks as $p):
            ?>
                <div class="col-md-3">
                    <div class="product-card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <img src="uploads/<?= htmlspecialchars($p['gambar_utama']) ?>" class="w-100 rounded mb-3" style="height: 180px; object-fit: cover;">
                            <span class="badge bg-light text-success mb-2 border border-success border-opacity-25"><?= htmlspecialchars($p['kondisi']) ?></span>
                            <h5 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($p['nama_produk']) ?></h5>
                            <h6 class="text-green fw-bold mb-2">Rp<?= number_format($p['harga'], 0, ',', '.') ?></h6>
                            <small class="text-muted d-block mb-3"><i class="fa-solid fa-user me-1"></i>Toko: <?= htmlspecialchars($p['nama_penjual']) ?></small>
                        </div>
                        <div class="gap-1 d-flex flex-column">
                            <button class="btn btn-outline-secondary btn-sm" onclick="lihatDeskripsi(this)" 
                                data-nama="<?= htmlspecialchars($p['nama_produk']) ?>"
                                data-deskripsi="<?= htmlspecialchars($p['deskripsi']) ?>"
                                data-harga="Rp<?= number_format($p['harga'], 0, ',', '.') ?>"
                                data-penjual="<?= htmlspecialchars($p['nama_penjual']) ?>">
                                <i class="fa-solid fa-eye me-1"></i>Lihat Deskripsi
                            </button>
                            <form method="POST">
                                <input type="hidden" name="aksi" value="tambah_keranjang">
                                <input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>">
                                <button type="submit" class="btn btn-green btn-sm w-100"><i class="fa-solid fa-cart-plus me-1"></i>Beli / Keranjang</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>

    <?php elseif ($view === 'keranjang'): ?>
        <h3 class="fw-bold mb-4 text-green"><i class="fa-solid fa-basket-shopping me-2"></i>Keranjang Belanja Kamu</h3>
        <div class="row">
            <div class="col-lg-8">
                <div class="card p-3 shadow-sm border-0 mb-3">
                    <?php
                    $stmt = $pdo->prepare("SELECT k.*, p.nama_produk, p.harga, p.gambar_utama FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_user = :id_user");
                    $stmt->execute(['id_user' => $user_id]);
                    $cart_items = $stmt->fetchAll();
                    $total_rp = 0;

                    if (count($cart_items) == 0):
                        echo "<p class='text-center text-muted my-4'>Keranjang belanjamu masih kosong.</p>";
                    else:
                        foreach ($cart_items as $item):
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $total_rp += $subtotal;
                    ?>
                        <div class="d-flex align-items-center justify-content-between border-bottom py-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="uploads/<?= htmlspecialchars($item['gambar_utama']) ?>" class="rounded" style="width: 70px; height: 70px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-1 fw-bold"><?= htmlspecialchars($item['nama_produk']) ?></h5>
                                    <p class="text-muted small mb-0">Harga: Rp<?= number_format($item['harga'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-4">
                                <div class="text-end">
                                    <span class="fw-bold text-green d-block">Rp<?= number_format($subtotal, 0, ',', '.') ?></span>
                                    <small class="text-muted">Jumlah: <?= $item['jumlah'] ?></small>
                                </div>
                                <form method="POST" class="m-0">
                                    <input type="hidden" name="aksi" value="hapus_keranjang">
                                    <input type="hidden" name="id_keranjang" value="<?= $item['id_keranjang'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus dari Keranjang"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card p-4 shadow-sm border-0 bg-white">
                    <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-3 fs-5">
                        <span>Total Harga:</span>
                        <span class="fw-bold text-green">Rp<?= number_format($total_rp, 0, ',', '.') ?></span>
                    </div>
                    <?php if ($total_rp > 0): ?>
                        <form method="POST">
                            <input type="hidden" name="aksi" value="proses_checkout">
                            <button type="submit" class="btn btn-green w-100 py-2.5 fw-bold rounded-3"><i class="fa-solid fa-credit-card me-2"></i>Checkout Sekarang</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php elseif ($view === 'sukses'): ?>
        <div class="row my-5">
            <div class="col-md-6 mx-auto text-center">
                <div class="display-1 text-success mb-3"><i class="fa-solid fa-circle-check"></i></div>
                <h2 class="fw-bold">Transaksi Berhasil!</h2>
                <p class="text-muted">Pesanan Anda telah tercatat ke sistem. Penjual telah menerima notifikasi otomatis dan saat ini sedang mempersiapkan barang untuk proses COD di kampus.</p>
                <div class="mt-4 gap-2 d-flex justify-content-center">
                    <a href="dashboard_pembeli.php" class="btn btn-green px-4"><i class="fa-solid fa-bag-shopping me-2"></i>Belanja Lagi</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function lihatDeskripsi(btn) {
    let nama = btn.getAttribute('data-nama');
    let deskripsi = btn.getAttribute('data-deskripsi').replace(/(?:\r\n|\r|\n)/g, '<br>');
    let harga = btn.getAttribute('data-harga');
    let penjual = btn.getAttribute('data-penjual');

    Swal.fire({
        title: `<strong class="text-green">${nama}</strong>`,
        icon: 'info',
        html: `
            <div class="text-start fs-6 p-2">
                <p class="mb-2"><strong>Harga:</strong> <span class="text-green fw-bold">${harga}</span></p>
                <p class="mb-2"><strong>Penjual/Toko:</strong> ${penjual}</p>
                <hr>
                <p class="mb-0"><strong>Deskripsi:</strong><br><span class="text-muted">${deskripsi}</span></p>
            </div>
        `,
        confirmButtonColor: '#3b823e',
        confirmButtonText: '<i class="fa-solid fa-circle-check me-1"></i>Tutup'
    });
}
</script>
</body>
</html>