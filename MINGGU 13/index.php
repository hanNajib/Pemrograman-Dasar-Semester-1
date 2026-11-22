<?php
require_once "koneksi.php";
 
$sql    = "SELECT id, nim, nama, jurusan FROM mahasiswa ORDER BY nama";
$hasil  = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>

<?php if (isset($_GET['pesan'])): ?>
  <p>
    <?php
      if ($_GET['pesan'] === 'tambah') echo "Data berhasil ditambahkan.";
      elseif ($_GET['pesan'] === 'ubah') echo "Data berhasil diubah.";
      elseif ($_GET['pesan'] === 'hapus') echo "Data berhasil dihapus.";
    ?>
  </p>
<?php endif; ?>

<p><a href="tambah.php">Tambah Mahasiswa</a></p>

<?php if ($jumlah === 0): ?>
  <p>Belum ada data.</p>
<?php else: ?>
  <table border="1" cellpadding="6">
    <tr>
      <th>No</th>
      <th>NIM</th>
      <th>Nama</th>
      <th>Jurusan</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($m = mysqli_fetch_assoc($hasil)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($m['nim']) ?></td>
        <td><?= htmlspecialchars($m['nama']) ?></td>
        <td><?= htmlspecialchars($m['jurusan']) ?></td>
        <td>
          <a href="edit.php?id=<?= (int) $m['id'] ?>">Edit</a>
          <form action="hapus.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
            <button type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php endif; ?>
