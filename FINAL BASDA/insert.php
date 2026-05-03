<?php
require_once 'db_connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $kota = trim($_POST['kota'] ?? '');

    if ($nama === '') {
        $error = 'Nama wajib diisi.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO pelanggan (nama_pelanggan,no_hp,kota) VALUES (?,?,?)");
        $stmt->bind_param('sss', $nama, $no_hp, $kota);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Pelanggan berhasil ditambahkan.';
            header('Location: index.php'); exit;
        } else {
            $error = 'Gagal menambahkan: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
}</head>
<body>
<div class="container">
    <div class="card">
        <h2>Tambah Pelanggan</h2>
        <?php if ($error): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post">
            <div class="form-row">
                <input type="text" name="nama" placeholder="Nama pelanggan" required>
                <input type="text" name="no_hp" placeholder="No HP">
                <input type="text" name="kota" placeholder="Kota">
            </div>
            <p style="margin-top:12px">
                <button class="btn btn-success" type="submit">Simpan</button>
                <a class="btn" href="index.php">Batal</a>
            </p>
        </form>
    </div>
</div>
</body>
</html>
<?php
require_once 'db_connect.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama_pelanggan']) ? trim($_POST['nama_pelanggan']) : '';
    $nohp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
    $kota = isset($_POST['kota']) ? trim($_POST['kota']) : '';

    if (empty($nama)) {
        $errors[] = 'Nama pelanggan wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO pelanggan (nama_pelanggan, no_hp, kota) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sss', $nama, $nohp, $kota);
            if ($stmt->execute()) {
                $success = true;
                $nama = $nohp = $kota = '';
            } else {
                $errors[] = 'Gagal menyimpan data: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = 'Gagal menyiapkan query: ' . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Tambah Pelanggan</h1>
        <p><a class="btn btn-secondary" href="index.php">← Kembali ke Daftar</a></p>

        <?php if ($success): ?>
            <div class="success-box">✅ Data pelanggan berhasil ditambahkan! Redirect dalam 2 detik...</div>
            <script>setTimeout(() => window.location.href = 'index.php', 2000);</script>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>❌ Terjadi kesalahan:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="insert.php">
            <label for="nama_pelanggan">Nama Pelanggan *</label>
            <input id="nama_pelanggan" name="nama_pelanggan" type="text" required value="<?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?>" placeholder="Masukkan nama pelanggan">

            <label for="no_hp">Nomor HP</label>
            <input id="no_hp" name="no_hp" type="tel" value="<?php echo isset($nohp) ? htmlspecialchars($nohp) : ''; ?>" placeholder="Contoh: 08123456789">

            <label for="kota">Kota</label>
            <input id="kota" name="kota" type="text" value="<?php echo isset($kota) ? htmlspecialchars($kota) : ''; ?>" placeholder="Masukkan kota">

            <button type="submit">💾 Simpan</button>
        </form>
    </div>
</body>
</html>
