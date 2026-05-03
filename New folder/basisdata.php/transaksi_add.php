<?php
require 'config.php';

$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
$kamera    = mysqli_query($conn, "SELECT * FROM kamera");
$pegawai   = mysqli_query($conn, "SELECT * FROM pegawai");

if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_kamera    = $_POST['id_kamera'];
    $id_pegawai   = $_POST['id_pegawai'];

    $sql = "INSERT INTO transaksi (id_pelanggan, id_kamera, id_pegawai)
            VALUES ($id_pelanggan, $id_kamera, $id_pegawai)";
    mysqli_query($conn, $sql);
    header("Location: transaksi_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Transaksi</title></head>
<body>
<h1>Tambah Transaksi</h1>
<form method="post">
    Pelanggan:
    <select name="id_pelanggan" required>
        <option value="">-- Pilih --</option>
        <?php while ($p = mysqli_fetch_assoc($pelanggan)) : ?>
            <option value="<?= $p['id_pelanggan']; ?>">
                <?= $p['nama_pelanggan']; ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    Kamera:
    <select name="id_kamera" required>
        <option value="">-- Pilih --</option>
        <?php while ($k = mysqli_fetch_assoc($kamera)) : ?>
            <option value="<?= $k['id_kamera']; ?>">
                <?= $k['nama_kamera']; ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    Pegawai:
    <select name="id_pegawai" required>
        <option value="">-- Pilih --</option>
        <?php while ($g = mysqli_fetch_assoc($pegawai)) : ?>
            <option value="<?= $g['id_pegawai']; ?>">
                <?= $g['nama_pegawai']; ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
<a href="transaksi_list.php">Kembali</a>
</body>
</html>
