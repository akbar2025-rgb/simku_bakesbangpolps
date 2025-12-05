<?php 
include '../koneksi.php';
$nama  = $_POST['nama'];
$pemilik  = $_POST['pemilik'];
$nomor  = $_POST['nomor'];
$saldo  = $_POST['saldo'];

// Gunakan query dengan nama kolom eksplisit
mysqli_query($koneksi, "INSERT INTO bank (bank_nama, bank_pemilik, bank_nomor, bank_saldo) VALUES ('$nama','$pemilik','$nomor','$saldo')");

header("location:bank.php");
?>