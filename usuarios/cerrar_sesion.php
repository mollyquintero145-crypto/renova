<?php
session_start();
// Eliminar los datos de la sesion
session_unset();
// Destruir la sesion
session_destroy();
// Volver al inicio
header("Location: ../index.php");
exit();
?>