<?php
//membuat sebuah kelas
class Shape{

    //membuat sebuah method
public function luas(){
    return 0;
}
public function keliling(){
    return 0;
}
}

//membuat class
class Lingkaran extends Shape{
    //membuat variabel
    public $radius;
    
    public function __construct($r){
         $this-> radius = $r;
    }

    //membuat sebuah method
    public function luas(){
        return pi() * $this->radius * $this->radius;
    }

    //membuat sebuah method
    public function keliling(){
        return 2 * pi() * $this->radius;
    }
}
//membuat class
class persegi extends Shape{
    //membuat variabel
    public $sisi = 0;
    
    public function __construct($s){
        $this-> sisi= $s;
    }
    
    //membuat method
    public function luas(){
        return $this->sisi* $this->sisi;
    }
    
}
//cara melakukan pemanggilan
//membuat objek
$square = new persegi(10); 
$circle = new lingkaran(3);
echo " Luas Lingkaran adalah " . $circle->luas() . "<br>";
echo " Keliling lingkaran adalah " . $circle->keliling() . "<br>";
echo "luas persegi adalah " . $square->luas() . "<br>";
echo "keliling persegi adalah " . $square->keliling() . "<br>";