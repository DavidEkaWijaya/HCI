<?php
session_start(); // Tambahkan session agar bisa langsung otomatis login setelah regis
include 'koneksi.php';

$notif = "";

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $password = $_POST['password'];

    // Enkripsi password demi keamanan
    $password_hashed = password_hash($password, PASSWORD_BCRYPT);

    // Deteksi apakah input kontak berupa email atau nomor telepon
    $email = null;
    $no_telp = null;
    if (filter_var($kontak, FILTER_VALIDATE_EMAIL)) {
        $email = $kontak;
    } else {
        $no_telp = $kontak;
    }

    // Cek apakah email/no_telp sudah terdaftar
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE (email = '$email' AND email IS NOT NULL) OR (no_telp = '$no_telp' AND no_telp IS NOT NULL)");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $notif = "<p style='color: red; text-align: center; margin-bottom: 15px;'>Email atau Nomor Telepon sudah terdaftar!</p>";
    } else {
        // Query Simpan Data
        $query = "INSERT INTO users (nama, alamat, email, no_telp, password) VALUES ('$nama', '$alamat', " . ($email ? "'$email'" : "NULL") . ", " . ($no_telp ? "'$no_telp'" : "NULL") . ", '$password_hashed')";
        
        if (mysqli_query($conn, $query)) {
            // Ambil ID user yang baru saja masuk untuk disimpan ke session
            $user_id = mysqli_insert_id($conn);

            // Set Session biar user otomatis statusnya sudah login
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['nama'] = $nama;

            // Alihkan langsung ke home page (index.html)
            header("Location: index.html");
            exit;
        } else {
            $notif = "<p style='color: red; text-align: center; margin-bottom: 15px;'>Gagal mendaftar: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Laundry - Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="background-container">
        <div class="overlay"></div>
        
        <header class="logo-section">
            <a href="index.html" class="logo-link">
                <span class="logo-text">Rizky Laundry</span>
            </a>
        </header>

        <main class="register-card">
            <h2>Buat Akun Anda Disini</h2>
            <p class="subtitle">Lakukan Registrasi untuk Kelancaran Transaksi</p>

            <!-- Menampilkan Notifikasi Berhasil/Gagal -->
            <?= $notif; ?>

            <!-- Method POST dan name sudah ditambahkan di sini -->
            <form action="register.php" method="POST">
                <input type="text" name="nama" placeholder="Nama" required>
                <textarea name="alamat" placeholder="Alamat" rows="3" required></textarea>
                <input type="text" name="kontak" placeholder="Alamat Surel atau Nomor Telepon" required>
                <input type="password" name="password" placeholder="Kata Sandi" required>
                
                <button type="submit" name="register" class="btn-submit">Buat Akun</button>
            </form>

            <a href="login.php" class="login-link">Masuk Kembali</a>
        </main>
        <footer class="login-footer">
            <p>© 2026 Rizky Laundry. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>