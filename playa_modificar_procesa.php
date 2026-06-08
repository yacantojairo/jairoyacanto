<html>

<head>
    <title>Modificar Alumno</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-utilities.min.css" rel="stylesheet">
</head>

<body bgcolor="#DDE0F0">

<h1>Actualizar datos del Alumno </h1>

<?php


$form_id = $_POST["id"]; // servirá para indicar que registro actualizar
$form_nom= $_POST["nom"];
$form_dni = $_POST["dni"];
$form_telefono = $_POST["telefono"];
$form_mail = $_POST["mail"];
$form_direccion = $_POST["direccion"];

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_nombre = "examen";

$enlace = mysqli_connect($db_host, $db_user, $db_pass, $db_nombre);

if (!$enlace) {

    echo "Error: No se pudo conectar a la base de datos $db_nombre ." . PHP_EOL;
    exit();
}


$consulta = "UPDATE alumno SET id='$form_id',
nombre='$form_nom',
dni='$form_dni',
telefono='$form_telefono',
email='$form_mail'
direccion='$form_direccion'
WHERE id='$form_id'";

if (!mysqli_query($enlace, $consulta)) {

    echo "<p>Error: La consulta sql tiene problema, verificar.</p> <br>";
    echo "<p>$consulta</p> ";
    exit();
}

echo "<p> Conexión a la base de datos $db_nombre y consulta correcta. </p>";

?>

<p>Los siguientes datos han sido modificados correcctamente!!! </p>

<table border="1" width="90%">

<tr>
    <td>ID</td>
    <td>Nombre</td>
    <td>DNI</td>
    <td>Telefono</td>
    <td>Mail</td>
    <td>Direccion</td>
</tr>

<?php

echo "<tr>";

echo "<td>$form_id</td>";
echo "<td>$form_nom</td>";
echo "<td>$form_dni</td>";
echo "<td>$form_telefono</td>";
echo "<td>$form_mail</td>";
echo "<td>$form_direccion</td>";

echo "</tr>";

mysqli_close($enlace);

?>

</table>


<br>
<a href="listado_playa.php"> ir al Listado de turnos </a>

<br>
<a href="playa_accion_formulario.php"> Modificar otro Turno </a>

<br>
<a href="playa_insertar_formulario.html"> Cargar Turnos </a>

<footer class="bg-dark text-white text-center p-3 mt-4">
    Jairo Yacanto - Programacion III 2026
</footer>

</body>
</html>