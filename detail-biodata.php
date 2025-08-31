<?php
include "koneksi-db.php";

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    $data = mysqli_query($koneksi, "SELECT * FROM biodata WHERE nim='$nim'");
    $d = mysqli_fetch_array($data);
} else {
    die("NIM tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Detail Mahasiswa</title>
</head>

<body>
    <div style="background:#333; padding:10px;">
        <a href="biodata.php" style="color:white; margin-right:15px; text-decoration:none;">Form POST</a>
        <a href="biodata-db.php" style="color:white; margin-right:15px; text-decoration:none;">Tambah Mahasiswa</a>
        <a href="list-biodata.php" style="color:white; margin-right:15px; text-decoration:none;">List Mahasiswa</a>
    </div>

    <h2>Detail Biodata Mahasiswa</h2>
    <p><strong>NIM:</strong> <?php echo $d['nim']; ?></p>
    <p><strong>Nama Lengkap:</strong> <?php echo $d['nama_lengkap']; ?></p>
    <p><strong>Jenis Kelamin:</strong> <?php echo $d['jenis_kelamin'] == "L" ? "Laki-laki" : "Perempuan"; ?></p>
    <p><strong>Tanggal Lahir:</strong> <?php echo $d['tanggal_lahir']; ?></p>

    <a href="list-biodata.php">Kembali ke List</a>
</body>

</html>