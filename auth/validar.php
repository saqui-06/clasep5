<?php
session_start();
include("../config/conexion.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $usuario = $resultado->fetch_assoc();

    if ($password == $usuario['contraseña']) {

        $_SESSION['usuario'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol_id'];

       if ($usuario['rol_id'] == 1) {
    header("Location: ../admin/index.php");
} elseif ($usuario['rol_id'] == 2) {
    header("Location: ../gerente/index.php");
} else {
    header("Location: ../miembro/index.php");
}
        exit();

    } else {
        header("Location: login.php?error=1");
    }

} else {
    header("Location: login.php?error=1");
}
?>