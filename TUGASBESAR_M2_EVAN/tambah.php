<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$no_telp = $_POST['no_telp'];
$alamat = $_POST['alamat'];
$catatan_khusus = $_POST['catatan_khusus'];

mysqli_query($koneksi, "INSERT INTO pelanggan (nama, no_telp, alamat, catatan_khusus) VALUES ('$nama', '$no_telp', '$alamat', '$catatan_khusus')");

header("Location: index.php");
?>