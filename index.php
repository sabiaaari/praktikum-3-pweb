<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kemitraan Reseller</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff0f5; /* Warna background soft pink/lavender */
            color: #4a4a4a;
        }
        /* Bagian Atas dengan Gradasi Pastel Kekinian */
        .hero-section {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%);
            padding: 5rem 0 6rem;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            margin-bottom: -4rem;
            box-shadow: 0 10px 20px rgba(255, 154, 158, 0.2);
        }
        .hero-section h1 {
            font-weight: 700;
            color: #831843; /* Merah maroon gelap agar elegan */
        }
        .hero-section p {
            color: #9d174d;
            font-weight: 500;
        }
        /* Kartu dengan sudut sangat bulat dan bayangan lembut */
        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(255, 154, 158, 0.15);
        }
        /* Input form membulat */
        .form-control {
            border-radius: 12px;
            border: 2px solid #ffe5ec;
            padding: 0.8rem 1.2rem;
            background-color: #fafafa;
        }
        .form-control:focus {
            border-color: #ffb3c6;
            background-color: #ffffff;
            box-shadow: 0 0 0 0.25rem rgba(255, 179, 198, 0.25);
        }
        /* Tombol gaya "Pill" (Kapsul) yang sedang tren */
        .btn-primary {
            background-color: #fb6f92;
            border: none;
            border-radius: 50px; /* Bentuk kapsul */
            padding: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #ff5c8a;
            transform: translateY(-2px); /* Efek melayang saat disentuh */
            box-shadow: 0 5px 15px rgba(251, 111, 146, 0.4);
        }
        .btn-outline-custom {
            color: #fb6f92;
            border: 2px solid #fb6f92;
            border-radius: 50px;
            font-weight: 600;
            padding: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-outline-custom:hover {
            background-color: #fb6f92;
            color: white;
        }
        .footer {
            margin-top: 3rem;
            padding-bottom: 2rem;
        }
    </style>
</head>
<body>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="mb-2">Tampil Beda, Cuan Bersama Sisterhood Reseller</h1>
        <p class="lead">Gabung jadi reseller baju eksklusif kami dan dapatkan harga spesial.</p>
    </div>
</div>

<div class="container position-relative">
    <div class="row justify-content-center align-items-start">
        
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-1 text-dark">Daftar Sekarang ✨</h4>
                    <p class="text-muted mb-4 small">Isi data tokomu dengan lengkap ya.</p>
                    
                    <form action="proses_daftar.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="cth: Nadhira Salsabila" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted">Nama Toko / Olshop</label>
                            <input type="text" name="nama_toko" class="form-control" placeholder="cth: Nadhira OOTD" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-muted">Nomor WhatsApp Aktif</label>
                            <input type="text" name="no_wa" class="form-control" placeholder="081234xxxxxx" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Kirim Pendaftaran</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card bg-white">
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-1 text-dark">Lacak Status 🔍</h5>
                    <p class="text-muted mb-4 small">Cek apakah tokomu sudah di-approve.</p>
                    
                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <input type="text" name="kode_pendaftaran" class="form-control text-center text-uppercase fw-bold" placeholder="KODE RES-XXXXX" style="letter-spacing: 2px;" required>
                        </div>
                        <button type="submit" name="cek_status" class="btn btn-outline-custom w-100 text-uppercase">Cek Status Toko</button>
                    </form>

                    <div class="mt-4">
                        <?php
                        if (isset($_POST['cek_status'])) {
                            require 'koneksi.php';
                            $kode_input = trim($_POST['kode_pendaftaran']);

                            try {
                                $query = "SELECT nama_toko, status_pendaftaran FROM reseller_baju WHERE kode_pendaftaran = :kode";
                                $stmt = $pdo->prepare($query);
                                $stmt->execute([':kode' => $kode_input]);
                                $data = $stmt->fetch(PDO::FETCH_ASSOC);

                                if ($data) {
                                    $nama_toko = htmlspecialchars($data['nama_toko']);
                                    $status = $data['status_pendaftaran'];

                                    if ($status == 'Menunggu') {
                                        echo "<div class='alert alert-warning border-0 rounded-4 text-center shadow-sm'><small>Status <b>$nama_toko</b>:</small><br><b class='fs-5 text-warning-emphasis'>⏳ Menunggu Review</b></div>";
                                    } elseif ($status == 'Diterima') {
                                        echo "<div class='alert alert-success border-0 rounded-4 text-center shadow-sm'><small>Yeay <b>$nama_toko</b>!</small><br><b class='fs-5 text-success-emphasis'>💖 Diterima</b><br><small>Tunggu WA dari admin ya!</small></div>";
                                    } elseif ($status == 'Ditolak') {
                                        echo "<div class='alert alert-danger border-0 rounded-4 text-center shadow-sm'><small>Maaf Pendaftaran <b>$nama_toko</b>:</small><br><b class='fs-5 text-danger-emphasis'>🙏 Ditolak</b></div>";
                                    }
                                } else {
                                    echo "<div class='alert alert-light border rounded-4 text-center small text-muted'>Kode <b>$kode_input</b> tidak ditemukan.</div>";
                                }
                            } catch (PDOException $e) {
                                echo "<div class='alert alert-danger'>Kesalahan sistem.</div>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<footer class="footer text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <p class="mb-2 fw-medium text-dark">Ada pertanyaan? Hubungi admin kami:</p>
                <div class="d-flex justify-content-center gap-3 mb-4">
                    <a href="https://wa.me/6289514987324" target="_blank" class="btn btn-light rounded-pill shadow-sm text-success fw-semibold border-0 px-4">
                        📱 WhatsApp Admin
                    </a>
                    <a href="mailto:tabia.sixta@gmail.com" class="btn btn-light rounded-pill shadow-sm text-primary fw-semibold border-0 px-4">
                        ✉️ Email Kami
                    </a>
                </div>
                <hr class="text-black-50 mb-3" style="opacity: 0.1;">
                <p class="text-muted small mb-0">&copy; 2026 Sisterhood Reseller. Dibuat dengan ❤️ oleh Sixta Tabia Ritawan - 247006111049. ✨</p>
            </div>
        </div>
    </div>
</footer>

</body>
</html>