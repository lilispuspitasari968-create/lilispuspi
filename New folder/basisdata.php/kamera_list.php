<?php
require 'config.php';
$result = mysqli_query($conn, "SELECT * FROM kamera");
?>
<!DOCTYPE html>
<html>
<head><title>Data Kamera</title></head>
<body>
<h1>Data Kamera</h1>
<a href="kamera_add.php">+ Tambah Kamera</a>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th><th>Nama Kamera</th><th>Jenis</th><th>Harga Sewa</th><th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?= $row['id_kamera']; ?></td>
        <td><?= $row['nama_kamera']; ?></td>
        <td><?= $row['jenis']; ?></td>
        <td><?= $row['harga_sewa']; ?></td>
        <td>
            <a href="kamera_edit.php?id=<?= $row['id_kamera']; ?>">Edit</a> |
            <a href="kamera_delete.php?id=<?= $row['id_kamera']; ?>"
               onclick="return confirm('Yakin hapus?');">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
