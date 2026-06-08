<?php
session_start();

if(!isset($_SESSION["nombre"]))
{
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Principal</title>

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
        }

        .menu-card{
            transition:0.3s;
        }

        .menu-card:hover{
            transform:scale(1.03);
        }

    </style>

</head>
<body>

<div class="titulo">

    <h2>Sistema de Mesas de Examen</h2>

    <p>
        Bienvenido <?php echo $_SESSION["nombre"]; ?>
    </p>

    <p>
        Rol: <?php echo $_SESSION["rol"]; ?>
    </p>

</div>

<div class="container mt-5">

    <div class="row g-4">

        <?php
        if($_SESSION["rol"] == "Administrador")
        {
        ?>

        <div class="col-md-4">
            <div class="card menu-card">
                <div class="card-body text-center">

                    <h4>Alumnos</h4>

                    <a href="listado_alumnos.php"
                       class="btn btn-primary">
                        Ingresar
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card menu-card">
                <div class="card-body text-center">

                    <h4>Profesores</h4>

                    <a href="profesores.php"
                       class="btn btn-primary">
                        Ingresar
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card menu-card">
                <div class="card-body text-center">

                    <h4>Materias</h4>

                    <a href="materias.php"
                       class="btn btn-primary">
                        Ingresar
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card menu-card">
                <div class="card-body text-center">

                    <h4>Mesas</h4>

                    <a href="mesas.php"
                       class="btn btn-success">
                        Ingresar
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card menu-card">
                <div class="card-body text-center">

                    <h4>Usuarios</h4>

                    <a href="listado_usuarios.php"
                       class="btn btn-dark">
                        Ingresar
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card menu-card">
                <div class="card-body text-center">

                    <h4>Listados</h4>

                    <a href="listados.php"
                       class="btn btn-info">
                        Ingresar
                    </a>

                </div>
            </div>
        </div>

        <?php
        }
        ?>

        <div class="col-md-4">
            <div class="card menu-card">
                <div class="card-body text-center">

                    <h4>Inscripciones</h4>

                    <a href="inscripciones.php"
                       class="btn btn-warning">
                        Ingresar
                    </a>

                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">

        <a href="cerrar.php"
           class="btn btn-danger">
            Cerrar Sesión
        </a>

    </div>

</div>

</body>
</html>