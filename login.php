<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Iniciar sesion</h2>

    <form action="validar.php" method="POST">
        <label> Usuario: </label>
        <input type="text" name="usuario" required>
        <br></br>

        <label>clave: </clave>
        <input type="password" name="contrasenia" required>
        <br></br>
        
        <input type="submit" value="ingresar">
</form>
</body>
</html>