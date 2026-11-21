<?php 
$dataMahasiswa = [
    [
        'nama' => 'Ahmad',
        'nim' => 'E4123456',
        'tugas' => 85,
        'uts' => 90,
        'uas' => 88,
    ],
    [
        'nama' => 'Royhan',
        'nim' => 'E4123457',
        'tugas' => 80,
        'uts' => 85,
        'uas' => 82,
    ],
    [
        'nama' => 'Najib',
        'nim' => 'E4123457',
        'tugas' => 80,
        'uts' => 84,
        'uas' => 82,
    ],
    [
        'nama' => 'Budi',
        'nim' => 'E4123457',
        'tugas' => 89,
        'uts' => 90,
        'uas' => 81,
    ],
    [
        'nama' => 'Siti',
        'nim' => 'E4123457',
        'tugas' => 75,
        'uts' => 87,
        'uas' => 90,
    ],
];

$namaTertinggi = '';
$nilaiMax = -1;

foreach ($dataMahasiswa as $m) {
    $nilaiAkhir = ($m['tugas'] * 0.3) + ($m['uts'] * 0.3) + ($m['uas'] * 0.4);
    if ($nilaiAkhir > $nilaiMax) {
        $nilaiMax = $nilaiAkhir;
        $namaTertinggi = $m['nama'];
    }
}
?>

<p>Jumlah Mahasiswa: <?php echo count($dataMahasiswa); ?></p> 

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Nilai Tugas</th>
            <th>Nilai UTS</th>
            <th>Nilai UAS</th>
            <th>Nilai Akhir</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dataMahasiswa as $mahasiswa): 
            $nilaiAkhir = ($mahasiswa['tugas'] * 0.3) + ($mahasiswa['uts'] * 0.3) + ($mahasiswa['uas'] * 0.4);
        ?>
            <tr>
                <td><?php echo $mahasiswa['nama']; ?></td>
                <td><?php echo $mahasiswa['nim']; ?></td>
                <td><?php echo $mahasiswa['tugas']; ?></td>
                <td><?php echo $mahasiswa['uts']; ?></td>
                <td><?php echo $mahasiswa['uas']; ?></td>
                <td><?php echo number_format($nilaiAkhir, 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p>Mahasiswa Dengan Nilai Akhir Tertinggi: <?php echo $namaTertinggi . " (" . number_format($nilaiMax, 2) . ")"; ?></p>