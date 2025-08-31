<!DOCTYPE html>
<html>

<head>
    <title>Form Biodata Mahasiswa</title>
</head>

<body>
    <div style="background:#333; padding:10px;">
        <a href="biodata.php" style="color:white; margin-right:15px; text-decoration:none;">Form POST</a>
        <a href="biodata-db.php" style="color:white; margin-right:15px; text-decoration:none;">Tambah Mahasiswa</a>
        <a href="list-biodata.php" style="color:white; margin-right:15px; text-decoration:none;">List Mahasiswa</a>
    </div>
        
    <h2>Form Biodata Mahasiswa</h2>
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

        <input type="submit" value="Kirim">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<h3>Data yang Anda input:</h3>";
        echo "NIM: " . $_POST['nim'] . "<br>";
        echo "Nama Lengkap: " . $_POST['nama_lengkap'] . "<br>";
        echo "Jenis Kelamin: " . $_POST['jenis_kelamin'] . "<br>";
        echo "Tanggal Lahir: " . $_POST['tanggal_lahir'] . "<br>";
    }
    ?>
</body>

</html>