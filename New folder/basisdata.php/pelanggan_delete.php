<?php
require 'config.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM transaksi WHERE id_pelanggan=$id");
mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan=$id");

header("Location: pelanggan_list.php");
exit;
?>
