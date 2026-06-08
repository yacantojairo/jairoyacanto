<html>

<head>
    <title>formulario Modificar Datos</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-utilities.min.css" rel="stylesheet">
</head>

<body bgcolor="#D2EBF7">

<h1>Modificar datos de alumnos</h1>

<?php


$form_id = $_POST["id"];

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_nombre = "examen";

$enlace = mysqli_connect($db_host, $db_user, $db_pass, $db_nombre);

if (!$enlace) {
    echo "Error: No se pudo conectar a la base de datos $db_nombre ." . PHP_EOL;
    exit();
}


$consulta = "Select * FROM alumno WHERE id='$form_id'";

if (!($resultado = mysqli_query($enlace, $consulta))) {

    echo "<p>Error: La consulta sql tiene problema, verificar.</p> <br>";
    echo "<p>$consulta</p> ";
    exit();
}

echo "<p> Conexión a la base de datos $db_nombre y consulta correcta. </p>";

$row = mysqli_fetch_row($resultado);


?>

<form method="post" action="alumno_modificar_procesa.php">

<table width="300" border="1">

<tr>
    <td width="70"><b>id</b></td>

    <td width="300">


    <input type="text" readonly name="id"
    value="<?php echo $row[0] ?>" >

    </td>
</tr>

<tr>
    <td width="70"><b>Nombre</b></td>

    <td width="300">

    <input type="text" name="nom"
    value="<?php echo $row[1] ?>" required>

    <input type="hidden" name="id2"
    value="<?php echo $row[0] ?>" required>

    </td>
</tr>

<tr>
    <td><b>DNI</b></td>

    <td>
    <input type="text" name="dni"
    value="<?php echo $row[2] ?>" required>

    </td>
</tr>

<tr>
    <td><b>Telefono</b></td>

    <td>
    <input type="text" name="telefono"
    value="<?php echo $row[3] ?>" required>

    </td>
</tr>

<tr>
    <td><b>Mail</b></td>

    <td>
    <input type="text" name="mail"
    value="<?php echo $row[4] ?>" required>

    </td>
</tr>

<tr>
    <td><b>Direccion</b></td>

    <td>
    <input type="text" name="direccion"
    value="<?php echo $row[5] ?>" required>

    </td>
</tr>

<tr>

    <td colspan="2" align="center">


    <input type="submit" value="Modificar Alumno"
    onclick=" return confirm('Está seguro que quiere modificar los datos?')">

    </td>

</tr>

</table>

</form>

</body>
</html>

<?php

mysqli_close($enlace);

?>

<footer class="bg-dark text-white text-center p-3 mt-4">
    Jairo Yacanto - Programacion III 2026
</footer>