<?php

    $urunAdi = "IPhone 14";
    $urunFiyati = 30000 ;
    $kdvOrani = 0.18;

    $kdvliFiyat=$urunFiyati + ($urunFiyati * $kdvOrani);

    // $sonuc = $urunAdi. " isimli ürün " .$urunFiyati. " TL.";
    $sonuc = "{$urunAdi} isimli ürün {$kdvliFiyat}  TL.";

    echo $sonuc."<br>";
    echo $sonuc[0]."<br>";
    echo $sonuc[10]."<br>";

    //string fonksiyonları
    echo strlen($sonuc)."<br>"; //string uzunluğunu verir
    echo str_word_count($sonuc)."<br>"; //stringdeki kelime sayısını verir
    echo strrev($sonuc)."<br>"; //stringi ters çevirir 
    echo strpos($sonuc,"ürün")."<br>"; //stringdeki bir ifadenin kaçıncı karakterde olduğunu verir
    echo str_replace("TL","USD",$sonuc)."<br>"; //stringdeki
    //bir ifadeyi başka bir ifadeyle değiştirir
    




?>