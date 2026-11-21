<?php 
$nama = "Ahmad Royhan Najib";
$nim = "E41260816";
$prodi = "Teknik Informatika";
$umur = 18;
$ipk = 3.75;
$aktif = true;

echo "<h2>Data Mahasiswa</h2>";
echo "Nama: " . $nama . "<br>";
echo "NIM: " . $nim . "<br>";
echo "Program Studi: " . $prodi . "<br>";
echo "Umur: " . $umur . " tahun<br>";
echo "IPK: " . $ipk . "<br>";
echo "Status: " . ($aktif ? "Aktif" : "Tidak Aktif");


echo "<h3>Tipe Data</h3>";
var_dump($nama);
echo "<br>";
var_dump($prodi);
echo "<br>";
var_dump($umur);
echo "<br>";
var_dump($ipk);