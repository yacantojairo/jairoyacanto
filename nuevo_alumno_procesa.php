<?php

$form_nom = $_POST["nombre"];
$form_dni = $_POST["dni"];
$form_cel = $_POST["telefono"];
$form_mail = $_POST["mail"];
$form_dir = $_POST["direccion"];

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_nombre = "examen";

$enlace = mysqli_connect($db_host,$db_user,$db_pass,$db_nombre);

if(!$enlace)
{
    die("Error al conectar con la base de datos");
}

$consulta = "INSERT INTO alumno
(nombre,dni,telefono,email,direccion)
VALUES
('$form_nom','$form_dni','$form_cel','$form_mail','$form_dir')";

if(!mysqli_query($enlace,$consulta))
{
    die("Error al ejecutar la consulta");
}

mysqli_close($enlace);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumno Guardado</title>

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
            max-width:800px;
            margin:auto;
        }

    </style>

</head>

<body>

<div class="titulo">

    <h2>Sistema de Mesas de Examen</h2>

    <p>Alumno Registrado Correctamente</p>

</div>

<div class="container">

    <div class="caja">

        <div class="card shadow">

            <div class="card-header text-center">
                <h3>Datos Guardados</h3>
            </div>

            <div class="card-body">

                <div class="alert alert-success">
                    El alumno fue cargado correctamente.
                </div>

                <table class="table table-bordered">

                    <tr>
                        <th>Nombre</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Mail</th>
                        <th>Dirección</th>
                    </tr>

                    <tr>
                        <td><?php echo $form_nom; ?></td>
                        <td><?php echo $form_dni; ?></td>
                        <td><?php echo $form_cel; ?></td>
                        <td><?php echo $form_mail; ?></td>
                        <td><?php echo $form_dir; ?></td>
                    </tr>

                </table>

            </div>

            <div class="card-footer text-center">

                <a href="listado_alumnos.php"
                   class="btn btn-primary">
                    Ver Listado
                </a>

                <a href="nuevo_alumno.html"
                   class="btn btn-success">
                    Cargar Otro Alumno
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