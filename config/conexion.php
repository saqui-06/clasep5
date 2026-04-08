<?php
$conexion = new mysqli("localhost", "root", "", "gestion_tarea");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>

