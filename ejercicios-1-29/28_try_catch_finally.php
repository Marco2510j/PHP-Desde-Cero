<?php
//Es una estructura de control de errores
    //Permite ejecutsr codigo que puede fallar
    //Captura y maneja errores
    //finally es opcinal pero recomendado

    try {
        $a = 10;
        $b = 0;
        if($b === 0){
            throw new Exception("No se puede dividir entre cero");
        }
        echo $a / $b;
    } catch (\Throwable $th) {
        echo $th->getMessage();
    }finally{
        echo "Operacion Finalizada";
    }
    echo "<hr>";
    //validacion de email, esto puede venir por formulariol
    try {
        $email = "correo@php.com";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El correo no es valido");
        }
        echo "Correo valido $email";
    } catch (Exception $th) {
        echo "Error" . $th->getMessage();
        //throw $th;
    }



