<?php
$host     = "localhost";
$user     = "root";
$password = "root";
$database = "laundry_c";
$port     = 88889;

$koneksi = mysqli_connect($host, $user, $password, $database, $port);

// if (!$koneksi) {
//     die("Koneksi gagal: " . mysqli_connect_error());
// }
// echo "Koneksi berhasil!";
// ?>