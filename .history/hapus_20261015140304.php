<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, " FROM pelanggan WHERE id = '$id'");

header("Location: index.php");
?>