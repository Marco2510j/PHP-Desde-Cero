<?php
    //Es una estrucutra de control de repeticion
    //que se ejecuta mientras su condicipn sea verdadera
    
    //Como hacer un bucle infinito
    //while (true) {
    //    echo "Hola";
    //}
    //Contar numeros
    $numero = 1;
    while($numero <= 3){
        echo "el numero es $numero";
        echo "<br>";
        $numero = $numero + 1;
    }
    echo "<hr>";

    //Repetir un mensaje con while
    $veces = 1;
    while ($veces <= 4) {
        echo " $veces . - Hola que tal";
        echo "<br>";
        $veces++;
    }
?>