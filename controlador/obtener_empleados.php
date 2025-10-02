<?php
// Archivo: controlador/obtener_empleados.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar si la conexión a la base de datos está disponible
include_once('../modelo/conexion.php');

// Verificar conexión
if ($conexion->connect_error) {
    echo json_encode(['error' => 'Error de conexión a la base de datos: ' . $conexion->connect_error]);
    exit();
}

try {
    // Obtener solo empleados que NO tienen usuario asignado y están activos
    $sql = "SELECT e.id_empleado, e.nombre, e.apellido, c.nombre as cargo
            FROM empleado e 
            INNER JOIN cargo c ON e.cargo = c.id_cargo
            LEFT JOIN usuario u ON e.id_empleado = u.id_empleado
            WHERE e.estado = 1 AND u.id_empleado IS NULL
            ORDER BY e.nombre, e.apellido";
    
    $resultado = $conexion->query($sql);
    
    if (!$resultado) {
        throw new Exception('Error en la consulta: ' . $conexion->error);
    }
    
    $empleados = array();
    while ($row = $resultado->fetch_assoc()) {
        $empleados[] = $row;
    }
    
    echo json_encode($empleados);
    
} catch (Exception $e) {
    echo json_encode(['error' => 'Error al obtener empleados: ' . $e->getMessage()]);
}

$conexion->close();
?>