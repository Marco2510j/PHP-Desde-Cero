<?php
   //estructura de control de bucle
   //esta tien un inicio y un fin y un acumulador

   for ($i=1; $i <=10 ; $i++) { 
       echo $i;
   }
   echo "<hr>";

   //Tabla de multipilicar
   $numero = 100;
   for ($i=1; $i <=10 ; $i++) { 
    $tabla = $numero . "x" . $i. "=". ($numero * $i);
    echo $tabla . "<br>";
   }
?>