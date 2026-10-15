<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "UPDATE FROM pelanggan WHERE id = $GET['$id']");

header("Location: index.php");