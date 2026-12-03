<?php
/**
 * API REST - Gestión de residuos
 *
 *  POST   /api/registro            crear usuario
 *  POST   /api/login               iniciar sesión -> devuelve token
 *  GET    /api/residuos            listar (público; filtros ?categoria=1&estado=disponible)
 *  GET    /api/residuos/{id}       consultar uno (público)
 *  POST   /api/residuos            crear            (requiere token)
 *  PUT    /api/residuos/{id}       actualizar       (dueño o admin)
 *  DELETE /api/residuos/{id}       eliminar         (dueño o admin)
 *  GET    /api/solicitudes         listar (las propias; el admin ve todas)
 *  GET    /api/solicitudes/{id}
 *  POST   /api/solicitudes         crear
 *  PUT    /api/solicitudes/{id}    actualizar (el estado solo lo cambia el admin)
 *  DELETE /api/solicitudes/{id}    eliminar
 *  GET    /api/reportes/residuos-por-categoria   (requiere token de admin)
 */
require __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// ---------- utilidades ----------
function responder($datos, int $codigo = 200): void {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}
function error(string $mensaje, int $codigo): void {
    responder(['error' => $mensaje], $codigo);
}
function cuerpo(): array {
    $json = json_decode(file_get_contents('php://input'), true);
    return is_array($json) ? $json : [];
}
function requerir(array $datos, array $campos): void {
    $faltan = array_filter($campos, fn($c) => !isset($datos[$c]) || trim((string)$datos[$c]) === '');
    if ($faltan) error('Faltan campos obligatorios: ' . implode(', ', $faltan), 422);
}
function usuarioActual(PDO $pdo): array {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer\s+(\S+)$/', $h, $m)) error('Falta el token (Authorization: Bearer ...)', 401);
    $st = $pdo->prepare('SELECT id_usuario, nombre, correo, tipo_usuario FROM usuario WHERE api_token = ?');
    $st->execute([hash('sha256', $m[1])]);
    $u = $st->fetch();
    if (!$u) error('Token inválido', 401);
    return $u;
}
function esAdmin(array $u): bool { return $u['tipo_usuario'] === 'admin'; }

// ---------- enrutamiento ----------
$metodo = $_SERVER['REQUEST_METHOD'];
if ($metodo === 'OPTIONS') { http_response_code(204); exit; }

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!preg_match('#/api/(.*)$#', $uri, $m)) error('Ruta no encontrada', 404);
$partes   = explode('/', trim($m[1], '/'));
$recurso  = $partes[0] ?? '';
$id       = isset($partes[1]) && ctype_digit($partes[1]) ? (int)$partes[1] : null;

try {
    $pdo = conectar();
    switch ($recurso) {
        case 'registro':    registro($pdo, $metodo); break;
        case 'login':       login($pdo, $metodo); break;
        case 'residuos':    residuos($pdo, $metodo, $id); break;
        case 'solicitudes': solicitudes($pdo, $metodo, $id); break;
        case 'reportes':    reportes($pdo, $metodo, $partes[1] ?? ''); break;
        default:            error('Recurso no encontrado', 404);
    }
} catch (PDOException $e) {
    error('Error de base de datos', 500);   // en desarrollo puedes mostrar $e->getMessage()
}

// ---------- autenticación ----------
function registro(PDO $pdo, string $metodo): void {
    if ($metodo !== 'POST') error('Método no permitido', 405);
    $d = cuerpo();
    requerir($d, ['nombre', 'correo', 'contrasena']);
    if (!filter_var($d['correo'], FILTER_VALIDATE_EMAIL)) error('Correo no válido', 422);
    if (strlen($d['contrasena']) < 6) error('La contraseña debe tener al menos 6 caracteres', 422);

    $st = $pdo->prepare('SELECT 1 FROM usuario WHERE correo = ?');
    $st->execute([$d['correo']]);
    if ($st->fetch()) error('Ese correo ya está registrado', 409);

    $st = $pdo->prepare("INSERT INTO usuario (nombre, correo, contrasena, tipo_usuario) VALUES (?, ?, ?, 'usuario')");
    $st->execute([$d['nombre'], $d['correo'], password_hash($d['contrasena'], PASSWORD_DEFAULT)]);
    responder(['mensaje' => 'Usuario creado', 'id_usuario' => (int)$pdo->lastInsertId()], 201);
}

function login(PDO $pdo, string $metodo): void {
    if ($metodo !== 'POST') error('Método no permitido', 405);
    $d = cuerpo();
    requerir($d, ['correo', 'contrasena']);

    $st = $pdo->prepare('SELECT * FROM usuario WHERE correo = ?');
    $st->execute([$d['correo']]);
    $u = $st->fetch();
    if (!$u || !password_verify($d['contrasena'], $u['contrasena'])) error('Credenciales incorrectas', 401);

    $token = bin2hex(random_bytes(32));
    $pdo->prepare('UPDATE usuario SET api_token = ? WHERE id_usuario = ?')
        ->execute([hash('sha256', $token), $u['id_usuario']]);
    responder([
        'token'   => $token,
        'usuario' => ['id_usuario' => (int)$u['id_usuario'], 'nombre' => $u['nombre'], 'tipo_usuario' => $u['tipo_usuario']],
    ]);
}

// ---------- residuos ----------
function residuos(PDO $pdo, string $metodo, ?int $id): void {
    switch ($metodo) {
        case 'GET':
            if ($id) {
                $st = $pdo->prepare('SELECT r.*, c.nombre AS categoria FROM residuo r
                                     LEFT JOIN categoria c ON c.id_categoria = r.id_categoria WHERE r.id_residuo = ?');
                $st->execute([$id]);
                $r = $st->fetch();
                $r ? responder($r) : error('Residuo no encontrado', 404);
            }
            $sql = 'SELECT r.*, c.nombre AS categoria FROM residuo r
                    LEFT JOIN categoria c ON c.id_categoria = r.id_categoria WHERE 1=1';
            $p = [];
            if (!empty($_GET['categoria'])) { $sql .= ' AND r.id_categoria = ?'; $p[] = (int)$_GET['categoria']; }
            if (!empty($_GET['estado']))    { $sql .= ' AND r.estado = ?';       $p[] = $_GET['estado']; }
            $st = $pdo->prepare($sql . ' ORDER BY r.fecha_publicacion DESC');
            $st->execute($p);
            responder($st->fetchAll());

        case 'POST':
            $u = usuarioActual($pdo);
            $d = cuerpo();
            requerir($d, ['nombre', 'cantidad']);
            if (!is_numeric($d['cantidad']) || $d['cantidad'] < 0) error('Cantidad no válida', 422);
            $st = $pdo->prepare('INSERT INTO residuo (nombre, descripcion, cantidad, unidad_medida, ubicacion, id_categoria, id_usuario)
                                 VALUES (?, ?, ?, ?, ?, ?, ?)');
            $st->execute([$d['nombre'], $d['descripcion'] ?? null, $d['cantidad'], $d['unidad_medida'] ?? 'kg',
                          $d['ubicacion'] ?? null, $d['id_categoria'] ?? null, $u['id_usuario']]);
            responder(['mensaje' => 'Residuo creado', 'id_residuo' => (int)$pdo->lastInsertId()], 201);

        case 'PUT':
            if (!$id) error('Falta el id en la URL', 400);
            $u = usuarioActual($pdo);
            $actual = $pdo->prepare('SELECT * FROM residuo WHERE id_residuo = ?');
            $actual->execute([$id]);
            $r = $actual->fetch();
            if (!$r) error('Residuo no encontrado', 404);
            if ($r['id_usuario'] != $u['id_usuario'] && !esAdmin($u)) error('No puedes modificar este residuo', 403);

            $d = array_merge($r, cuerpo());   // PUT: los campos no enviados conservan su valor
            requerir($d, ['nombre', 'cantidad']);
            $pdo->prepare('UPDATE residuo SET nombre=?, descripcion=?, cantidad=?, unidad_medida=?, ubicacion=?, estado=?, id_categoria=?
                           WHERE id_residuo=?')
                ->execute([$d['nombre'], $d['descripcion'], $d['cantidad'], $d['unidad_medida'], $d['ubicacion'],
                           $d['estado'], $d['id_categoria'], $id]);
            responder(['mensaje' => 'Residuo actualizado']);

        case 'DELETE':
            if (!$id) error('Falta el id en la URL', 400);
            $u = usuarioActual($pdo);
            $st = $pdo->prepare('SELECT id_usuario FROM residuo WHERE id_residuo = ?');
            $st->execute([$id]);
            $r = $st->fetch();
            if (!$r) error('Residuo no encontrado', 404);
            if ($r['id_usuario'] != $u['id_usuario'] && !esAdmin($u)) error('No puedes eliminar este residuo', 403);
            $pdo->prepare('DELETE FROM solicitud WHERE id_residuo = ?')->execute([$id]);  // evita error de llave foránea
            $pdo->prepare('DELETE FROM residuo WHERE id_residuo = ?')->execute([$id]);
            responder(['mensaje' => 'Residuo eliminado']);

        default: error('Método no permitido', 405);
    }
}

// ---------- solicitudes ----------
function solicitudes(PDO $pdo, string $metodo, ?int $id): void {
    $u = usuarioActual($pdo);   // todo en solicitudes requiere login

    if ($metodo === 'GET' && !$id) {
        $sql = 'SELECT s.*, r.nombre AS residuo FROM solicitud s JOIN residuo r ON r.id_residuo = s.id_residuo';
        $p = [];
        if (!esAdmin($u)) { $sql .= ' WHERE s.id_usuario = ?'; $p[] = $u['id_usuario']; }
        $st = $pdo->prepare($sql . ' ORDER BY s.fecha_solicitud DESC');
        $st->execute($p);
        responder($st->fetchAll());
    }

    if ($metodo === 'POST') {
        $d = cuerpo();
        requerir($d, ['id_residuo']);
        $st = $pdo->prepare('SELECT estado FROM residuo WHERE id_residuo = ?');
        $st->execute([$d['id_residuo']]);
        $r = $st->fetch();
        if (!$r) error('El residuo no existe', 404);
        if ($r['estado'] !== 'disponible') error('El residuo ya no está disponible', 409);
        $pdo->prepare('INSERT INTO solicitud (fecha_recoleccion, ubicacion, id_usuario, id_residuo) VALUES (?, ?, ?, ?)')
            ->execute([$d['fecha_recoleccion'] ?? null, $d['ubicacion'] ?? null, $u['id_usuario'], $d['id_residuo']]);
        $pdo->prepare("UPDATE residuo SET estado = 'solicitado' WHERE id_residuo = ?")->execute([$d['id_residuo']]);
        responder(['mensaje' => 'Solicitud creada', 'id_solicitud' => (int)$pdo->lastInsertId()], 201);
    }

    if (!$id) error('Falta el id en la URL', 400);
    $st = $pdo->prepare('SELECT * FROM solicitud WHERE id_solicitud = ?');
    $st->execute([$id]);
    $s = $st->fetch();
    if (!$s) error('Solicitud no encontrada', 404);
    if ($s['id_usuario'] != $u['id_usuario'] && !esAdmin($u)) error('No tienes acceso a esta solicitud', 403);

    switch ($metodo) {
        case 'GET':
            responder($s);
        case 'PUT':
            $d = cuerpo();
            $estado = $s['estado'];
            if (isset($d['estado'])) {
                if (!esAdmin($u)) error('Solo el administrador cambia el estado', 403);
                if (!in_array($d['estado'], ['pendiente', 'aprobada', 'rechazada', 'completada'], true)) error('Estado no válido', 422);
                $estado = $d['estado'];
            }
            $pdo->prepare('UPDATE solicitud SET fecha_recoleccion=?, ubicacion=?, estado=? WHERE id_solicitud=?')
                ->execute([$d['fecha_recoleccion'] ?? $s['fecha_recoleccion'], $d['ubicacion'] ?? $s['ubicacion'], $estado, $id]);
            // Mantiene coherente el estado del residuo
            $nuevoResiduo = ['rechazada' => 'disponible', 'completada' => 'recogido'][$estado] ?? null;
            if ($nuevoResiduo) $pdo->prepare('UPDATE residuo SET estado=? WHERE id_residuo=?')->execute([$nuevoResiduo, $s['id_residuo']]);
            responder(['mensaje' => 'Solicitud actualizada']);
        case 'DELETE':
            $pdo->prepare('DELETE FROM solicitud WHERE id_solicitud = ?')->execute([$id]);
            if ($s['estado'] === 'pendiente' || $s['estado'] === 'aprobada')
                $pdo->prepare("UPDATE residuo SET estado='disponible' WHERE id_residuo=?")->execute([$s['id_residuo']]);
            responder(['mensaje' => 'Solicitud eliminada']);
        default: error('Método no permitido', 405);
    }
}

// ---------- reportes ----------
function reportes(PDO $pdo, string $metodo, string $nombre): void {
    if ($metodo !== 'GET') error('Método no permitido', 405);
    $u = usuarioActual($pdo);
    if (!esAdmin($u)) error('Solo el administrador puede ver reportes', 403);
    if ($nombre !== 'residuos-por-categoria') error('Reporte no encontrado', 404);
    $st = $pdo->query("SELECT COALESCE(c.nombre, 'Sin categoría') AS categoria, COUNT(*) AS total_residuos,
                              SUM(r.cantidad) AS cantidad_total
                       FROM residuo r LEFT JOIN categoria c ON c.id_categoria = r.id_categoria
                       GROUP BY c.nombre ORDER BY total_residuos DESC");
    responder($st->fetchAll());
}
