<?php
include("../config/conexion.php");

$sql = "SELECT t.*, u.nombre 
FROM tareas t 
JOIN usuarios u ON t.usuario_id = u.id";

$resultado = $conexion->query($sql);
?>

<h2>Lista de tareas</h2>

<a href="crear_form.php">Crear tarea</a><br><br>

<?php while($t = $resultado->fetch_assoc()): ?>
    <p>
        <?= $t['titulo'] ?> | 
        <?= $t['estado'] ?> | 
        <?= $t['nombre'] ?>

        <a href="editar.php?id=<?= $t['id'] ?>">Editar</a>
        <a href="eliminar.php?id=<?= $t['id'] ?>">Eliminar</a>
    </p>
<?php endwhile; ?>

<a href="../auth/logout.php">Cerrar sesión</a>
