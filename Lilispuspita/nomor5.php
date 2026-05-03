<?php

interface Elektronik {
    public function info($merek, $harga);
    public function power();
}

// Interface Garansi
interface Garansi {
    public function masaGaransi($tahun);
}

// Class Televisi mengimplementasikan Elektronik dan Garansi
class Televisi implements Elektronik, Garansi {
    public function info($merek, $harga) {
        echo "Televisi merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Televisi membutuhkan daya listrik sebesar 150 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Televisi memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

// Class Kulkas mengimplementasikan Elektronik dan Garansi
class Kulkas implements Elektronik, Garansi {
    public function info($merek, $harga) {
        echo "Kulkas merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Kulkas membutuhkan daya listrik sebesar 300 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Kulkas memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

// Class MesinCuci mengimplementasikan Elektronik dan Garansi
class MesinCuci implements Elektronik, Garansi {
    public function info($merek, $harga) {
        echo "Mesin Cuci merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Mesin Cuci membutuhkan daya listrik sebesar 400 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Mesin Cuci memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

// Class Laptop mengimplementasikan Elektronik dan Garansi
class Laptop implements Elektronik, Garansi {
    public function info($merek, $harga) {
        echo "Laptop merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "Laptop membutuhkan daya listrik sebesar 65 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "Laptop memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

// Class AC mengimplementasikan Elektronik dan Garansi
class AC implements Elektronik, Garansi {
    public function info($merek, $harga) {
        echo "AC merek $merek dengan harga Rp$harga <br>";
    }

    public function power() {
        echo "AC membutuhkan daya listrik sebesar 800 Watt <br>";
    }

    public function masaGaransi($tahun) {
        echo "AC memiliki masa garansi selama $tahun tahun <br><br>";
    }
}

// Fungsi untuk menampilkan informasi semua barang elektronik
function tampilkanElektronik(Elektronik $barang, Garansi $g, $merek, $harga, $tahun) {
    $barang->info($merek, $harga);
    $barang->power();
    $g->masaGaransi($tahun);
}

// Membuat objek dari masing-masing class
$barang1 = new Televisi();
$barang2 = new Kulkas();
$barang3 = new MesinCuci();
$barang4 = new Laptop();
$barang5 = new AC();

// Menampilkan informasi tiap barang
tampilkanElektronik($barang1, $barang1, "Samsung", 3500000, 2);
tampilkanElektronik($barang2, $barang2, "LG", 4200000, 3);
tampilkanElektronik($barang3, $barang3, "Sharp", 2800000, 2);
tampilkanElektronik($barang4, $barang4, "ASUS", 8500000, 1);
tampilkanElektronik($barang5, $barang5, "Panasonic", 5000000, 3);

?>
