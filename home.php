<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hola</title>
</head>
<body>
    <h1>hola amaia</h1>
    
    <?php
        $user = $_POST ['usuario']; // lo de las entre comillas es el NAME del input 
        $pass= $_POST ['clave'];

        if ($user == "amaia" && $pass == "1234") {  // == si no pones eso no funciona el IF eso es lo que hace la condicion
            echo "gracias";
        } else {
            echo "no puedes entrar"; // operadores: == es para comparar que son iguales, != distinto
        }
    ?>
</body>
</html>
