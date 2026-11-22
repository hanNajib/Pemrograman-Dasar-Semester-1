<?php
require_once "koneksi.php";

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? "", FILTER_VALIDATE_INT);
if ($id === false) {
    exit("ID tidak valid.");
}

$sql = "SELECT nim, nama, jurusan FROM mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if ($data === null) {
    exit("Data tidak ditemukan.");
}

$errors = [];
$nim = $data["nim"];
$nama = $data["nama"];
$jurusan = $data["jurusan"];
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
            $sql = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $nim, $nama, $jurusan, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php?pesan=ubah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal diubah.";
            }
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Mahasiswa</title>
</head>
<body>
  <h1>Edit Mahasiswa</h1>

  <?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
  <?php endforeach; ?>

  <form method="post">
    <input type="hidden" name="id" value="<?= (int) $id ?>">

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

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>
