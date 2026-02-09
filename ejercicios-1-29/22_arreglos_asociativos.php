<?php
   //Que es un arreglo asociativo
   //Utilizan claves o keys, estan personalizadas en lugar de usar indices

   //Declaracion
   $persona = array(
    "nombre" => "Marco",
    "edad" => "25",
    "ciudad" => "CDMX"
   );
   $productos = [
    "nombre" => "Laptop",
    "precio" => 1000,
    "marca" => "Dell"
   ];
   //Acceso
   echo $persona["nombre"];

   //Agregar elementos
   $persona["profecion"] = "Ing";
   echo "<pre>";
   var_dump($persona);
   echo "<pre>";
?>