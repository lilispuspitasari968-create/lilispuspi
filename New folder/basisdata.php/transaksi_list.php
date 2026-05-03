<?php
require 'config.php';

$sql = "SELECT t.id_transaksi,
               p.nama_pelanggan,
               k.nama_kamera,
               g.nama_pegawai
        FROM transaksi t
        JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
        JOIN kamera k    ON t.id_kamera    = k.id_kamera
        JOIN pegawai g   ON t.id_pegawai   = g.id_pegawai";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head><title>Data Transaksi</title></head>
<body>
<h1>Data Transaksi</h1>
<a href="transaksi_add.php">+ Tambah Transaksi</a>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th><th>Pelanggan</th><th>Kamera</th><th>Pegawai</th><th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?= $row['id_transaksi']; ?></td>
        <td><?= $row['nama_pelanggan']; ?></td>
        <td><?= $row['nama_kamera']; ?></td>
        <td><?= $row['nama_pegawai']; ?></td>
        <td>
            <a href="transaksi_edit.php?id=<?= $row['id_transaksi']; ?>">Edit</a> |
            <a href="transaksi_delete.php?id=<?= $row['id_transaksi']; ?>"
               onclick="return confirm('Yakin hapus?');">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
