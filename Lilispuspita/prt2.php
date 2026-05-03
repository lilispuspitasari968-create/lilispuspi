<?php

class Mobil{
    public $merk;
    var $warna;

     public function mesin(){
        return "mesin menyala <br>";
    }
}
class Motor{
    var $merk;
    var $jenis;

    function jalan(){
        return "berjalan<br>"; 
    }
}
$motor2 = new Motor;
echo $motor2 -> jalan();
$mobil1 = new Mobil;
echo $mobil1->mesin();
$mobil1 -> merk = "Toyota";
$mobil1 -> warna = "Pink";
echo "mobil saya bermerk {$mobil1->merk} dengan warna {$mobil1->warna} <br>";
echo "mobil dengan merk ". $mobil1->merk . " dengan warna" . $mobil1->warna. "<br>";

$mobil2 = new Mobil;
$mobil2 -> merk = "Daihatsu";
echo "saya mempunyai dua mobil dengan merk {$mobil1->merk} dan {$mobil2->merk}";
