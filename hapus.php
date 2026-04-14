<?php // Membuka tag PHP
require_once "db.php"; // Memanggil file koneksi database

if (isset($_GET['id'])) { // Mengecek apakah parameter id ada
    $id = (int) $_GET['id']; // Mengambil id dari URL dan mengubah ke integer

    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?"); // Menyiapkan query DELETE
    $stmt->bind_param("i", $id); // Mengikat parameter id ke query DELETE
    $stmt->execute(); // Menjalankan query DELETE
    $stmt->close(); // Menutup statement
} // Menutup if

header("Location: index.php"); // Redirect kembali ke halaman index
exit; // Menghentikan script
