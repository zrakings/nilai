<?php
require('fpdf.php');
include 'koneksi_ezra.php';

$nis      = $_GET['nis'] ?? '';
$semester = $_GET['semester'] ?? '';
$tahun    = $_GET['tahun'] ?? '';

// Query nilai sesuai filter nis, semester, tahun
$query = mysqli_query($koneksiezra, "
    SELECT siswa_ezra.nama AS nama_siswa, siswa_ezra.nis,
           mapel_ezra.nama_mapel, nilai_ezra.nilai_tugas,
           nilai_ezra.nilai_uts, nilai_ezra.nilai_uas,
           nilai_ezra.deskripsi, nilai_ezra.semester, nilai_ezra.tahun_ajaran
    FROM nilai_ezra
    JOIN siswa_ezra ON nilai_ezra.nis = siswa_ezra.nis
    JOIN mapel_ezra ON nilai_ezra.id_mapel = mapel_ezra.id_mapel
    WHERE siswa_ezra.nis = '$nis'
      AND nilai_ezra.semester = '$semester'
      AND nilai_ezra.tahun_ajaran = '$tahun'
    ORDER BY mapel_ezra.nama_mapel
");

$data_header = mysqli_fetch_assoc($query);

if(!$data_header){
    die("Data tidak ditemukan untuk semester $semester dan tahun ajaran $tahun.");
}

// Ambil absensi
$absensi_query = mysqli_query($koneksiezra, "
    SELECT sakit, izin, alfa 
    FROM absensi_ezra 
    WHERE nis = '$nis'
");
$absensi = mysqli_fetch_assoc($absensi_query);
if(!$absensi) $absensi = ['sakit'=>0,'izin'=>0,'alfa'=>0];

// Buat PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'LAPORAN NILAI SISWA',0,1,'C');
$pdf->Ln(5);

// Header data siswa
$pdf->SetFont('Arial','',11);
$pdf->Cell(50,8,'Nama Siswa',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(55,8,$data_header['nama_siswa'],0,0);

$pdf->Cell(30,8,'Semester',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,($data_header['semester']==1?'Ganjil':'Genap'),0,1);

$pdf->Cell(50,8,'NIS',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(55,8,$data_header['nis'],0,0);

$pdf->Cell(30,8,'Tahun Ajaran',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$data_header['tahun_ajaran'],0,1);

$pdf->Ln(6);

// Tabel nilai
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(60,8,'Mata Pelajaran',1,0,'C',true);
$pdf->Cell(40,8,'Nilai Akhir',1,0,'C',true);
$pdf->Cell(90,8,'Deskripsi',1,1,'C',true);

$pdf->SetFont('Arial','',11);
mysqli_data_seek($query,0);
while($data = mysqli_fetch_assoc($query)){
    $rata = number_format(($data['nilai_tugas']+$data['nilai_uts']+$data['nilai_uas'])/3,2);
    $pdf->Cell(60,8,$data['nama_mapel'],1);
    $pdf->Cell(40,8,$rata,1,0,'C');
    $pdf->Cell(90,8,$data['deskripsi'],1,1);
}

// Absensi
$pdf->Ln(8);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,'Rekap Absensi',0,1);
$pdf->SetFont('Arial','',11);
$pdf->Cell(40,8,'Sakit',1,0,'C');
$pdf->Cell(40,8,'Izin',1,0,'C');
$pdf->Cell(40,8,'Alfa',1,1,'C');
$pdf->Cell(40,8,$absensi['sakit'],1,0,'C');
$pdf->Cell(40,8,$absensi['izin'],1,0,'C');
$pdf->Cell(40,8,$absensi['alfa'],1,1,'C');

// Tanggal & tanda tangan
$pdf->Ln(30);
$pdf->Cell(130);
$pdf->Cell(60,6,'Cimahi, '.date('d M Y'),0,1,'C');
$pdf->Ln(18);
$pdf->Cell(130);
$pdf->SetFont('Arial','BU',11);
$pdf->Cell(60,6,'Ezra, S.Pd',0,1,'C');

$pdf->Output('I','Laporan_Nilai_Semester.pdf');
?>
