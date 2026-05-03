<?php
// SuperClass Animal
class Animal {
    protected $name;
    protected $warna;

    // Constructor untuk menginisialisasi name dan warna
    public function __construct($name, $warna) {
        $this->name = $name;
        $this->warna = $warna;
    }

    // Method untuk mendapatkan nama
    public function getName() {
        return $this->name;
    }

    // Method untuk mendapatkan warna bulu
    public function getWarna() {
        return $this->warna;
    }
}

// SubClass Cat yang mewarisi Animal
class Cat extends Animal {
    protected $ras;

    // Constructor untuk menginisialisasi ras dan memanggil constructor Animal
    public function __construct($name, $warna, $ras) {
        parent::__construct($name, $warna);
        $this->ras = $ras;
    }

    // Method untuk mendapatkan ras
    public function getRas() {
        return $this->ras;
    }

    // Method tambahan Meow yang menampilkan sebuah nilai
    public function Meow() {
        echo "Meow! Saya adalah kucing ras " . $this->ras;
    }
}

// Contoh penggunaan kelas
$kucing = new Cat("Kitty", "Putih", "Siamese");
echo "Nama: " . $kucing->getName() . "\n" ;
echo "<br>";
echo "Warna: " . $kucing->getWarna() . "\n" ;
echo "<br>";
echo "Ras: " . $kucing->getRas() . "\n";
echo "<br>";
$kucing->Meow();
?>
