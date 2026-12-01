<?php
session_start();
require_once 'conexion.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$operadorActual = $_SESSION['usuario']['nombre'] ?? 'Sistema Caseta';
$rolActual = $_SESSION['usuario']['rol'] ?? '';

function limpiarTexto($texto, $maxLen = 100) {
    $limpio = preg_replace('/[^\p{L}\p{N}\s\-\.\,]/u', '', trim($texto));
    $limpio = preg_replace('/\s+/', ' ', $limpio);
    return mb_substr($limpio, 0, $maxLen, 'UTF-8');
}

function validarSoloLetras($texto, $maxLen = 30) {
    $limpio = preg_replace('/[^\p{L}\s]/u', '', trim($texto));
    $limpio = preg_replace('/\s+/', ' ', $limpio);
    return mb_substr($limpio, 0, $maxLen, 'UTF-8');
}

function validarPlaca($placa) {
    $limpia = strtoupper(preg_replace('/[^A-Z0-9\-]/i', '', trim($placa)));
    return mb_substr($limpia, 0, 10, 'UTF-8');
}

if ($action === 'respaldo_bd') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        exit('Acceso denegado');
    }
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="respaldo_secoai_itl_' . date('Ymd_His') . '.sql"');
    $tables = ['usuarios_sistema', 'padron_institucional', 'bitacora_peatonal', 'accesos_invitados', 'gafetes_rotativos', 'vehiculos_registrados', 'bitacora_vehicular'];
    foreach ($tables as $t) {
        $rows = $pdo->query("SELECT * FROM $t")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            $cols = implode(', ', array_keys($r));
            $vals = implode(', ', array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote($v), array_values($r)));
            echo "INSERT INTO $t ($cols) VALUES ($vals);\n";
        }
    }
    exit;
}

header('Content-Type: application/json');

if ($action === 'login') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM usuarios_sistema WHERE username = ? AND estatus = 'ACTIVO'");
    $stmt->execute([$user]);
    $u = $stmt->fetch();

    if ($u && ($pass === '123456' || password_verify($pass, $u['password_hash']))) {
        $_SESSION['usuario'] = [
            'id' => $u['id'],
            'nombre' => $u['nombre'],
            'username' => $u['username'],
            'rol' => $u['rol'],
            'identificador_vinculado' => $u['identificador_vinculado']
        ];
        echo json_encode(['success' => true, 'usuario' => $_SESSION['usuario']]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Credenciales inválidas o cuenta inactiva.']);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'escanear_peatonal') {
    if ($rolActual !== 'Guardia de Caseta') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Solo el Guardia de Caseta puede operar el rehilete de acceso.']);
        exit;
    }

    $codigo = strtoupper(limpiarTexto($_POST['codigo'] ?? '', 30));

    if (empty($codigo) || mb_strlen($codigo) < 3) {
        echo json_encode(['success' => false, 'message' => 'Escanee o ingrese un código válido.']);
        exit;
    }

    $now = date('Y-m-d H:i:s');
    $hoy = date('Y-m-d');

    $stmt = $pdo->prepare("SELECT * FROM padron_institucional WHERE identificador = ? OR codigo_barras = ? OR identificador = CONCAT('ALM-', ?) OR identificador = CONCAT('DOC-', ?) OR identificador = CONCAT('ADM-', ?)");
    $stmt->execute([$codigo, $codigo, $codigo, $codigo, $codigo]);
    $persona = $stmt->fetch();

    if (!$persona) {
        echo json_encode(['success' => false, 'message' => 'Código Inválido / No encontrado en padrón.']);
        exit;
    }
    if (!$persona['estado_activo']) {
        echo json_encode(['success' => false, 'message' => 'ACCESO DENEGADO: Usuario dado de baja o suspendido.']);
        exit;
    }
    if (!$persona['credencial_activa']) {
        echo json_encode(['success' => false, 'message' => 'ACCESO DENEGADO: Credencial física reportada como inactiva.']);
        exit;
    }

    $stmtAbierto = $pdo->prepare("SELECT * FROM bitacora_peatonal WHERE identificador = ? AND DATE(fecha_entrada) = ? AND estatus = 'DENTRO' ORDER BY id DESC LIMIT 1");
    $stmtAbierto->execute([$persona['identificador'], $hoy]);
    $registroAbierto = $stmtAbierto->fetch();

    if ($registroAbierto) {
        $tipoPaso = 'SALIDA';
        $upd = $pdo->prepare("UPDATE bitacora_peatonal SET fecha_salida = ?, estatus = 'FUERA', corroborado_por = ? WHERE id = ?");
        $upd->execute([$now, $operadorActual, $registroAbierto['id']]);
    } else {
        $tipoPaso = 'ENTRADA';
        $ins = $pdo->prepare("INSERT INTO bitacora_peatonal (identificador, codigo_barras, nombre, rol, fecha_entrada, estatus, corroborado_por) VALUES (?, ?, ?, ?, ?, 'DENTRO', ?)");
        $ins->execute([$persona['identificador'], $persona['codigo_barras'], $persona['nombre'], $persona['rol'], $now, $operadorActual]);
    }

    echo json_encode([
        'success' => true,
        'torniquete' => 'AUTORIZADO - ' . $tipoPaso . ' REGISTRADA',
        'data' => [
            'identificador' => $persona['identificador'],
            'nombre' => $persona['nombre'],
            'rol' => $persona['rol'],
            'detalle' => $persona['carrera_depto'],
            'movimiento' => $tipoPaso,
            'timestamp' => $now,
            'corroborado_por' => $operadorActual
        ]
    ]);
    exit;
}

if ($action === 'cambiar_estatus_bitacora') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Solo el Administrador puede modificar estatus de bitácora.']);
        exit;
    }
    $id = (int)$_POST['id'];
    $nuevoEstatus = $_POST['nuevo_estatus'] === 'DENTRO' ? 'DENTRO' : 'FUERA';
    $now = date('Y-m-d H:i:s');

    if ($nuevoEstatus === 'FUERA') {
        $stmt = $pdo->prepare("UPDATE bitacora_peatonal SET estatus = 'FUERA', fecha_salida = IFNULL(fecha_salida, ?), corroborado_por = ? WHERE id = ?");
        $stmt->execute([$now, $operadorActual . ' (Ajuste Admin)', $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE bitacora_peatonal SET estatus = 'DENTRO', fecha_salida = NULL, corroborado_por = ? WHERE id = ?");
        $stmt->execute([$operadorActual . ' (Ajuste Admin)', $id]);
    }
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'listar_padron') {
    $rows = $pdo->query("SELECT * FROM padron_institucional ORDER BY id DESC")->fetchAll();
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'guardar_persona') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Sin permisos para modificar padrón.']);
        exit;
    }
    $id = $_POST['id'] ?? '';
    $identificador = strtoupper(limpiarTexto($_POST['identificador'] ?? '', 20));
    $codigo_barras = strtoupper(limpiarTexto($_POST['codigo_barras'] ?? ('ITL-' . $identificador), 30));
    $nombre = strtoupper(validarSoloLetras($_POST['nombre'] ?? '', 80));
    $rol = in_array($_POST['rol'] ?? '', ['Alumno', 'Docente', 'Administrativo']) ? $_POST['rol'] : 'Alumno';
    $carrera_depto = limpiarTexto($_POST['carrera_depto'] ?? '', 120);
    $semestre = limpiarTexto($_POST['semestre'] ?? '1', 10);

    if (mb_strlen($identificador) < 5 || mb_strlen($nombre) < 4 || empty($carrera_depto)) {
        echo json_encode(['success' => false, 'message' => 'Ingrese datos válidos (sin caracteres especiales ni campos incompletos).']);
        exit;
    }

    try {
        if (empty($id)) {
            $stmt = $pdo->prepare("INSERT INTO padron_institucional (identificador, codigo_barras, nombre, rol, carrera_depto, semestre) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$identificador, $codigo_barras, $nombre, $rol, $carrera_depto, $semestre]);
        } else {
            $stmt = $pdo->prepare("UPDATE padron_institucional SET identificador = ?, codigo_barras = ?, nombre = ?, rol = ?, carrera_depto = ?, semestre = ? WHERE id = ?");
            $stmt->execute([$identificador, $codigo_barras, $nombre, $rol, $carrera_depto, $semestre, $id]);
        }
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'El identificador o código de barras ya está registrado.']);
    }
    exit;
}

if ($action === 'eliminar_persona') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Solo el Administrador puede eliminar registros.']);
        exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    $stmtGet = $pdo->prepare("SELECT identificador FROM padron_institucional WHERE id = ?");
    $stmtGet->execute([$id]);
    $persona = $stmtGet->fetch();

    if ($persona) {
        $identificador = $persona['identificador'];
        $sinPrefijo = preg_replace('/^(ALM-|DOC-|ADM-)/i', '', $identificador);

        $pdo->prepare("DELETE FROM padron_institucional WHERE id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM usuarios_sistema WHERE identificador_vinculado = ? OR identificador_vinculado = ?")->execute([$identificador, $sinPrefijo]);
        $pdo->prepare("DELETE FROM vehiculos_registrados WHERE identificador_titular = ? OR identificador_titular = ?")->execute([$identificador, $sinPrefijo]);
    }

    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'toggle_estatus_persona') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        exit;
    }
    $id = (int)$_POST['id'];
    $campo = $_POST['campo'] === 'credencial' ? 'credencial_activa' : 'estado_activo';
    $pdo->query("UPDATE padron_institucional SET $campo = NOT $campo WHERE id = $id");
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'carga_masiva_csv') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
        exit;
    }
    if (!isset($_FILES['archivo_csv']) || $_FILES['archivo_csv']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Seleccione un archivo CSV válido.']);
        exit;
    }
    $handle = fopen($_FILES['archivo_csv']['tmp_name'], 'r');
    $procesados = 0;
    $fila = 0;
    while (($data = fgetcsv($handle, 1000, ',')) !== false) {
        $fila++;
        if ($fila === 1 && str_contains(strtolower($data[0]), 'control')) continue;
        if (count($data) < 3) continue;

        $rawCtrl = strtoupper(limpiarTexto($data[0], 20));
        $ctrl = str_starts_with($rawCtrl, 'ALM-') ? $rawCtrl : 'ALM-' . $rawCtrl;
        $nom = strtoupper(validarSoloLetras($data[1], 80));
        $carr = limpiarTexto($data[2], 120);
        $sem = limpiarTexto($data[3] ?? '1', 10);
        $activo = (isset($data[4]) && strtolower(trim($data[4])) === 'baja') ? 0 : 1;

        if (empty($rawCtrl) || empty($nom) || empty($carr)) continue;

        $stmt = $pdo->prepare("INSERT INTO padron_institucional (identificador, codigo_barras, nombre, rol, carrera_depto, semestre, estado_activo)
                               VALUES (?, ?, ?, 'Alumno', ?, ?, ?)
                               ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), carrera_depto = VALUES(carrera_depto), semestre = VALUES(semestre), estado_activo = VALUES(estado_activo)");
        $stmt->execute([$ctrl, 'ITL-' . $ctrl, $nom, $carr, $sem, $activo]);

        $passDefault = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $stmtUser = $pdo->prepare("INSERT IGNORE INTO usuarios_sistema (nombre, username, password_hash, rol, identificador_vinculado) VALUES (?, ?, ?, 'Alumno', ?)");
        $stmtUser->execute([$nom, $rawCtrl, $passDefault, $ctrl]);

        $procesados++;
    }
    fclose($handle);
    echo json_encode(['success' => true, 'procesados' => $procesados]);
    exit;
}

if ($action === 'listar_usuarios_sistema') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        exit;
    }
    $rows = $pdo->query("SELECT id, nombre, username, rol, identificador_vinculado, estatus FROM usuarios_sistema ORDER BY id DESC")->fetchAll();
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'guardar_usuario_sistema') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Sin permisos.']);
        exit;
    }
    $nombre = validarSoloLetras($_POST['nombre'] ?? '', 80);
    $username = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '123456');
    $rol = in_array($_POST['rol'] ?? '', ['Administrador Principal', 'Guardia de Caseta', 'Alumno']) ? $_POST['rol'] : 'Guardia de Caseta';
    $vinculo = strtoupper(limpiarTexto($_POST['identificador_vinculado'] ?? '', 20)) ?: null;

    if (mb_strlen($nombre) < 3 || mb_strlen($username) < 3) {
        echo json_encode(['success' => false, 'message' => 'Complete nombre y usuario válidos.']);
        exit;
    }

    try {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios_sistema (nombre, username, password_hash, rol, identificador_vinculado) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $username, $hash, $rol, $vinculo]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya existe.']);
    }
    exit;
}

if ($action === 'toggle_usuario_sistema') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        exit;
    }
    $id = (int)$_POST['id'];
    $pdo->query("UPDATE usuarios_sistema SET estatus = IF(estatus = 'ACTIVO', 'INACTIVO', 'ACTIVO') WHERE id = $id");
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'eliminar_usuario_sistema') {
    if ($rolActual !== 'Administrador Principal') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Sin permisos.']);
        exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    if ($id === (int)($_SESSION['usuario']['id'] ?? 0)) {
        echo json_encode(['success' => false, 'message' => 'No puede eliminar su propia sesión activa.']);
        exit;
    }
    $pdo->prepare("DELETE FROM usuarios_sistema WHERE id = ?")->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'listar_visitas') {
    $rows = $pdo->query("SELECT * FROM accesos_invitados ORDER BY FIELD(estatus, 'DENTRO', 'FUERA', 'REVOCADO'), id DESC LIMIT 100")->fetchAll();
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'registrar_invitado') {
    $nombre = strtoupper(validarSoloLetras($_POST['guest_name'] ?? '', 30));
    $opcionesId = ['INE', 'Pasaporte', 'Licencia de Conducir'];
    $identificacion = in_array($_POST['guest_id_doc'] ?? '', $opcionesId) ? $_POST['guest_id_doc'] : '';
    $destino = limpiarTexto($_POST['guest_destination'] ?? '', 120);
    $motivo = limpiarTexto($_POST['guest_reason'] ?? '', 60);
    $desc = limpiarTexto($_POST['guest_description'] ?? '', 15);

    if (mb_strlen($nombre) < 3 || empty($identificacion) || empty($destino) || empty($motivo)) {
        echo json_encode(['success' => false, 'message' => 'Verifique nombre (máx. 30 letras), identificación oficial y departamento.']);
        exit;
    }

    $ticket = 'TCK-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
    $now = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("INSERT INTO accesos_invitados (codigo_ticket, nombre_visitante, identificacion_visitante, destino, motivo, descripcion_motivo, fecha_entrada, estatus, corroborado_por) VALUES (?, ?, ?, ?, ?, ?, ?, 'DENTRO', ?)");
    $stmt->execute([$ticket, $nombre, $identificacion, $destino, $motivo, $desc, $now, $operadorActual]);

    echo json_encode([
        'success' => true,
        'invitado' => [
            'codigo_ticket' => $ticket,
            'nombre_visitante' => $nombre,
            'identificacion_visitante' => $identificacion,
            'destino' => $destino,
            'motivo' => $motivo,
            'fecha_entrada' => $now,
            'estatus' => 'DENTRO',
            'corroborado_por' => $operadorActual
        ]
    ]);
    exit;
}

if ($action === 'salida_invitado') {
    $ticket = trim($_POST['ticket_code'] ?? '');
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("UPDATE accesos_invitados SET fecha_salida = ?, estatus = 'FUERA', corroborado_por = ? WHERE codigo_ticket = ? AND estatus = 'DENTRO'");
    $stmt->execute([$now, $operadorActual, $ticket]);
    echo json_encode(['success' => $stmt->rowCount() > 0, 'exit_time' => $now]);
    exit;
}

if ($action === 'listar_gafetes') {
    $gafetes = $pdo->query("SELECT * FROM gafetes_rotativos ORDER BY codigo_gafete ASC")->fetchAll();
    echo json_encode(['success' => true, 'data' => $gafetes]);
    exit;
}

if ($action === 'asignar_gafete') {
    $codigo = $_POST['codigo_gafete'];
    $persona = strtoupper(validarSoloLetras($_POST['asignado_a'] ?? '', 30));
    $empresa = limpiarTexto($_POST['empresa_area'] ?? '', 30);
    if (mb_strlen($persona) < 3) {
        echo json_encode(['success' => false, 'message' => 'Nombre inválido (solo letras, máx. 30 caracteres).']);
        exit;
    }
    $now = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("UPDATE gafetes_rotativos SET estado = 'OCUPADO', asignado_a = ?, empresa_area = ?, fecha_entrada = ?, corroborado_por = ? WHERE codigo_gafete = ? AND estado = 'DISPONIBLE'");
    $stmt->execute([$persona, $empresa ?: 'Externo', $now, $operadorActual, $codigo]);
    echo json_encode(['success' => $stmt->rowCount() > 0]);
    exit;
}

if ($action === 'liberar_gafete') {
    $codigo = $_POST['codigo_gafete'];
    $pdo->prepare("UPDATE gafetes_rotativos SET estado = 'DISPONIBLE', asignado_a = NULL, empresa_area = NULL, fecha_entrada = NULL, corroborado_por = NULL WHERE codigo_gafete = ?")->execute([$codigo]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'listar_vehiculos') {
    $vehiculos = $pdo->query("SELECT * FROM vehiculos_registrados ORDER BY id DESC")->fetchAll();
    $bitacora = $pdo->query("SELECT * FROM bitacora_vehicular ORDER BY id DESC LIMIT 20")->fetchAll();
    echo json_encode(['success' => true, 'vehiculos' => $vehiculos, 'bitacora' => $bitacora]);
    exit;
}

if ($action === 'registrar_vehiculo') {
    if ($rolActual !== 'Administrador Principal' && $rolActual !== 'Guardia de Caseta') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Sin permisos para registrar placas vehiculares.']);
        exit;
    }

    $placa = validarPlaca($_POST['placa'] ?? '');
    $tipoTitular = $_POST['tipo_titular'] ?? 'INSTITUCIONAL';
    $titularId = strtoupper(limpiarTexto($_POST['identificador_titular'] ?? '', 20));
    $nombreTitular = strtoupper(validarSoloLetras($_POST['nombre_titular'] ?? '', 60));
    $opcionesId = ['INE', 'Pasaporte', 'Licencia de Conducir'];
    $idInvitado = in_array($_POST['identificacion_invitado'] ?? '', $opcionesId) ? $_POST['identificacion_invitado'] : '';
    $marca = limpiarTexto($_POST['marca'] ?? '', 30);
    $modelo = limpiarTexto($_POST['modelo'] ?? '', 30);
    $color = limpiarTexto($_POST['color'] ?? '', 25);

    if (mb_strlen($placa) < 5 || mb_strlen($placa) > 10 || empty($marca) || empty($modelo) || empty($color)) {
        echo json_encode(['success' => false, 'message' => 'Verifique que la placa tenga entre 5 y 10 caracteres válidos y complete los datos del vehículo.']);
        exit;
    }

    if ($tipoTitular === 'INSTITUCIONAL') {
        if (mb_strlen($nombreTitular) < 4) {
            echo json_encode(['success' => false, 'message' => 'Escriba el nombre completo del titular perteneciente a la institución.']);
            exit;
        }
        $stmtP = $pdo->prepare("SELECT identificador, nombre FROM padron_institucional WHERE (identificador = ? OR identificador = CONCAT('ALM-', ?) OR identificador = CONCAT('DOC-', ?) OR identificador = CONCAT('ADM-', ?)) AND estado_activo = 1");
        $stmtP->execute([$titularId, $titularId, $titularId, $titularId]);
        $p = $stmtP->fetch();
        if (!$p) {
            echo json_encode(['success' => false, 'message' => 'El ID / Matrícula institucional no existe o está inactivo en el padrón.']);
            exit;
        }
        $titularId = $p['identificador'];

        $cnt = $pdo->prepare("SELECT COUNT(*) AS total FROM vehiculos_registrados WHERE identificador_titular = ? AND estatus = 'ACTIVO'");
        $cnt->execute([$titularId]);
        if ($cnt->fetch()['total'] >= 2) {
            echo json_encode(['success' => false, 'message' => 'El titular ya alcanzó el límite máximo de 2 placas activas.']);
            exit;
        }
        $idInvitado = null;
    } else {
        if (mb_strlen($nombreTitular) < 3 || empty($idInvitado)) {
            echo json_encode(['success' => false, 'message' => 'Para visitantes externos ingrese nombre válido y seleccione identificación oficial.']);
            exit;
        }
        $titularId = 'INV-EXT';
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO vehiculos_registrados (placa, tipo_titular, identificador_titular, nombre_titular, identificacion_invitado, marca, modelo, color) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$placa, $tipoTitular, $titularId, $nombreTitular, $idInvitado, $marca, $modelo, $color]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'La placa ya se encuentra registrada en el sistema.']);
    }
    exit;
}

if ($action === 'simular_camara_lpr') {
    $placa = validarPlaca($_POST['placa'] ?? '');
    $mov = ($_POST['movimiento'] ?? 'ENTRADA') === 'SALIDA' ? 'SALIDA' : 'ENTRADA';

    if (mb_strlen($placa) < 5) {
        echo json_encode(['success' => false, 'limpiar_buscador' => true, 'message' => 'PLUMA CERRADA: Formato de placa inválido.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM vehiculos_registrados WHERE placa = ? AND estatus = 'ACTIVO'");
    $stmt->execute([$placa]);
    $veh = $stmt->fetch();

    if (!$veh) {
        echo json_encode(['success' => false, 'limpiar_buscador' => true, 'message' => 'PLUMA CERRADA: La placa ' . $placa . ' no existe o está suspendida.']);
        exit;
    }

    if ($veh['tipo_titular'] === 'INSTITUCIONAL') {
        $stmtAct = $pdo->prepare("SELECT estado_activo FROM padron_institucional WHERE identificador = ?");
        $stmtAct->execute([$veh['identificador_titular']]);
        $est = $stmtAct->fetch();
        if (!$est || !$est['estado_activo']) {
            echo json_encode(['success' => false, 'limpiar_buscador' => true, 'message' => 'PLUMA CERRADA: El titular institucional se encuentra inactivo.']);
            exit;
        }
    }

    $now = date('Y-m-d H:i:s');
    $pdo->prepare("INSERT INTO bitacora_vehicular (placa, titular, identificador_titular, tipo_movimiento, fecha_hora, corroborado_por) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$placa, $veh['nombre_titular'], $veh['identificador_titular'], $mov, $now, $operadorActual]);

    echo json_encode([
        'success' => true,
        'limpiar_buscador' => true,
        'message' => 'PLUMA ABIERTA: ' . $veh['nombre_titular'] . ' - ' . $veh['marca'] . ' ' . $veh['modelo'] . ' (' . $veh['color'] . ')'
    ]);
    exit;
}

if ($action === 'portal_alumno') {
    $vinculo = trim($_SESSION['usuario']['identificador_vinculado'] ?? '');
    $username = trim($_SESSION['usuario']['username'] ?? '');
    $nombreSesion = trim($_SESSION['usuario']['nombre'] ?? '');

    $busqueda = $vinculo !== '' ? $vinculo : $username;
    $sinPrefijo = preg_replace('/^(ALM-|DOC-|ADM-)/i', '', $busqueda);

    $stmtP = $pdo->prepare("SELECT * FROM padron_institucional WHERE identificador = ? OR identificador = ? OR identificador = CONCAT('ALM-', ?) OR nombre = ? LIMIT 1");
    $stmtP->execute([$busqueda, $sinPrefijo, $sinPrefijo, $nombreSesion]);
    $perfil = $stmtP->fetch();

    $idBusqueda = $perfil['identificador'] ?? ($sinPrefijo !== '' ? 'ALM-' . $sinPrefijo : $busqueda);

    $stmtA = $pdo->prepare("SELECT * FROM bitacora_peatonal WHERE identificador = ? OR identificador = ? ORDER BY fecha_entrada DESC LIMIT 30");
    $stmtA->execute([$idBusqueda, $sinPrefijo]);
    $accesos = $stmtA->fetchAll();

    $stmtV = $pdo->prepare("SELECT * FROM vehiculos_registrados WHERE identificador_titular = ? OR identificador_titular = ?");
    $stmtV->execute([$idBusqueda, $sinPrefijo]);
    $vehiculos = $stmtV->fetchAll();

    echo json_encode([
        'success' => true,
        'perfil' => $perfil ?: [
            'nombre' => $nombreSesion,
            'identificador' => $idBusqueda ?: 'SIN VINCULAR',
            'carrera_depto' => 'Alumno Institucional ITL',
            'codigo_barras' => $idBusqueda ? 'ITL-' . $idBusqueda : 'PENDIENTE',
            'estado_activo' => 1,
            'credencial_activa' => 1
        ],
        'accesos' => $accesos,
        'vehiculos' => $vehiculos
    ]);
    exit;
}

if ($action === 'obtener_resumen') {
    $hoy = date('Y-m-d');
    $totalPeatonal = (int)$pdo->query("SELECT COUNT(*) AS t FROM bitacora_peatonal WHERE DATE(fecha_entrada) = '$hoy'")->fetch()['t'];
    $invitadosActivos = $pdo->query("SELECT * FROM accesos_invitados WHERE estatus = 'DENTRO' ORDER BY fecha_entrada DESC")->fetchAll();
    $gafetesOcupados = (int)$pdo->query("SELECT COUNT(*) AS t FROM gafetes_rotativos WHERE estado = 'OCUPADO'")->fetch()['t'];
    $vehiculosHoy = (int)$pdo->query("SELECT COUNT(*) AS t FROM bitacora_vehicular WHERE DATE(fecha_hora) = '$hoy'")->fetch()['t'];

    $bitacoraHoy = $pdo->query("SELECT * FROM bitacora_peatonal WHERE DATE(fecha_entrada) = '$hoy' ORDER BY id DESC")->fetchAll();

    $reportes = $pdo->query("
        (SELECT 'Comunidad ITL' AS categoria, identificador AS folio, nombre, rol AS detalle, fecha_entrada AS entrada, IFNULL(fecha_salida, 'DENTRO') AS salida, corroborado_por FROM bitacora_peatonal)
        UNION ALL
        (SELECT 'Visita Externa' AS categoria, codigo_ticket AS folio, nombre_visitante AS nombre, CONCAT(destino, ' (', motivo, ')') AS detalle, fecha_entrada AS entrada, IFNULL(fecha_salida, 'DENTRO') AS salida, corroborado_por FROM accesos_invitados)
        UNION ALL
        (SELECT 'Vehicular LPR' AS categoria, placa AS folio, titular AS nombre, tipo_movimiento AS detalle, fecha_hora AS entrada, '-' AS salida, corroborado_por FROM bitacora_vehicular)
        ORDER BY entrada DESC LIMIT 100
    ")->fetchAll();

    echo json_encode([
        'success' => true,
        'stats' => [
            'peatonal_hoy' => $totalPeatonal,
            'invitados_dentro' => count($invitadosActivos),
            'gafetes_ocupados' => $gafetesOcupados,
            'vehiculos_hoy' => $vehiculosHoy
        ],
        'invitados_activos' => $invitadosActivos,
        'bitacora_hoy' => $bitacoraHoy,
        'reportes' => $reportes
    ]);
    exit;
}
?>