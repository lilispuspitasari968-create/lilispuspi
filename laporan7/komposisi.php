<?php
class Gedung {
    private $namagedung;
    private $alamatpengelola;
    private $namapengelola;
    private $nomorhp;

    public function __construct($namagedung, $alamatpengelola, $namapengelola, $nomorhp) {
        $this->namagedung = $namagedung;
        $this->alamatpengelola = $alamatpengelola;
        $this->namapengelola = $namapengelola;
        $this->nomorhp = $nomorhp;
    }

    public function getNamagedung() {
        return $this->namagedung;
    }

    public function getAlamatpengelola() {
        return $this->alamatpengelola;
    }

    public function getNamapengelola() {
        return $this->namapengelola;
    }

    public function getNomorhp() {
        return $this->nomorhp;
    }
}

class Pengelola {
    private $pengelola = array();

    public function setPengelola($kelola) {
        $this->pengelola[] = $kelola;
    }

    public function getPengelola() {
        return $this->pengelola;
    }
}
?>