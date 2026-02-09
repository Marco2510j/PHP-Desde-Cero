<?php
    //if else:
    //si no es verdadero entonces hacemos esto

    //verificar  si un numero es positivo o negativo
    $numero = 5;
    if ($numero >= 0) {
        echo "Tenemos un positivo o cero y es $numero";
        # code...
    } else {
        echo "El numero $numero es negativo!!";
        # code...
    }

    echo "<hr>";
    //Verificar si un usuario esta logueado
    $usuarioLogueado = true;
    if ($usuarioLogueado) {
        echo "Bienvenido!!";
        # code...
    } else {
        echo "Por favor inicia sesion";
        # code...
    }
    
    

?>