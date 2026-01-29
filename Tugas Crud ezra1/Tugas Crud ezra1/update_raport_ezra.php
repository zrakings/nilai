<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        input[type="text"], input[type="number"] {
            padding: 7px 10px;
            width: 95%;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 15px;
            background: #fafafa;
            transition: border-color 0.2s;
        }
        select {
            padding: 7px 10px;
            width: 103%;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 15px;
            background: #fafafa;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus, input[type="number"]:focus, select:focus {
            border-color: #4CAF50;
            outline: none;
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
    <?php
        include 'koneksi_ezra.php';
        $nilai = $_GET['id_nilai'];
        $datanilai = mysqli_query($koneksiezra, "SELECT * FROM nilai_ezra WHERE id_nilai='$nilai'");
        $datasiswa = mysqli_query($koneksiezra, "SELECT * FROM siswa_ezra");
        $datamapel = mysqli_query($koneksiezra, "SELECT * FROM mapel_ezra");
        while ($dn = mysqli_fetch_array($datanilai)) {
    ?>
    <form action="" method="POST">
        <table>
            <tr>
                <h2>Edit Data Nilai</h2>
            </tr>
            <tr>
                <td>ID Nilai:</td>
                <td> <input readonly type="number" name="id_nilaiezra" value="<?php echo $dn['id_nilai']?>" required></td>
            </tr>
            <tr>
                <td>Nis:</td>
                <td>
                    <select name="nisezra" required>
                        <option value="">> > > Pilih Siswa < < <</option>
                        <?php 
                        mysqli_data_seek($datasiswa, 0);
                        while($ds = mysqli_fetch_array($datasiswa)) { 
                            $selected = ($ds['nis'] == $dn['nis']) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $ds['nis']; ?>" <?php echo $selected; ?>>
                                <?php echo $ds['nama']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>ID Mapel:</td>
                <td>
                    <select name="mapelezra" required>
                        <option value="">-- Pilih Guru --</option>
                        <?php 
                        mysqli_data_seek($datamapel, 0);
                        while($dm = mysqli_fetch_array($datamapel)) { 
                            $selected = ($dm['id_mapel'] == $dn['id_mapel']) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $dm['id_mapel']; ?>" <?php echo $selected; ?>>
                                <?php echo $dm['nama_mapel']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nilai Tugas:</td>
                <td><input type="number" name="tugasezra" placeholder="Masukan Nilai Tugas" value="<?php echo $dn['nilai_tugas']?>" required></td>
            </tr>
            <tr>
                <td>Nilai UTS:</td>
                <td><input type="number" name="utsezra" placeholder="Masukkan Nilai UTS" value="<?php echo $dn['nilai_uts']?>" required></td>
            </tr>
            <tr>
                <td>Nilai UAS:</td>
                <td><input type="number" name="uasezra" placeholder="Masukkan Nilai UAS" value="<?php echo $dn['nilai_uas']?>" required></td>
            </tr>
            <tr>
                <td>Deskripsi:</td>
                <td><input type="text" name="deskezra" placeholder="Masukkan Deskripsi" value="<?php echo $dn['deskripsi']?>" required></td>
            </tr>
            <tr>
                <td>Semester:</td>
                <td><input type="text" name="semesterezra" placeholder="Masukkan Semester" value="<?php echo $dn['semester']?>" required></td>
            </tr>
            <tr>
                <td>Tahun Ajaran:</td>
                <td>
                    <select name="taezra" required>
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        <?php
                        $taezra = ["2024","2025","2026"];
                        for ($i = 0; $i < count($taezra); $i++) {
                            $tahun = $taezra[$i];
                            $selected = ($dn['tahun_ajaran'] == $tahun) ? 'selected' : '';
                            echo "<option value= '$tahun' $selected>$tahun</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
        </table>
            <button type="submit" name="ezraupdate">Update</button><br>
            <a href="read_raport_ezra.php">&larr; kembali ke daftar nilai</a>
        
    </form>
    <?php
        }
    ?>
    </div>
    </center>
    <?php 
        include 'koneksi_ezra.php';
        if (isset($_POST['ezraupdate'])) {
            $id_nilaiezra = $_POST['id_nilaiezra'];
            $nisezra = $_POST['nisezra'];
            $id_mapelezra = $_POST['mapelezra'];
            $tugasezra = $_POST['tugasezra'];
            $utsezra = $_POST['utsezra'];
            $uasezra = $_POST['uasezra'];
            $deskezra = $_POST['deskezra'];
            $semesterezra = $_POST['semesterezra'];
            $taezra = $_POST['taezra'];


            $updateezra = "UPDATE nilai_ezra SET id_nilai='$id_nilaiezra', nis='$nisezra', id_mapel='$id_mapelezra', nilai_tugas='$tugasezra', nilai_uts='$utsezra', nilai_uas='$uasezra', deskripsi='$deskezra',semester='$semesterezra',tahun_ajaran='$taezra'
                WHERE id_nilai='$id_nilaiezra'";
            if (mysqli_query($koneksiezra, $updateezra)) {
                echo "<script>alert('Data Berhasil Diupdate!');
                    window.location='read_raport_ezra.php';</script>";
            }
            exit;
        }
    ?>
</body>
</html>
