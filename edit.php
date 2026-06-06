
<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: Jika belum login, kembalikan ke login.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$notif = "";

// LOGIKA UPDATE DATA (Saat form disubmit)
if (isset($_POST['update_profile'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    $pwd_lama = $_POST['pwd_lama'];
    $pwd_baru = $_POST['pwd_baru'];
    $pwd_konfirmasi = $_POST['pwd_konfirmasi'];

    // Ambil data password lama dari DB untuk verifikasi jika user ingin ganti password
    $query_cek = mysqli_query($conn, "SELECT password FROM users WHERE id = '$user_id'");
    $row_user = mysqli_fetch_assoc($query_cek);

    $lanjut_update = true;
    $query_password_part = ""; // Default tidak mengubah password

    // Jika kolom password diisi
    if (!empty($pwd_lama) || !empty($pwd_baru) || !empty($pwd_konfirmasi)) {
        if (password_verify($pwd_lama, $row_user['password'])) {
            if ($pwd_baru === $pwd_konfirmasi) {
                $password_hashed = password_hash($pwd_baru, PASSWORD_BCRYPT);
                $query_password_part = ", password = '$password_hashed'";
            } else {
                $lanjut_update = false;
                $notif = "<p class='text-red-500 font-semibold mb-4 text-center'>Konfirmasi kata sandi baru tidak cocok!</p>";
            }
        } else {
            $lanjut_update = false;
            $notif = "<p class='text-red-500 font-semibold mb-4 text-center'>Kata sandi lama salah!</p>";
        }
    }

    if ($lanjut_update) {
        $query_update = "UPDATE users SET nama = '$nama', no_telp = '$no_telp', email = '$email', alamat = '$alamat' $query_password_part WHERE id = '$user_id'";
        
        if (mysqli_query($conn, $query_update)) {
            $_SESSION['nama'] = $nama; // Update nama di session aktif
            $notif = "<p class='text-green-600 font-semibold mb-4 text-center'>Perubahan berhasil disimpan!</p>";
        } else {
            $notif = "<p class='text-red-500 font-semibold mb-4 text-center'>Gagal menyimpan perubahan: " . mysqli_error($conn) . "</p>";
        }
    }
}

// Ambil data ter-update untuk ditampilkan di form value
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query_user);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Laundry - Pengaturan Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col h-screen overflow-hidden">

    <header class="bg-[#004080] text-white px-8 py-4 flex items-center justify-between shadow-md z-10">
        <div class="text-xl font-bold tracking-wide">Rizky Laundry</div>
        <div class="flex items-center space-x-6 w-1/3 justify-end">
            <div class="relative w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" placeholder="Cari pesanan..." class="w-full bg-blue-50 text-gray-800 placeholder-gray-400 pl-10 pr-4 py-2 rounded-lg text-sm focus:outline-none">
            </div>
            <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden bg-gray-300 shadow">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop" alt="User Profile" class="w-full h-full object-cover">
            </div>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">
        
        <aside class="w-64 bg-[#004080] text-white flex flex-col justify-between p-4 shadow-inner">
            <nav class="space-y-2">
                <a href="dashboard-customer.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>
                
                <a href="pesan.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span>Pesan</span>
                </a>
                
                <a href="profil.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Profil</span>
                </a>
                
                <a href="edit.php" class="flex items-center space-x-3 bg-white text-[#004080] px-4 py-2.5 rounded-lg font-semibold shadow transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    <span>Ubah Profil</span>
                </a>
                
                <a href="riwayat.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Riwayat</span>
                </a>
                
                <a href="chat.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    <span>Chat</span>
                </a>
            </nav>

            <a href="logout.php" class="w-full bg-white text-[#004080] font-semibold text-center py-2.5 rounded-full hover:bg-gray-100 transition duration-200 shadow-md">
                Log Out
            </a>
        </aside>

        <main class="flex-1 bg-white p-8 overflow-y-auto">
            <form action="ubah-profil.php" method="POST">
                
                <div class="flex items-center justify-between mb-8">
                    <h1 class="text-2xl font-bold text-gray-900">Pengaturan Profil</h1>
                    <div class="flex space-x-4">
                        <a href="profil.php" class="border border-[#004080] text-[#004080] px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-50 transition">
                            Batalkan Perubahan
                        </a>
                        <button type="submit" name="update_profile" class="bg-[#004080] text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>

                <?= $notif; ?>

                <div class="space-y-6 max-w-7xl">
                    
                    <div>
                        <label class="block text-sm font-bold text-blue-900 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']); ?>" class="w-full border-2 border-blue-900 rounded-full px-5 py-2.5 text-sm text-gray-700 focus:outline-none" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-blue-900 mb-2">Nomor Telepon</label>
                        <input type="text" name="no_telp" value="<?= htmlspecialchars($user['no_telp'] ?? ''); ?>" class="w-full border-2 border-blue-900 rounded-full px-5 py-2.5 text-sm text-gray-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-blue-900 mb-2">Alamat Surel</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? ''); ?>" class="w-full border-2 border-blue-900 rounded-full px-5 py-2.5 text-sm text-gray-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-blue-900 mb-2">Alamat Lengkap</label>
                        <input type="text" name="alamat" value="<?= htmlspecialchars($user['alamat']); ?>" class="w-full border-2 border-blue-900 rounded-full px-5 py-2.5 text-sm text-gray-700 focus:outline-none" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-blue-900 mb-2">Kata Sandi</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input type="password" name="pwd_lama" placeholder="Kata Sandi Lama" class="border-2 border-blue-900 rounded-full px-5 py-2.5 text-sm text-gray-700 focus:outline-none">
                            <input type="password" name="pwd_baru" placeholder="Kata Sandi Baru" class="border-2 border-blue-900 rounded-full px-5 py-2.5 text-sm text-gray-700 focus:outline-none">
                            <input type="password" name="pwd_konfirmasi" placeholder="Masukkan Ulang Kata Sandi Baru" class="border-2 border-blue-900 rounded-full px-5 py-2.5 text-sm text-gray-700 focus:outline-none">
                        </div>
                    </div>

                </div>
            </form>
        </main>
    </div>

</body>
</html>