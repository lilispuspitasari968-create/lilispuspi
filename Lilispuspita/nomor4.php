<?php
interface Elektronik {
    public function info($merek, $harga);
    public function power();
}

interface Garansi {
    public function masaGaransi($tahun);
}

class Televisi implements Elektronik, Garansi {
    private $nama_toko;

    public function __construct($nama_toko) {
        $this->nama_toko = $nama_toko;
    }

    public function info($merek, $harga) {
        echo "<$this->nama_toko</$this-> Televisi merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Televisi membutuhkan daya listrik sebesar 150 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Televisi memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

class Kulkas implements Elektronik, Garansi {
    private $nama_toko;

    public function __construct($nama_toko) {
        $this->nama_toko = $nama_toko;
    }

    public function info($merek, $harga) {
        echo "<b>[$this->nama_toko]</b> Kulkas merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Kulkas membutuhkan daya listrik sebesar 300 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Kulkas memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

class MesinCuci implements Elektronik, Garansi {
    private $nama_toko;

    public function __construct($nama_toko) {
        $this->nama_toko = $nama_toko;
    }

    public function info($merek, $harga) {
        echo "<b>[$this->nama_toko]</b> Mesin Cuci merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Mesin Cuci membutuhkan daya listrik sebesar 400 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Mesin Cuci memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

class Laptop implements Elektronik, Garansi {
    private $nama_toko;

    public function __construct($nama_toko) {
        $this->nama_toko = $nama_toko;
    }

    public function info($merek, $harga) {
        echo "<b>[$this->nama_toko]</b> Laptop merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Laptop membutuhkan daya listrik sebesar 65 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Laptop memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

class AC implements Elektronik, Garansi {
    private $nama_toko;

    public function __construct($nama_toko) {
        $this->nama_toko = $nama_toko;
    }

    public function info($merek, $harga) {
        echo "<b>[$this->nama_toko]</b> AC merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "AC membutuhkan daya listrik sebesar 800 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "AC memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

function tampilkanElektronik(Elektronik $barang, Garansi $g, $merek, $harga, $tahun) {
    $barang->info($merek, $harga);
    $barang->power();
    $g->masaGaransi($tahun);
}

$barang1 = new Televisi("Toko Elektronik Jaya");
$barang2 = new Kulkas("Mega Elektronik Center");
$barang3 = new MesinCuci("Sentra Home Appliance");
$barang4 = new Laptop("Digital Tech Store");
$barang5 = new AC("Cool Air Elektronik");

tampilkanElektronik($barang1, $barang1, "Samsung", 3500000, 2);
tampilkanElektronik($barang2, $barang2, "LG", 4200000, 3);
tampilkanElektronik($barang3, $barang3, "Sharp", 2800000, 2);
tampilkanElektronik($barang4, $barang4, "ASUS", 8500000, 1);
tampilkanElektronik($barang5, $barang5, "Panasonic", 5000000, 3);
?>
