<?php
include 'koneksi.php';

// Tangkap ID dari URL
$id = $_GET['id'];

// Eksekusi query untuk hapus data berdasarkan ID
mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id = '$id'");

// Balik lagi ke halaman utama
header("Location: index.php");
?>