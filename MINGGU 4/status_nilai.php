<?php
$nilai = 90;

echo "Nilai: $nilai</br>";

if ($nilai >= 90) {
    echo "Grade: A </br>";
} else if ($nilai >= 80) {
    echo "Grade: B </br>";
} else if($nilai >= 70) {
    echo "Grade: C </br>";
}  else if($nilai >= 60) {
    echo "Grade: D </br>";
} else {
    echo "Grade: E </br>";
}

if ($nilai >= 75) {
    echo "Status: Lulus";
} else {
    echo "Status: Tidak Lulus";
}
