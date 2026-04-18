<?php
    //  for ($i=0; $i<=100; $i++){
    //  echo $i."<br>";

    //  }

    // for ($i=40; $i<=100; $i+=2 ){
    //     echo $i."<br>";
    //     //2 ser 2 ser artar.
    //     }
    

    // for ($i=40; $i<=100; $i+=2){
    //     if($i % 3 == 0){
    //     echo $i."<br>";
    //     //eger gelen sayı 3'un katıysa yazdırır.
    //     //"for" blogunun içinde "if" kullandık.
    //     }
    // }

    // $isimler = ["ali","ahmet","ayse"];

    // for($i=0; $i< 3; $i++){
    //     echo $isimler[$i]."<br>";
    // }

    // $isimler = ["ali","ahmet","ayse","canan","meryem"];
    // //eleman eklersek döngüyü dinamik yapmak için "count" ekleriz
    // for($i=0; $i< count($isimler); $i++){
    //     echo $isimler[$i]."<br>";
    // }

    $urunler = [
        ["Iphone 14", 4000],
        ["Iphone 15", 5000],
        ["Iphone 16", 6000]
    ];

    // for ($i=0; $i <count($urunler); $i++){
    //     print_r($urunler[$i]);
    // }
    //cıktı :Array ( [0] => Iphone 14 [1] => 4000 ) Array ( [0] => Iphone 15 [1] => 5000 ) Array ( [0] => Iphone 16 [1] => 6000 )

    // for ($i=0; $i <count($urunler); $i++){
    //     echo $urunler[$i][0]." ".$urunler[$i][1]."<br>";
    // }
        /*      cıktı:  Iphone 14 4000
                        Iphone 15 5000
                        Iphone 16 6000
        */

    foreach($urunler as $urun){
        echo $urun[0]." ".$urun[1]."<br>";
    }

?>


