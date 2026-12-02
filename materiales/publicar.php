<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../usuarios/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Publicar material - ReNova</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<div class="formulario">
    <h2>Publicar material RCD</h2>
    <form action="guardar.php" method="POST">
        <label>Nombre del material:</label>
        <input type="text"
               name="tipo_material"
               required>
        <label>Categoría:</label>
        <select name="categoria_id" required>
            <option value="">Selecciona</option>
            <option value="1">Madera</option>
            <option value="2">Cerámica</option>
            <option value="3">Metales</option>
            <option value="4">Pintura</option>
            <option value="5">Otros</option>
        </select>
        <label>Cantidad:</label>
        <input type="number"
               name="cantidad"
               min="0.01"
               step="0.01"
               required>
        <label>Unidad de medida:</label>
        <select name="unidad" required>
            <option value="kg">Kilogramos</option>
            <option value="m3">Metros cúbicos</option>
            <option value="unidades">Unidades</option>
        </select>
        <label>Estado del material:</label>
        <select name="estado_material" required>
            <option value="Bueno">Bueno</option>
            <option value="Regular">Regular</option>
        </select>
        <label>Ciudad:</label>
        <input type="text"
               name="ciudad"
               required>
        <label>Dirección:</label>
        <input type="text"
               name="direccion"
               required>
        <label>Modalidad:</label>
        <select name="modalidad" required>
            <option value="Venta">Venta</option>
            <option value="Intercambio">Intercambio</option>
            <option value="Donación">Donación</option>
        </select>
        <label>Descripción:</label>
        <textarea name="caracteristicas"
                  required></textarea>
        <button type="submit">
            Publicar material
        </button>
    </form>
</div>
</body>
</html>