<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<div class="container">
    <h2>Iniciar Sesión</h2>

    <form action="validar.php" method="POST">
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>

<?php if(isset($_GET['error'])): ?>
    <p style="color:red;">Credenciales incorrectas</p>
<?php endif; ?>


<head>
    <meta charset="UTF-8">
    <title>Panel Gerente</title>
    
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>


