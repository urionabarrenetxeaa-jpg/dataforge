<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
</head>
<body>
    <h1>LOGIN</h1>

    <form  method="post" action="home.php">
<!--
    metodo de post es un metodo para que no se vea el usuario y la contraseña USARLO SI O SI 
-->
        <br>

        <label for = "usuario"> usuario: </label>
        <input type = "text" name = "usuario"> </input>

        </br>

        <br>

        <label for = "contraseña"> contraseña: </label>
        <input type = "password" name = "clave"> </input>

        </br>

        <input type = "submit" name="btn_enviar" value="enviar"> </input>

    </form>
    
</body>
</html>