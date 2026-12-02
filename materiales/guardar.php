<?php
session_start();
include("../includes/conexion.php");
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../usuarios/login.php");
    exit();
}
if (
    isset($_POST['tipo_material']) &&
    isset($_POST['cantidad']) &&
    isset($_POST['ciudad']) &&
    isset($_POST['direccion'])
) {
    $usuario_id = $_SESSION['usuario_id'];
    $tipo = trim($_POST['tipo_material']);
    $categoria = (int) $_POST['categoria_id'];
    $cantidad = (float) $_POST['cantidad'];
    $unidad = $_POST['unidad'];
    $estado = $_POST['estado_material'];
    $ciudad = trim($_POST['ciudad']);
    $direccion = trim($_POST['direccion']);
    $modalidad = $_POST['modalidad'];
    $caracteristicas = trim($_POST['caracteristicas']);
    if (
        $tipo === "" ||
        $cantidad <= 0 ||
        $ciudad === "" ||
        $direccion === ""
    ) {
        die("Verifica los datos ingresados.");
    }
    // Iniciar transaccion
    $conexion->begin_transaction();
    try {
        // Guardar ubicacion
        $sql = "INSERT INTO ubicacion
                (direccion, ciudad)
                VALUES (?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $direccion, $ciudad);
        $stmt->execute();
        $ubicacion_id = $conexion->insert_id;
        // Guardar material
        $sql = "INSERT INTO material_rcd
        (usuario_id, categoria_id, ubicacion_id,
        tipo_material, cantidad, unidad,
        estado_material, caracteristicas)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param(
            "iiisdsss",
            $usuario_id,
            $categoria,
            $ubicacion_id,
            $tipo,
            $cantidad,
            $unidad,
            $estado,
            $caracteristicas
        );
        $stmt->execute();
        $material_id = $conexion->insert_id;
        // Crear publicacion
        $titulo = $tipo;
        $descripcion = $caracteristicas;
        $sql = "INSERT INTO publicacion
        (material_id, modalidad, disponibilidad,
        titulo, descripcion)
        VALUES (?, ?, 'Disponible', ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param(
            "isss",
            $material_id,
            $modalidad,
            $titulo,
            $descripcion
        );
        $stmt->execute();
        // Confirmar los registros
        $conexion->commit();
        echo "¡Material publicado correctamente!";
        echo '<br><a href="buscar.php">
              Ver materiales disponibles</a>';
    } catch (Exception $e) {
        $conexion->rollback();
        echo "No se pudo guardar la publicación.";
    }
} else {
    echo "Faltan datos del formulario.";
}
$conexion->close();
?>