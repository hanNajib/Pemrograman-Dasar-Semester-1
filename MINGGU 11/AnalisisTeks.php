<?php
$errors = [];
$hasil  = [];

$teks    = "";
$mulai   = "0";
$panjang = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Rapikan dan validasi
    $teks    = trim($_POST['teks'] ?? "");
    $mulai   = trim($_POST['mulai'] ?? "0");
    $panjang = trim($_POST['panjang'] ?? "");

    if ($teks === "") {
        $errors[] = "Teks wajib diisi.";
    } elseif (mb_strlen($teks) > 200) {
        $errors[] = "Teks maksimal 200 karakter.";
    }

    $opsiMulai = [
        "options" => [
            "min_range" => -200,
            "max_range" => 200,
        ]
    ];
    $m = filter_var($mulai, FILTER_VALIDATE_INT, $opsiMulai);
    if ($m === false) {
        $errors[] = "Posisi awal harus berupa angka bulat (-200 s/d 200).";
    }

    $p = null;
    if ($panjang !== "") {
        $opsiPanjang = [
            "options" => [
                "min_range" => -200,
                "max_range" => 200,
            ]
        ];
        $p = filter_var($panjang, FILTER_VALIDATE_INT, $opsiPanjang);
        if ($p === false) {
            $errors[] = "Panjang potongan harus berupa angka bulat atau dikosongkan.";
        }
    }

    // 2. Bila tidak ada error, olah teks
    if (empty($errors)) {
        $potongan = ($p === null) ? substr($teks, $m) : substr($teks, $m, $p);

        $hasil = [
            "Jumlah byte (strlen)"        => strlen($teks),
            "Jumlah karakter (mb_strlen)" => mb_strlen($teks),
            "Huruf besar (strtoupper)"    => strtoupper($teks),
            "Huruf kecil (strtolower)"    => strtolower($teks),
            "Potongan (substr)"           => $potongan,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Analisis Teks</title>
</head>
<body>
    <h2>Program Analisis Teks</h2>

    <form method="post" action="">
        <p>
            <label for="teks">Masukkan Teks (maks. 200 karakter):</label><br>
            <input type="text" id="teks" name="teks" size="50" value="<?= htmlspecialchars($teks) ?>">
        </p>
        <p>
            <label for="mulai">Posisi Awal (substr):</label><br>
            <input type="text" id="mulai" name="mulai" size="10" value="<?= htmlspecialchars($mulai) ?>">
        </p>
        <p>
            <label for="panjang">Panjang Potongan (opsional):</label><br>
            <input type="text" id="panjang" name="panjang" size="10" value="<?= htmlspecialchars($panjang) ?>">
        </p>
        <button type="submit">Analisis</button>
    </form>

    <?php if (!empty($errors)): ?>
        <h3>Terjadi Kesalahan:</h3>
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($hasil)): ?>
        <h3>Hasil Analisis:</h3>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th>Hasil</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hasil as $label => $nilai): ?>
                    <tr>
                        <td><?= htmlspecialchars($label) ?></td>
                        <td><?= htmlspecialchars((string)$nilai) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
