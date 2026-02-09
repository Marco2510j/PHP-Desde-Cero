<?php
     if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(!empty($nombre = $_POST['nombre'])){
            echo "El Nombre es $nombre";
        }else{
            echo " No mandaste el Nombre";
        }
     }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Porcesar Formulario en el mismo Script</h1>
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
        Ecribe tu nombre
        <br>
        <input type="text" name="nombre">
        <br>
        <button>Procesar</button>

    </form>
</body>
</html>