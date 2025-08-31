<?php
include "koneksi-db.php";

$nim = $_POST['nim'];
$nama = $_POST['nama_lengkap'];
$jk = $_POST['jenis_kelamin'];
$tgl = $_POST['tanggal_lahir'];

$query = "UPDATE biodata SET nama_lengkap='$nama', jenis_kelamin='$jk', tanggal_lahir='$tgl' WHERE nim='$nim'";
$result = mysqli_query($koneksi, $query);

if ($result) {
    header("Location: list-biodata.php");
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>
