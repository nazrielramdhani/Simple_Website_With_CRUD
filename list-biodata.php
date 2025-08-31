<?php include "koneksi-db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>List Biodata Mahasiswa</title>
</head>
<body>
    <div style="background:#333; padding:10px;">
        <a href="biodata.php" style="color:white; margin-right:15px; text-decoration:none;">Form POST</a>
        <a href="biodata-db.php" style="color:white; margin-right:15px; text-decoration:none;">Tambah Mahasiswa</a>
        <a href="list-biodata.php" style="color:white; margin-right:15px; text-decoration:none;">List Mahasiswa</a>
    </div>
    
    <h2>List Biodata Mahasiswa</h2>

    <!-- Form Pencarian -->
    <form method="get" action="">
        <input type="text" name="cari" placeholder="Cari NIM atau Nama..." value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
        <input type="submit" value="Cari">
        <a href="list-biodata.php"><button type="button">Reset</button></a>
    </form>
    <br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        if (isset($_GET['cari']) && $_GET['cari'] != '') {
            $cari = $_GET['cari'];
            $data = mysqli_query($koneksi, "SELECT * FROM biodata WHERE nim LIKE '%$cari%' OR nama_lengkap LIKE '%$cari%'");
        } else {
            $data = mysqli_query($koneksi, "SELECT * FROM biodata");
        }

        while ($d = mysqli_fetch_array($data)) {
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".$d['nim']."</td>";
            echo "<td>".$d['nama_lengkap']."</td>";
            echo "<td>".$d['jenis_kelamin']."</td>";
            echo "<td>".$d['tanggal_lahir']."</td>";
            echo "<td>
                <a href='detail-biodata.php?nim=".$d['nim']."'>Detail</a> | 
                <a href='edit-biodata.php?nim=".$d['nim']."'>Edit</a> | 
                <a href='hapus-biodata.php?nim=".$d['nim']."' onclick=\"return confirm('Yakin hapus data?')\">Hapus</a>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
