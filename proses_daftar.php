<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justifiy-content-center">
            <div class="col-md-6">
                <?php
                //Panggil koneksi php
                include 'koneksi.php';
                //2 . Pastikan ada data yang dikirim dari form (Method POST)
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    //Tangkap inputan user
                    $nama = $_POST['nama_lengkap'];
                    $toko = $_POST['nama_toko'];
                    $wa = $_POST['no_wa'];

                    //3 Generate kode pendaftaran
                    $karakter = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                    $kode_acak = substr(str_shuffle($karakter), 0, 5);
                    $kode_pendaftaran = "RES-" . $kode_acak;

                    //4 Buat query INSERT ke tabel reseller_baju
                    // Catatan: kolom status_pendaftaran dan waktu_daftar tidak perlu diisi karena otomatis
                    try {
                        $query = "INSERT INTO reseller_baju (kode_pendaftaran, nama_lengkap, nama_toko, no_wa)
                        VALUES (:kode, :nama, :toko, :wa)";

                    //Eksekusi query
                        $stmt = $pdo->prepare($query);
                    
                        //Eksekusi query dengan memasukkan datanya
                        $stmt->execute([
                            ':kode' => $kode_pendaftaran,
                            ':nama' => $nama,
                            ':toko' => $toko,
                            ':wa' => $wa
                        ]);

                    //5 Cek apakah penyimpanan berhasil
                        ?>
                        <div class="card shadow-sm border-success">
                            <div class="card-body text-center">
                                <h4 class="text-success mb-3">Pendaftaran Berhasil</h4>
                                <p>Terima kasih <b><?=  $nama ?></b>, data toko <b><?=  $toko?></b> sudah masuk ke sistem kami.</p>

                                <div class="alert alert-warning mt-4">
                                    <p class="mb-1 text-dark">Simpan kode pendaftaran anda:</p>
                                    <h2 class="mb-0 fw-bold text-dark"><?= $kode_pendaftaran ?></h2>
                                </div>
                            </div>
                            <p class="text-muted small">Gunakan kode ini untuk mengecek status pendaftaran anda di halaman utama.</p>
                            <a href="index.php" class="btn btn-primary mt-3 w-100">Kembali ke beranda</a>
                        </div>
                    <?php
                    } catch (PDOException $e) {
                        //Tampilan jika gagal query SQL
                        echo "<div class= 'alert alert-danger'>Gagal menyimpan data: " . $e->getMessage() . "</div>";
                    }
                } else {
                    //Tampilan jika ada orang yang mencoba membuka proses_daftar.php
                    echo "<div class='alert alert-warning text-center'>Akses tidak sah. Silakan isi form pendaftaran terlebih dahulu. <br> <a href='index.php' class='btn btn-secondary mt-3'>Kembali</a></div>";

                }
                ?>
            </div>
        </div>
    </div>
    
</body>
</html>