<?php

$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "login2";

$conn = mysqli_connect($servidor, $usuario, $clave, $bd);

if(!$conn){
    die("error de conexion" . mysqli_connect_error());

}

?>