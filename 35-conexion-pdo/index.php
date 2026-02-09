<?php
    //Diferencia entre mysqli -> se conecta a diversas bases de datos
    try {
        $servidor = "localhost";
        $usuario = "root";
        $password = "";
        $bd = "curso";
        $conexion = new PDO("mysql:host=$servidor;dbname=$bd", $usuario, $password);
        $nombre = "Linux";
        $email = "linux@github.com";
        $sql  = "INSERT INTO t_usuarios(nombre, email)
             VALUES (:nombre, :email)";
        $stmt = $conexion ->prepare($sql);
        $stmt -> bindParam(':nombre', $nombre);
        $stmt -> bindParam(':email', $email);
        $stmt->execute();
        echo "Usuario Agregado con exito!!";
    } catch (\Throwable $th) {
        echo "Error: " . $th->getMessage();
    }

?>