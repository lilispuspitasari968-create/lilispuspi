<?php
require 'config.php';

$id = $_GET['id'];

$q_tr = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi=$id");
$tr   = mysqli_fetch_assoc($q_tr);
if (!$tr) die("Data tidak ditemukan");

$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
$kamera    = mysqli_query($conn, "SELECT * FROM kamera");
$pegawai   = mysqli_query($conn, "SELECT * FROM pegawai");

if (isset($_POST['update'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_kamera    = $_POST['id_kamera'];
    $id_pegawai   = $_POST['id_pegawai'];

    $sql = "UPDATE transaksi SET
                id_pelanggan=$id_pelanggan,
                id_kamera=$id_kamera,
                id_pegawai=$id_pegawai
            WHERE id_transaksi=$id";
    mysqli_query($conn, $sql);
    header("Location: transaksi_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Transaksi</title></head>
<body>
<h1>Edit Transaksi</h1>
<form method="post">
    Pelanggan:
    <select name="id_pelanggan" required>
        <?php while ($p = mysqli_fetch_assoc($pelanggan)) : ?>
            <option value="<?= $p['id_pelanggan']; ?>"
                <?= ($p['id_pelanggan'] == $tr['id_pelanggan']) ? 'selected' : ''; ?>>
                <?= $p['nama_pelanggan']; ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    Kamera:
    <select name="id_kamera" required>
        <?php while ($k = mysqli_fetch_assoc($kamera)) : ?>
            <option value="<?= $k['id_kamera']; ?>"
                <?= ($k['id_kamera'] == $tr['id_kamera']) ? 'selected' : ''; ?>>
                <?= $k['nama_kamera']; ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    Pegawai:
    <select name="id_pegawai" required>
        <?php while ($g = mysqli_fetch_assoc($pegawai)) : ?>
            <option value="<?= $g['id_pegawai']; ?>"
                <?= ($g['id_pegawai'] == $tr['id_pegawai']) ? 'selected' : ''; ?>>
                <?= $g['nama_pegawai']; ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    <button type="submit" name="update">Update</button>
</form>
<a href="transaksi_list.php">Kembali</a>
</body>
</html>
