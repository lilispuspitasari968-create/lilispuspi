<?php

class Mobil{
    public $merk;
    var $warna;

    public function mesin(){
        return "mesin menyala";
    }
}
$mobil1 = new Mobil;
echo $mobil1->mesin();
