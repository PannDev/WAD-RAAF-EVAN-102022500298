<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id = '$id'");

// Balik lagi ke halaman utama
header("Location: index.php");
?>