<?php
class Kampus {
    protected $nama;
    protected $umur;

    public function __construct($nama, $umur) {
        $this->nama = $nama;
        $this->umur = $umur;
    }

    public function info() {
        return "Nama: $this->nama, Umur: $this->umur";
    }
}

class Ruangan {
    public $kodeRuangan;

    public function __construct($kodeRuangan) {
        $this->kodeRuangan = $kodeRuangan;
    }

    public function getKode() {
        return $this->kodeRuangan;
    }
}

class Jadwal {
    public $kegiatan;

    public function __construct($kegiatan) {
        $this->kegiatan = $kegiatan;
    }

    public function getKegiatan() {
        return $this->kegiatan;
    }
}


class Dosen extends Kampus {
    public $ruangan;

    public function __construct($nama, $umur, Ruangan $ruangan) {
        parent::__construct($nama, $umur);
        $this->ruangan = $ruangan;
    }

    public function info() {
        return parent::info() . ", Dosen di Ruangan: " . $this->ruangan->getKode();
    }
}


class Mahasiswa extends Kampus {
    public $belajar;
    public $mengajar;
    public $ruangan;
    public $jadwal;

    public function __construct($nama, $umur, $belajar, Ruangan $ruangan, Jadwal $jadwal) {
        parent::__construct($nama, $umur);
        $this->belajar = $belajar;
        $this->mengajar = $mengajar;
        $this->ruangan = $ruangan;
        $this->jadwal = $jadwal;
    }

    public function info() {
        return parent::info() . 
               "Mahasiswa di Ruangan: " . $this->ruangan->getKode() . 
               "Belajar: $this->belajar, Mengajar: $this->mengajar" .
               "Jadwal kegiatan: " . $this->jadwal->getKegiatan();
    }
}

$ruang101 = new Ruangan("101A");
$jadwalKuliah = new Jadwal("Kuliah Matematika");

$dosen1 = new Dosen("Ibu asnia", 45, $ruang101);
$mahasiswa1 = new Mahasiswa("Ani", 20, "Pemrograman", $ruang101, $jadwalKuliah);

echo $dosen1->info() . "\n";
echo $mahasiswa1->info() . "\n";

?>
