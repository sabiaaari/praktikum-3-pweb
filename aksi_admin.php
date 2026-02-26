<?php
// 1. Panggil koneksi database
include 'koneksi.php';

//2. Cek apakah ada data 'id' dan 'aksi' yg dikirim lewat URL (Method GET)
if (isset($_GET['id']) && isset($_GET['aksi'])) {
    //Menangkap data
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];

    try {
        //3. Logika untuk masing tombol(UPDATE&DELETE)
        if ($aksi == 'terima') {
            //QUERY UPDATE status menjadi diterima
            $query = "UPDATE reseller_baju SET status_pendaftaran = 'Diterima' WHERE id = :id";
            $stmt =$pdo->prepare($query);
            $stmt->execute([':id' => $id]);

        } elseif ($aksi == 'tolak') {
            //Query UPDATE status menjadi ditolak
            $query = "UPDATE reseller_baju SET status_pendaftaran = 'Ditolak' WHERE id = :id";
            $stmt =$pdo->prepare($query);
            $stmt->execute([':id' => $id]);
 
        } elseif ($aksi == 'hapus') {
            $query = "DELETE FROM reseller_baju WHERE id = :id";
            $stmt = $pdo->prepare($query);
            $stmt->execute([':id' => $id]);
        }
        //4. Setelah eksekusi nerhasil, langsung lempar ke halaman admin 
        header ("Location: admin.php");
        exit(); // Hentikan script agar tidak lanjut memuat hal lain

    } catch (PDOException $e) {
     //Jika ada error pada query
     echo "Gagal memproses aksi: " . $e->getMessage();
     echo "<br><a href='admin.php'>Kembali ke Admin</a>";
    }
    } else {
    // Jika file ini diakses langsung tanpa lewat tombol di admin.php
    echo "Akses tidak valid. Anda harus memilih aksi dari halaman Dashboard Admin.";
}
?>