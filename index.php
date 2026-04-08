<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");



} else {
    header("Location: auth/login.php");
}
?>

<head>
    <meta charset="UTF-8">
    <title>Panel de Tareas</title>
    <link rel="stylesheet" href="estilo/estilo.css">
</head>
