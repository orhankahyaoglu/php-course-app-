<?php

        // // 1-Aritmetik
        // // 2-Atama
        // // 3- Karsılastırma
        // // 4-Mantıksal


        // $a = 10;
        // $b = 5;


        //      // 1- Aritmetik
        // // echo $a + $b."<br>";
        // // echo $a - $b."<br>";
        // // echo $a * $b."<br>";
        // // echo $a / $b."<br>";
        // // echo $a % $b."<br>";
        // // echo $a ** $b."<br>";
        // // echo $a++."<br>";
        // // echo $a."<br>";
        // // echo $a."<br>";


                // 2-Atama
        // //$a = $b + $b
        // $a += $b;
        // $a *= $b;
        // $a **=$b;
        // echo $a;

                // 3-Karşılaştırma

        // $a = 10;
        // $b = 10;

        // $sonuc = ($a == $b);
        // $sonuc = ($a != $b);
        // $sonuc = ($a > $b);
        // $sonuc = ($a < $b);
        // $sonuc = ($a >= $b);
        // $sonuc = ($a <= $b);

        // // echo $sonuc;
        // echo var_dump($sonuc);
        
                // 4-Mantıksal

        $yas = 20;
        $mezuniyet = "lise";

        $sonuc = ($yas >=18 and ($mezuniyet =="lise" or $mezuniyet= "üniversite"));
        echo var_dump($sonuc);



?>