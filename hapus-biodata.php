<?php
include "koneksi-db.php";

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    mysqli_query($koneksi, "DELETE FROM biodata WHERE nim='$nim'");
}

header("Location: list-biodata.php");
?>
