<?php
include("../config/conexion.php");

$id = $_GET['id'];

$conexion->query("DELETE FROM tareas WHERE id=$id");

header("Location: listar.php");
?>