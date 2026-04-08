<?php
include("../config/conexion.php");
$usuarios = $conexion->query("SELECT * FROM usuarios");
?>

<h2>Crear tarea</h2>

<form action="crear.php" method="POST">
    <input name="titulo" placeholder="Título" required>
    <input name="descripcion" placeholder="Descripción">

    <select name="usuario_id">
        <?php while($u = $usuarios->fetch_assoc()): ?>
            <option value="<?= $u['id'] ?>"><?= $u['nombre'] ?></option>
        <?php endwhile; ?>
    </select>

    <button>Guardar</button>
</form>