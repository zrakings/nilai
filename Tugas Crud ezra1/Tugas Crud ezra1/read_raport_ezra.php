<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Nilai Rapot</title>
    <style>
        table { border-collapse: collapse; width: 90%; }
        th, td { border: 1px solid #888; padding: 8px 12px; }
        th { background: rgb(2,94,148); color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        button {
            padding: 8px 14px;
            background: rgb(108,124,109);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background: rgb(156,156,156); }
        .edit {
            background: rgb(108,124,109);
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .hapus {
            background: rgb(156,156,156);
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<center>
<h2>Daftar Data Nilai Rapot</h2>

<?php
include 'koneksi_ezra.php';

$id_kelas = $_GET['id_kelas'] ?? '';
$semester = $_GET['semester'] ?? '';
$tahun    = $_GET['tahun'] ?? '';
?>

<form method="GET" style="margin-bottom:15px;">
    Kelas :
    <select name="id_kelas">
        <option value="">-- Semua Kelas --</option>
        <?php
        $qkelas = mysqli_query($koneksiezra, "SELECT * FROM kelas_ezra ORDER BY nama_kelas");
        while($k = mysqli_fetch_assoc($qkelas)){
            $sel = ($id_kelas == $k['id_kelas']) ? 'selected' : '';
            echo "<option value='{$k['id_kelas']}' $sel>{$k['nama_kelas']}</option>";
        }
        ?>
    </select>

    Semester :
    <select name="semester">
        <option value="">-- Semua --</option>
        <option value="1" <?=($semester=='1')?'selected':''?>>Ganjil</option>
        <option value="2" <?=($semester=='2')?'selected':''?>>Genap</option>
    </select>

    Tahun Ajaran :
    <select name="tahun">
        <option value="">-- Semua --</option>
        <option value="2024" <?=($tahun=='2024')?'selected':''?>>2024</option>
        <option value="2025" <?=($tahun=='2025')?'selected':''?>>2025</option>
        <option value="2026" <?=($tahun=='2026')?'selected':''?>>2026</option>
    </select>

    <button type="submit">Filter</button>
</form>

<?php
// Bangun kondisi WHERE
$where = [];
if($id_kelas != '') $where[] = "siswa_ezra.id_kelas = '$id_kelas'";
if($semester != '') $where[] = "nilai_ezra.semester = '$semester'";
if($tahun != '') $where[] = "nilai_ezra.tahun_ajaran = '$tahun'";
$where_sql = !empty($where) ? 'WHERE '.implode(' AND ', $where) : '';

// Query nilai
$datanilai = mysqli_query($koneksiezra, "
    SELECT nilai_ezra.id_nilai,
           siswa_ezra.nis,
           siswa_ezra.nama AS nama_siswa,
           kelas_ezra.nama_kelas,
           mapel_ezra.nama_mapel,
           nilai_ezra.nilai_tugas,
           nilai_ezra.nilai_uts,
           nilai_ezra.nilai_uas,
           nilai_ezra.deskripsi,
           nilai_ezra.semester,
           nilai_ezra.tahun_ajaran
    FROM nilai_ezra
    JOIN siswa_ezra ON nilai_ezra.nis = siswa_ezra.nis
    JOIN kelas_ezra ON siswa_ezra.id_kelas = kelas_ezra.id_kelas
    JOIN mapel_ezra ON nilai_ezra.id_mapel = mapel_ezra.id_mapel
    $where_sql
    ORDER BY kelas_ezra.nama_kelas, siswa_ezra.nama, mapel_ezra.nama_mapel
");
?>

<table>
<tr>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Mapel</th>
    <th>Tugas</th>
    <th>UTS</th>
    <th>UAS</th>
    <th>Nilai Akhir</th>
    <th>Deskripsi</th>
    <th>Semester</th>
    <th>Tahun</th>
    <th>Aksi</th>
</tr>

<?php while($dn = mysqli_fetch_assoc($datanilai)): 
    $rata = number_format(($dn['nilai_tugas'] + $dn['nilai_uts'] + $dn['nilai_uas']) / 3, 2);
?>
<tr>
    <td><?= $dn['nama_siswa']; ?></td>
    <td><?= $dn['nama_kelas']; ?></td>
    <td><?= $dn['nama_mapel']; ?></td>
    <td><?= $dn['nilai_tugas']; ?></td>
    <td><?= $dn['nilai_uts']; ?></td>
    <td><?= $dn['nilai_uas']; ?></td>
    <td style="color:red"><?= $rata; ?></td>
    <td><?= $dn['deskripsi']; ?></td>
    <td><?= ($dn['semester']==1)?'Ganjil':'Genap'; ?></td>
    <td><?= $dn['tahun_ajaran']; ?></td>
    <td>
        <a class="edit" href="update_raport_ezra.php?id_nilai=<?= $dn['id_nilai']; ?>">EDIT</a><br><br>
        <!-- Link CETAK sekarang kirim juga semester & tahun -->
        <a class="edit" href="cetak_ezra.php?nis=<?= $dn['nis']; ?>&semester=<?= $dn['semester']; ?>&tahun=<?= $dn['tahun_ajaran']; ?>">CETAK</a><br><br>
        <a class="hapus"
           href="delete_raport_ezra.php?id_nilai=<?= $dn['id_nilai']; ?>"
           onclick="return confirm('Yakin ingin menghapus data ini?')">
           HAPUS
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="create_raport_ezra.php">
    <button>+ Nilai Baru</button>
</a>

</center>
</body>
</html>
