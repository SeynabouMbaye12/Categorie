<?php
   
    $categories = [
        [
            "nom"=>"categorie0",
            "code"=>"C00",
            "produits"=>[
                ["nom"=>"sucre",
                "reference"=>"C122",
                "qte"=>25,
                "prix"=>100
                ],
                ["nom"=>"lait",
                "reference"=>"C124",
                "qte"=>50,
                "prix"=>100
                ]
            ]
        ],
        [
            "nom"=>"categorie1",
            "code"=>"C01",
            "produits"=>[]
        ]
    ];

 // question 2
    foreach ($categories as  $categorie) {
        if (count($categorie["produits"]) === 0) {
            echo"nom :".$categorie["nom"]."\n";
            echo" code :".$categorie["code"]."\n";
        }
    }



?>