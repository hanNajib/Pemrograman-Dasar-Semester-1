<?php
// File: data_mahasiswa.php

$nama = "Aqeela";
$nim = "010708270607";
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
