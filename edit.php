<?php // Membuka tag PHP
require_once "db.php"; // Memanggil file koneksi database

if (!isset($_GET['id'])) { // Mengecek apakah parameter id ada di URL
    header("Location: index.php"); // Jika tidak ada, redirect ke index
    exit; // Menghentikan script
} // Menutup if

$id = (int) $_GET['id']; // Mengambil id dari URL dan mengubahnya ke integer

if ($_SERVER["REQUEST_METHOD"] === "POST") { // Mengecek apakah form update dikirim
    $nim = trim($_POST["nim"]); // Mengambil nim baru dari form
    $nama = trim($_POST["nama"]); // Mengambil nama baru dari form
    $jurusan = trim($_POST["jurusan"]); // Mengambil jurusan baru dari form

    $stmtUpdate = $conn->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?"); // Menyiapkan query UPDATE
    $stmtUpdate->bind_param("sssi", $nim, $nama, $jurusan, $id); // Mengikat parameter ke query UPDATE
    $stmtUpdate->execute(); // Menjalankan query UPDATE
    $stmtUpdate->close(); // Menutup statement update

    header("Location: index.php"); // Redirect ke index setelah update
    exit; // Menghentikan script
} // Menutup if POST

$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?"); // Menyiapkan query SELECT berdasarkan id
$stmt->bind_param("i", $id); // Mengikat parameter id bertipe integer
$stmt->execute(); // Menjalankan query SELECT
$result = $stmt->get_result(); // Mengambil hasil query SELECT
$data = $result->fetch_assoc(); // Mengambil satu baris data mahasiswa
$stmt->close(); // Menutup statement select

if (!$data) { // Mengecek jika data tidak ditemukan
    header("Location: index.php"); // Redirect ke index jika id tidak valid
    exit; // Menghentikan script
} // Menutup if data
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card">
            <div class="card-header">Edit Mahasiswa</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($data['nim']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" value="<?= htmlspecialchars($data['jurusan']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>