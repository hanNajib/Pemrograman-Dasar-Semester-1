<?php 

$tugas = 90;
$uts = 95;
$uas = 95;

$nilaiAkhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.3);

echo "Nilai Tugas: " .  $tugas . "</br>";
echo "Nilai UTS: " .  $uts . "</br>";
echo "Nilai UAS: " .  $uas . "</br>";
echo "Nilai Akhir: " .  $nilaiAkhir . "</br>";

var_dump($nilaiAkhir >= 75);