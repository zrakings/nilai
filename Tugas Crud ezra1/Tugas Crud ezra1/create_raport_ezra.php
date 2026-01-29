<?php
include 'koneksi_ezra.php';

$query = mysqli_query($koneksiezra, "SELECT id_nilai FROM nilai_ezra ORDER BY id_nilai DESC LIMIT 1");
$dataezra = mysqli_fetch_assoc($query);

if ($dataezra) {
    $no = (int) substr($dataezra['id_nilai'], 2) + 1;
} else {
    $no = 1;
}
$id_nilaiezra = "NP" . str_pad($no, 3, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
        }
        .container {
            margin: 40px auto;
            width: 400px;
            background: #fff;
            padding: 30px 25px 20px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        h2 {
            margin-bottom: 18px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: none;
            box-shadow: none;
        }
        td {
            padding: 8px 0;
            vertical-align: top;
        }
        input[type="number"], [type="text"]{
            padding: 7px 10px;
            width: 95%;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 15px;
            background: #fafafa;
            transition: border-color 0.2s;
        }
        select {
            padding:7px 10px;
            border: 1px solid #ccc;
            width: 103%;
            border-radius: 4px;
            font-size: 15px;
            background: #fafafa;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus, select:focus {
            border-color: #4CAF50;
            outline: none;
        }
        .jk {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        input[type="radio"] {
            margin-left: 6px;
        }
        button {
            margin-top: 18px;
            padding: 10px 22px;
            background-color:rgb(108, 124, 109);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
            transition: background 0.2s;
        }
        button:hover {
            background-color:rgb(156, 156, 156);
        }
        a {
            display: inline-block;
            margin-top: 12px;
            color:rgb(78, 70, 70);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }
        a:hover {
            color: rgb(78, 70, 70);
            text-decoration: underline;
        }
    </style>
</head>
<body>

<center>
<div class="container">
<form method="POST">

<input type="hidden" name="id_nilaiezra" value="<?= $id_nilaiezra ?>">

<h2>Tambah Data Nilai</h2>

<table width="100%">
<tr>
<td>NIS</td>
<td>
<select name="nisezra" required>
<option value="">-- Pilih Siswa --</option>
<?php
$datasiswa = mysqli_query($koneksiezra, "SELECT * FROM siswa_ezra");
while ($s = mysqli_fetch_array($datasiswa)) {
    echo "<option value='{$s['nis']}'>{$s['nama']}</option>";
}
?>
</select>
</td>
</tr>

<tr>
<td>Mapel</td>
<td>
<select name="id_mapelezra" required>
<option value="">-- Pilih Mapel --</option>
<?php
$datamapel = mysqli_query($koneksiezra, "SELECT * FROM mapel_ezra");
while ($m = mysqli_fetch_array($datamapel)) {
    echo "<option value='{$m['id_mapel']}'>{$m['nama_mapel']}</option>";
}
?>
</select>
</td>
</tr>

<tr><td>Nilai Tugas</td><td><input type="number" name="tugasezra" required></td></tr>
<tr><td>Nilai UTS</td><td><input type="number" name="utsezra" required></td></tr>
<tr><td>Nilai UAS</td><td><input type="number" name="uasezra" required></td></tr>
<tr><td>Deskripsi</td><td><input type="text" name="deskezra" required></td></tr>

<tr>
<td>Semester</td>
<td>
<select name="semesterezra">
<option value="1">1</option>
<option value="2">2</option>
</select>
</td>
</tr>

<tr>
<td>Tahun Ajaran</td>
<td>
<select name="taezra">
<option value="2024">2024</option>
<option value="2025">2025</option>
<option value="2026">2026</option>
</select>
</td>
</tr>

</table>

<button type="submit" name="ezrasimpan">Simpan</button><br>
<a href="read_raport_ezra.php">← Kembali</a>

</form>
</div>
</center>

<?php

if (isset($_POST['ezrasimpan'])) {

    $id_nilaiezra   = $_POST['id_nilaiezra'];
    $nisezra        = $_POST['nisezra'];
    $id_mapelezra   = $_POST['id_mapelezra'];
    $tugas          = $_POST['tugasezra'];
    $uts            = $_POST['utsezra'];
    $uas            = $_POST['uasezra'];
    $desk           = $_POST['deskezra'];
    $semester       = $_POST['semesterezra'];
    $tahun          = $_POST['taezra'];

    $sql = "INSERT INTO nilai_ezra 
    (id_nilai, nis, id_mapel, nilai_tugas, nilai_uts, nilai_uas, deskripsi, semester, tahun_ajaran)
    VALUES
    ('$id_nilaiezra','$nisezra','$id_mapelezra','$tugas','$uts','$uas','$desk','$semester','$tahun')";

    if (mysqli_query($koneksiezra, $sql)) {
        echo "<script>alert('Data berhasil disimpan');location='read_raport_ezra.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>

</body>
</html>
