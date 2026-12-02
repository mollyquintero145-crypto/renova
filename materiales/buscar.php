<?php
include("../includes/conexion.php");
$sql = "SELECT
        p.publicacion_id,
        p.titulo,
        p.modalidad,
        m.tipo_material,
        m.cantidad,
        m.unidad,
        m.estado_material,
        u.ciudad
        FROM publicacion p
        INNER JOIN material_rcd m
        ON p.material_id = m.material_id
        INNER JOIN ubicacion u
        ON m.ubicacion_id = u.ubicacion_id
        WHERE p.disponibilidad = 'Disponible'";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Materiales disponibles - ReNova</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<h1>Materiales disponibles</h1>
<div class="contenedor-tarjetas">
<?php while ($fila = $resultado->fetch_assoc()) { ?>
    <div class="tarjeta">
        <h3>
            <?php
            echo htmlspecialchars($fila['titulo']);
            ?>
        </h3>
        <p>
            Cantidad:
            <?php echo htmlspecialchars($fila['cantidad']); ?>
            <?php echo htmlspecialchars($fila['unidad']); ?>
        </p>
        <p>
            Estado:
            <?php echo htmlspecialchars($fila['estado_material']); ?>
        </p>
        <p>
            Ciudad:
            <?php echo htmlspecialchars($fila['ciudad']); ?>
        </p>
        <p>
            Modalidad:
            <?php echo htmlspecialchars($fila['modalidad']); ?>
        </p>
    </div>
<?php } ?>
</div>
</body>
</html>
<?php
$conexion->close();
?>