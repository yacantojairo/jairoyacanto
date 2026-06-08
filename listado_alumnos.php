<?php
session_start();

if(!isset($_SESSION["nombre"]))
{
    header("Location: login.html");
    exit();
}

$conexion = mysqli_connect("localhost","root","","examen");

$sql = "SELECT * FROM alumno";
$resultado = mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Alumnos</title>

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

    </style>

</head>

<body>

<div class="titulo">

    <h2>Sistema de Mesas de Examen</h2>

    <p>Gestión de Alumnos</p>

</div>

<div class="container">

    <div class="mb-3">

        <a href="menu_principal.php"
           class="btn btn-secondary">
            Menú Principal
        </a>

        <a href="nuevo_alumno.html"
           class="btn btn-success">
            Nuevo Alumno
        </a>

    </div>

    <div class="card shadow">

        <div class="card-header">
            <h3>Listado de Alumnos</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <tr>
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>

                <?php while($fila=mysqli_fetch_assoc($resultado)) { ?>

                <tr>

                    <td><?php echo $fila["dni"]; ?></td>

                    <td><?php echo $fila["nombre"]; ?></td>

                    <td><?php echo $fila["telefono"]; ?></td>

                    <td><?php echo $fila["email"]; ?></td>

                    <td><?php echo $fila["Direccion"]; ?></td>

                    <td>

                        <form method="post" action="alumno_modificar.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                            <input type="submit" value="Editar" class="btn btn-warning btn-sm">
                        </form>

                        <a href="eliminar_alumno.php?id=<?php echo $fila['id']; ?>"
                        class="btn btn-danger btn-sm"
                        nclick="return confirm('¿Desea eliminar este alumno?');">
                        Eliminar
                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

    <div class="text-center mt-4 text-secondary">

        <strong>Jairo Yacanto</strong><br>
        Programación III - TSDS

    </div>

</div>

</body>
</html>