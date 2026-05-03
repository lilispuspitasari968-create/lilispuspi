<?php
class Kampus {
    protected $name;
    protected $umur;

    public function __construct($name, $umur) {
        $this->name = $name;
        $this->umur = $umur;
    }

    public function getName() {
        return $this->name;
    }

    public function getUmur() {
        return $this->umur;
    }
}

class Dosen extends Kampus {
    protected $ruangan;

    public function __construct($name, $Umur, $ruangan) {
        parent::__construct($name, $Umur);
        $this->ruangan = $ruangan;
    }
    
    public function getRuangan() {
        return $this->ruangan;
    }

    public function Dosen() {
        echo "Dosen asnia berada diruangan mengajar" . $this->Dosen;
    }
}

class mahasiswa extends Kampus {
    protected $ruangan;

    public function __construct($belajar, $mengajar) {
        parent::__construct($belajar, $mengajar);
        $this->ruangan = $ruangan;
    }

    public function getJadwal() {
        return $this->jadwal;
    }
     
    
    public function Dosen() {
        echo "lilis dengan umur 19" . $this->Dosen;
    }
}



