<?php
// Conexión a la base de datos con PDO. Cambia estos datos por los tuyos.
function conectar(): PDO {
    $host = 'localhost';
    $db   = 'residuos_db';
    $user = 'root';
    $pass = '';          // en XAMPP normalmente vacío
    $dsn  = getenv('DB_DSN') ?: "mysql:host=$host;dbname=$db;charset=utf8mb4";

    return new PDO($dsn, getenv('DB_DSN') ? null : $user, getenv('DB_DSN') ? null : $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
