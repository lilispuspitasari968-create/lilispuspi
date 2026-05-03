<?php
class Kampus {
    protected $nama;
    protected $umur;

    public function __construct($nama, $umur) {
        $this->nama = $nama;
        $this->umur = $umur;
    }

    public function info() {
        return "Nama: {$this->nama}, Umur: {$this->umur} tahun";
    }
}

class Dosen extends Kampus {
    public function info() {
        return "Dosen: {$this->nama}, Umur: {$this->umur} tahun - Mengajar di kampus.";
    }
}

class Mahasiswa extends Kampus {
    public $belajar;
    public $mengajar;

    public function __construct($nama, $umur, $belajar, $mengajar) {
        parent::__construct($nama, $umur);
        $this->belajar = $belajar;
        $this->mengajar = $mengajar;
    }


    public function aktivitas($jam) {
        return "{$this->nama} sedang {$this->belajar} dan {$this->mengajar} selama {$jadwal} jadwal.";
    }


    public function info() {
        return "Mahasiswa: {$this->nama}, Umur: {$this->umur} tahun - Fokus belajar dan mengajar.";
    }
}


$dosen1 = new Dosen("dr.mina", 32);
$mhs1 = new Mahasiswa("lilis", 18, "belajar mtk", "membantu dosen", );



echo $dosen1->info() . "<br>";
echo $mhs1->info() . "<br>";



echo $mhs1->aktivitas(3);
?>