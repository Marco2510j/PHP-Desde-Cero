<?php
    //Arreglo multidimencional
    //Es un arreglo que contiene otros arreglos comom elementos

    #Arreglo bidimencional

    $estudiantes = [
        ["Marco", 20, "Ing"],
        ["Maria", 25, "Medico"]
    ];

    echo $estudiantes[0][0];
    echo "<br>";
    echo $estudiantes[1][2];

    //Arreglo multidimenciona asociativo

    $productos = [
        "laptop" => [
            "marca" => "hp",
            "precio" => 8000,
            "stock" => 5
        ],
        "mouse" => [
            "marca" => "logitech",
            "precio" => 500,
            "stock" => 20
        ]
    ];
    echo "<hr>";
    //Adquirir el precio de la laptop
    echo $productos["laptop"]["precio"];
?>