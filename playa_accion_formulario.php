<html>

<head>
    <title>Listado Playa</title>
    <meta http-equiv="Content-Type" content="text/html" charset="UTF-8" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-utilities.min.css" rel="stylesheet">
</head>

<body bgcolor="#DDE0F0">
<h1>Listado de Autos</h1>

<?php

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_nombre = "playa";

$enlace = mysqli_connect($db_host, $db_user, $db_pass, $db_nombre);

if (!$enlace) {
    echo "Error: No se pudo conectar a $db_nombre ." . PHP_EOL;
    exit();
}

$consulta = "SELECT * FROM turno ";

if (!($resultado = mysqli_query($enlace, $consulta))) {
    echo "<p>Error: La consulta sql tiene problema, verificar($consulta).</p> <br>";
    exit();
}

echo "<p> Conexión a la base de datos $db_nombre y consulta correcta. </p>";
echo "<h3>Total de alumnos cargados: " . mysqli_num_rows($resultado) . "</h3>";

?>

<table border="1" width="90%">
<tr>
    <td bgcolor="#FFFFCC">Identificador</td>
    <td>Patente</td>
    <td>Fecha</td>
    <td>Horas</td>
    <td>Monto</td>
    <td></td>
    <td></td>
</tr>

<?php

while ($row = mysqli_fetch_row($resultado)) {

    echo "<tr>";

    echo "<td>$row[0]</td>";
    echo "<td>$row[1]</td>";
    echo "<td>$row[2]</td>";
    echo "<td>$row[3]</td>";
    echo "<td>$row[4]</td>";

    echo "<td>

    <form method='post' action='playa_eliminar_procesa.php'>

    <input type='hidden' name='id' value='$row[0]' >

    <input type='submit' value='Borrar Turno'>

    </form>

    </td>";

    echo "<td>

    <form method='post' action='playa_modificar_turno.php'>

    <input type='hidden' name='id' value='$row[0]' >

    <input type='submit' value='Editar datos Turno'>

    </form>

    </td>";

    echo "</tr>";
}

mysqli_free_result($resultado);

mysqli_close($enlace);
?>


</table>

<footer class="bg-dark text-white text-center p-3 mt-4">
    Jairo Yacanto - Programacion III 2026
</footer>
</body>
</html>