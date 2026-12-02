<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - ReNova</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<div class="formulario">
    <h2>Bienvenido a ReNova</h2>
    <form action="validar.php" method="POST">
        <label>Correo electrónico:</label>
        <input type="email"
               name="correo"
               required>
        <label>Contraseña:</label>
        <input type="password"
               name="contrasena"
               required>
        <button type="submit">
            Iniciar sesión
        </button>
    </form>
</div>
</body>
</html>