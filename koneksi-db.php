<?php
$host = "localhost";
$user = "root"; // default user XAMPP
$pass = "";     // default password XAMPP kosong
$db   = "mahasiswa";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
