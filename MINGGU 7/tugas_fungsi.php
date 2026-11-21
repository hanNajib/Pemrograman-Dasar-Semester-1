<?php
function hitungNilaiAkhir($tugas, $uts, $uas)
{
    return ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
}

function tentukanGrade($nilaiAkhir)
{
    if ($nilaiAkhir >= 90 && $nilaiAkhir <= 100) {
        return 'A';
    } elseif ($nilaiAkhir >= 80) {
        return 'B';
    } elseif ($nilaiAkhir >= 70) {
        return 'C';
    } elseif ($nilaiAkhir >= 60) {
        return 'D';
    } else {
        return 'E';
    }
}

function tentukanStatus($nilaiAkhir)
{
    if ($nilaiAkhir >= 75) {
        return 'Lulus';
    } else {
        return 'Tidak Lulus';
    }
}

function tampilkanHasil($nama, $tugas, $uts, $uas, $nilaiAkhir, $grade, $status)
{
    echo "Nama : " . $nama . "<br>";
    echo "Nilai Tugas: " . $tugas . "<br>";
    echo "Nilai UTS: " . $uts . "<br>";
    echo "Nilai UAS: " . $uas . "<br>";
    echo "Nilai Akhir: " . number_format($nilaiAkhir, 2) . "<br>";
    echo "Grade: " . $grade . "<br>";
    echo "Status: " . $status . "<br>";
    echo "----------------------------------------<br>";
}

$mahasiswa = [
    [
        'nama'  => 'Ahmad Royhan',
        'tugas' => 85,
        'uts'   => 80,
        'uas'   => 90
    ],
    [
        'nama'  => 'Alviana Nur',
        'tugas' => 70,
        'uts'   => 65,
        'uas'   => 75
    ],
    [
        'nama'  => 'Cendekia Mafaza',
        'tugas' => 95,
        'uts'   => 90,
        'uas'   => 92
    ]
];

echo "PENGOLAHAN NILAI MAHASISWA<br>";
echo "========================================<br>";

foreach ($mahasiswa as $mhs) {
    $nilaiAkhir = hitungNilaiAkhir($mhs['tugas'], $mhs['uts'], $mhs['uas']);
    $grade      = tentukanGrade($nilaiAkhir);
    $status     = tentukanStatus($nilaiAkhir);

    tampilkanHasil(
        $mhs['nama'],
        $mhs['tugas'],
        $mhs['uts'],
        $mhs['uas'],
        $nilaiAkhir,
        $grade,
        $status
    );
}
