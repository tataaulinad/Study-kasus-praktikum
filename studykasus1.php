<?php

$N = 18; 

$jawaban = 0;
$maxFaktor = 0;

for($p = 2; $p <= $N; $p++){

    
    $prima = true;

    for($i = 2; $i < $p; $i++){
        if($p % $i == 0){
            $prima = false;
        }
    }

   
    if($prima && $N % $p == 0){

        $totalTelur = $N * $p;

        $faktor = 0;

        for($i = 1; $i <= $totalTelur; $i++){
            if($totalTelur % $i == 0){
                $faktor++;
            }
        }

        if($faktor > $maxFaktor){
            $maxFaktor = $faktor;
            $jawaban = $p;
        }
    }
}

echo "Modal uang: $N <br>";
echo "Tipe telur terbaik: $jawaban";

?>