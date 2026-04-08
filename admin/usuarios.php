<?php
include("../config/conexion.php");

// Insertar usuario
if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $rol = $_POST['rol'];

    $sql = "INSERT INTO usuarios (nombre, email, contraseña, rol_id)
            VALUES ('$nombre','$email','$pass','$rol')";
    $conexion->query($sql);
}

// Obtener usuarios
$usuarios = $conexion->query("SELECT u.*, r.rol_nombre 
FROM usuarios u JOIN roles r ON u.rol_id=r.rol_id");
?>

<h2>Usuarios</h2>

<form method="POST">
    <input name="nombre" placeholder="Nombre" required>
    <input name="email" placeholder="Email" required>
    <input name="password" placeholder="Contraseña" required>

    <select name="rol">
        <option value="1">Administrador</option>
        <option value="2">Gerente</option>
        <option value="3">Miembro</option>
    </select>

    <button>Crear</button>
</form>

<hr>

<?php while($u = $usuarios->fetch_assoc()): ?>
<p><?= $u['nombre'] ?> - <?= $u['rol_nombre'] ?></p>
<?php endwhile; ?>