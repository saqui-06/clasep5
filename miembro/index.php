<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 3) {
    echo "Acceso denegado";
    exit();
}
?>

<a href="../tareas/listar.php">Ver tareas</a><br>
<a href="../auth/logout.php">Cerrar sesión</a>


<head>
    <meta charset="UTF-8">
    <title>Panel Gerente</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
