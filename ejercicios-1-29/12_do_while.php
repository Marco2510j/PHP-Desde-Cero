<?php
   //si necesitas al menos una iteracion segura
   //y una evalucaion segura usa do while

   //Validacion simple

   do {
    $respuesta = "no";
    echo "¿Continuar? (si/no): $respuesta";
   } while ($respuesta === "si");
   echo "<hr>";
   //iteracion garantizada
   $contador = 1;
   do {
    echo "ejecucion #$contador";
    $contador = $contador +1; //$contador ++;
    echo "<br>";
   } while ($contador <= 3);
?>