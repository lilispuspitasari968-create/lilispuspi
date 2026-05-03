<?php

class NamaError extends Exception
{
    public function pesan (): string
    {
        return "Silahkan isi nama yang benar";
    }
}

class NilaiError extends Exception
{
    public function pesan(): string
    {
        return "pastikan nilai berupa angka";
    }
}
class pengelolanilai {
    public $daftarsiswa = [];
    public function validasidata($inputnama, $inputnilai)
    {
        $namabersih = trim($inputnama);
            if ($namabersih == ""){
                throw new NamaError();
            }
            if (!is_numeric($inputnilai)){
                throw new NamaError();
            }

            $databaru = [
                'nama' => $namabersih,
                'nilai' =>$inputnilai
            ];
            $this->daftarsiswa[]= $databaru;
        }
}

$sistem = new pengelolanilai();
$no=1;
$datamentah =[
    
    ['nama' => 'mina', 'nilai' => 100],
    ['nama' => 'lilis', 'nilai' => 100],
    ['nama' => 'fauziah', 'nilai' => "A" ]
];
echo "<table border='1' cellspacing='0'>
        <tr>
            <td>no</td>
            <td>nama</td>
            <td>nilai</td>
        </tr>";

foreach ($datamentah as $data){
    try{
        $sistem->validasidata($data['nama'],$data['nilai']);
   echo "
        <tr>
            <td> ". $no. "</td></td>
            <td>". $data ['nama']." </td>
            <td>". $data ['nilai']." </td>
        </tr>";

    }catch(NamaError $e) {
            echo "<tr>
                <td>".$no."</td>
                <td>".$e->pesan(). "</td>
                <td>".$data['nilai'] ."</td>
            </tr>";
    
              }catch(NamaError $e) {
            echo "<tr>
                <td>".$no."</td>
                <td>".$data['nama'] . "</td>
                <td>".$e->pesan()."</td>
            </tr>";
    }
   $no++; 
}
 echo "</table>";