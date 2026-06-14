<?php
session_start();
require_once 'config.php';

// Proteksi Keamanan: Jika belum login, tendang kembali ke halaman login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage Pusat - VALORA Campus Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fafafa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        /* Navbar Top */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dbdbdb;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand-logo {
            font-weight: 700;
            color: #3b823e;
            font-size: 1.3rem;
            text-decoration: none;
        }
        .logout-link {
            color: #ed4956;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
        /* Hub Container */
        .hub-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            text-align: center;
        }
        .welcome-text h1 {
            font-size: 2.2rem;
            color: #262626;
            margin-bottom: 10px;
        }
        .welcome-text h1 span {
            color: #3b823e;
        }
        .welcome-text p {
            color: #737373;
            font-size: 1rem;
            margin-bottom: 40px;
        }
        /* Grid Dua Jalur Pilihan */
        .choices-grid {
            display: flex;
            gap: 30px;
            max-width: 800px;
            width: 100%;
        }
        .choice-card {
            flex: 1;
            background: #ffffff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 45px 30px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        /* Efek Hover Khas Masing-masing Mode */
        .choice-card.pembeli-mode:hover {
            border-color: #3b823e;
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(59, 130, 62, 0.1);
        }
        .choice-card.penjual-mode:hover {
            border-color: #673AB7;
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(103, 58, 183, 0.1);
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }
        .pembeli-mode .icon-circle { background-color: #e8f5e9; color: #3b823e; }
        .penjual-mode .icon-circle { background-color: #f3e5f5; color: #673AB7; }
        
        .choice-card h3 {
            font-size: 1.3rem;
            color: #262626;
            margin-bottom: 10px;
        }
        .choice-card p {
            font-size: 0.88rem;
            color: #737373;
            line-height: 1.5;
        }
        @media (max-width: 600px) {
            .choices-grid { flex-direction: column; gap: 20px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand-logo">VALORA</a>
        <div>
            <span style="font-size: 0.9rem; margin-right: 15px; color: #262626;">
                Sesi: <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>
            </span>
            <a href="logout.php" class="logout-link">Keluar</a>
        </div>
    </nav>

    <div class="hub-container">
        <div class="welcome-text">
            <h1>Selamat Datang di <span>Valora Hub</span></h1>
            <p>Tentukan aktivitas penuhan kebutuhan kampusmu hari ini</p>
        </div>

        <div class="choices-grid">
            <a href="dashboard_pembeli.php" class="choice-card pembeli-mode">
                <div class="icon-circle">🛍️</div>
                <h3>Dashboard Pembeli</h3>
                <p>Eksplorasi katalog, cari buku kuliah, atribut organisasi, atau perkakas kos bekas pakai berkualitas.</p>
            </a>

            <a href="dashboard_penjual.php" class="choice-card penjual-mode">
                <div class="icon-circle">🏪</div>
                <h3>Dashboard Penjual</h3>
                <p>Buka tokomu, daftarkan barang pre-loved milikmu yang tak terpakai, dan kelola pendapatan jualanmu.</p>
            </a>
        </div>
    </div>

</body>
</html>