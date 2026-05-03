<?php

class PengelolaNilai{
    public $daftarSiswa = [];

    public function validasiData ($inputnama, $inputnilai): void
     {

        //" ";
     $namaBersih  = trim (string: $inputnama);
     
     if ($namaBersih == ""){
        throw new Exception(message: "Nama  tidak Valid/kosong");
     }
      if (!is_numeric(value: $inputnilai)){ // tanda ! bakal mengubah menjadi tidak numerik
         throw new Exception("nilai harus angka yang valid");
      }

      databaru = [
        'nama' => $namaBersih,
        'nilai' => $inputnilai
      ];

    $this->daftarsiswa[] = $dataBaru; 
    }
}