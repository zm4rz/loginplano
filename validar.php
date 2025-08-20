<?php

include("conexion.php");

$usuario = $_POST['usuario'];
$clave = $_POST['contrasenia'];

$sql = "SELECT * FROM tb_login2 WHERE Nombre= '$usuario' AND Contrasenia='$clave'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){

    header("location: bienvenido.php");
    exit();

}else{

    echo "USUARIO Y CONTRASEÑA INCORRECTOS";
}

?>