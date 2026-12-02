<?php
session_start();
include("../includes/conexion.php");
if (
    isset($_POST['correo']) &&
    isset($_POST['contrasena'])
) {
    $correo = trim($_POST['correo']);
    $contrasena = $_POST['contrasena'];
    $sql = "SELECT usuario_id, nombre,
            contrasena_hash, rol_id
            FROM usuario
            WHERE correo = ? AND estado = 'activo'";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();
        if (
            password_verify(
                $contrasena,
                $usuario['contrasena_hash']
            )
        ) {
            $_SESSION['usuario_id'] =
                $usuario['usuario_id'];
            $_SESSION['nombre'] =
                $usuario['nombre'];
            $_SESSION['rol_id'] =
                $usuario['rol_id'];
            header("Location: ../index.php");
            exit();
        }
    }
    echo "Correo o contraseña incorrectos.";
    $stmt->close();
} else {
    echo "Se deben completar todos los campos.";
}
$conexion->close();
?>