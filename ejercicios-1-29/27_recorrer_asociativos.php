<?php
    $persona = [ 
        "nombre" => "Marco",
        "edad" => 24,
        "ciudad" => "CDMX",
        "profesion" => "Ing"
    ];
    foreach ($persona as $key => $value) {
        if(is_int($value)){
            echo "el entero es $value";
        }
    }
?>