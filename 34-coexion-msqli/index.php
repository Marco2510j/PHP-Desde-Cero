<?php
    //Conexion con mysqli
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "curso";
    $conexion = mysqli_connect($servidor, $usuario, $password, $bd);

    $nombre = "Marco";
    $email = "Antonio_200022@hotmail.com";

    $sql = "INSERT INTO t_usuarios (nombre, email)
           VALUES ('$nombre', '$email')";

    if(mysqli_query($conexion, $sql)){
        echo "usuario agregado con exito";
    }else{
        echo "Usuario no agregado" . mysqli_error($conexion);
    }
    mysqli_close($conexion);
