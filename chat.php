<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: Jika belum login, kembalikan ke login.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// PROSES KIRIM PESAN BARU
if (isset($_POST['kirim_pesan'])) {
    $pesan = mysqli_real_escape_string($conn, $_POST['message']);
    if (!empty(trim($pesan))) {
        $query_kirim = "INSERT INTO pesan_chat (user_id, pengirim, pesan) VALUES ('$user_id', 'customer', '$pesan')";
        mysqli_query($conn, $query_kirim);
        // Refresh halaman agar pesan langsung muncul
        header("Location: chat.php");
        exit;
    }
}

// Ambil riwayat chat riil dari database
$query_chat = "SELECT * FROM pesan_chat WHERE user_id = '$user_id' ORDER BY waktu ASC";
$result_chat = mysqli_query($conn, $query_chat);
$jumlah_chat = mysqli_num_rows($result_chat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Laundry - Chat</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col h-screen overflow-hidden">

    <!-- TOP BAR / HEADER -->
    <header class="bg-[#004080] text-white px-8 py-4 flex items-center justify-between shadow-md z-10">
        <div class="text-xl font-bold tracking-wide">Rizky Laundry</div>
        <div class="flex items-center space-x-6 w-1/3 justify-end">
            <div class="relative w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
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
                <a href="dashboard-customer.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>
                <a href="pesan.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span>Pesan</span>
                </a>
                <a href="profil.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Profil</span>
                </a>
                <a href="edit.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    <span>Ubah Profil</span>
                </a>
                <a href="riwayat.php" class="flex items-center space-x-3 border border-white/20 hover:bg-white/10 px-4 py-2.5 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Riwayat</span>
                </a>
                <!-- Chat (AKTIF PUTIH) -->
                <a href="chat.php" class="flex items-center space-x-3 bg-white text-[#004080] px-4 py-2.5 rounded-lg font-semibold shadow transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    <span>Chat</span>
                </a>
            </nav>
            <a href="logout.php" class="w-full bg-white text-[#004080] font-semibold text-center py-2.5 rounded-full hover:bg-gray-100 transition duration-200 shadow-md">
                Log Out
            </a>
        </aside>

        <!-- AREA UTAMA CHAT CONTAINER -->
        <main class="flex-1 flex bg-white overflow-hidden">
            
            <!-- SUB-SIDEBAR: MESSAGES LIST (KIRI) -->
            <section class="w-80 border-r border-gray-200 flex flex-col bg-[#F8F9FA]">
                <div class="p-4 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-800 tracking-tight">Messages</h2>
                    <button class="text-gray-600 hover:text-gray-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </button>
                </div>
                <div class="px-4 pb-3 flex space-x-2 text-xs">
                    <button class="bg-slate-900 text-white px-3 py-1 rounded-full font-medium">All</button>
                    <button class="bg-gray-200 text-gray-600 px-3 py-1 rounded-full font-medium hover:bg-gray-300">Unread</button>
                </div>
                
                <!-- Daftar Kontak Pesan -->
                <div class="flex-1 overflow-y-auto divide-y divide-gray-100">
                    <!-- Jane Doe (Aktif / Dipilih) -->
                    <div class="p-4 bg-blue-50/70 flex items-start space-x-3 border-l-4 border-emerald-500 cursor-pointer">
                        <div class="relative flex-shrink-0">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=150" class="w-10 h-10 rounded-full object-cover">
                            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-900 truncate">Jane Doe</h3>
                                <span class="text-[10px] text-gray-400 font-semibold">12:45 PM</span>
                            </div>
                            <p class="text-xs text-gray-600 truncate mt-0.5 font-medium">Hello, my order #ORD-9982 is still...</p>
                        </div>
                        <div class="w-2 h-2 bg-blue-600 rounded-full mt-1.5 flex-shrink-0"></div>
                    </div>
                    
                    <!-- Robert King -->
                    <div class="p-4 flex items-start space-x-3 opacity-60 hover:bg-gray-100/50 cursor-pointer transition">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=150" class="w-10 h-10 rounded-full object-cover">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-900 truncate">Robert King</h3>
                                <span class="text-[10px] text-gray-400">Yesterday</span>
                            </div>
                            <p class="text-xs text-gray-500 truncate mt-0.5">Thank you for the quick service!</p>
                        </div>
                    </div>

                    <!-- Maria Smith -->
                    <div class="p-4 flex items-start space-x-3 opacity-60 hover:bg-gray-100/50 cursor-pointer transition">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=150" class="w-10 h-10 rounded-full object-cover">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-900 truncate">Maria Smith</h3>
                                <span class="text-[10px] text-gray-400">Nov 12</span>
                            </div>
                            <p class="text-xs text-gray-500 truncate mt-0.5">When can I schedule the next pickup?</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- RUANG PERCAKAPAN UTAMA (KANAN) -->
            <section class="flex-1 flex flex-col h-full bg-white">
                
                <!-- Chat Header -->
                <div class="px-6 py-3 border-b border-gray-200 flex items-center space-x-3">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=150" class="w-10 h-10 rounded-full object-cover">
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Jane Doe</h2>
                        <span class="text-xs text-emerald-500 font-medium flex items-center">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>Online
                        </span>
                    </div>
                </div>

                <!-- Chat Bubbles Content Scrollable Area -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50/30">
                    
                    <div class="text-center my-2">
                        <span class="bg-gray-200/60 text-gray-500 text-[10px] font-bold px-3 py-1 rounded-md tracking-wider uppercase">Today</span>
                    </div>

                    <?php if ($jumlah_chat == 0): ?>
                        <!-- JIKA DATABASE KOSONG: TAMPILKAN CHAT DUMMY SESUAI FILE "Customer Area - Chat.png" -->
                        
                        <!-- Bubble Pengirim (Admin/Jane Doe) -->
                        <div class="flex flex-col items-start max-w-xl">
                            <div class="bg-blue-100 text-slate-800 rounded-2xl rounded-tl-none px-4 py-3 text-sm shadow-sm leading-relaxed">
                                Hello, I'm checking on my order #ORD-9982. It was supposed to be delivered this afternoon but I haven't received any notification yet.
                            </div>
                            <span class="text-[10px] text-gray-400 font-semibold mt-1 ml-1">12:40 PM</span>
                        </div>

                        <!-- Bubble Balasan Kita (Customer / Anda) -->
                        <div class="flex flex-col items-end max-w-xl ml-auto">
                            <div class="bg-[#004080] text-white rounded-2xl rounded-tr-none px-4 py-3 text-sm shadow-sm leading-relaxed">
                                Hi Jane! Let me check that for you right away. One moment please while I access our delivery tracker.
                            </div>
                            <span class="text-[10px] text-gray-400 font-semibold mt-1 mr-1">12:42 PM</span>
                        </div>

                        <!-- Bubble Balasan Kita Kedua -->
                        <div class="flex flex-col items-end max-w-xl ml-auto">
                            <div class="bg-[#004080] text-white rounded-2xl rounded-tr-none px-4 py-3 text-sm shadow-sm leading-relaxed">
                                It looks like the driver is just 5 minutes away from your location. There was a minor delay due to traffic on Main St. Apologies for the wait!
                            </div>
                            <span class="text-[10px] text-gray-400 font-semibold mt-1 mr-1">12:45 PM</span>
                        </div>

                        <!-- Bubble Pengirim Balasan Lagi -->
                        <div class="flex flex-col items-start max-w-xl">
                            <div class="bg-blue-100 text-slate-800 rounded-2xl rounded-tl-none px-4 py-3 text-sm shadow-sm leading-relaxed">
                                Oh, thank you for the update! I see the van outside now. Great service as always.
                            </div>
                            <span class="text-[10px] text-gray-400 font-semibold mt-1 ml-1">12:47 PM</span>
                        </div>

                    <?php else: ?>
                        <!-- JIKA DATABASE SUDAH ADA ISI: TAMPILKAN SECARA DINAMIS -->
                        <?php while ($row_chat = mysqli_fetch_assoc($result_chat)): ?>
                            <?php if ($row_chat['pengirim'] == 'admin'): ?>
                                <!-- Chat Masuk dari Admin -->
                                <div class="flex flex-col items-start max-w-xl">
                                    <div class="bg-blue-100 text-slate-800 rounded-2xl rounded-tl-none px-4 py-3 text-sm shadow-sm leading-relaxed">
                                        <?= htmlspecialchars($row_chat['pesan']); ?>
                                    </div>
                                    <span class="text-[10px] text-gray-400 font-semibold mt-1 ml-1"><?= date('H:i A', strtotime($row_chat['waktu'])); ?></span>
                                </div>
                            <?php else: ?>
                                <!-- Chat Keluar dari Customer (Anda) -->
                                <div class="flex flex-col items-end max-w-xl ml-auto">
                                    <div class="bg-[#004080] text-white rounded-2xl rounded-tr-none px-4 py-3 text-sm shadow-sm leading-relaxed">
                                        <?= htmlspecialchars($row_chat['pesan']); ?>
                                    </div>
                                    <span class="text-[10px] text-gray-400 font-semibold mt-1 mr-1"><?= date('H:i A', strtotime($row_chat['waktu'])); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>

                <!-- Footer Form Input Chat Bar -->
                <div class="p-4 border-t border-gray-200 bg-white">
                    <form action="chat.php" method="POST" class="flex items-center space-x-3">
                        <!-- Icon Attach File -->
                        <button type="button" class="text-slate-700 hover:text-slate-900 transition flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                        </button>
                        
                        <!-- Wrapper Text Input dan Emoji -->
                        <div class="flex-1 relative flex items-center bg-blue-50/60 rounded-full border border-gray-200">
                            <input type="text" name="message" placeholder="Type your message..." autocomplete="off" class="w-full bg-transparent pl-5 pr-12 py-3 text-sm text-gray-700 focus:outline-none" required>
                            
                            <!-- Icon Emoji -->
                            <button type="button" class="absolute right-4 text-slate-600 hover:text-slate-900 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>
                        </div>
                        
                        <!-- Tombol Kirim -->
                        <button type="submit" name="kirim_pesan" class="bg-[#004080] text-white p-3 rounded-xl hover:bg-blue-900 transition shadow-sm flex-shrink-0">
                            <svg class="w-5 h-5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                        </button>
                    </form>
                </div>

            </section>
        </main>
    </div>

</body>
</html>