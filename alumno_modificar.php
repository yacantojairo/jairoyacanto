<?php

$form_id = $_POST["id"];

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_nombre = "examen";

$enlace = mysqli_connect($db_host,$db_user,$db_pass,$db_nombre);

if(!$enlace)
{
    die("Error al conectar con la base de datos");
}

$consulta = "SELECT * FROM alumno WHERE id='$form_id'";

$resultado = mysqli_query($enlace,$consulta);

if(!$resultado)
{
    die("Error en la consulta");
}

$row = mysqli_fetch_row($resultado);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Alumno</title>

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

    <p>Modificar Alumno</p>

</div>

<div class="container">

    <div class="caja">

        <div class="card shadow">

            <div class="card-header text-center">
                <h3>Editar Datos del Alumno</h3>
            </div>

            <div class="card-body">

                <form method="post" action="alumno_modificar_procesa.php">

                    <div class="mb-3">
                        <label class="form-label">ID</label>

                        <input type="text"
                               name="id"
                               class="form-control"
                               value="<?php echo $row[0] ?>"
                               readonly>

                        <input type="hidden"
                               name="id2"
                               value="<?php echo $row[0] ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>

                        <input type="text"
                               name="nom"
                               class="form-control"
                               value="<?php echo $row[1] ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">DNI</label>

                        <input type="text"
                               name="dni"
                               class="form-control"
                               value="<?php echo $row[2] ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>

                        <input type="text"
                               name="telefono"
                               class="form-control"
                               value="<?php echo $row[3] ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mail</label>

                        <input type="email"
                               name="mail"
                               class="form-control"
                               value="<?php echo $row[4] ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dirección</label>

                        <input type="text"
                               name="direccion"
                               class="form-control"
                               value="<?php echo $row[5] ?>"
                               required>
                    </div>

                    <div class="d-grid">

                        <button type="submit"
                                class="btn btn-warning"
                                onclick="return confirm('¿Está seguro que desea modificar los datos?')">

                            Modificar Alumno

                        </button>

                    </div>

                </form>

            </div>

            <div class="card-footer text-center">

                <a href="listado_alumnos.php"
                   class="btn btn-primary">
                    Volver al Listado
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

<?php
mysqli_close($enlace);
?>