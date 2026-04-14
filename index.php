<?php // Membuka tag PHP
require_once "db.php"; // Memanggil file koneksi database
$sql = "SELECT * FROM mahasiswa ORDER BY id DESC"; // Query untuk mengambil semua data mahasiswa diurutkan dari ID terbesar
$result = $conn->query($sql); // Menjalankan query dan menyimpan hasilnya ke variabel $result
?> <!-- Menutup blok PHP -->

<!doctype html> <!-- Deklarasi tipe dokumen HTML5 -->
<html lang="id"> <!-- Tag pembuka HTML dengan atribut bahasa Indonesia -->

<head>
    <meta charset="UTF-8"> <!-- Menentukan encoding karakter UTF-8 agar mendukung huruf Indonesia -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Membuat halaman responsif di perangkat mobile -->
    <title>CRUD Mahasiswa</title> <!-- Judul yang tampil di tab browser -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Mengimpor file CSS Bootstrap 5.3.3 dari CDN (Content Delivery Network) untuk styling otomatis -->
</head>

<body class="bg-light">
    <!--
    class="bg-light"
    → bg-light   : Background color kelas utility Bootstrap
                   Memberikan warna abu-abu sangat terang (#f8f9fa) pada seluruh halaman
                   Berguna agar konten card di atasnya terlihat lebih menonjol (kontras)
-->

    <div class="container py-5">
        <!--
        class="container py-5"
        → container : Membungkus konten dengan lebar maksimum responsif dan auto margin kiri-kanan
                      Lebar berubah mengikuti breakpoint: sm=540px, md=720px, lg=960px, xl=1140px
        → py-5      : Padding sumbu Y (atas & bawah) sebesar 5 satuan (3rem / 48px)
                      Memberi ruang nafas atas dan bawah agar konten tidak menempel tepi browser
    -->

        <h3 class="mb-4">CRUD Mahasiswa (PHP Native + Bootstrap)</h3>
        <!--
            class="mb-4"
            → mb-4  : Margin Bottom sebesar 4 satuan (1.5rem / 24px)
                      Memberi jarak antara judul dengan card form di bawahnya
        -->

        <!-- ==================== CARD FORM TAMBAH ==================== -->
        <div class="card mb-4">
            <!--
            class="card mb-4"
            → card  : Komponen Bootstrap untuk membuat kotak/panel dengan border, shadow ringan,
                      dan border-radius. Terdiri dari sub-komponen: card-header, card-body, card-footer
            → mb-4  : Margin Bottom 4 satuan (1.5rem / 24px)
                      Memberi jarak antara card form tambah dengan card tabel di bawahnya
        -->

            <div class="card-header">Tambah Mahasiswa</div>
            <!--
                class="card-header"
                → card-header   : Sub-komponen card Bootstrap untuk bagian kepala/judul card
                                  Secara default memiliki background abu-abu muda (#f8f9fa),
                                  border bawah, dan padding horizontal-vertikal otomatis
            -->

            <div class="card-body">
                <!--
                class="card-body"
                → card-body : Sub-komponen card Bootstrap untuk bagian isi/konten utama card
                              Memberikan padding default (1.25rem) di semua sisi agar konten
                              tidak menempel ke tepi card
            -->

                <form action="tambah.php" method="POST">
                    <!-- Form HTML yang mengirim data ke file tambah.php menggunakan method POST -->

                    <div class="row g-3">
                        <!--
                        class="row g-3"
                        → row   : Membuat baris grid Bootstrap (berbasis flexbox)
                                  Berfungsi sebagai pembungkus kolom-kolom (col-*)
                                  Secara otomatis menambahkan negative margin untuk offset gutters
                        → g-3   : Gutter (jarak/celah) antar kolom dan baris sebesar 3 satuan (1rem / 16px)
                                  Berlaku untuk gap horizontal (gx) dan vertikal (gy) sekaligus
                    -->

                        <div class="col-md-4">
                            <!--
                            class="col-md-4"
                            → col-md-4  : Kolom grid Bootstrap dengan lebar 4/12 = 1/3 layar
                                          Berlaku mulai breakpoint md (≥768px / tablet ke atas)
                                          Di bawah md (mobile), kolom otomatis full width (12/12)
                                          Karena ada 3 input masing-masing col-md-4, totalnya 4+4+4=12 (1 baris penuh)
                        -->
                            <label class="form-label">NIM</label>
                            <!--
                                class="form-label"
                                → form-label    : Styling label Bootstrap untuk form
                                                  Menambahkan margin-bottom kecil (0.5rem) agar
                                                  label tidak terlalu rapat dengan input di bawahnya
                            -->

                            <input type="text" name="nim" class="form-control" required>
                            <!--
                                class="form-control"
                                → form-control  : Styling input Bootstrap
                                                  Membuat input full-width (100%), menambahkan border,
                                                  padding, border-radius, dan efek focus (outline biru)
                                                  Kompatibel dengan input text, email, password, textarea, dll
                            -->
                        </div>

                        <div class="col-md-4">
                            <!-- Kolom kedua untuk input Nama, lebar 1/3 layar di breakpoint md ke atas -->
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <!-- Kolom ketiga untuk input Jurusan, lebar 1/3 layar di breakpoint md ke atas -->
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" required>
                        </div>

                    </div> <!-- Penutup .row -->

                    <button class="btn btn-primary mt-3" type="submit">Simpan</button>
                    <!--
                        class="btn btn-primary mt-3"
                        → btn           : Class dasar Bootstrap untuk tombol
                                          Menambahkan padding, border-radius, font-weight, cursor pointer,
                                          dan transisi hover. Wajib dipakai bersama modifier btn-*
                        → btn-primary   : Modifier warna tombol: biru utama Bootstrap (#0d6efd)
                                          Teks putih, hover menjadi lebih gelap (#0b5ed7)
                                          Pilihan lain: btn-success (hijau), btn-danger (merah),
                                          btn-warning (kuning), btn-secondary (abu-abu), dll
                        → mt-3          : Margin Top sebesar 3 satuan (1rem / 16px)
                                          Memberi jarak antara tombol dengan baris input di atasnya
                    -->

                </form>
            </div> <!-- Penutup .card-body -->
        </div> <!-- Penutup .card (form tambah) -->

        <!-- ==================== CARD TABEL DATA ==================== -->
        <div class="card">
            <!--
            class="card"
            → card  : Komponen Bootstrap untuk card/panel (sama seperti penjelasan di atas)
                      Tidak ada mb-* karena ini card terakhir, tidak perlu margin bawah
        -->

            <div class="card-header">Data Mahasiswa</div>
            <!-- card-header: Kepala card dengan judul "Data Mahasiswa" (penjelasan sama seperti sebelumnya) -->

            <div class="card-body table-responsive">
                <!--
                class="card-body table-responsive"
                → card-body         : Konten utama card dengan padding default (penjelasan sama seperti sebelumnya)
                → table-responsive  : Membuat tabel bisa di-scroll secara horizontal
                                      Berguna ketika tabel terlalu lebar di layar kecil/mobile
                                      Secara teknis menambahkan overflow-x: auto pada div pembungkus
            -->

                <table class="table table-bordered table-striped align-middle">
                    <!--
                    class="table table-bordered table-striped align-middle"
                    → table         : Class dasar Bootstrap untuk tabel
                                      Menambahkan lebar 100%, styling thead, spacing sel, dan border bawah antar baris
                    → table-bordered: Menambahkan border pada SEMUA sisi sel (atas, bawah, kiri, kanan)
                                      Membuat tampilan tabel lebih rapi seperti grid
                    → table-striped : Memberikan warna latar belang-belang (zebra stripes)
                                      Baris genap berwarna putih, baris ganjil abu-abu muda
                                      Memudahkan pembacaan data yang banyak
                    → align-middle  : Utility Bootstrap untuk vertical-align: middle
                                      Membuat konten semua sel rata tengah secara vertikal
                                      Berguna agar tombol aksi sejajar dengan teks di kolom lain
                -->

                    <thead>
                        <!-- thead: Tag HTML standar untuk bagian kepala tabel -->
                        <tr> <!-- Baris header tabel -->
                            <th>ID</th> <!-- Kolom ID -->
                            <th>NIM</th> <!-- Kolom NIM -->
                            <th>Nama</th> <!-- Kolom Nama -->
                            <th>Jurusan</th> <!-- Kolom Jurusan -->
                            <th width="170">Aksi</th>
                            <!-- Kolom Aksi dengan lebar tetap 170px untuk menampung tombol Edit & Hapus -->
                        </tr>
                    </thead>

                    <tbody>
                        <!-- tbody: Tag HTML standar untuk bagian isi/data tabel -->

                        <?php // Membuka PHP untuk loop data
                        if ($result->num_rows > 0) { // Mengecek apakah jumlah baris hasil query lebih dari 0 (ada data)
                            while ($row = $result->fetch_assoc()) { // Loop: mengambil data satu per satu sebagai array asosiatif
                        ?> <!-- Menutup sementara PHP untuk menampilkan HTML -->

                                <tr> <!-- Baris data untuk setiap mahasiswa -->
                                    <td><?= $row['id']; ?></td>
                                    <!-- Menampilkan nilai kolom 'id' dari database -->

                                    <td><?= htmlspecialchars($row['nim']); ?></td>
                                    <!-- htmlspecialchars(): Fungsi PHP untuk mencegah XSS (Cross-Site Scripting)
                                 dengan mengubah karakter khusus HTML (<, >, ", &) menjadi entitas HTML -->

                                    <td><?= htmlspecialchars($row['nama']); ?></td>
                                    <!-- Menampilkan nama mahasiswa dengan proteksi XSS -->

                                    <td><?= htmlspecialchars($row['jurusan']); ?></td>
                                    <!-- Menampilkan jurusan mahasiswa dengan proteksi XSS -->

                                    <td>
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <!--
                                    class="btn btn-warning btn-sm"
                                    → btn           : Class dasar tombol Bootstrap (penjelasan sama seperti sebelumnya)
                                    → btn-warning   : Modifier warna tombol: kuning/oranye (#ffc107)
                                                      Teks gelap (hitam) secara default untuk kontras
                                                      Konvensi UX: kuning = aksi perubahan/edit
                                    → btn-sm        : Modifier ukuran tombol kecil (small)
                                                      Mengurangi padding dan font-size agar tombol lebih kompak
                                                      Cocok digunakan di dalam sel tabel agar tidak memakan ruang
                                -->

                                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                        <!--
                                    class="btn btn-danger btn-sm"
                                    → btn           : Class dasar tombol Bootstrap
                                    → btn-danger    : Modifier warna tombol: merah (#dc3545)
                                                      Teks putih, hover menjadi merah lebih gelap
                                                      Konvensi UX: merah = aksi berbahaya/destruktif (hapus)
                                    → btn-sm        : Tombol ukuran kecil (penjelasan sama seperti di atas)
                                    onclick         : Memunculkan dialog konfirmasi sebelum menghapus
                                                      return confirm() mengembalikan true/false:
                                                      true = lanjutkan navigasi, false = batalkan
                                -->
                                    </td>
                                </tr>

                            <?php // Membuka PHP kembali
                            } // Menutup while — kembali ke iterasi berikutnya atau keluar loop
                        } else { // Jika $result->num_rows == 0, tidak ada data di database
                            ?> <!-- Menutup sementara PHP -->

                            <tr>
                                <td colspan="5" class="text-center">Belum ada data.</td>
                                <!--
                                colspan="5"         : Menggabungkan 5 kolom menjadi 1 sel penuh
                                                      sesuai jumlah kolom pada thead (ID, NIM, Nama, Jurusan, Aksi)
                                class="text-center"
                                → text-center   : Utility Bootstrap untuk text-align: center
                                                  Membuat teks "Belum ada data." rata tengah secara horizontal
                            -->
                            </tr>

                        <?php // Membuka PHP kembali
                        } // Menutup if-else
                        ?> <!-- Menutup PHP -->

                    </tbody>
                </table>
            </div> <!-- Penutup .card-body -->
        </div> <!-- Penutup .card (tabel data) -->

    </div> <!-- Penutup .container -->

</body>

</html>