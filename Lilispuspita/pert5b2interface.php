<?php

//melakukan pembuatan sebuah method
interface hewan{
      public function suara();
      public function makan($makanan);
}

class anjing implements hewan{
    public function suara(){ // 
        return "guk guk"; // mengembalikan nilai dari suara
    }

    //menambahkan sebuah method
    //jika dikelas makan terdapat properti makanan maka jika menambahkan method makan kita menambahkan properti yg sama
    public function makan($makanan){
        return $makanan;
    }
}
//harus menambahkan makanan
class kucing implements hewan {
    public function suara(){ 
        return "meong"; //mengembalikan nilai dari suara
    }
     public function makan($makanan){
        return $makanan;
    
     }
    
} 
$anj= new anjing;
$kcng= new kucing;

//melakukan pemangiilan
echo " kucing saya bersuara " . $kcng->suara().
     " dan dia suka makan kucing " . $kcng->makan("wiskas") . "<br>";
echo " anjing saya bersuara " . $anj->suara().
     " dan dia suka makan anjing " . $anj->makan("tulang") . "<br>";
?>





