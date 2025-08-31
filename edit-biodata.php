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
    <title>Edit Mahasiswa</title>
</head>
<body>
    <div style="background:#333; padding:10px;">
        <a href="biodata.php" style="color:white; margin-right:15px; text-decoration:none;">Form POST</a>
        <a href="biodata-db.php" style="color:white; margin-right:15px; text-decoration:none;">Tambah Mahasiswa</a>
        <a href="list-biodata.php" style="color:white; margin-right:15px; text-decoration:none;">List Mahasiswa</a>
    </div>
    
    <h2>Edit Biodata Mahasiswa</h2>
    <form method="post" action="update-biodata.php">
        <input type="hidden" name="nim" value="<?php echo $d['nim']; ?>">

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" value="<?php echo $d['nama_lengkap']; ?>" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="L" <?php if($d['jenis_kelamin']=="L") echo "selected"; ?>>Laki-laki</option>
            <option value="P" <?php if($d['jenis_kelamin']=="P") echo "selected"; ?>>Perempuan</option>
        </select><br><br>

        <label>Tanggal Lahir:</label><br>
        <input type="date" name="tanggal_lahir" value="<?php echo $d['tanggal_lahir']; ?>" required><br><br>

        <a href="list-biodata.php"><button>Kembali</button></a>
        <input type="submit" value="Update">
        
    </form>
</body>
</html>
