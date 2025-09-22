<?php
// Configuración de headers para respuestas JSON
date_default_timezone_set('America/Lima');

header('Content-Type: application/json; charset=utf-8');

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'bd_asistencia';
$username = 'root'; // Ajusta según tu configuración
$password = '76008509';     // Ajusta según tu configuración

// Función para enviar respuesta JSON
function enviarRespuesta($success, $message, $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    enviarRespuesta(false, 'Error de conexión a la base de datos. Contacte al administrador.');
}

// Verificar si es una petición POST (puede ser JSON o formulario)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    enviarRespuesta(false, 'Método no permitido.');
}

// Manejar tanto datos JSON como datos de formulario
$input = json_decode(file_get_contents('php://input'), true);
if ($input && isset($input['dni']) && isset($input['accion'])) {
    // Datos JSON (AJAX)
    $dni = trim($input['dni']);
    $accion = $input['accion'];
} elseif (isset($_POST['txtdni']) && isset($_POST['accion'])) {
    // Datos de formulario tradicional
    $dni = trim($_POST['txtdni']);
    $accion = $_POST['accion'];
} else {
    enviarRespuesta(false, 'Datos incompletos en la solicitud.');
}

// Validar DNI
if (empty($dni) || !preg_match('/^[0-9]{8}$/', $dni)) {
    enviarRespuesta(false, 'DNI inválido. Debe contener exactamente 8 dígitos numéricos.');
}

try {
    // Buscar empleado por DNI y verificar que esté activo
    $stmt = $pdo->prepare("
        SELECT e.id_empleado, e.nombre, e.apellido, e.estado, e.id_horario,
               h.descripcion as horario_desc, h.hora_entrada, h.hora_salida,
               c.nombre as cargo_nombre
        FROM empleado e 
        LEFT JOIN horario h ON e.id_horario = h.id_horario
        LEFT JOIN cargo c ON e.cargo = c.id_cargo
        WHERE e.dni = ? AND e.estado = 1
    ");
    $stmt->execute([$dni]);
    $empleado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$empleado) {
        enviarRespuesta(false, 'DNI no encontrado o empleado inactivo. Verifique su número de documento.');
    }
    
    // Verificar si el empleado tiene horario asignado
    if (empty($empleado['id_horario'])) {
        enviarRespuesta(false, 'No tiene un horario asignado. Contacte con Recursos Humanos.');
    }
    
    $id_empleado = $empleado['id_empleado'];
    $fecha_actual = date('Y-m-d');
    $hora_actual = date('H:i:s');
    $datetime_actual = date('Y-m-d H:i:s');
    
    // Obtener el registro de asistencia del día actual
    $stmt = $pdo->prepare("
        SELECT id_asistencia, entrada, salida 
        FROM asistencia 
        WHERE id_empleado = ? AND DATE(entrada) = ? 
        ORDER BY id_asistencia DESC 
        LIMIT 1
    ");
    $stmt->execute([$id_empleado, $fecha_actual]);
    $asistencia_hoy = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($accion === 'entrada') {
        // REGISTRO DE ENTRADA
        if ($asistencia_hoy && !empty($asistencia_hoy['entrada']) && empty($asistencia_hoy['salida'])) {
            enviarRespuesta(false, 'Ya tiene registrada una entrada el día de hoy sin salida correspondiente.');
        }
        
        if ($asistencia_hoy && !empty($asistencia_hoy['entrada']) && !empty($asistencia_hoy['salida'])) {
            enviarRespuesta(false, 'Ya completó su jornada laboral el día de hoy (entrada y salida registradas).');
        }
        
        // Verificar horario permitido (30 minutos antes hasta 2 horas después)
        $hora_entrada_permitida = date('H:i:s', strtotime($empleado['hora_entrada'] . ' -30 minutes'));
        $hora_limite_entrada = date('H:i:s', strtotime($empleado['hora_entrada'] . ' +2 hours'));
        
        if ($hora_actual < $hora_entrada_permitida) {
            $hora_permitida = date('H:i', strtotime($hora_entrada_permitida));
            enviarRespuesta(false, "Aún no puede registrar su entrada. Horario permitido desde las {$hora_permitida}.");
        }
        
        if ($hora_actual > $hora_limite_entrada) {
            $hora_limite = date('H:i', strtotime($hora_limite_entrada));
            enviarRespuesta(false, "Ya no puede registrar entrada para hoy. Horario límite hasta las {$hora_limite}.");
        }
        
        // Registrar nueva entrada
        $stmt = $pdo->prepare("INSERT INTO asistencia (id_empleado, entrada) VALUES (?, ?)");
        $resultado = $stmt->execute([$id_empleado, $datetime_actual]);
        
        if ($resultado) {
            // Determinar estado de la entrada
            $estado_entrada = ($hora_actual <= $empleado['hora_entrada']) ? 'A TIEMPO' : 'TARDANZA';
            $clase_estado = ($hora_actual <= $empleado['hora_entrada']) ? 'success' : 'warning';
            
            enviarRespuesta(true, 'entrada_exitosa', [
                'empleado' => $empleado['nombre'] . ' ' . $empleado['apellido'],
                'cargo' => $empleado['cargo_nombre'],
                'horario' => $empleado['horario_desc'],
                'hora' => date('H:i:s'),
                'estado' => $estado_entrada,
                'clase_estado' => $clase_estado,
                'fecha' => date('d/m/Y')
            ]);
        } else {
            enviarRespuesta(false, 'Error al registrar la entrada. Intente nuevamente.');
        }
        
    } elseif ($accion === 'salida') {
        // REGISTRO DE SALIDA
        if (!$asistencia_hoy || empty($asistencia_hoy['entrada'])) {
            enviarRespuesta(false, 'No tiene registrada una entrada el día de hoy. Debe registrar primero su entrada.');
        }
        
        if (!empty($asistencia_hoy['salida'])) {
            enviarRespuesta(false, 'Ya tiene registrada su salida el día de hoy.');
        }
        
        // Verificar tiempo mínimo trabajado (al menos 1 hora)
        $hora_entrada = new DateTime($asistencia_hoy['entrada']);
        $hora_actual_obj = new DateTime($datetime_actual);
        $diferencia = $hora_entrada->diff($hora_actual_obj);
        $minutos_trabajados = ($diferencia->h * 60) + $diferencia->i;
        
        if ($minutos_trabajados < 60) {
            enviarRespuesta(false, 'Debe trabajar al menos 1 hora antes de registrar su salida.');
        }
        
        // Registrar salida
        $stmt = $pdo->prepare("UPDATE asistencia SET salida = ? WHERE id_asistencia = ?");
        $resultado = $stmt->execute([$datetime_actual, $asistencia_hoy['id_asistencia']]);
        
        if ($resultado) {
            // Calcular horas trabajadas
            $horas_trabajadas = intval($diferencia->h);
            $minutos_trabajados_restantes = intval($diferencia->i);
            $tiempo_trabajado = sprintf('%02d:%02d', $horas_trabajadas, $minutos_trabajados_restantes);
            
            // Determinar estado de salida
            $estado_salida = ($hora_actual >= $empleado['hora_salida']) ? 'HORARIO CUMPLIDO' : 'SALIDA ANTICIPADA';
            $clase_estado = ($hora_actual >= $empleado['hora_salida']) ? 'success' : 'warning';
            
            enviarRespuesta(true, 'salida_exitosa', [
                'empleado' => $empleado['nombre'] . ' ' . $empleado['apellido'],
                'cargo' => $empleado['cargo_nombre'],
                'hora_entrada' => date('H:i', strtotime($asistencia_hoy['entrada'])),
                'hora_salida' => date('H:i:s'),
                'tiempo_trabajado' => $tiempo_trabajado,
                'estado' => $estado_salida,
                'clase_estado' => $clase_estado,
                'fecha' => date('d/m/Y')
            ]);
        } else {
            enviarRespuesta(false, 'Error al registrar la salida. Intente nuevamente.');
        }
    } else {
        enviarRespuesta(false, 'Acción no válida.');
    }
    
} catch (PDOException $e) {
    error_log("Error en registro de asistencia: " . $e->getMessage());
    enviarRespuesta(false, 'Error interno del servidor. Intente nuevamente en unos momentos.');
} catch (Exception $e) {
    error_log("Error general: " . $e->getMessage());
    enviarRespuesta(false, 'Error inesperado. Contacte al administrador del sistema.');
}
?>