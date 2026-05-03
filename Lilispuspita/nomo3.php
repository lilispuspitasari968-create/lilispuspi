<?php
// Class Laptop dengan method ON dan OFF
class Laptop {
    public function ON() {
        echo "Laptop menyala <br>";
    }

    public function OFF() {
        echo "Laptop mati <br>";
    }
}

// Class Komputer dengan method ON dan OFF
class Komputer {
    public function ON() {
        echo "Komputer menyala <br>";
    }

    public function OFF() {
        echo "Komputer mati <br>";
    }
}

// Class Handphone dengan method ON dan OFF
class Handphone {
    public function ON() {
        echo "Handphone menyala <br>";
    }

    public function OFF() {
        echo "Handphone mati <br>";
    }
}

// Fungsi device yang menerima objek dengan method ON dan OFF
function device($power) {
    // Memanggil method ON
    $power->ON();
    // Memanggil method OFF
    $power->OFF();
}

// Contoh pemakaian
$laptop = new Laptop();
$komputer = new Komputer();
$handphone = new Handphone();

device($laptop);   // Menjalankan method ON dan OFF dari Laptop
device($komputer); // Menjalankan method ON dan OFF dari Komputer
device($handphone);// Menjalankan method ON dan OFF dari Handphone
?>
