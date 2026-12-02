<?php
include("../includes/conexion.php");
if (
    isset($_POST['nombre']) &&
    isset($_POST['correo']) &&
    isset($_POST['contrasena'])
) {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $contrasena = $_POST['contrasena'];
    // Encriptar la contraseña
    $hash = password_hash(
        $contrasena,
        PASSWORD_DEFAULT
    );
    // Preparar la consulta
    $sql = "INSERT INTO usuario
    (rol_id, nombre, correo, telefono, contrasena_hash)
    VALUES (2, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "ssss",
        $nombre,
        $correo,
        $telefono,
        $hash
    );
    if ($stmt->execute()) {
        echo "Cuenta creada correctamente.";
        echo '<a href="login.php">Iniciar sesión</a>';
    } else {
        echo "No se pudo crear la cuenta. Verifica los datos.";
    }
    $stmt->close();
} else {
    echo "Faltan datos.";
}
$conexion->close();
?>