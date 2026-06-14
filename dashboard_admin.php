<?php
session_start();
require_once 'config.php'; // Menggunakan require_once untuk standar keamanan

// Proteksi Keamanan: Pastikan hanya Admin yang bisa masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

/** @var PDO $pdo */

// Mengambil Data Statistik dengan efisien
$stats = [
    'users'    => $pdo->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn(),
    'produk'   => $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn(),
    'layanan'  => $pdo->query("SELECT COUNT(*) FROM layanan WHERE status = 'Tersedia'")->fetchColumn()
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valora | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --valora-green: #2e7d32; --sidebar-width: 260px; }
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { width: var(--sidebar-width); height: 100vh; background: #fff; position: fixed; box-shadow: 2px 0 10px rgba(0,0,0,0.05); z-index: 1000; }
        .nav-link { color: #666; padding: 15px 25px; transition: 0.3s; }
        .nav-link.active { background: #e8f5e9; color: var(--valora-green); border-right: 4px solid var(--valora-green); font-weight: 600; }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        .stat-card { background: #fff; border-radius: 15px; padding: 25px; border-top: 5px solid var(--valora-green); box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .stat-icon { font-size: 2rem; color: var(--valora-green); opacity: 0.6; }
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column">
        <div class="p-4 text-center">
            <h3 class="text-success fw-bold">VALORA</h3>
            <small class="text-muted">ADMINISTRATOR</small>
        </div>
        <nav class="nav flex-column mt-3">
            <a href="dashboard_admin.php" class="nav-link active"><i class="fa-solid fa-gauge-high me-2"></i> Ringkasan</a>
            <a href="kelola_layanan.php" class="nav-link"><i class="fa-solid fa-layer-group me-2"></i> Layanan</a>
            <a href="kelola_pengguna.php" class="nav-link"><i class="fa-solid fa-users me-2"></i> Pengguna</a>
            <a href="logout.php" class="nav-link text-danger mt-auto"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Selamat Datang, Admin!</h4>
            <div class="text-muted small"><?= date('l, d F Y') ?></div>
        </header>

        <div class="row g-4 mb-5">
            <div class="col-md-4"><div class="stat-card d-flex justify-content-between"><div><p class="text-muted mb-1">Pengguna</p><h4><?= $stats['users'] ?></h4></div><div class="stat-icon"><i class="fa-solid fa-users"></i></div></div></div>
            <div class="col-md-4"><div class="stat-card d-flex justify-content-between"><div><p class="text-muted mb-1">Produk</p><h4><?= $stats['produk'] ?></h4></div><div class="stat-icon"><i class="fa-solid fa-box-open"></i></div></div></div>
            <div class="col-md-4"><div class="stat-card d-flex justify-content-between"><div><p class="text-muted mb-1">Layanan Aktif</p><h4><?= $stats['layanan'] ?></h4></div><div class="stat-icon"><i class="fa-solid fa-hand-holding-heart"></i></div></div></div>
        </div>

        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-3">Aktivitas Layanan Terbaru</h5>
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>ID</th><th>Nama Layanan</th><th>Kategori</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php
                    $layanan = $pdo->query("SELECT * FROM layanan ORDER BY id DESC LIMIT 5")->fetchAll();
                    foreach ($layanan as $row) {
                        $badge = ($row['status'] == 'Tersedia') ? 'bg-success' : 'bg-warning';
                        echo "<tr><td>#{$row['id']}</td><td>".htmlspecialchars($row['nama_layanan'])."</td><td>{$row['kategori']}</td><td><span class='badge $badge'>{$row['status']}</span></td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>