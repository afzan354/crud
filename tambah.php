<?php // Membuka tag PHP
require_once "db.php"; // Memanggil file koneksi database

if ($_SERVER["REQUEST_METHOD"] === "POST") { // Mengecek apakah request berasal dari form POST
    $nim = trim($_POST["nim"]); // Mengambil nilai nim dari form lalu menghapus spasi berlebih
    $nama = trim($_POST["nama"]); // Mengambil nilai nama dari form lalu menghapus spasi berlebih
    $jurusan = trim($_POST["jurusan"]); // Mengambil nilai jurusan dari form lalu menghapus spasi berlebih

    $stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)"); // Menyiapkan query INSERT dengan prepared statement
    $stmt->bind_param("sss", $nim, $nama, $jurusan); // Mengikat parameter string ke query
    $stmt->execute(); // Menjalankan query INSERT
    $stmt->close(); // Menutup statement
} // Menutup if request method

header("Location: index.php"); // Redirect kembali ke halaman utama
exit; // Menghentikan script setelah redirect
