<?php
session_start();
require_once 'config.php';

// Jika user sudah login, arahkan langsung ke homepage pusat
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

// Mengambil data kampus untuk komponen dropdown
try {
    $stmt_kampus = $pdo->query("SELECT * FROM kampus ORDER BY nama_kampus ASC");
    $daftar_kampus = $stmt_kampus->fetchAll();
} catch (PDOException $e) {
    // Error handling aman tanpa merusak UI halaman registrasi
    $daftar_kampus = [];
    $error = "Gagal memuat daftar universitas rekanan.";
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Menangkap data form dan membersihkan karakter spasi tak sengaja
    $nama = trim(htmlspecialchars($_POST['nama_lengkap']));
    $email = trim($_POST['email']);
    $password_mentah = $_POST['password'];
    $id_kampus = isset($_POST['id_kampus']) ? (int)$_POST['id_kampus'] : 0;
    $role = 'mahasiswa'; // Setiap pendaftar baru otomatis memiliki peran mahasiswa

    // --- LOGIKA VALIDASI VALIDASI REGISTRASI ---
    if (empty($nama) || empty($email) || empty($password_mentah) || empty($id_kampus)) {
        $error = "Semua kolom formulir wajib diisi dengan lengkap!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Memastikan email yang dimasukkan benar-benar berformat alamat surat elektronik
        $error = "Format email tidak valid. Gunakan alamat email aktif Anda!";
    } elseif (strlen($password_mentah) < 8) {
        // Syarat keamanan minimal kekuatan kata sandi pengguna
        $error = "Demi keamanan akun, password minimal harus 8 karakter!";
    } else {
        // Enkripsi password menggunakan teknologi Hashing bcrypt bawaan PHP terbaru
        $password_hashed = password_hash($password_mentah, PASSWORD_DEFAULT);

        try {
            // Cek ke database apakah email ini sudah pernah digunakan sebelumnya
            $cek_email = $pdo->prepare("SELECT id_user FROM users WHERE email = :email");
            $cek_email->execute([':email' => $email]);
            
            if ($cek_email->rowCount() > 0) {
                $error = "Email ini sudah terdaftar! Silakan gunakan email lain atau langsung Masuk.";
            } else {
                // Memasukkan data pendaftar baru ke dalam database tabel users
                $query_insert = "INSERT INTO users (id_kampus, nama_lengkap, email, password, role) 
                                 VALUES (:id_kampus, :nama, :email, :password, :role)";
                $stmt = $pdo->prepare($query_insert);
                $stmt->execute([
                    ':id_kampus' => $id_kampus,
                    ':nama'      => $nama,
                    ':email'     => $email,
                    ':password'  => $password_hashed,
                    ':role'      => $role
                ]);
                
                // Berhasil: Picu alert pemberitahuan dan alihkan ke layar login
                echo "<script>alert('Registrasi Berhasil! Silakan masuk menggunakan email dan password Anda.'); window.location='login.php';</script>";
                exit();
            }
        } catch(PDOException $e) {
            $error = "Terjadi gangguan sistem pendaftaran. Silakan coba beberapa saat lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - VALORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS Terintegrasi Menjaga UI Asli */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .register-box { background-color: #ffffff; border: 1px solid #dbdbdb; border-radius: 4px; padding: 40px; width: 100%; max-width: 400px; text-align: center; }
        .main-logo { width: 150px; margin-bottom: 20px; }
        .register-header { font-size: 1.1rem; font-weight: 600; color: #737373; margin-bottom: 25px; line-height: 1.5; }
        .form-group { margin-bottom: 15px; }
        .form-group input, .form-group select { width: 100%; background-color: #fafafa; border: 1px solid #dbdbdb; border-radius: 4px; padding: 12px 10px; font-size: 0.85rem; font-family: 'Poppins', sans-serif; color: #262626; outline: none; }
        .form-group input:focus, .form-group select:focus { border-color: #a8a8a8; background-color: #ffffff; }
        .btn-register { width: 100%; padding: 12px; background-color: #3b823e; color: white; border: none; border-radius: 6px; font-size: 0.95rem; font-weight: 600; cursor: pointer; margin-top: 10px; transition: 0.2s; font-family: 'Poppins', sans-serif; }
        .btn-register:hover { background-color: #2c632e; }
        .error-box { background-color: #f8d7da; color: #721c24; padding: 12px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px; font-weight: 600; font-size: 0.85rem; text-align: left; }
        .login-link { margin-top: 25px; font-size: 0.9rem; border-top: 1px solid #dbdbdb; padding-top: 20px; color: #262626; }
        .login-link a { color: #3b823e; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

    <div class="register-box">
        <img src="Gambar/Logo.png" alt="VALORA Logo" class="main-logo" onerror="this.style.display='none'">
        <p class="register-header">Daftar untuk mulai berjualan atau mencari barang di kampus Anda.</p>

        <?php if (!empty($error)): ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="<?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?>" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Alamat Email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password (Min 8 karakter)" required>
            </div>
            <div class="form-group">
                <select name="id_kampus" required>
                    <option value="" disabled <?php echo !isset($id_kampus) || $id_kampus == 0 ? 'selected' : ''; ?>>-- Pilih Kampus --</option>
                    <?php foreach ($daftar_kampus as $kampus): ?>
                        <option value="<?= $kampus['id_kampus'] ?>" <?php echo isset($id_kampus) && $id_kampus == $kampus['id_kampus'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kampus['nama_campust'] ?? $kampus['nama_kampus']) ?> - <?= htmlspecialchars($kampus['domisili']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-register">Daftar Sekarang</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</body>
</html>