<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: Jika belum login, kembalikan ke login.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil ID user dari session
$user_id = $_SESSION['user_id'];

// Ambil data terbaru user dari database
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);

// Memecah nama menjadi First Name dan Last Name untuk tampilan data diri
$nama_lengkap = $user_data['nama'];
$nama_parts = explode(" ", $nama_lengkap);
$first_name = $nama_parts[0];
$last_name = isset($nama_parts[1]) ? implode(" ", array_slice($nama_parts, 1)) : '-';

// Mengambil nama kota/kabupaten dari alamat (default ke Malang jika tidak terdeteksi)
// Catatan: Kamu bisa menyesuaikan logika ini atau menambah kolom kota tersendiri nanti
$kota = "Malang"; 
if (strpos(strtolower($user_data['alamat']), 'jombang') !== false) {
    $kota = "Jombang";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Laundry - Profil Customer</title>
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
                
                <a href="profil.php" class="flex items-center space-x-3 bg-white text-[#004080] px-4 py-2.5 rounded-lg font-semibold shadow transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Profil</span>
                </a>
                
                <a href="edit.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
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

        <main class="flex-1 bg-gray-50 p-8 overflow-y-auto space-y-6">
            <h1 class="text-2xl font-bold text-gray-900">Profil</h1>

            <div class="bg-white rounded-2xl p-6 flex items-center space-x-6 border border-gray-100 shadow-sm relative">
                <div class="relative w-24 h-24">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop" alt="Profile" class="w-full h-full object-cover rounded-full border border-gray-200">
                    <div class="absolute bottom-0 right-0 bg-black/80 text-white p-1 rounded-full border border-white cursor-pointer hover:bg-black transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><circle cx="12" cy="13" r="3"></circle></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900"><?= htmlspecialchars($nama_lengkap); ?></h2>
                    <p class="text-sm text-gray-500 font-medium">Customer</p>
                    <p class="text-sm text-gray-400 mt-1"><?= htmlspecialchars($kota); ?></p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                    <h3 class="text-base font-bold text-gray-900">Personal Information</h3>
                    <a href="#" class="bg-[#E07A5F] hover:bg-[#d66b4f] text-white text-xs font-semibold px-4 py-2 rounded-lg flex items-center space-x-1.5 transition shadow-sm">
                        <span>Edit</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-y-6 gap-x-8">
                    <div>
                        <span class="block text-sm font-medium text-gray-400 mb-1">First Name</span>
                        <span class="text-base font-semibold text-gray-800"><?= htmlspecialchars($first_name); ?></span>
                    </div>

                    <div>
                        <span class="block text-sm font-medium text-gray-400 mb-1">Last Name</span>
                        <span class="text-base font-semibold text-gray-800"><?= htmlspecialchars($last_name); ?></span>
                    </div>

                    <div class="md:row-span-2">
                        <span class="block text-sm font-medium text-gray-400 mb-1">Address</span>
                        <span class="text-base font-semibold text-gray-800 leading-relaxed block max-w-xs">
                            <?= htmlspecialchars($user_data['alamat']); ?>
                        </span>
                    </div>

                    <div>
                        <span class="block text-sm font-medium text-gray-400 mb-1">Email Address</span>
                        <span class="text-base font-semibold text-gray-800 break-all">
                            <?= $user_data['email'] ? htmlspecialchars($user_data['email']) : '-'; ?>
                        </span>
                    </div>

                    <div>
                        <span class="block text-sm font-medium text-gray-400 mb-1">Phone Number</span>
                        <span class="text-base font-semibold text-gray-800">
                            <?= $user_data['no_telp'] ? htmlspecialchars($user_data['no_telp']) : '-'; ?>
                        </span>
                    </div>

                    <div>
                        <span class="block text-sm font-medium text-gray-400 mb-1">User Role</span>
                        <span class="text-base font-semibold text-gray-800">Customer</span>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>