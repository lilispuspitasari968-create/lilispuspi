<?php
require 'config.php';
$result = mysqli_query($conn, "SELECT * FROM pelanggan");
?>
<!DOCTYPE html>
<html>
<head><title>Data Pelanggan</title></head>
<body>
<h1>Data Pelanggan</h1>
<a href="pelanggan_add.php">+ Tambah Pelanggan</a>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th><th>Nama</th><th>No HP</th><th>Kota</th><th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?= $row['id_pelanggan']; ?></td>
        <td><?= $row['nama_pelanggan']; ?></td>
        <td><?= $row['no_hp']; ?></td>
        <td><?= $row['kota']; ?></td>
        <td>
            <a href="pelanggan_edit.php?id=<?= $row['id_pelanggan']; ?>">Edit</a> |
            <a href="pelanggan_delete.php?id=<?= $row['id_pelanggan']; ?>"
               onclick="return confirm('Yakin hapus?');">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
