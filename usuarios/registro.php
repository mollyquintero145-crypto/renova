<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrarse - ReNova</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<div class="formulario">
    <h2>Crear cuenta en ReNova</h2>
    <form action="guardar_usuario.php" method="POST">
        <label>Nombre completo:</label>
        <input type="text" name="nombre" required>
        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>
        <label>Teléfono:</label>
        <input type="text" name="telefono">
        <label>Contraseña:</label>
        <input type="password" name="contrasena"
               minlength="8" required>
        <button type="submit">Registrarme</button>
    </form>
</div>
</body>
</html>