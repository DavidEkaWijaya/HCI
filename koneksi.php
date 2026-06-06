<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "rizky_laundry"; // Sesuaikan dengan nama database di phpMyAdmin-mu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>