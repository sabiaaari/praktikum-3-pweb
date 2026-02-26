<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sisterhood Reseller</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fc; /* Abu-abu sangat terang, bersih untuk admin */
            color: #333;
        }
        /* Desain Header Admin */
        .admin-header {
            background: #ffffff;
            padding: 1.5rem 2rem;
            border-bottom: 2px solid #ffe5ec;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            margin-bottom: 2rem;
        }
        /* Desain Tabel Kekinian */
        .table-container {
            background: #ffffff;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(251, 111, 146, 0.08);
            border: 1px solid #ffe5ec;
        }
        .table thead th {
            background-color: #fff0f5;
            color: #831843;
            font-weight: 600;
            border-bottom: 2px solid #ffb3c6;
            letter-spacing: 0.5px;
        }
        .table tbody td {
            vertical-align: middle;
            color: #555;
            border-bottom: 1px solid #f1f5f9;
        }
        /* Badge Status yang lebih membulat */
        .badge {
            padding: 0.5em 0.8em;
            border-radius: 50px;
            font-weight: 500;
        }
        /* Tombol Aksi */
        .btn-sm {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.4rem 0.8rem;
        }
    </style>
</head>
<body>

<div class="admin-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-0 text-dark">Dashboard <span style="color: #fb6f92;">Admin</span></h3>
        <small class="text-muted">Kelola pendaftaran mitra reseller Anda di sini.</small>
    </div>
    <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">🌍 Lihat Web Publik</a>
</div>

<div class="container-fluid px-4 px-md-5 mb-5">
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-center">
                    <tr>
                        <th class="rounded-start">No</th>
                        <th>Kode Daftar</th>
                        <th>Nama Lengkap</th>
                        <th>Nama Toko</th>
                        <th>WhatsApp</th>
                        <th>Waktu Daftar</th>
                        <th>Status</th>
                        <th class="rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // 1. Panggil koneksi PDO
                    require 'koneksi.php';

                    // 2. Buat query READ
                    $query = "SELECT * FROM reseller_baju ORDER BY id DESC";
                    
                    try {
                        $stmt = $pdo->query($query);
                        $no = 1;

                        if ($stmt->rowCount() == 0) {
                            echo "<tr><td colspan='8' class='text-center py-5 text-muted'>Belum ada pendaftar nih. Bagikan link webmu yuk!</td></tr>";
                        }

                        // 3. Looping data
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            
                            // Pewarnaan Badge Kekinian
                            $warna_badge = 'bg-warning-subtle text-warning-emphasis'; 
                            if ($row['status_pendaftaran'] == 'Diterima') $warna_badge = 'bg-success-subtle text-success-emphasis';
                            if ($row['status_pendaftaran'] == 'Ditolak') $warna_badge = 'bg-danger-subtle text-danger-emphasis';
                            
                            ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($row['kode_pendaftaran']) ?></span>
                                </td>
                                <td class="fw-medium"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                <td><?= htmlspecialchars($row['nama_toko']) ?></td>
                                <td class="text-center">
                                    <a href="https://wa.me/<?= htmlspecialchars($row['no_wa']) ?>" target="_blank" class="text-decoration-none text-success fw-medium">
                                        📱 <?= htmlspecialchars($row['no_wa']) ?>
                                    </a>
                                </td>
                                <td class="text-center small text-muted"><?= date('d/m/Y H:i', strtotime($row['waktu_daftar'])) ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $warna_badge ?>"><?= $row['status_pendaftaran'] ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm" role="group">
                                        <a href="aksi_admin.php?id=<?= $row['id'] ?>&aksi=terima" class="btn btn-sm btn-success">Terima</a>
                                        <a href="aksi_admin.php?id=<?= $row['id'] ?>&aksi=tolak" class="btn btn-sm btn-warning">Tolak</a>
                                        <a href="aksi_admin.php?id=<?= $row['id'] ?>&aksi=hapus" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data pendaftar ini selamanya?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } catch (PDOException $e) {
                        echo "<tr><td colspan='8' class='text-center text-danger'>Gagal mengambil data: " . $e->getMessage() . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>