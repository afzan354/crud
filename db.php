<?php // Membuka tag PHP
$host = "localhost"; // Menyimpan host database
$user = "root"; // Menyimpan username database
$pass = ""; // Menyimpan password database
$db   = "kampus"; // Menyimpan nama database

$conn = new mysqli($host, $user, $pass, $db); // Membuat koneksi MySQLi

if ($conn->connect_error) { // Mengecek apakah koneksi gagal
    die("Koneksi gagal: " . $conn->connect_error); // Menghentikan program jika koneksi gagal
} // Menutup blok if
?>
