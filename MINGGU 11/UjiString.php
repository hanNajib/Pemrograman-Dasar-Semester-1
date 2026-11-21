<?php
function uji($nama, $aktual, $harapan)
{
    return [
        "nama"    => $nama,
        "aktual"  => var_export($aktual, true),
        "harapan" => var_export($harapan, true),
        "lulus"   => $aktual === $harapan,
    ];
}

$hasil = [
    uji("strlen", strlen("Pemrograman"), 11),
    uji("strtoupper", strtoupper("php dasar"), "PHP DASAR"),
    uji("strtolower", strtolower("PHP DASAR"), "php dasar"),
    uji("substr (awal)", substr("Pemrograman", 0, 4), "Pemr"),
    uji("substr (tanpa panjang)", substr("Pemrograman", 4), "ograman"),
    uji("substr (negatif)", substr("Pemrograman", -3), "man"),
    uji("substr (tengah)", substr("Pemrograman", 2, 5), "mrogr"),
    uji("substr (di luar teks)", substr("Pemrograman", 50),   ""),
    uji("strlen teks UTF-8", strlen("Café"), 4),
    uji("mb_strlen teks UTF-8", mb_strlen("Café"), 4),
];

$total = count($hasil);
$lulus = 0;
foreach ($hasil as $item) {
    if ($item["lulus"]) {
        $lulus++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Uji Fungsi String</title>
</head>

<body>
    <h2>Hasil Pengujian Fungsi String</h2>
    <p><strong><?= $lulus ?> dari <?= $total ?> pengujian lulus</strong></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Status</th>
                <th>Pengujian</th>
                <th>Aktual</th>
                <th>Harapan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hasil as $row): ?>
                <tr>
                    <td><?= $row["lulus"] ? "PASS" : "FAIL" ?></td>
                    <td><?= htmlspecialchars($row["nama"]) ?></td>
                    <td><code><?= htmlspecialchars($row["aktual"]) ?></code></td>
                    <td><code><?= htmlspecialchars($row["harapan"]) ?></code></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>