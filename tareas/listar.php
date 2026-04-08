<?php
include("../config/conexion.php");

$sql = "SELECT t.*, u.nombre 
FROM tareas t
JOIN usuarios u ON t.usuario_id = u.id";

$resultado = $conexion->query($sql);

while ($fila = $resultado->fetch_assoc()) {
    echo "<p>{$fila['titulo']} - {$fila['estado']} - {$fila['nombre']}</p>";
}
?>