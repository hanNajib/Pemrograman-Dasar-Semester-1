<?php
require_once "koneksi.php";

$errors = [];
$nim = "";
$nama = "";
$jurusan = "";
$pilihanJurusan = ["Teknik Informatika", "Teknik Komputer", "Sistem Informasi"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? "");
    $nama = trim($_POST['nama'] ?? "");
    $jurusan = $_POST['jurusan'] ?? "";

    if ($nim === "") {
        $errors[] = "NIM wajib diisi.";
    } elseif (strlen($nim) > 12) {
        $errors[] = "NIM maksimal 12 karakter.";
    }

    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    } elseif (strlen($nama) > 50) {
        $errors[] = "Nama maksimal 50 karakter.";
    }

    if (!in_array($jurusan, $pilihanJurusan, true)) {
        $errors[] = "Jurusan tidak valid.";
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nim, $nama, $jurusan);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php?pesan=tambah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal disimpan.";
            }
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Mahasiswa</title>
</head>
<body>
  <h1>Tambah Mahasiswa</h1>

  <?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
  <?php endforeach; ?>

  <form method="post">
    <label>NIM
      <input type="text" name="nim" maxlength="12" value="<?= htmlspecialchars($nim) ?>" required>
    </label><br>

    <label>Nama
      <input type="text" name="nama" maxlength="50" value="<?= htmlspecialchars($nama) ?>" required>
    </label><br>

    <label>Jurusan
      <select name="jurusan" required>
        <option value="">-- Pilih Jurusan --</option>
        <?php foreach ($pilihanJurusan as $pilihan): ?>
          <option value="<?= htmlspecialchars($pilihan) ?>" <?= $jurusan === $pilihan ? "selected" : "" ?>>
            <?= htmlspecialchars($pilihan) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label><br>

    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>
