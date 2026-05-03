<?php

class anjing {
    public function suara(){ // 
        return "guk guk"; // mengembalikan nilai dari suara
    }
}
class kucing {
    public function suara(){ 
        return "meong"; //mengembalikan nilai dari suara
    }
} 

//membuat sebuah method
function suarahewan($hewan){
    //menampilkan suara
    echo $hewan->suara(). "<br>";
}
//membuat objek
$anj= new anjing;
$kcng= new kucing;

//menampilkan nilai dari suara kucing dan anjing
suarahewan($anj);
suarahewan($kcng);
