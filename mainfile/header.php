<html>

<head>
    <title>PHP CRUD usando POO con MySQLi en MVC</title>
    <link href="mainfile/css/style.css" type="text/css" rel="stylesheet" />
</head>

<body>
    <h2>PHP CRUD usando POO con MySQLi en MVC</h2>
    <div>
        <ul class="menu-list">
            <li><a href="index.php?action=student">Estudiante</a></li>
            <li><a href="index.php?action=attendance">Asistencia</a></li>
            <?php
            if (isset($_SESSION["rol"]) && $_SESSION["rol"] <= 2) {
            ?>
            <li><a href="index.php?action=usuario">Usuario</a></li>
            <li><a href="index.php?action=rol">Rol</a></li><?php
            }
            ?>
            <li>
            <?php
            if (isset($_SESSION["usuario"])){
                echo '<a href="index.php?action=login&logout=true">Cerrar sesión ('. $_SESSION["usuario"].')</a>';
            }
            ?>
            </li>
        </ul>
    </div>