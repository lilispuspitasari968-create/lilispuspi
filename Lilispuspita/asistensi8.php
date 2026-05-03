<?php
class Atlet {
    private $namaAtlet;
    private $namaCabangOlahraga;
    private $namaPenyelenggara;
    private $nominalHadiah;
    private $juaraBerapa;

    public function __construct($namaAtlet, $namaCabangOlahraga, $namaPenyelenggara, $nominalHadiah, $juaraBerapa) {
        $this->setNamaAtlet($namaAtlet);
        $this->setNamaCabangOlahraga($namaCabangOlahraga);
        $this->setNamaPenyelenggara($namaPenyelenggara);
        $this->setNominalHadiah($nominalHadiah);
        $this->setJuaraBerapa($juaraBerapa);
    }

    public function setNamaAtlet($nama) {
        if (empty(trim($nama))) {
            throw new InvalidArgumentException("Nama atlet tidak boleh kosong!");
        }
        $this->namaAtlet = trim($nama);
    }

    public function setNamaCabangOlahraga($cabang) {
        if (empty(trim($cabang))) {
            throw new InvalidArgumentException("Nama cabang olahraga tidak boleh kosong!");
        }
        if (!preg_match('/^[a-zA-Z\s]+$/', $cabang)) {
            throw new InvalidArgumentException("Nama cabang olahraga hanya boleh huruf dan spasi!");
        }
        $this->namaCabangOlahraga = trim($cabang);
    }

    public function setNamaPenyelenggara($penyelenggara) {
        if (empty(trim($penyelenggara))) {
            throw new InvalidArgumentException("Nama penyelenggara tidak boleh kosong!");
        }
        if (!preg_match('/^[a-zA-Z\s]+$/', $penyelenggara)) {
            throw new InvalidArgumentException("Nama penyelenggara hanya boleh huruf dan spasi!");
        }
        $this->namaPenyelenggara = trim($penyelenggara);
    }

    public function setNominalHadiah($nominal) {
        if (!is_numeric($nominal) || $nominal <= 0) {
            throw new InvalidArgumentException("Nominal hadiah harus angka positif!");
        }
        $this->nominalHadiah = (float)$nominal;
    }

    public function setJuaraBerapa($juara) {
        if (!is_numeric($juara) || $juara < 1 || $juara > 3) {
            throw new InvalidArgumentException("Juara harus angka 1, 2, atau 3!");
        }
        $this->juaraBerapa = (int)$juara;
    }

    public function getNamaAtlet() { return $this->namaAtlet; }
    public function getNamaCabangOlahraga() { return $this->namaCabangOlahraga; }
    public function getNamaPenyelenggara() { return $this->namaPenyelenggara; }
    public function getNominalHadiah() { return $this->nominalHadiah; }
    public function getJuaraBerapa() { return $this->juaraBerapa; }

    public function infoAtlet() {
        $hadiah = number_format($this->nominalHadiah, 0, ',', '.');
        return "🏆 ATLET: {$this->namaAtlet}\n".
               "   Cabang: {$this->namaCabangOlahraga}\n".
               "   Penyelenggara: {$this->namaPenyelenggara}\n".
               "   Juara ke-{$this->juaraBerapa}\n".
               "   Hadiah: Rp {$hadiah}\n".
               "----------------------------------------";
    }
}

// === PROGRAM UTAMA DENGAN EXCEPTION HANDLING ===
echo "=== SISTEM MANAJEMEN ATLET ===\n\n";

$testCases = [
    ["Budi Santoso", "Lari Seratus Meter", "KONI Jawa Barat", 5000000, 1],
    ["Siti Aminah", "Renang 50Meter", "KONI Jakarta", 3000000, 2],
    ["Andi Wijaya", "Bulutangkis", "PBSI", "lima juta", 1],
    ["Rina Putri", "Tenis Meja", "KONI Solo", 2000000, 5]
];

foreach ($testCases as $index => $data) {
    echo "TEST " . ($index + 1) . ":\n";
    try {
        $atlet = new Atlet(...$data);
        echo "✅ SUKSES: " . $atlet->infoAtlet() . "\n\n";
    } catch (InvalidArgumentException $e) {
        echo "❌ ERROR: " . $e->getMessage() . "\n\n";
    } catch (Exception $e) {
        echo "💥 ERROR SYSTEM: " . $e->getMessage() . "\n\n";
    }
}
?>
