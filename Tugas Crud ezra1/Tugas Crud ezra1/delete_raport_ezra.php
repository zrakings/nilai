<?php 
include 'koneksi_ezra.php';
$nilai = $_GET['id_nilai'];
mysqli_query($koneksiezra, "DELETE FROM nilai_ezra WHERE id_nilai='$nilai'");

echo "<script>alert('Data Berhasil Dihapus!');window.location='read_raport_ezra.php';</script>";
?>