<?php
require_once 'db_connect.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rental Kamera - Manajemen Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📷 Rental Kamera</h1>
        <p>Sistem manajemen pelanggan, kamera, dan pegawai</p>
        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="flash"><?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
        <?php endif; ?>

        <!-- ===== DAFTAR PELANGGAN ===== -->
        <section>
            <h2>Daftar Pelanggan</h2>
            <p><a class="btn btn-success" href="insert.php">+ Tambah Pelanggan</a></p>
            
            <?php
            $sql = "SELECT * FROM pelanggan ORDER BY id_pelanggan ASC";
            if ($res = $mysqli->query($sql)) {
                if ($res->num_rows > 0) {
                    echo "<table>";
                    echo "<thead><tr><th>ID</th><th>Nama</th><th>No HP</th><th>Kota</th><th>Aksi</th></tr></thead>";
                    echo "<tbody>";
                    while ($row = $res->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id_pelanggan']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['kota']) . "</td>";
                        $id = htmlspecialchars($row['id_pelanggan']);
                        echo "<td>";
                        echo "<a class=\"btn\" href=\"edit.php?id=$id\">Edit</a>";
                        // Form POST untuk hapus (lebih aman daripada GET)
                        echo "<form method=\"post\" action=\"delete.php\" style=\"display:inline;margin:0;padding:0;\" onsubmit=\"return confirm('Yakin ingin menghapus pelanggan ini?');\">";
                        echo "<input type=\"hidden\" name=\"id\" value=\"$id\">";
                        echo "<input type=\"hidden\" name=\"action\" value=\"delete\">";
                        echo "<button type=\"submit\" class=\"btn btn-danger\">Hapus</button>";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p>Tidak ada data pelanggan.</p>";
                }
                $res->free();
            } else {
                echo "<p class=\"error\">❌ Query error: " . htmlspecialchars($mysqli->error) . "</p>";
            }
            ?>
        </section>

        <!-- ===== DAFTAR KAMERA ===== -->
        <section>
            <h2>Daftar Kamera</h2>
            
            <?php
            $sql2 = "SELECT id_kamera, nama_kamera, jenis, harga_sewa FROM kamera ORDER BY id_kamera ASC LIMIT 20";
            if ($r2 = $mysqli->query($sql2)) {
                if ($r2->num_rows > 0) {
                    echo "<table>";
                    echo "<thead><tr><th>ID</th><th>Nama Kamera</th><th>Jenis</th><th>Harga Sewa</th></tr></thead>";
                    echo "<tbody>";
                    while ($k = $r2->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($k['id_kamera']) . "</td>";
                        echo "<td>" . htmlspecialchars($k['nama_kamera']) . "</td>";
                        echo "<td>" . htmlspecialchars($k['jenis']) . "</td>";
                        echo "<td>Rp " . number_format($k['harga_sewa'],0,',','.') . "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p>Tidak ada data kamera.</p>";
                }
                $r2->free();
            } else {
                echo "<p class=\"error\">❌ Query error: " . htmlspecialchars($mysqli->error) . "</p>";
            }
            ?>
        </section>

        <footer>
            <p>💾 Database: <code>rental_kamera</code> | 🔧 File: <code>db_connect.php</code></p>
        </footer>
    </div>
</body>
</html>
