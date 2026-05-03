<?php

interface Elektronik {
    public function info();      // info merek & harga
    public function power();     // power on/off
}

interface Garansi {
    public function masa_garansi();  // masa garansi dalam tahun
}

class ProdukElektronik implements Elektronik, Garansi {
    protected $nama_toko;
    protected $merek;
    protected $harga;
    protected $garansi_tahun;

    public function __construct($nama_toko, $merek, $harga, $garansi_tahun) {
        $this->nama_toko = $nama_toko;
        $this->merek = $merek;
        $this->harga = $harga;
        $this->garansi_tahun = $garansi_tahun;
    }

    public function info() {
        return "Merek: $this->merek, Harga: Rp $this->harga";
    }

    public function power() {
        return "Power On/Off produk merek $this->merek";
    }

    public function masa_garansi() {
        return "$this->garansi_tahun tahun";
    }
}

// Contoh 5 kelas yang berbeda, tetap mewarisi ProdukElektronik untuk fitur sama
class TV extends ProdukElektronik {}
class Kulkas extends ProdukElektronik {}
class AC extends ProdukElektronik {}
class Laptop extends ProdukElektronik {}
class Smartphone extends ProdukElektronik {}

// Contoh penggunaan
$tv = new TV("Toko Elektronik ABC", "Samsung", 3000000, 2);
$kulkas = new Kulkas("Toko Elektronik ABC", "LG", 4500000, 3);

echo $tv->info() . "\n";                // Merek: Samsung, Harga: Rp 3000000
echo $tv->power() . "\n";               // Power On/Off produk merek Samsung
echo $tv->masa_garansi() . "\n";        // 2 tahun

echo $kulkas->info() . "\n";            // Merek: LG, Harga: Rp 4500000
echo $kulkas->power() . "\n";           // Power On/Off produk merek LG
echo $kulkas->masa_garansi() . "\n";    // 3 tahun

?>
