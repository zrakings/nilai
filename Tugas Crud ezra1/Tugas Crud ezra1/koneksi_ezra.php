<?php
$koneksiezra = mysqli_connect("localhost", "root", "", "db_raport_ezra");

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
}
?>