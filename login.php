<?php
session_start();
include 'koneksi.php';

$notif = "";

if (isset($_POST['login'])) {
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $password = $_POST['password'];

    // Cari user berdasarkan email ATAU nomor telepon
    $query = "SELECT * FROM users WHERE email = '$kontak' OR no_telp = '$kontak'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password yang di-hash
        if (password_verify($password, $row['password'])) {
            // Set Session User
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];

            // BARIS INI SUDAH DIUBAH: Alihkan ke dashboard customer setelah login sukses
            header("Location: dashboard-customer.php"); 
            exit;
        } else {
            $notif = "<p style='color: red; text-align: center; margin-bottom: 15px;'>Kata sandi salah!</p>";
        }
    } else {
        $notif = "<p style='color: red; text-align: center; margin-bottom: 15px;'>Akun tidak ditemukan!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Laundry - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="background-container">
        <header class="logo-section">
            <a href="dashboard-customer.php" class="logo-link">
                <span class="logo-text">Rizky Laundry</span>
            </a>
        </header>

        <main class="login-card">
            <h2>Masuk Kembali ke Akun Anda</h2>
            <p class="subtitle">Pesan, Bayar dan Cek Transaksi di satu aplikasi</p>

            <?= $notif; ?>

            <form action="login.php" method="POST">
                <input type="text" name="kontak" placeholder="Alamat Surel atau Nomor Telepon" required>
                <input type="password" name="password" placeholder="Kata Sandi" required>
                
                <button type="submit" name="login" class="btn-login">Login</button>
            </form>

            <div class="footer-links">
                <a href="register.php">Registrasi Akun</a>
                <a href="#">Lupa Kata Sandi</a>
            </div>
        </main>

        <footer class="login-footer">
            <p>© 2026 Rizky Laundry. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>