<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    header('location:login/login.php');
}

// Verificar si se proporcionó el ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('location:inicio.php');
    exit;
}

$id_asistencia = $_GET['id'];
$mensaje = '';
$tipo_mensaje = '';
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
  /* Layout */
  .page-content {
    margin-left: 260px;
    margin-top: 81px;
    padding: 25px 30px;
    background: rgb(248, 248, 248);
    min-height: calc(100vh - 81px);
    transition: margin-left 0.3s ease;
    position: relative;
    z-index: 1;
    width: calc(100% - 260px);
    box-sizing: border-box;
  }

  .page-content.sidebar-collapsed {
    margin-left: 60px;
    width: calc(100% - 60px);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .page-content {
      margin-left: 60px;
      margin-top: 70px;
      padding: 15px 20px;
      width: calc(100% - 60px);
    }
  }

  @media (max-width: 576px) {
    .page-content {
      margin-left: 50px;
      margin-top: 60px;
      padding: 10px 15px;
      width: calc(100% - 50px);
    }
  }

  /* Título de página */
  .page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1.5rem;
  }

  @media (max-width: 768px) {
    .page-title {
      font-size: 1.5rem;
    }
  }

  @media (max-width: 576px) {
    .page-title {
      font-size: 1.25rem;
    }
  }

  /* Cards modernas */
  .justificacion-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
    overflow: hidden;
    border: 1px solid #e9ecef;
  }

  .card-header {
    background: rgb(233, 233, 233) !important;
    border-bottom: none;
    padding: 20px 24px;
  }

  .card-header h5 {
    font-size: 16px;
    font-weight: 500;
    margin: 0;
    color: #1F2322;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .card-body {
    padding: 20px 24px;
  }

  /* Elementos de información*/
  .info-item {
    border-bottom: 1px solid #f1f3f4;
    padding: 12px 0;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.3s ease;
  }
  
  .info-item:last-child {
    border-bottom: none;
  }
  
  .info-label {
    font-weight: 400;
    color: #495057;
    min-width: 140px;
    display: inline-block;
    font-size: 14px;
  }
  
  .info-value {
    color: #2c3e50;
    font-weight: 400;
    font-size: 14px;
  }

  /* Botones */
  .btn-modern {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    border: none;
    text-decoration: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    height: 44px;
    min-height: 44px;
    line-height: 1;
    margin-right: 10px;
    margin-bottom: 15px;
  }

  .btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  .btn-modern:active {
    transform: translateY(0);
  }

  .btn-modern .material-icons {
    font-size: 1.1rem;
  }

  /* Botón Volver */
  .btn-volver {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
  }

  .btn-volver:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  /* Botón Listado */
  .btn-listado {
    background: #6c757d !important;
    border: 1px solid #6c757d !important;
    color: #ffffff !important;
  }

  .btn-listado:hover {
    background: #5a6268 !important;
    border-color: #5a6268 !important;
    color: #ffffff !important;
  }

  /* Botón Limpiar */
  .btn-limpiar {
    background: #6c757d !important;
    border: 1px solid #6c757d !important;
    color: #ffffff !important;
  }

  .btn-limpiar:hover {
    background: #5a6268 !important;
    border-color: #5a6268 !important;
    color: #ffffff !important;
  }

  /* Botón Enviar */
  .btn-enviar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
  }

  .btn-enviar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  /* Formularios modernos */
  .form-control {
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    background: #ffffff;
    color: #2c3e50;
    display: block;
    width: 100%;
    margin-top: 4px;
  }

  .form-control:focus {
    border-color: #1F2322;
    box-shadow: 0 0 0 3px rgba(31, 35, 34, 0.1);
    outline: none;
  }

  .form-label {
    font-weight: 400;
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 0.9rem;
    display: block;
    width: 100%;
  }

  .form-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 4px;
  }

  /* Alertas modernas */
  .alert-custom {
    border: none;
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    font-size: 16px;
  }

  .alert-info {
    background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
    font-size: 16px;
    color: #1F2322;
    border-left: 4px solid #1F2322;
  }

  .alert-header {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
    font-size: 16px;
  }

  .alert-header .material-icons {
    font-size: 16px;
    margin-right: 8px;
    color: #1F2322;
  }

  .alert-header h6 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #1F2322;
  }

  .alert-list {
    margin: 0;
    padding-left: 20px;
    list-style: none;
    font-size: 16px;
  }

  .alert-list li {
    position: relative;
    margin-bottom: 8px;
    font-size: 14px;
    line-height: 1.5;
    color: #1F2322;
    font-weight: 400;
  }

  .alert-list li:before {
    content: "•";
    color: #1F2322;
    font-weight: bold;
    position: absolute;
    left: -16px;
    font-size: 14px;
  }

  .alert-list li:last-child {
    margin-bottom: 0;
  }

  .alert-warning {
    background: #fff3e0;
    color: #f57c00;
    border-left: 4px solid #ff9800;
  }

  .alert-success {
    background: #e8f5e8;
    color: #2e7d32;
    border-left: 4px solid #4caf50;
  }

  .alert-danger {
    background: #ffebee;
    color: #c62828;
    border-left: 4px solid #f44336;
  }

  /* Badges modernos */
  .badge-modern {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 500;
    border: 1px solid;
  }

  .badge-estado-tardanza {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
  }

  .badge-estado-temprana {
    background: #f3e5f5;
    color: #7b1fa2;
    border: 1px solid #e1bee7;
  }

  .badge-estado-completa {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
  }

  .badge-estado-curso {
    background: #fff3e0;
    color: #f57c00;
    border: 1px solid #ffcc02;
  }

  /* Información del empleado estilo tarjeta */
  .info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f1f3f4;
  }

  .info-item:last-child {
    border-bottom: none;
  }

  .info-label {
    font-weight: 400;
    color: #495057;
    min-width: 140px;
    display: inline-block;
    font-size: 14px;
  }

  .info-value {
    color: #2c3e50;
    font-weight: 400;
    font-size: 14px;
    text-align: left;
    flex: 1;
  }

  /* Tablas modernas */
  .table {
    border-collapse: collapse;
    width: 100%;
    background: #ffffff;
  }

  .table thead th {
    background: #ffffff;
    border-bottom: 1px solid #dee2e6;
    border-right: 1px solid #dee2e6;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
    padding: 0.75rem;
    color: rgb(0, 0, 0);
    font-weight: 600;
  }

  .table thead th:last-child {
    border-right: none;
  }

  .table tbody tr {
    border-bottom: 1px solid #dee2e6;
    background: #ffffff;
  }

  .table tbody tr:hover {
    background: #f8f9fa;
  }

  .table tbody td {
    padding: 0.75rem;
    border-bottom: 1px solid #e9ecef;
    border-right: 1px solid #e9ecef;
    color: #343a40;
    font-size: 0.875rem;
    font-weight: 400;
    vertical-align: middle;
  }

  .table tbody td:last-child {
    border-right: none;
  }

  /* Responsive para elementos de información */
  @media (max-width: 768px) {
    .info-item {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
      padding: 10px 0;
    }
    
    .info-label {
      min-width: auto;
      font-size: 13px;
      font-weight: 400;
    }
    
    .info-value {
      font-size: 13px;
      font-weight: 400;
      text-align: left;
    }
  }

  @media (max-width: 576px) {
    .info-item {
      padding: 8px 0;
    }
    
    .info-label {
      font-size: 12px;
      font-weight: 400;
    }
    
    .info-value {
      font-size: 12px;
      font-weight: 400;
      text-align: left;
    }
  }

  /* Responsive para cards */
  @media (max-width: 768px) {
    .card-header {
      padding: 15px 20px;
    }
    
    .card-header h5 {
      font-size: 16px;
    }
    
    .card-body {
      padding: 15px 20px;
    }
  }

  @media (max-width: 576px) {
    .card-header {
      padding: 12px 16px;
    }
    
    .card-header h5 {
      font-size: 14px;
    }
    
    .card-body {
      padding: 12px 16px;
    }
  }
    
  .estado-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 500;
    border: 1px solid;
  }
  
  .estado-tardanza {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
  }

  .estado-tardanza .material-icons {
    color: #ef4444;
    font-size: 14px;
    margin-right: 2px;
  }
  
  .estado-temprana {
    background: #f3e5f5;
    color: #7b1fa2;
    border: 1px solid #e1bee7;
  }

  .estado-temprana .material-icons {
    color: #8b5cf6;
    font-size: 14px;
    margin-right: 2px;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn-custom {
        border-radius: 25px;
        padding: 10px 30px;
        font-weight: 600;
    }
    
    .motivo-sugerido {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .motivo-sugerido:hover {
        background-color: #e9ecef;
        border-color: #007bff;
    }
    
    .info-resumen {
        background: #f8f9fa;
        border-left: 4px solid #007bff;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    
    .alert-custom {
        border-radius: 10px;
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .form-text-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 8px;
        width: 100%;
    }
    
    .textarea-counter {
        font-size: 0.8em;
        color: #dc3545;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .form-text {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 0;
        flex: 1;
        margin-right: 16px;
    }
    
    .form-section-container {
        margin-bottom: 24px;
        background: #ffffff;
        border-radius: 8px;
    }
    
    .form-group {
        position: relative;
        margin-bottom: 0;
    }
    
    .form-actions {
        display: flex;
        justify-content: flex-start;
        gap: 12px;
        margin-top: 24px;
    }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
    
    <h1 class="page-title">Justificar Asistencia</h1>
    
    <?php
    include '../modelo/conexion.php';
    
    // Procesar el formulario si se envió
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $motivo = trim($_POST['motivo']);
        $id_empleado = $_POST['id_empleado'];
        $fecha = $_POST['fecha'];
        
        if (!empty($motivo) && strlen($motivo) >= 10) {
            // Verificar si ya existe una justificación para este empleado en esta fecha
            $existe = $conexion->query("SELECT id_justificacion FROM justificacion 
                                       WHERE id_empleado = $id_empleado AND fecha = '$fecha'");
            
            if ($existe->num_rows > 0) {
                // Actualizar justificación existente
                $sql_justificacion = "UPDATE justificacion SET 
                                     motivo = '" . $conexion->real_escape_string($motivo) . "',
                                     aprobado = 0
                                     WHERE id_empleado = $id_empleado AND fecha = '$fecha'";
                $mensaje = "La justificación ha sido actualizada correctamente. Está pendiente de aprobación.";
            } else {
                // Crear nueva justificación
                $sql_justificacion = "INSERT INTO justificacion (id_empleado, fecha, motivo, aprobado) 
                                     VALUES ($id_empleado, '$fecha', '" . $conexion->real_escape_string($motivo) . "', 0)";
                $mensaje = "La justificación ha sido registrada correctamente. Está pendiente de aprobación.";
            }
            
            if ($conexion->query($sql_justificacion)) {
                $tipo_mensaje = 'success';
            } else {
                $mensaje = "Error al guardar la justificación: " . $conexion->error;
                $tipo_mensaje = 'danger';
            }
        } else {
            $mensaje = "El motivo debe tener al menos 10 caracteres.";
            $tipo_mensaje = 'warning';
        }
    }
    
    // Obtener información de la asistencia
    $sql = $conexion->query("SELECT
        asistencia.id_asistencia,
        asistencia.entrada,
        asistencia.salida,
        DATE(asistencia.entrada) as fecha_asistencia,
        empleado.id_empleado,
        empleado.nombre as 'nombre_empleado',
        empleado.apellido,
        empleado.dni,
        cargo.nombre as 'nombre_cargo',
        horario.descripcion as 'turno',
        horario.hora_entrada as 'hora_entrada_programada',
        horario.hora_salida as 'hora_salida_programada',
        -- Estado de la jornada
        CASE 
            WHEN asistencia.salida IS NULL THEN 'En curso'
            WHEN horario.hora_entrada IS NOT NULL AND TIME(asistencia.entrada) > horario.hora_entrada THEN 'Tardanza'
            WHEN horario.hora_salida IS NOT NULL AND asistencia.salida IS NOT NULL AND TIME(asistencia.salida) < horario.hora_salida THEN 'Salida temprana'
            WHEN asistencia.salida IS NOT NULL THEN 'Completa'
            ELSE 'Sin horario'
        END as 'estado',
        -- Minutos de tardanza
        CASE 
            WHEN horario.hora_entrada IS NOT NULL AND TIME(asistencia.entrada) > horario.hora_entrada 
            THEN TIMESTAMPDIFF(MINUTE, CONCAT(DATE(asistencia.entrada), ' ', horario.hora_entrada), asistencia.entrada)
            ELSE 0
        END as 'minutos_tardanza',
        -- Minutos de salida temprana
        CASE 
            WHEN horario.hora_salida IS NOT NULL AND asistencia.salida IS NOT NULL AND TIME(asistencia.salida) < horario.hora_salida 
            THEN TIMESTAMPDIFF(MINUTE, asistencia.salida, CONCAT(DATE(asistencia.salida), ' ', horario.hora_salida))
            ELSE 0
        END as 'minutos_temprano'
        FROM asistencia
        INNER JOIN empleado ON asistencia.id_empleado = empleado.id_empleado
        INNER JOIN cargo ON empleado.cargo = cargo.id_cargo
        LEFT JOIN horario ON empleado.id_horario = horario.id_horario
        WHERE asistencia.id_asistencia = $id_asistencia
        AND (
            (horario.hora_entrada IS NOT NULL AND TIME(asistencia.entrada) > horario.hora_entrada) OR
            (horario.hora_salida IS NOT NULL AND asistencia.salida IS NOT NULL AND TIME(asistencia.salida) < horario.hora_salida)
        )");
    
    if ($sql->num_rows == 0) {
        echo '<div class="alert alert-warning">Este registro no requiere justificación o no se encontró.</div>';
        echo '<a href="inicio.php" class="btn btn-primary">Volver al listado</a>';
        exit;
    }
    
    $datos = $sql->fetch_object();
    
    // Verificar si ya tiene justificación
    $justificacion_actual = $conexion->query("SELECT motivo, aprobado 
                                             FROM justificacion 
                                             WHERE id_empleado = {$datos->id_empleado} 
                                             AND fecha = '{$datos->fecha_asistencia}'");
    $tiene_justificacion = $justificacion_actual->num_rows > 0;
    $justificacion_data = $tiene_justificacion ? $justificacion_actual->fetch_object() : null;
    ?>

    <!-- Mostrar mensaje si existe -->
    <?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo_mensaje ?> alert-custom alert-dismissible fade show" role="alert">
        <span class="material-icons"><?= $tipo_mensaje == 'success' ? 'check_circle' : ($tipo_mensaje == 'warning' ? 'warning' : 'error') ?></span>
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Botones de navegación -->
    <div class="mb-3">
        <a href="detalle_asistencia.php?id=<?= $datos->id_asistencia ?>" class="btn btn-modern btn-volver">
            <span class="material-icons">arrow_back</span> Volver a Detalles
        </a>
        <a href="inicio.php" class="btn btn-modern btn-listado">
            <span class="material-icons">list</span> Ver Listado
        </a>
    </div>

    <div class="row">
        <!-- Resumen de la Incidencia -->
        <div class="col-lg-5">
            <div class="card justificacion-card">
                <div class="card-header">
                    <h5 class="mb-0"><span class="material-icons">person</span> Información del Empleado</h5>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <div class="info-label">Nombre Completo:</div>
                        <div class="info-value"><?= ucwords(strtolower($datos->nombre_empleado . " " . $datos->apellido)) ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">DNI:</div>
                        <div class="info-value"><?= $datos->dni ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Cargo:</div>
                        <div class="info-value"><?= ucwords(strtolower($datos->nombre_cargo)) ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Fecha:</div>
                        <div class="info-value"><?= date('d/m/Y', strtotime($datos->fecha_asistencia)) ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Turno:</div>
                        <div class="info-value"><?= $datos->turno ? $datos->turno : 'No asignado' ?></div>
                    </div>
                    
                        <?php if($datos->turno): ?>
                    <div class="info-item">
                        <div class="info-label">Horario:</div>
                        <div class="info-value">
                            <?= date('H:i', strtotime($datos->hora_entrada_programada)) ?> - 
                            <?= date('H:i', strtotime($datos->hora_salida_programada)) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="info-item">
                        <div class="info-label">Estado:</div>
                        <div class="info-value">
                        <span class="estado-badge <?= $datos->estado == 'Tardanza' ? 'estado-tardanza' : 'estado-temprana' ?>">
                                <span class="material-icons"><?= $datos->estado == 'Tardanza' ? 'warning' : 'arrow_back' ?></span>
                            <?= $datos->estado ?>
                        </span>
                        </div>
                    </div>
                        
                        <?php if($datos->estado == 'Tardanza' && $datos->minutos_tardanza > 0): ?>
                    <div class="info-item">
                        <div class="info-label">Detalle:</div>
                        <div class="info-value">
                            <strong>Tardanza:</strong> <?= $datos->minutos_tardanza ?> minutos<br>
                            <small class="text-muted">
                                Entrada: <?= date('H:i', strtotime($datos->entrada)) ?> 
                            (Programada: <?= date('H:i', strtotime($datos->hora_entrada_programada)) ?>)
                        </small>
                        </div>
                    </div>
                        <?php endif; ?>
                        
                        <?php if($datos->estado == 'Salida temprana' && $datos->minutos_temprano > 0): ?>
                    <div class="info-item">
                        <div class="info-label">Detalle:</div>
                        <div class="info-value">
                            <strong>Salida temprana:</strong> <?= $datos->minutos_temprano ?> minutos<br>
                            <small class="text-muted">
                                Salida: <?= date('H:i', strtotime($datos->salida)) ?> 
                            (Programada: <?= date('H:i', strtotime($datos->hora_salida_programada)) ?>)
                        </small>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($tiene_justificacion): ?>
                    <div class="alert alert-info alert-custom">
                        <h6><span class="material-icons">info</span> Justificación Actual:</h6>
                        <p class="mb-2"><?= htmlspecialchars($justificacion_data->motivo) ?></p>
                        <span class="badge <?= $justificacion_data->aprobado ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= $justificacion_data->aprobado ? 'Aprobada' : 'Pendiente de aprobación' ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Formulario de Justificación -->
        <div class="col-lg-7">
            <div class="card justificacion-card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <span class="material-icons">edit</span> 
                        Registrar Justificación
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" id="formJustificacion">
                        <input type="hidden" name="id_empleado" value="<?= $datos->id_empleado ?>">
                        <input type="hidden" name="fecha" value="<?= $datos->fecha_asistencia ?>">
                        
                        <!-- Contenedor Motivos frecuentes -->
                        <div class="form-section-container">
                            <div class="form-group">
                                <label for="motivo_sugerido" class="form-label">Motivos frecuentes (opcional):</label>
                                <select class="form-control" id="motivo_sugerido" onchange="seleccionarMotivoCombo()">
                                    <option value="">Seleccione un motivo frecuente...</option>
                                    <option value="Problemas de transporte público">Problemas de transporte público</option>
                                    <option value="Emergencia médica personal">Emergencia médica personal</option>
                                    <option value="Cita médica programada">Cita médica programada</option>
                                    <option value="Emergencia familiar">Emergencia familiar</option>
                                    <option value="Problemas de tráfico excepcional">Problemas de tráfico excepcional</option>
                                    <option value="Fallo de alarma/despertador">Fallo de alarma/despertador</option>
                                    <option value="Problemas con vehículo personal">Problemas con vehículo personal</option>
                                    <option value="Trámite administrativo urgente">Trámite administrativo urgente</option>
                                </select>
                            </div>
                        </div>

                        <!-- Contenedor Detalle del motivo -->
                        <div class="form-section-container">
                            <div class="form-group">
                                <label for="motivo" class="form-label">
                                    Detalle del motivo de la tardanza: *</strong>
                                </label>
                                <textarea class="form-control" 
                                          id="motivo" 
                                          name="motivo" 
                                          rows="6" 
                                          maxlength="500" 
                                          placeholder="Describa detalladamente el motivo de su tardanza. Sea específico y honesto en su explicación..."
                                          required
                                          oninput="contarCaracteres()"><?= $tiene_justificacion ? htmlspecialchars($justificacion_data->motivo) : '' ?></textarea>
                                <div class="form-text-container">
                                    <small class="form-text text-muted">
                                        Sea claro y específico en su explicación.
                                    </small>
                                    <div class="textarea-counter">
                                        <span id="contador">0</span>/500 caracteres
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información importante -->
                        <div class="alert alert-info alert-custom mb-4">
                            <div class="alert-header">
                                <span class="material-icons">info</span>
                                <h6>Importante:</h6>
                            </div>
                            <ul class="alert-list">
                                <li>La justificación será revisada por su supervisor</li>
                                <li>Proporcione información veraz y detallada</li>
                                <li>Puede adjuntar documentos de respaldo posteriormente</li>
                                <li>Una vez enviada, podrá ser modificada hasta su aprobación</li>
                            </ul>
                        </div>

                        <!-- Botones de acción -->
                        <div class="form-actions">
                            <button type="button" class="btn btn-modern btn-limpiar" onclick="limpiarFormulario()">
                                <span class="material-icons">clear</span> Limpiar
                            </button>
                            <button type="submit" class="btn btn-modern btn-enviar" id="btnEnviar">
                                <span class="material-icons">send</span> 
                                Enviar Justificación
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Historial de justificaciones del empleado -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card justificacion-card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><span class="material-icons">history</span> Historial de Justificaciones</h5>
                </div>
                <div class="card-body">
                    <?php
                    $historial_just = $conexion->query("SELECT 
                        j.fecha, 
                        j.motivo, 
                        j.aprobado,
                        a.entrada,
                        a.salida
                        FROM justificacion j
                        LEFT JOIN asistencia a ON j.id_empleado = a.id_empleado AND j.fecha = DATE(a.entrada)
                        WHERE j.id_empleado = {$datos->id_empleado} 
                        AND j.fecha != '{$datos->fecha_asistencia}'
                        ORDER BY j.fecha DESC 
                        LIMIT 5");
                    ?>
                    
                    <?php if($historial_just->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover w-100">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Motivo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($hist_j = $historial_just->fetch_object()): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($hist_j->fecha)) ?></td>
                                    <td>
                                        <?= strlen($hist_j->motivo) > 50 ? substr($hist_j->motivo, 0, 50) . '...' : $hist_j->motivo ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $hist_j->aprobado ? 'bg-success' : 'bg-warning text-dark' ?>">
                                            <?= $hist_j->aprobado ? 'Aprobada' : 'Pendiente' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info alert-custom">
                        <div class="alert-header">
                            <span class="material-icons">info</span>
                            <h6>No hay justificaciones anteriores registradas.</h6>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- JavaScript personalizado -->
<script>
function seleccionarMotivoCombo() {
    const select = document.getElementById('motivo_sugerido');
    const motivo = select.value;
    
    if (motivo) {
        const textarea = document.getElementById('motivo');
        const textoActual = textarea.value.trim();
        
        // Si ya hay texto, agregar el motivo al final
        if (textoActual) {
            textarea.value = textoActual + ' ' + motivo + '. ';
        } else {
            textarea.value = motivo + '. ';
        }
        
        textarea.focus();
    contarCaracteres();
        
        // Limpiar la selección del combobox
        select.value = '';
    }
}

function contarCaracteres() {
    const textarea = document.getElementById('motivo');
    const contador = document.getElementById('contador');
    const longitud = textarea.value.length;
    
    contador.textContent = longitud;
    
    // Cambiar color según la longitud
    if (longitud < 10) {
        contador.style.color = '#dc3545'; // Rojo
    } else if (longitud < 50) {
        contador.style.color = '#ffc107'; // Amarillo
    } else {
        contador.style.color = '#28a745'; // Verde
    }
    
    // Validar botón de envío
    const btnEnviar = document.getElementById('btnEnviar');
    btnEnviar.disabled = longitud < 10;
}

function limpiarFormulario() {
    if (confirm('¿Está seguro de limpiar el formulario?')) {
        document.getElementById('motivo').value = '';
        contarCaracteres();
    }
}

// Validación del formulario
document.getElementById('formJustificacion').addEventListener('submit', function(e) {
    const motivo = document.getElementById('motivo').value.trim();
    
    if (motivo.length < 10) {
        e.preventDefault();
        alert('El motivo debe tener al menos 10 caracteres.');
        return false;
    }
    
    if (!confirm('¿Está seguro de enviar esta justificación?')) {
        e.preventDefault();
        return false;
    }
});

// Contar caracteres al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    contarCaracteres();
});
</script>

<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>