<?php

$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "renovas_db";

// Crear la conexion
$conexion = new mysqli(
    $host,
    $usuario,
    $contrasena,
    $base_datos
);

// Verificar la conexion
if ($conexion->connect_error) {
    die("Error de conexion: " .
        $conexion->connect_error);
}

// Configurar caracteres
$conexion->set_charset("utf8mb4");

?>
