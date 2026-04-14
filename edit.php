<?php // Membuka tag PHP
require_once "db.php"; // Memanggil file koneksi database agar variabel $conn tersedia

if (!isset($_GET['id'])) { // Mengecek apakah parameter 'id' ada di URL (contoh: edit.php?id=3)
    header("Location: index.php"); // Jika tidak ada parameter id, paksa redirect ke halaman index
    exit; // Menghentikan eksekusi script agar kode di bawahnya tidak ikut dijalankan
} // Menutup if

$id = (int) $_GET['id'];
// Mengambil nilai 'id' dari URL dan memaksa konversi ke tipe integer
// (int) adalah type casting untuk keamanan — mencegah SQL Injection jika ada karakter non-angka
// Contoh: jika URL = edit.php?id=3abc, maka $id = 3 (karakter non-angka diabaikan)

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Mengecek apakah request yang masuk adalah POST (artinya form edit sudah disubmit)
    // $_SERVER["REQUEST_METHOD"] berisi metode HTTP yang digunakan: GET, POST, PUT, dll
    // Kondisi ini hanya true ketika user menekan tombol "Update"

    $nim = trim($_POST["nim"]);
    // Mengambil nilai input 'nim' dari form yang dikirim via POST
    // trim() menghapus spasi di awal dan akhir string untuk membersihkan input user

    $nama = trim($_POST["nama"]);
    // Mengambil nilai input 'nama' dari form dan menghapus spasi di tepi kiri/kanan

    $jurusan = trim($_POST["jurusan"]);
    // Mengambil nilai input 'jurusan' dari form dan menghapus spasi di tepi kiri/kanan

    $stmtUpdate = $conn->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?");
    // Menyiapkan query UPDATE menggunakan Prepared Statement
    // prepare() mencegah SQL Injection dengan memisahkan query dan data
    // Tanda '?' adalah placeholder yang akan diisi oleh bind_param() di bawah
    // WHERE id = ? memastikan hanya data dengan id yang sesuai yang diubah

    $stmtUpdate->bind_param("sssi", $nim, $nama, $jurusan, $id);
    // Mengikat (binding) nilai variabel ke placeholder '?' pada query
    // Parameter pertama "sssi" adalah format tipe data:
    //   s = string  → untuk $nim
    //   s = string  → untuk $nama
    //   s = string  → untuk $jurusan
    //   i = integer → untuk $id
    // Urutan tipe harus sama persis dengan urutan variabel berikutnya

    $stmtUpdate->execute();
    // Menjalankan query UPDATE yang sudah disiapkan dan diikat parameternya
    // Pada tahap ini perubahan data benar-benar tersimpan ke database

    $stmtUpdate->close();
    // Menutup dan membebaskan memori yang dipakai oleh statement update
    // Best practice: selalu tutup statement setelah selesai digunakan

    header("Location: index.php");
    // Setelah update berhasil, redirect user kembali ke halaman index
    // header("Location: ...") mengirim HTTP header redirect ke browser

    exit;
    // Menghentikan eksekusi script agar tidak ada kode yang berjalan setelah redirect
} // Menutup if POST

$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
// Menyiapkan query SELECT untuk mengambil data mahasiswa berdasarkan id
// Menggunakan Prepared Statement agar aman dari SQL Injection
// WHERE id = ? akan diisi dengan nilai $id yang sudah divalidasi sebagai integer

$stmt->bind_param("i", $id);
// Mengikat nilai $id ke placeholder '?' pada query SELECT
// "i" berarti tipe data integer sesuai dengan tipe kolom id di database

$stmt->execute();
// Menjalankan query SELECT ke database

$result = $stmt->get_result();
// Mengambil hasil query dalam bentuk objek result set (MySQLi_Result)
// get_result() membutuhkan driver mysqlnd (MySQL Native Driver) yang sudah aktif by default

$data = $result->fetch_assoc();
// Mengambil satu baris data dari result set dalam bentuk array asosiatif
// Contoh: $data['nim'], $data['nama'], $data['jurusan']
// fetch_assoc() cocok untuk mengambil satu baris karena kita cari berdasarkan id (unik)

$stmt->close();
// Menutup statement SELECT dan membebaskan memori

if (!$data) { // Mengecek jika $data bernilai null/false (id tidak ditemukan di database)
    header("Location: index.php"); // Redirect ke index jika id tidak valid atau tidak ada di database
    exit; // Menghentikan script
} // Menutup if data
// Validasi ini penting untuk mencegah error jika user mengetik id sembarangan di URL
?>

<!doctype html> <!-- Deklarasi tipe dokumen HTML5 -->
<html lang="id"> <!-- Tag pembuka HTML dengan atribut bahasa Indonesia -->

<head>
    <meta charset="UTF-8">
    <!-- Menentukan encoding karakter UTF-8 agar mendukung huruf Indonesia dan karakter khusus -->

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Membuat halaman responsif di perangkat mobile
         width=device-width  : lebar viewport = lebar layar perangkat
         initial-scale=1     : zoom awal 100% (tidak diperbesar/diperkecil) -->

    <title>Edit Mahasiswa</title>
    <!-- Judul halaman yang tampil di tab browser -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Mengimpor file CSS Bootstrap 5.3.3 dari CDN untuk styling otomatis -->
</head>

<body class="bg-light">
    <!--
    class="bg-light"
    → bg-light  : Utility warna background Bootstrap
                  Memberikan warna abu-abu sangat terang (#f8f9fa) pada seluruh halaman
                  Menciptakan kontras agar card edit di atasnya lebih menonjol
-->

    <div class="container py-5">
        <!--
        class="container py-5"
        → container : Membungkus konten dengan lebar maksimum responsif dan margin kiri-kanan otomatis
                      Breakpoint lebar: sm=540px, md=720px, lg=960px, xl=1140px, xxl=1320px
                      Di luar breakpoint terkecil (xs), lebar = 100% penuh
        → py-5      : Padding sumbu Y (atas & bawah) sebesar 5 satuan (3rem / 48px)
                      Memberi ruang nafas agar konten tidak menempel ke tepi atas/bawah browser
    -->

        <!-- ==================== CARD FORM EDIT ==================== -->
        <div class="card">
            <!--
            class="card"
            → card  : Komponen Bootstrap untuk membuat kotak/panel konten
                      Secara otomatis menambahkan:
                      - background putih
                      - border tipis abu-abu (1px solid rgba(0,0,0,.125))
                      - border-radius (0.375rem / 6px)
                      - box-shadow ringan
                      Terdiri dari sub-komponen: card-header, card-body, card-footer
        -->

            <div class="card-header">Edit Mahasiswa</div>
            <!--
                class="card-header"
                → card-header   : Sub-komponen Bootstrap untuk bagian kepala/judul card
                                  Secara default memiliki:
                                  - background abu-abu muda (#f8f9fa)
                                  - border bawah pemisah dengan card-body
                                  - padding: 0.75rem 1.25rem (vertikal horizontal)
                                  Menampilkan teks "Edit Mahasiswa" sebagai judul form
            -->

            <div class="card-body">
                <!--
                class="card-body"
                → card-body : Sub-komponen Bootstrap untuk bagian isi/konten utama card
                              Memberikan padding default 1.25rem di semua sisi
                              agar konten form tidak menempel langsung ke tepi card
            -->

                <form method="POST">
                    <!-- Form HTML yang mengirim data ke URL yang sama (edit.php?id=...)
                     method="POST" : data dikirim via body HTTP, tidak terlihat di URL
                     action tidak ditentukan → otomatis submit ke URL halaman saat ini
                     sehingga id di URL (?id=...) tetap terbawa -->

                    <!-- ===== INPUT NIM ===== -->
                    <div class="mb-3">
                        <!--
                        class="mb-3"
                        → mb-3  : Margin Bottom sebesar 3 satuan (1rem / 16px)
                                  Digunakan sebagai pembungkus setiap grup input (label + field)
                                  Memberi jarak vertikal antar grup input agar tidak terlalu rapat
                                  Ini adalah pola standar Bootstrap 5 untuk form layout
                    -->
                        <label class="form-label">NIM</label>
                        <!--
                            class="form-label"
                            → form-label    : Styling label Bootstrap untuk form
                                              Menambahkan margin-bottom: 0.5rem agar label
                                              tidak terlalu rapat dengan input di bawahnya
                                              Juga membuat label display: inline-block
                        -->

                        <input type="text" name="nim" class="form-control"
                            value="<?= htmlspecialchars($data['nim']); ?>" required>
                        <!--
                            class="form-control"
                            → form-control  : Styling input Bootstrap
                                              Memberikan:
                                              - display: block + width: 100% (full width)
                                              - padding: 0.375rem 0.75rem
                                              - border: 1px solid #ced4da
                                              - border-radius: 0.375rem
                                              - efek focus: outline biru + box-shadow

                            value="<?= htmlspecialchars($data['nim']); ?>"
                            → Mengisi input dengan data nim yang sudah ada di database
                              sehingga user tidak perlu mengetik ulang dari kosong
                            → htmlspecialchars() mencegah XSS dengan mengubah karakter
                              berbahaya (<, >, ", &, ') menjadi entitas HTML yang aman
                        -->
                    </div>

                    <!-- ===== INPUT NAMA ===== -->
                    <div class="mb-3">
                        <!-- mb-3: Margin Bottom 1rem sebagai pembungkus grup input Nama (penjelasan sama seperti di atas) -->

                        <label class="form-label">Nama</label>
                        <!-- form-label: Styling label dengan margin-bottom otomatis (penjelasan sama seperti di atas) -->

                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($data['nama']); ?>" required>
                        <!--
                            form-control    : Styling input full-width dengan border & efek focus
                            value           : Diisi data nama dari database agar bisa diedit langsung
                            htmlspecialchars: Proteksi XSS pada data nama yang ditampilkan
                        -->
                    </div>

                    <!-- ===== INPUT JURUSAN ===== -->
                    <div class="mb-3">
                        <!-- mb-3: Margin Bottom 1rem sebagai pembungkus grup input Jurusan -->

                        <label class="form-label">Jurusan</label>
                        <!-- form-label: Styling label dengan margin-bottom otomatis -->

                        <input type="text" name="jurusan" class="form-control"
                            value="<?= htmlspecialchars($data['jurusan']); ?>" required>
                        <!--
                            form-control    : Styling input full-width dengan border & efek focus
                            value           : Diisi data jurusan dari database agar bisa diedit langsung
                            htmlspecialchars: Proteksi XSS pada data jurusan yang ditampilkan
                        -->
                    </div>

                    <!-- ===== TOMBOL AKSI ===== -->
                    <button type="submit" class="btn btn-success">Update</button>
                    <!--
                        class="btn btn-success"
                        → btn           : Class dasar Bootstrap untuk tombol
                                          Menambahkan:
                                          - display: inline-block
                                          - padding: 0.375rem 0.75rem
                                          - border-radius: 0.375rem
                                          - font-weight: 400
                                          - cursor: pointer
                                          - transisi hover yang halus
                                          Wajib dipakai bersama modifier btn-* untuk warna
                        → btn-success   : Modifier warna tombol: hijau (#198754)
                                          Teks putih, hover menjadi hijau lebih gelap (#157347)
                                          Konvensi UX: hijau = konfirmasi / aksi berhasil / simpan
                                          Membedakan tombol Update (hijau) dari tombol Simpan di index (biru)
                    -->

                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <!--
                        class="btn btn-secondary"
                        → btn           : Class dasar tombol Bootstrap (penjelasan sama seperti di atas)
                        → btn-secondary : Modifier warna tombol: abu-abu (#6c757d)
                                          Teks putih, hover menjadi abu-abu lebih gelap (#5c636a)
                                          Konvensi UX: abu-abu = aksi netral / batal / kembali
                                          Digunakan pada tag <a> (anchor/link) bukan <button>
                                          Bootstrap memungkinkan tag <a> tampil seperti tombol
                                          dengan menambahkan class btn + btn-*
                        href="index.php": Mengarahkan user kembali ke halaman daftar mahasiswa
                                          tanpa menyimpan perubahan apapun
                    -->

                </form>
            </div> <!-- Penutup .card-body -->
        </div> <!-- Penutup .card -->

    </div> <!-- Penutup .container -->

</body>

</html>