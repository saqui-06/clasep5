<?php
include("../config/conexion.php");

$id = $_GET['id'];

if ($_POST) {
    $estado = $_POST['estado'];

    $conexion->query("UPDATE tareas SET estado='$estado' WHERE id=$id");
    header("Location: listar.php");
}

$tarea = $conexion->query("SELECT * FROM tareas WHERE id=$id")->fetch_assoc();
?>

<h2>Editar estado</h2>

<form method="POST">
    <select name="estado">
        <option>Pendiente</option>
        <option>En proceso</option>
        <option>Completado</option>
    </select>

    <button>Actualizar</button>
</form>