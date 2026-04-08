<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: auth/login.php");
    exit();
}

$rol = $_SESSION['rol'];

if ($rol == 1) {
    header("Location: admin/index.php");
} elseif ($rol == 2) {
    header("Location: gerente/index.php");
} else {
    header("Location: miembro/index.php");
}
?>
