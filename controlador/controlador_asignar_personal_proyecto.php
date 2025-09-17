<?php
// controlador_asignar_personal_proyecto.php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    header('location:login/login.php');
    exit;
}

include '../modelo/conexion.php';

// Función para registrar actividad (opcional - para auditoría)
function registrarActividad($conexion, $accion, $detalles) {
    $usuario = $_SESSION['nombre'] . ' ' . $_SESSION['apellido'];
    $fecha = date('Y-m-d H:i:s');
    // Aquí podrías insertar en una tabla de logs si la tienes
}

// Función para validar fechas
function validarFechas($fecha_inicio, $fecha_fin = null) {
    $errores = [];
    
    if (empty($fecha_inicio)) {
        $errores[] = "La fecha de inicio es obligatoria.";
    }
    
    if ($fecha_fin && !empty($fecha_fin)) {
        if (strtotime($fecha_fin) <= strtotime($fecha_inicio)) {
            $errores[] = "La fecha de fin debe ser posterior a la fecha de inicio.";
        }
    }
    
    return $errores;
}

// PROCESAR ASIGNACIÓN DE PERSONAL AL PROYECTO
if (isset($_POST['asignar_personal'])) {
    $id_empleado = (int)$_POST['id_empleado'];
    $id_proyecto = (int)$_POST['id_proyecto'];
    $fecha_inicio = trim($_POST['fecha_inicio']);
    $fecha_fin = !empty($_POST['fecha_fin']) ? trim($_POST['fecha_fin']) : null;
    $observaciones = isset($_POST['observaciones']) ? trim($_POST['observaciones']) : '';
    
    // Validar campos obligatorios
    if (empty($id_empleado) || empty($id_proyecto) || empty($fecha_inicio)) {
        $mensaje = "error|Todos los campos obligatorios deben ser completados.";
    } else {
        // Validar fechas
        $errores_fecha = validarFechas($fecha_inicio, $fecha_fin);
        
        if (!empty($errores_fecha)) {
            $mensaje = "error|" . implode(' ', $errores_fecha);
        } else {
            // Verificar que el empleado existe y está activo
            $verificar_empleado = $conexion->query("SELECT estado FROM empleado WHERE id_empleado = $id_empleado");
            if ($verificar_empleado->num_rows == 0) {
                $mensaje = "error|El empleado seleccionado no existe.";
            } else {
                $empleado_data = $verificar_empleado->fetch_object();
                if ($empleado_data->estado != 1) {
                    $mensaje = "error|El empleado seleccionado no está activo.";
                } else {
                    // Verificar que el proyecto existe y está activo
                    $verificar_proyecto = $conexion->query("SELECT estado FROM proyecto WHERE id_proyecto = $id_proyecto");
                    if ($verificar_proyecto->num_rows == 0) {
                        $mensaje = "error|El proyecto seleccionado no existe.";
                    } else {
                        $proyecto_data = $verificar_proyecto->fetch_object();
                        if ($proyecto_data->estado != 'activo') {
                            $mensaje = "error|El proyecto seleccionado no está activo.";
                        } else {
                            // Verificar que el empleado no esté ya asignado al proyecto activamente
                            $verificar_asignacion = $conexion->query("
                                SELECT c.id_contrato, e.nombre, e.apellido 
                                FROM contrato c
                                INNER JOIN empleado e ON c.id_empleado = e.id_empleado
                                WHERE c.id_empleado = $id_empleado 
                                AND c.id_proyecto = $id_proyecto 
                                AND c.estado = 'activo'
                            ");
                            
                            if ($verificar_asignacion->num_rows > 0) {
                                $emp_existente = $verificar_asignacion->fetch_object();
                                $mensaje = "error|El empleado {$emp_existente->nombre} {$emp_existente->apellido} ya está asignado activamente a este proyecto.";
                            } else {
                                // Verificar conflictos de fechas con otros proyectos
                                $fecha_fin_sql = $fecha_fin ? "'$fecha_fin'" : "NULL";
                                $verificar_conflicto = $conexion->query("
                                    SELECT p.nombre as proyecto_nombre, c.fecha_inicio, c.fecha_fin
                                    FROM contrato c
                                    INNER JOIN proyecto p ON c.id_proyecto = p.id_proyecto
                                    WHERE c.id_empleado = $id_empleado 
                                    AND c.estado = 'activo'
                                    AND (
                                        (c.fecha_fin IS NULL) OR
                                        (c.fecha_fin >= '$fecha_inicio') OR
                                        ('$fecha_inicio' BETWEEN c.fecha_inicio AND COALESCE(c.fecha_fin, '9999-12-31'))
                                    )
                                ");
                                
                                if ($verificar_conflicto->num_rows > 0) {
                                    $conflicto = $verificar_conflicto->fetch_object();
                                    $mensaje = "warning|ADVERTENCIA: El empleado ya está asignado al proyecto '{$conflicto->proyecto_nombre}' en fechas que podrían solaparse. ¿Confirma la asignación?";
                                }
                                
                                // Si no hay conflictos graves, proceder con la inserción
                                if (!isset($mensaje) || strpos($mensaje, 'warning') !== false) {
                                    $insertar = $conexion->query("
                                        INSERT INTO contrato (id_empleado, id_proyecto, fecha_inicio, fecha_fin, estado) 
                                        VALUES ($id_empleado, $id_proyecto, '$fecha_inicio', $fecha_fin_sql, 'activo')
                                    ");
                                    
                                    if ($insertar) {
                                        // Obtener datos para el mensaje
                                        $datos_asignacion = $conexion->query("
                                            SELECT e.nombre, e.apellido, p.nombre as proyecto_nombre
                                            FROM empleado e, proyecto p
                                            WHERE e.id_empleado = $id_empleado AND p.id_proyecto = $id_proyecto
                                        ")->fetch_object();
                                        
                                        $mensaje = "success|Personal {$datos_asignacion->nombre} {$datos_asignacion->apellido} asignado exitosamente al proyecto '{$datos_asignacion->proyecto_nombre}'.";
                                        
                                        // Registrar actividad
                                        registrarActividad($conexion, 'ASIGNAR_PERSONAL', "Empleado ID: $id_empleado asignado al proyecto ID: $id_proyecto");
                                    } else {
                                        $mensaje = "error|Error al asignar personal al proyecto: " . $conexion->error;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
    
    // Redireccionar con mensaje
    header("Location: proyectos.php?msg=" . urlencode($mensaje));
    exit;
}

// PROCESAR FINALIZACIÓN DE CONTRATO
if (isset($_POST['finalizar_contrato'])) {
    $id_contrato = (int)$_POST['id_contrato'];
    $fecha_fin = trim($_POST['fecha_fin']);
    $motivo_finalizacion = isset($_POST['motivo_finalizacion']) ? trim($_POST['motivo_finalizacion']) : '';
    
    if (empty($id_contrato) || empty($fecha_fin)) {
        $mensaje = "error|El ID del contrato y la fecha de finalización son obligatorios.";
    } else {
        // Verificar que el contrato existe y está activo
        $verificar_contrato = $conexion->query("
            SELECT c.*, e.nombre, e.apellido, p.nombre as proyecto_nombre
            FROM contrato c
            INNER JOIN empleado e ON c.id_empleado = e.id_empleado
            INNER JOIN proyecto p ON c.id_proyecto = p.id_proyecto
            WHERE c.id_contrato = $id_contrato AND c.estado = 'activo'
        ");
        
        if ($verificar_contrato->num_rows == 0) {
            $mensaje = "error|El contrato especificado no existe o ya está finalizado.";
        } else {
            $contrato_data = $verificar_contrato->fetch_object();
            
            // Validar que la fecha de finalización no sea anterior a la fecha de inicio
            if (strtotime($fecha_fin) < strtotime($contrato_data->fecha_inicio)) {
                $mensaje = "error|La fecha de finalización no puede ser anterior a la fecha de inicio del contrato.";
            } else {
                // Actualizar el contrato
                $actualizar = $conexion->query("
                    UPDATE contrato 
                    SET estado = 'finalizado', fecha_fin = '$fecha_fin'
                    WHERE id_contrato = $id_contrato
                ");
                
                if ($actualizar) {
                    $mensaje = "success|Contrato de {$contrato_data->nombre} {$contrato_data->apellido} en el proyecto '{$contrato_data->proyecto_nombre}' finalizado exitosamente.";
                    
                    // Registrar actividad
                    registrarActividad($conexion, 'FINALIZAR_CONTRATO', "Contrato ID: $id_contrato finalizado. Motivo: $motivo_finalizacion");
                } else {
                    $mensaje = "error|Error al finalizar contrato: " . $conexion->error;
                }
            }
        }
    }
    
    header("Location: proyectos.php?msg=" . urlencode($mensaje));
    exit;
}

// PROCESAR MODIFICACIÓN DE CONTRATO
if (isset($_POST['modificar_contrato'])) {
    $id_contrato = (int)$_POST['id_contrato'];
    $nueva_fecha_fin = !empty($_POST['nueva_fecha_fin']) ? trim($_POST['nueva_fecha_fin']) : null;
    $observaciones = isset($_POST['observaciones_mod']) ? trim($_POST['observaciones_mod']) : '';
    
    if (empty($id_contrato)) {
        $mensaje = "error|ID del contrato requerido.";
    } else {
        // Verificar que el contrato existe
        $verificar = $conexion->query("SELECT * FROM contrato WHERE id_contrato = $id_contrato AND estado = 'activo'");
        
        if ($verificar->num_rows == 0) {
            $mensaje = "error|Contrato no encontrado o no está activo.";
        } else {
            $contrato_actual = $verificar->fetch_object();
            
            // Validar nueva fecha si se proporciona
            if ($nueva_fecha_fin && strtotime($nueva_fecha_fin) <= strtotime($contrato_actual->fecha_inicio)) {
                $mensaje = "error|La nueva fecha de fin debe ser posterior a la fecha de inicio.";
            } else {
                $nueva_fecha_sql = $nueva_fecha_fin ? "'$nueva_fecha_fin'" : "NULL";
                
                $actualizar = $conexion->query("
                    UPDATE contrato 
                    SET fecha_fin = $nueva_fecha_sql
                    WHERE id_contrato = $id_contrato
                ");
                
                if ($actualizar) {
                    $mensaje = "success|Contrato modificado exitosamente.";
                    registrarActividad($conexion, 'MODIFICAR_CONTRATO', "Contrato ID: $id_contrato modificado");
                } else {
                    $mensaje = "error|Error al modificar contrato: " . $conexion->error;
                }
            }
        }
    }
    
    header("Location: proyectos.php?msg=" . urlencode($mensaje));
    exit;
}

// PROCESAR BÚSQUEDA Y FILTROS
$filtro_proyecto = isset($_GET['proyecto']) ? (int)$_GET['proyecto'] : 0;
$filtro_empleado = isset($_GET['empleado']) ? (int)$_GET['empleado'] : 0;
$filtro_estado = isset($_GET['estado_contrato']) ? trim($_GET['estado_contrato']) : '';
$filtro_cargo = isset($_GET['cargo']) ? (int)$_GET['cargo'] : 0;
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// FUNCIÓN PARA OBTENER EMPLEADOS CON FILTROS
function obtenerEmpleados($conexion, $filtros = []) {
    $where_conditions = ["e.estado = 1"];
    
    if (!empty($filtros['cargo'])) {
        $where_conditions[] = "e.cargo = " . (int)$filtros['cargo'];
    }
    
    if (!empty($filtros['disponible'])) {
        if ($filtros['disponible'] == 'si') {
            $where_conditions[] = "COUNT(cont.id_contrato) = 0";
        } else {
            $where_conditions[] = "COUNT(cont.id_contrato) > 0";
        }
    }
    
    if (!empty($filtros['busqueda'])) {
        $busqueda = $conexion->real_escape_string($filtros['busqueda']);
        $where_conditions[] = "(e.nombre LIKE '%$busqueda%' OR e.apellido LIKE '%$busqueda%' OR e.dni LIKE '%$busqueda%')";
    }
    
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
    
    return $conexion->query("
        SELECT e.*, c.nombre as cargo_nombre,
               COUNT(cont.id_contrato) as proyectos_activos,
               GROUP_CONCAT(p.nombre SEPARATOR ', ') as proyectos_nombres
        FROM empleado e 
        INNER JOIN cargo c ON e.cargo = c.id_cargo 
        LEFT JOIN contrato cont ON e.id_empleado = cont.id_empleado AND cont.estado = 'activo'
        LEFT JOIN proyecto p ON cont.id_proyecto = p.id_proyecto
        $where_clause
        GROUP BY e.id_empleado
        ORDER BY proyectos_activos ASC, e.nombre, e.apellido
    ");
}

// FUNCIÓN PARA OBTENER ESTADÍSTICAS
function obtenerEstadisticas($conexion) {
    return [
        'proyectos_activos' => $conexion->query("SELECT COUNT(*) as total FROM proyecto WHERE estado = 'activo'")->fetch_object()->total,
        'empleados_activos' => $conexion->query("SELECT COUNT(*) as total FROM empleado WHERE estado = 1")->fetch_object()->total,
        'contratos_activos' => $conexion->query("SELECT COUNT(*) as total FROM contrato WHERE estado = 'activo'")->fetch_object()->total,
        'empleados_disponibles' => $conexion->query("
            SELECT COUNT(*) as total 
            FROM empleado e 
            LEFT JOIN contrato c ON e.id_empleado = c.id_empleado AND c.estado = 'activo'
            WHERE e.estado = 1 AND c.id_contrato IS NULL
        ")->fetch_object()->total
    ];
}

// Si es una petición AJAX para obtener empleados por proyecto
if (isset($_POST['ajax_empleados_proyecto'])) {
    header('Content-Type: application/json');
    $id_proyecto = (int)$_POST['id_proyecto'];
    
    $empleados_proyecto = $conexion->query("
        SELECT e.nombre, e.apellido, c.nombre as cargo_nombre, cont.fecha_inicio, cont.fecha_fin
        FROM contrato cont
        INNER JOIN empleado e ON cont.id_empleado = e.id_empleado
        INNER JOIN cargo c ON e.cargo = c.id_cargo
        WHERE cont.id_proyecto = $id_proyecto AND cont.estado = 'activo'
        ORDER BY e.nombre, e.apellido
    ");
    
    $resultado = [];
    while ($emp = $empleados_proyecto->fetch_object()) {
        $resultado[] = $emp;
    }
    
    echo json_encode($resultado);
    exit;
}

// Redireccionar si no hay acción específica
if (!isset($_POST['asignar_personal']) && !isset($_POST['finalizar_contrato']) && !isset($_POST['modificar_contrato']) && !isset($_POST['ajax_empleados_proyecto'])) {
    header("Location: proyectos.php");
    exit;
}
?>