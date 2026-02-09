<?php
     //Arreglos (indexados)
     //es una estrucutura de datos que te poermite almacenar multiples valores
     //Aarreglos Indexados
     //Declaracoin con array

     $frutas = array("manzana", "pera", "uva");
     echo $frutas[1];
     echo "<hr>";

     echo "<pre>";
     var_dump($frutas);
     echo "<pre>";
     echo "<hr>";
     //sintaxis corta con array
     $colores = ["rojo","negro", "blanco"];
     echo "<pre>";
     var_dump($colores);
     echo "<pre>";
     echo "<hr>";

     //Agregar un elemento al final del arreglo
     $colores[] = "gris";
     $colores[1] = "Azul";
     $colores[10] = "Purpura";
     var_dump($colores);
     
?>