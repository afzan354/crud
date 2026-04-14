<?php // Membuka tag PHP
require_once "db.php"; // Memanggil file koneksi database

$sql = "SELECT * FROM mahasiswa ORDER BY id DESC"; // Query untuk mengambil semua data mahasiswa
$result = $conn->query($sql); // Menjalankan query dan menyimpan hasilnya
?> <!-- Menutup blok PHP -->
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <h3 class="mb-4">CRUD Mahasiswa (PHP Native + Bootstrap)</h3>

        <div class="card mb-4">
            <div class="card-header">Tambah Mahasiswa</div>
            <div class="card-body">
                <form action="tambah.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3" type="submit">Simpan</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Data Mahasiswa</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php // Membuka PHP untuk loop data
                        if ($result->num_rows > 0) { // Mengecek apakah ada data
                            while ($row = $result->fetch_assoc()) { // Mengambil data satu per satu dalam bentuk array asosiatif
                        ?> <!-- Menutup sementara PHP untuk menampilkan HTML -->
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= htmlspecialchars($row['nim']); ?></td>
                                    <td><?= htmlspecialchars($row['nama']); ?></td>
                                    <td><?= htmlspecialchars($row['jurusan']); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php // Membuka PHP kembali
                            } // Menutup while
                        } else { // Jika data kosong
                            ?> <!-- Menutup sementara PHP -->
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php // Membuka PHP kembali
                        } // Menutup if
                        ?> <!-- Menutup PHP -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>