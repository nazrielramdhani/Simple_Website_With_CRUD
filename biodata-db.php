<?php include "koneksi-db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
</head>
<body>
    <div style="background:#333; padding:10px;">
        <a href="biodata.php" style="color:white; margin-right:15px; text-decoration:none;">Form POST</a>
        <a href="biodata-db.php" style="color:white; margin-right:15px; text-decoration:none;">Tambah Mahasiswa</a>
        <a href="list-biodata.php" style="color:white; margin-right:15px; text-decoration:none;">List Mahasiswa</a>
    </div>
        
    <h2>Form Input Biodata Mahasiswa</h2>
    <form method="post" action="">
        <label>NIM:</label><br>
        <input type="text" name="nim" required><br><br>

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>

        <label>Tanggal Lahir:</label><br>
        <input type="date" name="tanggal_lahir" required><br><br>

        <input type="submit" name="simpan" value="Simpan">
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nim = $_POST['nim'];
        $nama = $_POST['nama_lengkap'];
        $jk = $_POST['jenis_kelamin'];
        $tgl = $_POST['tanggal_lahir'];

        $query = "INSERT INTO biodata (nim, nama_lengkap, jenis_kelamin, tanggal_lahir) 
                  VALUES ('$nim', '$nama', '$jk', '$tgl')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<p style='color:green;'>Data berhasil disimpan.</p>";
        } else {
            echo "<p style='color:red;'>Gagal simpan data: " . mysqli_error($koneksi) . "</p>";
        }
    }
    ?>
</body>
</html>
