<?php
// SuperClass Vehicle
class Vehicle {
    protected $Brand;
    protected $Year;

    // Constructor untuk menginisialisasi Brand dan Year
    public function __construct($Brand, $Year) {
        $this->Brand = $Brand; 
        $this->Year = $Year;
    }

    // Method getInfo() untuk menampilkan informasi dasar kendaraan
    public function getInfo() {
        return "Brand: " . $this->Brand . ", Year: " . $this->Year;
    }
}

// SubClass Motorcycle yang mewarisi Vehicle
class Motorcycle extends Vehicle {
    protected $Type;

    // Constructor untuk menginisialisasi Type dan memanggil constructor Vehicle
    public function __construct($Brand, $Year, $Type) {
        parent::__construct($Brand, $Year);
        $this->Type = $Type;
    }

    // Override getInfo() untuk menampilkan jenis motor
    public function getInfo() {
        return parent::getInfo() . ", Type: " . $this->Type;
    }
}

// SubClass Car yang mewarisi Vehicle
class Car extends Vehicle {
    protected $Doors;

    // Constructor untuk menginisialisasi Doors dan memanggil constructor Vehicle
    public function __construct($Brand, $Year, $Doors) {
        parent::__construct($Brand, $Year);
        $this->Doors = $Doors;
    }

    // Override getInfo() untuk menampilkan jumlah pintu mobil
    public function getInfo() {
        return parent::getInfo() . ", Doors: " . $this->Doors;
    }
}

// Contoh penggunaan kelas
$motor = new Motorcycle("Yamaha", 2022, "Sport");
echo $motor->getInfo() . "\n"; // Output: Brand, Year, Type

$car = new Car("Toyota", 2020, 4);
echo $car->getInfo() . "\n"; // Output: Brand, Year, Doors
?>
