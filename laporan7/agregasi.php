<?php
class DetailRuang {
    private $kapasitas;
    private $jumlahmeja;
    private $jumlahkursi;
    private $luasruangan;
    private $namaruang;
    private $nomorlantai;

    public function __construct($kapasitas, $jumlahmeja, $jumlahkursi, $luasruangan, $namaruang, $nomorlantai) {
        $this->kapasitas = $kapasitas;
        $this->jumlahmeja = $jumlahmeja;
        $this->jumlahkursi = $jumlahkursi;
        $this->luasruangan = $luasruangan;
        $this->namaruang = $namaruang;
        $this->nomorlantai = $nomorlantai;
    }

    public function getKapasitas() {
        return $this->kapasitas;
    }

    public function getJumlahmeja() {
        return $this->jumlahmeja;
    }

    public function getJumlahkursi() {
        return $this->jumlahkursi;
    }

    public function getLuasruangan() {
        return $this->luasruangan;
    }

    public function getNamaruang() {
        return $this->namaruang;
    }

    public function getNomorlantai() {
        return $this->nomorlantai;
    }
}

class JenisRuang {
    private $ruangan = array();

    public function tambahdetail($detail) {
        $this->ruangan[] = $detail;
    }

    public function getRuangan() {
        return $this->ruangan;
    }
}
?>