<?php

$form_id = $_GET["id"];

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_nombre = "examen";

$enlace = mysqli_connect($db_host,$db_user,$db_pass,$db_nombre);

if(!$enlace)
{
    die("Error al conectar con la base de datos");
}

$consulta = "DELETE FROM alumno
             WHERE id='$form_id'";

if(!mysqli_query($enlace,$consulta))
{
    die("Error al eliminar el alumno");
}

mysqli_close($enlace);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumno Eliminado</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f5f5;
        }

        .titulo{
            background:#001f5c;
            color:white;
            padding:20px;
            text-align:center;
            margin-bottom:40px;
        }

        .caja{
            max-width:700px;
            margin:auto;
        }

    </style>

</head>
<body>

<div class="titulo">

    <h2>Sistema de Mesas de Examen</h2>

    <p>Eliminar Alumno</p>

</div>

<div class="container">

    <div class="caja">

        <div class="card shadow">

            <div class="card-header text-center">
                <h3>Operación Exitosa</h3>
            </div>

            <div class="card-body text-center">

                <div class="alert alert-success">
                    El alumno fue eliminado correctamente.
                </div>

            </div>

            <div class="card-footer text-center">

                <a href="listado_alumnos.php"
                   class="btn btn-primary">
                    Ver Listado
                </a>

                <a href="menu_principal.php"
                   class="btn btn-secondary">
                    Menú Principal
                </a>

            </div>

        </div>

        <div class="text-center mt-4 text-secondary">

            <strong>Jairo Yacanto</strong><br>
            Programación III - TSDS

        </div>

    </div>

</div>

</body>
</html>