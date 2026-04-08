<?php
session_start();
if ($_SESSION['rol'] != 1) {
    echo "Acceso denegado";
    exit();
}
?>


<h2>Panel Administrador</h2>

<a href="../tareas/listar.php">Ver tareas</a><br>
<a href="usuarios.php">Gestionar usuarios</a><br>
<a href="../auth/logout.php">Cerrar sesión</a>


<head>
    <meta charset="UTF-8">
    <title>Panel Gerente</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>

