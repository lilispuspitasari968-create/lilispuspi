<?php
class SKSException extends Exception {}
class NilaiException extends Exception {}
class PerhitunganException extends Exception {}

class DataMhs {
    private $sks;
    private $semester;
    private $matkul;
    private $nilai;
    private $dosen;
    private $status;

    public function __construct($sks, $semester, $matkul, $nilai, $dosen, $status) {
        $this->sks = $sks;
        $this->semester = $semester;
        $this->matkul = $matkul;
        $this->nilai = $nilai;
        $this->dosen = $dosen;
        $this->status = $status;
    }

    public function getAllData() {
        return [
            $this->sks,
            $this->semester,
            $this->matkul,
            $this->nilai,
            $this->dosen,
            $this->status
        ];
    }

    public function getNilai() {
        return is_numeric($this->nilai) ? $this->nilai : null;
    }

    public static function tampilkanDataTabel($daftarMhs) {
        echo "
        <table border='1' style='border-collapse: collapse; width: 100%; text-align: center;'>
            <tr style='background: #63445eff; font-weight: bold;'>
                <td>No</td>
                <td>SKS</td>
                <td>Semester</td>
                <td>Matkul</td>
                <td>Nilai</td>
                <td>Nama Dosen</td>
                <td>Status</td>
            </tr>
        ";

        $no = 1;
        foreach ($daftarMhs as $mhs) {
            $data = $mhs->getAllData();
            echo "<tr>";
            echo "<td>$no</td>";
            echo "<td>{$data[0]}</td>";
            echo "<td>{$data[1]}</td>";
            echo "<td>{$data[2]}</td>";
            echo "<td>{$data[3]}</td>";
            echo "<td>{$data[4]}</td>";

            $warna = (strpos($data[5], "OK") !== false) ? "green" : "red";
            echo "<td style='color:$warna'>{$data[5]}</td>";

            echo "</tr>";
            $no++;
        }

        echo "</table>";
    }
}

function hitungRata($daftarmhs) {
    $nilaiValid = [];

    foreach ($daftarmhs as $mhs) {
        $n = $mhs->getNilai();
        if ($n !== null) {
            $nilaiValid[] = $n;
        }
    }

    if (count($nilaiValid) < 2) {
        throw new PerhitunganException("Minimal 2 data nilai valid untuk menghitung rata-rata!");
    }

    return array_sum($nilaiValid) / count($nilaiValid);
}


$daftarmhs1 = [];
$log1 = [];

function tambahMhs1($sks, $semester, $matkul, $nilai, $dosen) {
    global $daftarmhs1, $log1;

    $status = "OK";

    if (!is_numeric($nilai) && $nilai !== "-") {
        $status = "Nilai harus berupa angka!";
    } else if (is_numeric($nilai) && ($nilai < 0 || $nilai > 100)) {
        $status = "Nilai berada di luar rentang 0-100!";
        $nilai = "-";
    }

    if ($status == "OK") {
        $log1[] = "Data berhasil ditambahkan ($matkul)";
    } else {
        $log1[] = "Error ($matkul): $status";
    }

    $daftarmhs1[] = new DataMhs($sks, $semester, $matkul, $nilai, $dosen, $status);
}


tambahMhs1(3, 3, "PBO", 89, " Pak Asep Indra Syahyadi");
tambahMhs1(2, 2, " Kalkulus ", 88, "Ibu Hikmawati Patahuddin");
tambahMhs1(2, 2, "Tecno", "88", "Faisal S.Kom., M.Kom");

$daftarmhs2 = [];
$log2 = [];

function tambahMhs2($sks, $semester, $matkul, $nilai, $dosen) {
    global $daftarmhs2, $log2;

    $status = "ok";

    if (!is_numeric($sks) || $sks <= 0) {
        $status = "Jumlah di SKS harus berupa angka dan lebih dari 0!";
    }
    if (!is_numeric($nilai)) {
        $status = "Nilai harus berupa angka!";
    } else if ($nilai < 0 || $nilai > 100) {
        $status = "Nilai berada di luar rentang 0-100!";
    }
    if ($dosen == "") {
        $status = "Nama Dosen Pengampu tidak boleh kosong!";
    }
    if ($matkul == "") {
        $status = "Nama Mata Kuliah tidak boleh kosong!";
    }

    if ($status == "ok") {
        $log2[] = "Data berhasil ditambahkan ($matkul)";
    } else {
        $log2[] = "Error ($matkul): $status";
        $nilai = "-";
    }

    $daftarmhs2[] = new DataMhs($sks, $semester, $matkul, $nilai, $dosen, $status);
}
tambahMhs2(3,2, "Dasar Pemrograman",110, "M. Hasrul H., M.Kom.");
tambahMhs2(2,1, "Akidah Akhlak"," ", "Besse Ruhaya, M.Pd.I.");
tambahMhs2(3,1, "Kalkulus"," ", "Hikmawati Pathuddin, M.Si.");
tambahMhs2(2,2, "Ilmu Fikih","C", "Dr. Sohrah, M.Ag.");
tambahMhs2("2",3, "Aljabar Linear",90, "Nur Aeni, S.Si., M.Pd.");
tambahMhs2(2,1, "Bahasa Indonesia",80, "Dr. Hj. Dahlia Patiung, M.Pd.");
tambahMhs2("2",3, "Basis Data",85, "Nur Afif, S.T., M.T.");
tambahMhs2(2,1, "Etika Profesi","AA", "Ahmad Anshari, S.Kom., M.Kom.");
tambahMhs2(2,2, "Ilmu Hadis",90, "Rofia Masrifah, M.Pd.I.");
tambahMhs2(2,1, "Ilmu Al-Qur'an","B", "Dr. Sohrah, M.Ag.");




echo "<h2> Proses Input Data Mahasiswa</h2>";
echo "<h3> Data Mahasiswa</h3>";
DataMhs::tampilkanDataTabel($daftarmhs1);

echo "<h3> Perhitungan Rata-Rata Nilai</h3>";
try {
    $rata1 = hitungRata($daftarmhs1);
    echo "<p> Rata-rata Nilai: " . number_format($rata1, 2) . "</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>⚠ Kesalahan Perhitungan: " . $e->getMessage() . "</p>";
}

echo "<h3> Log Aktivitas</h3><ul>";
foreach ($log1 as $l) echo "<li>$l</li>";
echo "</ul><p><b> Proses aplikasi selesai.</b></p><hr><br>";


echo "<h2> Proses Input Data Mahasiswa</h2>";
echo "<h3> Data Mahasiswa</h3>";
DataMhs::tampilkanDataTabel($daftarmhs2);

echo "<h3> Perhitungan Rata-Rata Nilai</h3>";
try {
    $rata2 = hitungRata($daftarmhs2);
    echo "<p> Rata-rata Nilai: " . number_format($rata2, 2) . "</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>⚠ Kesalahan Perhitungan: " . $e->getMessage() . "</p>";
}

echo "<h3> Log Aktivitas</h3><ul>";
foreach ($log2 as $l) echo "<li>$l</li>";
echo "</ul><p><b> Proses selesai.</b></p>";

?>