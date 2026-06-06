<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: Jika belum login, kembalikan ke login.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama'] ?? 'Agus Doe'; // Mengambil nama dari session login

// Ambil data pesanan aktif dari database
$query = "SELECT * FROM pesanan WHERE user_id = '$user_id' ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Laundry - Dashboard</title>
    <!-- Menggunakan Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col h-screen overflow-hidden">

    <!-- TOP BAR / HEADER -->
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

    <!-- MAIN BODY -->
    <div class="flex flex-1 overflow-hidden">
        
        <!-- SIDEBAR NAV -->
        <aside class="w-64 bg-[#004080] text-white flex flex-col justify-between p-4 shadow-inner">
            <nav class="space-y-2">
                <!-- Dashboard (AKTIF PUTIH) -->
                <a href="dashboard-customer.php" class="flex items-center space-x-3 bg-white text-[#004080] px-4 py-2.5 rounded-lg font-semibold shadow transition duration-200">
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

        <!-- CONTENT AREA -->
        <main class="flex-1 bg-white p-8 overflow-y-auto">
            <!-- Selamat Datang Dinamis -->
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight mb-2">Selamat Datang, <?= htmlspecialchars($nama_user); ?></h1>
            <h2 class="text-xl font-bold text-gray-800 mb-6">Pesanan Aktif</h2>

            <!-- TABEL PESANAN AKTIF -->
            <div class="overflow-x-auto rounded-xl border border-[#004080] shadow-sm max-w-6xl">
                <table class="w-full text-center border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#004080] text-white font-semibold">
                            <th class="py-3 px-4 border-r border-white/20">Order ID</th>
                            <th class="py-3 px-4 border-r border-white/20">Tipe Cuci</th>
                            <th class="py-3 px-4 border-r border-white/20">Berat /kg</th>
                            <th class="py-3 px-4 border-r border-white/20">Estimasi</th>
                            <th class="py-3 px-4 border-r border-white/20">Total Biaya</th>
                            <th class="py-3 px-4 border-r border-white/20">Status</th>
                            <th class="py-3 px-4">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 font-medium">
                        <?php 
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                // Logika penyesuaian kelas badge Tailwind berdasarkan status di database
                                $status_db = $row['status'] ?? 'Di Pick up';
                                $badge_class = "bg-green-500 text-white"; // default

                                if (strcasecmp($status_db, 'Di Pick up') == 0) {
                                    $badge_class = "bg-red-600 text-white px-4";
                                } elseif (strcasecmp($status_db, 'Sedang dicuci') == 0) {
                                    $badge_class = "bg-blue-500 text-white px-3";
                                } elseif (strcasecmp($status_db, 'Pembayaran') == 0) {
                                    $badge_class = "bg-[#004080] text-white px-5";
                                } elseif (strcasecmp($status_db, 'Dikirim') == 0) {
                                    $badge_class = "bg-[#E6DF42] text-white px-6";
                                } elseif (strcasecmp($status_db, 'Selesai') == 0) {
                                    $badge_class = "bg-[#4AD66D] text-white px-5";
                                }
                                ?>
                                <tr class="border-b border-[#004080]/30 hover:bg-blue-50/40 transition">
                                    <td class="py-3.5 px-4 font-bold text-blue-900 border-r border-[#004080]/30">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td class="py-3.5 px-4 text-blue-900 border-r border-[#004080]/30"><?= htmlspecialchars($row['paket']); ?></td>
                                    <td class="py-3.5 px-4 text-blue-900 border-r border-[#004080]/30"><?= ($row['berat'] > 0) ? $row['berat'] . 'kg' : '-'; ?></td>
                                    <td class="py-3.5 px-4 text-blue-900 border-r border-[#004080]/30"><?= date('d Desember Y', strtotime($row['tgl_pengiriman'])); ?></td>
                                    <td class="py-3.5 px-4 text-blue-900 border-r border-[#004080]/30"><?= ($row['total_biaya'] > 0) ? 'Rp. ' . number_format($row['total_biaya'], 0, ',', '.') : '-'; ?></td>
                                    <td class="py-3.5 px-4 border-r border-[#004080]/30">
                                        <span class="<?= $badge_class; ?> py-0.5 rounded-full text-xs font-semibold tracking-wide inline-block">
                                            <?= $status_db; ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <a href="detail-pesanan.php?id=<?= $row['id']; ?>" class="text-[#004080] hover:text-blue-800 transition inline-block align-middle">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L11.586 9H7a1 1 0 100 2h4.586l-2.293 2.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else { 
                            // Jika data di database kosong, tampilkan replika dummy persis file "Customer Area - Front Page - Order Available.png"
                            $dummy_dashboard = [
                                ['id' => '#0001', 'paket' => 'Paket Cuci + Setrika', 'berat' => '-', 'tgl' => '23 Desember 2025', 'biaya' => '-', 'status' => 'Di Pick up', 'bg' => 'bg-red-600 text-white px-4'],
                                ['id' => '#0002', 'paket' => 'Paket Cuci + Setrika', 'berat' => '5kg', 'tgl' => '23 Desember 2025', 'biaya' => 'Rp. 25.000', 'status' => 'Sedang dicuci', 'bg' => 'bg-blue-500 text-white px-3'],
                                ['id' => '#0003', 'paket' => 'Paket Cuci + Setrika', 'berat' => '5kg', 'tgl' => '23 Desember 2025', 'biaya' => 'Rp. 25.000', 'status' => 'Pembayaran', 'bg' => 'bg-[#004080] text-white px-5'],
                                ['id' => '#0004', 'paket' => 'Paket Cuci + Setrika', 'berat' => '5kg', 'tgl' => '23 Desember 2025', 'biaya' => 'Rp. 25.000', 'status' => 'Dikirim', 'bg' => 'bg-[#E6DF42] text-white px-6'],
                                ['id' => '#0005', 'paket' => 'Paket Cuci + Setrika', 'berat' => '5kg', 'tgl' => '23 Desember 2025', 'biaya' => 'Rp. 25.000', 'status' => 'Selesai', 'bg' => 'bg-[#4AD66D] text-white px-5'],
                            ];
                            foreach ($dummy_dashboard as $dummy) {
                                ?>
                                <tr class="border-b border-[#004080] hover:bg-blue-50/40 transition">
                                    <td class="py-3 px-4 font-bold text-blue-900 border-r border-[#004080]"><?= $dummy['id']; ?></td>
                                    <td class="py-3 px-4 text-blue-900 border-r border-[#004080]"><?= $dummy['paket']; ?></td>
                                    <td class="py-3 px-4 text-blue-900 border-r border-[#004080]"><?= $dummy['berat']; ?></td>
                                    <td class="py-3 px-4 text-blue-900 border-r border-[#004080]"><?= $dummy['tgl']; ?></td>
                                    <td class="py-3 px-4 text-blue-900 border-r border-[#004080]"><?= $dummy['biaya']; ?></td>
                                    <td class="py-3 px-4 border-r border-[#004080]">
                                        <span class="<?= $dummy['bg']; ?> py-0.5 rounded-full text-xs font-semibold tracking-wide inline-block">
                                            <?= $dummy['status']; ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="#" class="text-[#004080] hover:text-blue-800 transition inline-block align-middle">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L11.586 9H7a1 1 0 100 2h4.586l-2.293 2.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } 
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>