<?php
require 'config.php';
$result = mysqli_query($conn, "SELECT * FROM pegawai");
?>
<!DOCTYPE html>
<html>
<head><title>Data Pegawai</title></head>
<body>
<h1>Data Pegawai</h1>
<a href="pegawai_add.php">+ Tambah Pegawai</a>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th><th>Nama Pegawai</th><th>Jabatan</th><th>No HP</th><th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?= $row['id_pegawai']; ?></td>
        <td><?= $row['nama_pegawai']; ?></td>
        <td><?= $row['jabatan']; ?></td>
        <td><?= $row['no_hp']; ?></td>
        <td>
            <a href="pegawai_edit.php?id=<?= $row['id_pegawai']; ?>">Edit</a> |
            <a href="pegawai_delete.php?id=<?= $row['id_pegawai']; ?>"
               onclick="return confirm('Yakin hapus?');">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
