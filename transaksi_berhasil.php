<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Berhasil - Valora</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fafafa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .success-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            max-width: 480px;
            width: 90%;
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background-color: #e8f5e9;
            color: #4CAF50;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2.5rem;
            margin: 0 auto 24px;
        }
        .success-title {
            color: #2e7d32;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 12px;
        }
        .success-message {
            color: #666666;
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 0 0 24px;
        }
        .cod-box {
            background-color: #f1f8e9;
            border: 1px dashed #81c784;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 30px;
            text-align: left;
        }
        .cod-box h4 {
            margin: 0 0 8px;
            color: #2e7d32;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cod-box p {
            margin: 0;
            color: #555555;
            font-size: 0.85rem;
            line-height: 1.5;
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .btn-primary-valora {
            background-color: #4CAF50;
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .btn-primary-valora:hover {
            background-color: #3b823e;
        }
        .btn-secondary-valora {
            background-color: transparent;
            color: #666666;
            padding: 12px;
            border: 1px solid #cccccc;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-secondary-valora:hover {
            background-color: #f5f5f5;
            color: #333333;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h3 class="success-title">Transaksi Berhasil!</h3>
        <p class="success-message">Pesanan Anda telah dicatat oleh sistem Campus Hub Valora. Terima kasih telah mendukung ekosistem hijau di kampus!</p>
        
        <div class="cod-box">
            <h4><i class="fa-solid fa-handshake"></i> Metode Pembayaran: COD</h4>
            <p>Silakan hubungi penjual untuk menentukan lokasi pertemuan di area kampus dan lakukan pembayaran tunai saat barang diterima.</p>
        </div>
        <div class="btn-group">
            <a href="dashboard_pembeli.php" class="btn-primary-valora">Lanjut Belanja</a>
            <a href="pesanan_saya.php" class="btn-secondary-valora">Lihat Riwayat Pesanan</a>
        </div>
    </div>
</body>
</html>