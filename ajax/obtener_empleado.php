<?php
header('Content-Type: application/json');

session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de empleado no proporcionado']);
    exit;
}

include '../../modelo/conexion.php';

$id_empleado = (int)$_GET['id'];

try {
    // Consulta para obtener detalles completos del empleado
    $query = $conexion->query("
        SELECT 
            e.id_empleado,
            e.nombre,
            e.apellido,
            e.dni,
            e.correo,
            e.telefono,
            e.direccion,
            e.genero,
            e.fecha_nacimiento,
            e.fecha_ingreso,
            e.tipo_contrato,
            e.estado,
            c.nombre as cargo_nombre,
            h.descripcion as horario,
            h.hora_entrada,
            h.hora_salida
        FROM empleado e
        LEFT JOIN cargo c ON e.cargo = c.id_cargo
        LEFT JOIN horario h ON e.id_horario = h.id_horario
        WHERE e.id_empleado = $id_empleado
    ");
    
    if ($query && $query->num_rows > 0) {
        $empleado = $query->fetch_assoc();
        
        // Formatear fechas para mejor presentación
        if ($empleado['fecha_nacimiento']) {
            $fecha = new DateTime($empleado['fecha_nacimiento']);
            $empleado['fecha_nacimiento'] = $fecha->format('d/m/Y');
        }
        
        if ($empleado['fecha_ingreso']) {
            $fecha = new DateTime($empleado['fecha_ingreso']);
            $empleado['fecha_ingreso'] = $fecha->format('d/m/Y');
        }
        
        // Formatear horario completo
        if ($empleado['horario'] && $empleado['hora_entrada'] && $empleado['hora_salida']) {
            $empleado['horario'] = $empleado['horario'] . ' (' . 
                                   date('H:i', strtotime($empleado['hora_entrada'])) . ' - ' . 
                                   date('H:i', strtotime($empleado['hora_salida'])) . ')';
        }
        
        echo json_encode([
            'success' => true,
            'empleado' => $empleado
        ]);
        
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Empleado no encontrado'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error en la consulta: ' . $e->getMessage()
    ]);
}

$conexion->close();
?>