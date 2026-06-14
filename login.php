<?php
session_start();
require_once 'config.php'; // Memanggil jembatan koneksi database PDO

// Jika user sudah dalam keadaan login, otomatis langsung lempar ke Homepage Pusat (Index)
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

if (isset($_POST['login'])) {
    // Mengambil data input email dari form dan membersihkan spasi tak sengaja
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid. Silakan gunakan email resmi Anda.";
        } else {
            try {
                // Query murni mencari berdasarkan kolom email saja
                $query = "SELECT * FROM users WHERE email = :email";
                $stmt = $pdo->prepare($query);
                $stmt->execute([':email' => $email]);
                $user = $stmt->fetch();

                // Verifikasi kecocokan data pengguna dan Password Hashing (Enkripsi)
                if ($user && password_verify($password, $user['password'])) {
                    // Menyimpan data identitas ke dalam Session global aplikasi
                    $_SESSION['user_id']      = $user['id_user'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                    $_SESSION['email']        = $user['email'];
                    $_SESSION['role']         = $user['role'];
                    $_SESSION['id_kampus']    = $user['id_kampus'];

                    // ROUTING: Arahkan pengguna sesuai hak aksesnya
                    if ($user['role'] === 'admin') {
                        header("Location: dashboard_admin.php");
                    } else {
                        header("Location: index.php"); // Menuju ke Homepage Hub Pusat
                    }
                    exit();
                } else {
                    $error = "Email atau password keliru. Silakan coba lagi.";
                }
            } catch (\PDOException $e) {
                $error = "Terjadi kesalahan sistem. Sila hubungi administrator.";
            }
        }
    } else {
        $error = "Silakan isi semua bidang formulir.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VALORA Campus Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Pengaturan Dasar */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fafafa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Container Utama */
        .main-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            align-items: center;
            gap: 40px;
            padding: 20px;
        }

        /* --- Sisi Kiri: Visual & Logo --- */
        .visual-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .main-logo {
            width: 100%;
            max-width: 200px;
            height: auto;
            margin-bottom: 30px;
        }

        .hook-title {
            font-size: 2rem;
            font-weight: 600;
            color: #262626;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .hook-title span {
            color: #4CAF50; /* Aksen hijau VALORA */
            font-weight: 700;
        }

        .hook-subtitle {
            font-size: 1rem;
            font-weight: 400;
            color: #737373;
            line-height: 1.6;
            max-width: 320px;
        }

        /* --- Sisi Kanan: Area Form Login --- */
        .form-section {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .login-box {
            background-color: #ffffff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 40px;
            width: 100%;
            max-width: 380px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .login-header {
            font-size: 1.5rem;
            font-weight: 600;
            color: #262626;
            margin-bottom: 25px;
        }

        /* Desain Form Input Minimalis */
        .form-group {
            margin-bottom: 15px;
            position: relative;
        }

        .form-group input {
            width: 100%;
            background-color: #fafafa;
            border: 1px solid #dbdbdb;
            border-radius: 4px;
            padding: 12px 10px;
            font-size: 0.85rem;
            font-family: 'Poppins', sans-serif;
            color: #262626;
            transition: border-color 0.2s ease;
        }

        .form-group input:focus {
            border-color: #4CAF50;
            outline: none;
            background-color: #ffffff;
        }

        /* Desain Tombol Interaktif */
        .btn-login {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: #3b823e;
        }

        /* Garis Pemisah (Divider) */
        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: #dbdbdb;
        }

        .divider span {
            padding: 0 15px;
            color: #737373;
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* Pesan Error */
        .error-msg {
            color: #ed4956;
            margin-bottom: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Link Register */
        .register-box {
            margin-top: 15px;
        }

        .register-link {
            font-size: 0.9rem;
            color: #262626;
        }

        .register-link a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: 600;
        }

        /* Responsif HP */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
                gap: 20px;
            }
            .visual-section {
                display: none;
            }
            .login-box {
                border: none;
                background-color: transparent;
                padding: 20px;
                box-shadow: none;
            }
            body {
                background-color: #ffffff;
            }
        }
    </style>
</head>
<body>

    <div class="main-container">
        
        <div class="visual-section">
            <img src="Gambar/Logo.png" alt="VALORA Logo" class="main-logo">
            <h1 class="hook-title">Satu Gerbang.<br><span>Ribuan Solusi.</span></h1>
            <p class="hook-subtitle">Bergabunglah dan penuhi semua kebutuhan kampusmu dengan lebih cepat dan aman di satu ekosistem.</p>
        </div>

        <div class="form-section">
            <div class="login-box">
                <h2 class="login-header">Masuk ke Valora</h2>

                <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="email" id="email" name="email" placeholder="Alamat Email Kampus" required autocomplete="off">
                    </div>
                    <div class="form-group">
                        <input type="password" id="password" name="password" placeholder="Password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn-login">Log in</button>
                </form>

                <div class="divider">
                    <span>ATAU</span>
                </div>

                <div class="register-box">
                    <p class="register-link">Belum punya akun? <a href="register.php">Buat akun baru</a></p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>