<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 2) {
    echo "Acceso denegado";
    exit();
}
?>


<h2>Panel Gerente</h2>

<a href="../tareas/listar.php">Gestionar tareas</a><br>
<a href="../auth/logout.php">Cerrar sesión</a>


<head>
    <meta charset="UTF-8">
    <title>Panel Gerente</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>

