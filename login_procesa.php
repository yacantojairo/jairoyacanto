<?php

session_start();

$conexion = mysqli_connect("localhost","root","","examen");

if(!$conexion)
{
    die("Error de conexión");
}

$email = $_POST["email"];
$clave = $_POST["clave"];

$sql = "SELECT * FROM usuario
        WHERE email='$email'
        AND clave='$clave'";

$resultado = mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado) > 0)
{
    $fila = mysqli_fetch_assoc($resultado);

    $_SESSION["nombre"] = $fila["nombre"];
    $_SESSION["rol"] = $fila["rol"];

    header("Location: menu_principal.php");
    exit();
}
else
{
    echo "Usuario o contraseña incorrectos";
}

?>