# VALORA - Campus Marketplace & Hub

VALORA adalah platform marketplace berbasis web yang dirancang untuk menghubungkan mahasiswa dalam ekosistem kampus, memfasilitasi transaksi produk *pre-loved*, serta manajemen layanan kampus.

## 1. Arsitektur Database & Relasi Tabel
Proyek ini menggunakan **Relational Database Management System (RDBMS)** dengan MySQL. Berikut adalah ringkasan relasi antar tabel utama:

* **`users`**: Tabel pusat untuk manajemen akun.
    * *Relasi:* Terhubung ke tabel `kampus` (Foreign Key: `id_kampus`) untuk identifikasi lokasi pengguna.
* **`kampus`**: Tabel referensi lokasi domisili kampus.
* **`produk`**: Tabel untuk menyimpan barang dagangan mahasiswa.
    * *Relasi:* Terhubung ke tabel `users` (Foreign Key: `id_penjual`) dan tabel `kategori_produk` (Foreign Key: `id_kategori`).
* **`kategori_produk`**: Tabel klasifikasi produk (Fashion, Buku, Elektronik, dll).
* **`layanan`**: Tabel untuk manajemen fasilitas atau jasa yang disediakan oleh kampus.



[Image of relational database schema diagram]


## 2. Fitur Keamanan
Sistem ini dibangun dengan fokus pada keamanan tingkat tinggi untuk mencegah eksploitasi:
* **PDO (PHP Data Objects):** Penggunaan *Prepared Statements* pada seluruh query untuk mencegah **SQL Injection**.
* **Password Hashing:** Menggunakan fungsi `password_hash()` (algoritma BCRYPT) untuk enkripsi password, memastikan data user tetap aman jika terjadi kebocoran database.
* **Session Management:** Implementasi *Session Token* dengan proteksi `role-based access control`, memisahkan hak akses antara Admin, Mahasiswa (Penjual/Pembeli).
* **Input Sanitization:** Menggunakan `htmlspecialchars()` untuk mencegah serangan **Cross-Site Scripting (XSS)**.

## 3. Struktur Direktori
```text
/valora
├── config.php          # Konfigurasi koneksi database (PDO)
├── valora.css          # Design system & styling pusat
├── login.php           # Autentikasi user
├── register.php        # Registrasi dengan validasi server-side
├── dashboard.php       # Master dashboard (Penjual & Pembeli)
├── dashboard_admin.php # Pusat kendali admin
├── /uploads            # Direktori penyimpanan aset gambar produk
└── /Gambar             # Aset statis (Logo, dll)