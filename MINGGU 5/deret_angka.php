<?php
$i = 1;
$j = 10;

echo "<br> Perulangan while <br>";

while($i <= 10) {
    $keterangan = ($i % 2 == 0) ? "Genap" : "Ganjil";
    echo "$i = $keterangan <br>";
    $i++;
}

echo "<br> Perulangan Do While <br>";

do{
    $keterangan = ($j % 2 == 0) ? "Genap" : "Ganjil";
    echo "$j = $keterangan <br>";
    $j--;
} while($j >= 1);


