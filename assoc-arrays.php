<?php
    //Associative Diziler

    //key - value
    //41 =>"Kocaeli"
    
    $plakalar = array("41","53","34");
    $sehirler = array("Kocaeli","Rize","İstanbul"); 

    $plakaBilgileri = array(
        "41" =>"Kocalei",
        "53" =>"Rize",
        "34" =>"Istanbul",
    );

    echo $plakaBilgileri[41]."<br>";
    echo $plakaBilgileri[53]."<br>";
    echo $plakaBilgileri[34]."<br>";


    $telefon_rehberi = [
        "Orhan" =>"505",
        "Eymen" =>"506",
        "Ugur" =>"507"
        ];
    
    echo $telefon_rehberi ["Orhan"]."<br>";

    $urun=[
        "urunadi" =>"Iphone 14",
        "satistami" => true,
        "urunfiyat" => 3000
        ];

    echo $urun["urunadi"]." ".$urun["urunfiyat"]."<br>";

    $urunler = [

        [
            "urunadi" =>"Iphone 14",
            "satistami" => true,
            "urunfiyat" => 3000
        ],
        
        [
            "urunadi" =>"Iphone 15",
            "satistami" => true,
            "urunfiyat" => 4000
        ],

        [
            "urunadi" =>"Iphone 16",
            "satistami" => true,
            "urunfiyat" => 5000
        ]
    
    ];

    echo $urunler [0] ["urunadi"]."<br>";
    echo $urunler [1] ["urunadi"]."<br>";
    echo $urunler [2] ["urunadi"]."<br>";


?>