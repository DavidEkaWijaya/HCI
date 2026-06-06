<?php
session_start();

// Proteksi halaman: Jika belum login, kembalikan ke login.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil data alamat user dari session (jika ada) untuk mengisi default alamat penjemputan
$alamat_user = isset($_SESSION['alamat']) ? $_SESSION['alamat'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Laundry - Buat Pesanan Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        /* Style tambahan untuk efek pilihan paket yang aktif */
        .paket-radio:checked + .paket-card {
            border-color: #3b82f6;
            background-color: #f0f7ff;
            ring: 2px;
            --tw-ring-color: #3b82f6;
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
                
                <a href="pesan.php" class="flex items-center space-x-3 bg-white text-[#004080] px-4 py-2.5 rounded-lg font-semibold shadow transition duration-200">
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

        <main class="flex-1 bg-white p-8 overflow-y-auto">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Buat Pesanan Baru</h1>
            <p class="text-sm text-gray-500 mb-6">Pilih layanan dan waktu penjemputan</p>

            <form action="proses-pesanan.php" method="POST" class="space-y-8">
                
                <div>
                    <h3 class="text-xs font-bold text-blue-700 tracking-wider uppercase mb-4">1. Pilih Layanan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        
                        <label class="cursor-pointer">
                            <input type="radio" name="paket" value="Paket Cuci" class="hidden paket-radio" checked required>
                            <div class="paket-card border border-gray-200 rounded-xl p-5 flex flex-col h-full hover:border-blue-300 transition shadow-sm">
                                <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded flex items-center justify-center mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                </div>
                                <h4 class="text-base font-bold text-gray-900 mb-2">Paket Cuci</h4>
                                <p class="text-xs text-gray-500 flex-1 mb-4 leading-relaxed">Pakaian sehari-hari, seprai, dan handuk. Dilipat rapi.</p>
                                <span class="text-sm font-semibold text-blue-700">Rp. 5.000 / kg</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="paket" value="Paket Cuci + Setrika" class="hidden paket-radio">
                            <div class="paket-card border border-gray-200 rounded-xl p-5 flex flex-col h-full hover:border-blue-300 transition shadow-sm">
                                <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded flex items-center justify-center mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m2.828 0l.707-.707m12.728-12.728l-.707.707M12 7a5 5 0 100 10 5 5 0 000-10z"></path></svg>
                                </div>
                                <h4 class="text-base font-bold text-gray-900 mb-2">Paket Cuci + Setrika</h4>
                                <p class="text-xs text-gray-500 flex-1 mb-4 leading-relaxed">Pakaian sehari-hari, seprai, dan handuk. Dilipat rapi.</p>
                                <span class="text-sm font-semibold text-blue-700">Rp. 7.000 / kg</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="paket" value="Paket Express" class="hidden paket-radio">
                            <div class="paket-card border border-gray-200 rounded-xl p-5 flex flex-col h-full hover:border-blue-300 transition shadow-sm">
                                <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded flex items-center justify-center mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <h4 class="text-base font-bold text-gray-900 mb-2">Paket Express</h4>
                                <p class="text-xs text-gray-500 flex-1 mb-4 leading-relaxed">Pakaian sehari-hari, seprai, dan handuk. Dilipat rapi.</p>
                                <span class="text-sm font-semibold text-blue-700">Rp. 10.000 /kg</span>
                            </div>
                        </label>

                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold text-blue-700 tracking-wider uppercase mb-4">2. Detail Pesanan</h3>
                    <div class="border border-gray-200 rounded-xl p-6 space-y-4 shadow-sm">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Alamat Penjemputan</label>
                            <input type="text" name="alamat_penjemputan" placeholder="Masukkan Alamat lengkap penjemputan" class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:outline-none focus:border-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Alamat Pengiriman</label>
                            <input type="text" name="alamat_pengiriman" placeholder="Masukkan Alamat lengkap pengiriman" class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:outline-none focus:border-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Tambahan Khusus</label>
                            <input type="text" name="tambahan_khusus" placeholder="e.g. Low heat, use gentle detergent" class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold text-blue-700 tracking-wider uppercase mb-4">3. Penjemputan dan Pengiriman</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="border border-gray-200 rounded-xl p-5 shadow-sm space-y-4">
                            <div class="flex items-center space-x-2 text-[#004080] font-bold text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>Penjemputan</span>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Pilih Tanggal</label>
                                <input type="date" name="tgl_penjemputan" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none" required>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Pilih Waktu</label>
                                <select name="waktu_penjemputan" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white focus:outline-none" required>
                                    <option value="09:00 AM - 11:00 AM">09:00 AM - 11:00 AM</option>
                                    <option value="11:00 AM - 01:00 PM">11:00 AM - 01:00 PM</option>
                                    <option value="01:00 PM - 03:00 PM">01:00 PM - 03:00 PM</option>
                                    <option value="03:00 PM - 05:00 PM">03:00 PM - 05:00 PM</option>
                                </select>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-xl p-5 shadow-sm space-y-4">
                            <div class="flex items-center space-x-2 text-[#004080] font-bold text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m1-4h12m-2 2h1m1-4h2a1 1 0 011 1v3m-6 0a1 1 0 001 1h2a1 1 0 001-1V11m-6 0H7"></path></svg>
                                <span>Pengiriman</span>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Pilih Tanggal</label>
                                <input type="date" name="tgl_pengiriman" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none" required>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Pilih Waktu</label>
                                <select name="waktu_pengiriman" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white focus:outline-none" required>
                                    <option value="09:00 AM - 11:00 AM">09:00 AM - 11:00 AM</option>
                                    <option value="11:00 AM - 01:00 PM">11:00 AM - 01:00 PM</option>
                                    <option value="01:00 PM - 03:00 PM">01:00 PM - 03:00 PM</option>
                                    <option value="03:00 PM - 05:00 PM">03:00 PM - 05:00 PM</option>
                                </select>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="flex justify-center pt-4">
                    <button type="submit" class="bg-[#0045A3] text-white font-medium px-16 py-3 rounded-lg hover:bg-blue-800 transition duration-200 shadow-md">
                        Buat Pesanan
                    </button>
                </div>

            </form>
        </main>
    </div>

</body>
</html>