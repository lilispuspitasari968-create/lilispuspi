<?php
class NamaCabangException extends Exception {}
class NamaPenyelenggaraException extends Exception {}
class NominalHadiahException extends Exception {}
class JuaraException extends Exception {}

class DataAtlet {
    private $namaAtlet;
    private $namaCabangOlahraga;
    private $namaPenyelenggara;
    private $nominalHadiah;
    private $juaraBerapa;
    private $status;

    public function __construct($namaAtlet, $namaCabangOlahraga, $namaPenyelenggara, $nominalHadiah, $juaraBerapa, $status) {
        $this->namaAtlet = $namaAtlet;
        $this->namaCabangOlahraga = $namaCabangOlahraga;
        $this->namaPenyelenggara = $namaPenyelenggara;
        $this->nominalHadiah = $nominalHadiah;
        $this->juaraBerapa = $juaraBerapa;
        $this->status = $status;
    }

    public function getAllData() {
        return [
            $this->namaAtlet,
            $this->namaCabangOlahraga,
            $this->namaPenyelenggara,
            $this->nominalHadiah,
            $this->juaraBerapa,
            $this->status
        ];
    }

    public function getNominalHadiah() {
        return is_numeric($this->nominalHadiah) ? $this->nominalHadiah : null;
    }

    public function getJuaraBerapa() {
        return is_numeric($this->juaraBerapa) ? $this->juaraBerapa : null;
    }

    public static function tampilkanDataTabel($daftarAtlet) {
        echo "
        <table border='1' style='border-collapse: collapse; width: 100%; text-align: center;'>
            <tr style='background: #acd07eff; font-weight: bold; color: white;'>
                <td>No</td>
                <td>Nama Atlet</td>
                <td>Cabang Olahraga</td>
                <td>Penyelenggara</td>
                <td>Nominal Hadiah</td>
                <td>Juara Ke</td>
                <td>Status</td>
            </tr>
        ";

        $no = 1;
        foreach ($daftarAtlet as $atlet) {
            $data = $atlet->getAllData();
            echo "<tr>";
            echo "<td>$no</td>";
            echo "<td>{$data[0]}</td>";
            echo "<td>{$data[1]}</td>";
            echo "<td>{$data[2]}</td>";

            if (is_numeric($data[3])) {
                echo "<td style='text-align: right;'>Rp " . number_format($data[3], 0, ',', '.') . "</td>";
            } else {
                echo "<td style='text-align: right;'>{$data[3]}</td>";
            }

            echo "<td>{$data[4]}</td>";

            $warna = (strpos($data[5], "OK") !== false) ? "green" : "red";
            echo "<td style='color:$warna; font-weight: bold;'>{$data[5]}</td>";

            echo "</tr>";
            $no++;
        }
        echo "</table>";
    }
}

function hitungRataHadiah($daftarAtlet) {
    $hadiahValid = [];

    foreach ($daftarAtlet as $atlet) {
        $h = $atlet->getNominalHadiah();
        if ($h !== null) {
            $hadiahValid[] = $h;
        }
    }

    if (count($hadiahValid) < 2) {
        throw new Exception("Minimal 2 data nominal hadiah valid untuk menghitung rata-rata!");
    }

    return array_sum($hadiahValid) / count($hadiahValid);
}



$daftarAtlet1 = [];
$log1 = [];


function tambahAtlet1($namaAtlet, $namaCabang, $namaPenyelenggara, $nominalHadiah, $juaraBerapa) {
    global $daftarAtlet1, $log1;

    $status = "OK";

   
    if (empty(trim($namaAtlet))) {
        $status = "Nama atlet tidak boleh kosong!";
        $namaAtlet = " ";
    }

    if (!is_numeric($nominalHadiah) && $nominalHadiah !== "-") {
        $status = "Nominal hadiah harus berupa angka!";
    } else if (is_numeric($nominalHadiah) && ($nominalHadiah <= 0)) {
        $status = "Nominal hadiah harus lebih dari 0!";
        $nominalHadiah = "-";
    }

    if ($status == "OK") {
        $log1[] = "Data berhasil ditambahkan ($namaCabang)";
    } else {
        $log1[] = "Error ($namaCabang): $status";
    }

    $daftarAtlet1[] = new DataAtlet($namaAtlet, $namaCabang, $namaPenyelenggara, $nominalHadiah, $juaraBerapa, $status);
}



tambahAtlet1(" ", "Lari ", "KONI Jawa Barat", 5000000, 1);
tambahAtlet1("Siti Aminah", "Renang Gaya Bebas", "KONI Jakarta", 3000000, 2);
tambahAtlet1("fauziah ", "Bulutangkis", "PBSI", " ", 3);



$daftarAtlet2 = [];
$log2 = [];


function tambahAtlet2($namaAtlet, $namaCabang, $namaPenyelenggara, $nominalHadiah, $juaraBerapa) {
    global $daftarAtlet2, $log2;

    $status = "OK";

    if (empty(trim($namaAtlet))) {
        $status = "Nama atlet tidak boleh kosong!";
        $namaAtlet = "nama tidak boleh kosong";
    } else if (!preg_match('/^[a-zA-Z\s]+$/', $namaAtlet)) {
        $status = "Nama atlet hanya boleh huruf dan spasi!";
    }

    if (empty($namaCabang) || !preg_match('/^[a-zA-Z\s]+$/', $namaCabang)) {
        $status = "Nama cabang olahraga hanya boleh huruf dan spasi!";
        $namaCabang = "-";
    }

    if (empty($namaPenyelenggara) || !preg_match('/^[a-zA-Z\s]+$/', $namaPenyelenggara)) {
        $status = "Nama penyelenggara hanya boleh huruf dan spasi!";
        $namaPenyelenggara = "-";
    }

    if (empty($nominalHadiah) || !is_numeric($nominalHadiah)) {
        $status = "Nominal hadiah harus berupa angka!";
        $nominalHadiah = "-";
    } else if ($nominalHadiah <= 0) {
        $status = "Nominal hadiah harus lebih dari 0!";
        $nominalHadiah = "-";
    }

    if (empty($juaraBerapa) || !is_numeric($juaraBerapa) || $juaraBerapa < 1 || $juaraBerapa > 3) {
        $status = "Juara harus angka 1, 2, atau 3!";
        $juaraBerapa = "-";
    }

    if ($status == "OK") {
        $log2[] = " Data berhasil ditambahkan ($namaCabang)";
    } else {
        $log2[] = " Error ($namaCabang): $status";
    }

    $daftarAtlet2[] = new DataAtlet($namaAtlet, $namaCabang, $namaPenyelenggara, $nominalHadiah, $juaraBerapa, $status);
}


// DATASET 2 INPUT
tambahAtlet2("Rina Putri", "Lari ", "KONI Bandung", 2500000, 1);
tambahAtlet2("Ahmad Jaya", "Renang Estafet", "KONI ", 2000000, 2);
tambahAtlet2("Dewi Sari", "Bulutangkis", "PBSI", "abc", 1);
tambahAtlet2("Eko Prasetyo", "Tenis Meja", "KONI Solo", 1500000, 5);






echo "<h2> SISTEM ATLET </h2>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    h2 { color: #2c3e50; text-align: center; }
    h3 { color: #34495e; }
    table { margin: 20px 0; }
    td { padding: 12px; }
</style>";

echo "<h3> Dataset 1 - Data Atlet </h3>";
DataAtlet::tampilkanDataTabel($daftarAtlet1);

echo "<h3> Perhitungan Rata-Rata Hadiah</h3>";
try {
    $rata1 = hitungRataHadiah($daftarAtlet1);
    echo "<p> Rata-rata Hadiah: <strong>Rp " . number_format($rata1, 0, ',', '.') . "</strong></p>";
} catch (Exception $e) {
    echo "<p style='color:red'>⚠ Kesalahan Perhitungan: " . $e->getMessage() . "</p>";
}

echo "<h3> Log Aktivitas Dataset 1</h3><ul>";
foreach ($log1 as $l) echo "<li>$l</li>";
echo "</ul><hr><br>";

echo "<h3> Dataset 2 - Testing Validasi Ketat (5 Field WAJIB)</h3>";
DataAtlet::tampilkanDataTabel($daftarAtlet2);

echo "<h3> Perhitungan Rata-Rata Hadiah</h3>";
try {
    $rata2 = hitungRataHadiah($daftarAtlet2);
    echo "<p> Rata-rata Hadiah: <strong>Rp " . number_format($rata2, 0, ',', '.') . "</strong></p>";
} catch (Exception $e) {
    echo "<p style='color:red'>⚠ Kesalahan Perhitungan: " . $e->getMessage() . "</p>";
}

echo "<h3> Log Aktivitas Dataset 2</h3><ul>";
foreach ($log2 as $l) echo "<li>$l</li>";
echo "</ul><p><b> Proses sistem atlet selesai! Semua 5 field divalidasi lengkap.</b></p>";

?>