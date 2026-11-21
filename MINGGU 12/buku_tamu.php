<?php
date_default_timezone_set('Asia/Jakarta');

$file   = __DIR__ . '/pesan.txt';
$errors = [];
$nama   = "";
$pesan  = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? "");
    $pesan = trim($_POST['pesan'] ?? "");

    // Contoh validasi sederhana
    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 50) {
        $errors[] = "Nama maksimal 50 karakter.";
    }

    if ($pesan === "") {
        $errors[] = "Pesan wajib diisi.";
    } elseif (mb_strlen($pesan) > 300) {
        $errors[] = "Pesan maksimal 300 karakter.";
    }

    if (empty($errors)) {
        // | dan baris baru dibuang agar format file tidak rusak
        $namaAman  = str_replace(["|", "\r", "\n"], " ", $nama);
        $pesanAman = str_replace(["|", "\r", "\n"], " ", $pesan);
        $baris = date("d/m/Y H:i")
               . "|" . $namaAman
               . "|" . $pesanAman . PHP_EOL;

        $f = fopen($file, "a");
        if ($f === false) {
            $errors[] = "Pesan gagal disimpan.";
        } else {
            fwrite($f, $baris);
            fclose($f);
            $nama = $pesan = "";
        }
    }
}

$entri = [];
if (file_exists($file)) {
    $f = fopen($file, "r");
    while (($baris = fgets($f)) !== false) {
        $bagian = explode("|", trim($baris), 3);
        if (count($bagian) === 3) {
            $entri[] = $bagian;
        }
    }
    fclose($f);
}
$entri = array_reverse($entri); // terbaru di atas
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tes Buku Tamu</title>
</head>
<body>
    <h2>Kirim Pesan</h2>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="">
        <div>
            <label>Nama:</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>">
        </div><br>
        <div>
            <label>Pesan:</label><br>
            <textarea name="pesan" rows="3" cols="30"><?= htmlspecialchars($pesan) ?></textarea>
        </div><br>
        <button type="submit">Kirim</button>
    </form>

    <hr>
    <h3>Daftar Pesan</h3>
    <?php if (empty($entri)): ?>
        <p>Belum ada pesan.</p>
    <?php else: ?>
        <?php foreach ($entri as $e): ?>
            <div>
                <small>[<?= htmlspecialchars($e[0]) ?>]</small>
                <b><?= htmlspecialchars($e[1]) ?>:</b>
                <?= htmlspecialchars($e[2]) ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>