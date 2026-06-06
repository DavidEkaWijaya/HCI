<?php
session_start();

// Hapus semua variabel session
$_SESSION = [];

// Hancurkan session yang sedang berjalan
session_destroy();

// Alihkan halaman kembali ke login.php setelah log out sukses
header("Location: login.php");
exit;
?>