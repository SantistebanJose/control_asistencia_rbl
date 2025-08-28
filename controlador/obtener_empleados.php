<?php
// Archivo: controlador/obtener_empleados.php
header('Content-Type: application/json');

include_once('../modelo/conexion.php');

try {
    // Obtener empleados que no tienen usuario asignado y están activos
    $sql = "SELECT e.id_empleado, e.nombre, e.apellido, c.nombre as cargo 
            FROM empleado e 
            INNER JOIN cargo c ON e.cargo = c.id_cargo
            LEFT JOIN usuario u ON e.id_empleado = u.id_empleado
            WHERE e.estado = 1 AND u.id_empleado IS NULL
            ORDER BY e.nombre, e.apellido";
    
    $resultado = $conexion->query($sql);
    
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