<?php
include("../config/conexion.php");

$titulo = $_POST['titulo'];
$descripcion = $_POST['descripcion'];
$usuario_id = $_POST['usuario_id'];

$sql = "INSERT INTO tareas (titulo, descripcion, usuario_id)
VALUES ('$titulo', '$descripcion', '$usuario_id')";

$conexion->query($sql);

header("Location: listar.php");
?>