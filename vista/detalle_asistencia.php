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
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
  /* Layout específico para detalle_asistencia.php */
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
  .detalle-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
    overflow: hidden;
    border: 1px solid #e9ecef;
  }

  .detalle-card .card-header {
    background:rgb(233, 233, 233) !important;
    border-bottom: none;
    padding: 20px 24px;
  }

  .detalle-card .card-header h5 {
    font-size: 16px;
    font-weight: 500;
    margin: 0;
    color: #1F2322;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .detalle-card .card-header i {
    font-size: 14px;
  }

  .detalle-card .card-body {
    padding: 20px 24px;
  }

  /* Responsive para cards */
  @media (max-width: 768px) {
    .detalle-card .card-header {
      padding: 15px 20px;
    }
    
    .detalle-card .card-header h5 {
      font-size: 16px;
    }
    
    .detalle-card .card-body {
      padding: 15px 20px;
    }
  }

  @media (max-width: 576px) {
    .detalle-card .card-header {
      padding: 12px 16px;
    }
    
    .detalle-card .card-header h5 {
      font-size: 14px;
    }
    
    .detalle-card .card-body {
      padding: 12px 16px;
    }
  }
    
  /* Badges modernos con íconos */
  .badge-modern {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
  }

  /* Badges de Estado */
  .badge-estado-completa {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
  }

  .badge-estado-completa .material-icons {
    color: #16a34a;
    font-size: 14px;
    margin-right: 2px;
  }

  .badge-estado-curso {
    background: #fff3e0;
    color: #f57c00;
    border: 1px solid #ffcc02;
  }

  .badge-estado-curso .material-icons {
    color: #f59e0b;
    font-size: 14px;
    margin-right: 2px;
  }

  .badge-estado-tardanza {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
  }

  .badge-estado-tardanza .material-icons {
    color: #ef4444;
    font-size: 14px;
    margin-right: 2px;
  }

  .badge-estado-temprana {
    background: #f3e5f5;
    color: #7b1fa2;
    border: 1px solid #e1bee7;
  }
  
  .badge-estado-temprana .material-icons {
    color: #8b5cf6;
    font-size: 14px;
    margin-right: 2px;
  }
    
  /* Elementos de información */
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

  /* Botones modernos - Mismo estilo que usuario.php */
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

  /* Botón Justificar */
  .btn-justificar {
    background: #6c757d !important;
    border: 1px solid #6c757d !important;
    color:rgb(255, 255, 255) !important;
  }

  .btn-justificar:hover {
    background: #5a6268 !important;
    border-color: #5a6268 !important;
    color:rgb(255, 255, 255) !important;
  }

  /* Tablas Responsivas - Mismo estilo que otras páginas */
  .table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #dee2e6;
    border-radius: 8px;
  }

  .table-responsive table {
    margin-bottom: 0;
    width: 100%;
    min-width: 500px;
  }

  /* Tabla minimalista */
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
    }
  }

     
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
    
    <h1 class="page-title">Detalle de Asistencia</h1>
    
    <?php
    include '../modelo/conexion.php';
    
    // Consulta detallada para obtener toda la información
    $sql = $conexion->query("SELECT
        asistencia.id_asistencia,
        asistencia.entrada,
        asistencia.salida,
        DATE(asistencia.entrada) as fecha_asistencia,
        empleado.id_empleado,
        empleado.nombre as 'nombre_empleado',
        empleado.apellido,
        empleado.dni,
        empleado.correo,
        empleado.telefono,
        empleado.direccion,
        empleado.genero,
        empleado.fecha_nacimiento,
        cargo.nombre as 'nombre_cargo',
        horario.descripcion as 'turno',
        horario.hora_entrada as 'hora_entrada_programada',
        horario.hora_salida as 'hora_salida_programada',
        -- Calcular horas trabajadas
        CASE 
            WHEN asistencia.salida IS NOT NULL 
            THEN TIMEDIFF(asistencia.salida, asistencia.entrada)
            ELSE TIMEDIFF(NOW(), asistencia.entrada)
        END as 'horas_trabajadas',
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
        -- Minutos trabajados
        CASE 
            WHEN asistencia.salida IS NOT NULL 
            THEN TIMESTAMPDIFF(MINUTE, asistencia.entrada, asistencia.salida)
            ELSE TIMESTAMPDIFF(MINUTE, asistencia.entrada, NOW())
        END as 'minutos_trabajados',
        -- Horas programadas
        CASE 
            WHEN horario.hora_entrada IS NOT NULL AND horario.hora_salida IS NOT NULL
            THEN TIMESTAMPDIFF(MINUTE, horario.hora_entrada, horario.hora_salida)
            ELSE NULL
        END as 'minutos_programados'
        FROM asistencia
        INNER JOIN empleado ON asistencia.id_empleado = empleado.id_empleado
        INNER JOIN cargo ON empleado.cargo = cargo.id_cargo
        LEFT JOIN horario ON empleado.id_horario = horario.id_horario
        WHERE asistencia.id_asistencia = $id_asistencia");
    
    if ($sql->num_rows == 0) {
        echo '<div class="alert alert-danger">No se encontró el registro de asistencia.</div>';
        echo '<a href="inicio.php" class="btn-volver">Volver al listado</a>';
        exit;
    }
    
    $datos = $sql->fetch_object();
    
    // Determinar clase CSS según el estado
    $claseEstado = '';
    $iconoEstado = '';
    switch($datos->estado) {
        case 'Completa':
            $claseEstado = 'badge-estado-completa';
            $iconoEstado = '<span class="material-icons">check</span>';
            break;
        case 'En curso':
            $claseEstado = 'badge-estado-curso';
            $iconoEstado = '<span class="material-icons">schedule</span>';
            break;
        case 'Tardanza':
            $claseEstado = 'badge-estado-tardanza';
            $iconoEstado = '<span class="material-icons">warning</span>';
            break;
        case 'Salida temprana':
            $claseEstado = 'badge-estado-temprana';
            $iconoEstado = '<span class="material-icons">arrow_back</span>';
            break;
    }
    ?>
    

    <!-- Botones de navegación -->
    <div class="mb-3">
        <a href="inicio.php" class="btn btn-modern btn-volver">
            <span class="material-icons">arrow_back</span> Volver al Listado
        </a>
        
        <?php if($datos->estado == 'Tardanza' || $datos->estado == 'Salida temprana'): ?>
        <a href="justificar_asistencia.php?id=<?= $datos->id_asistencia ?>" class="btn btn-modern btn-justificar">
            <span class="material-icons">description</span> Justificar
        </a>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
        <a href="editar_asistencia.php?id=<?= $datos->id_asistencia ?>" class="btn btn-modern btn-editar">
            <span class="material-icons">edit</span> Editar
        </a>
        <?php endif; ?>
    </div>


    <div class="row">
        <!-- Información del Empleado -->
        <div class="col-lg-6">
            <div class="card detalle-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><span class="material-icons">person</span> Información del Empleado</h5>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="info-label">Nombre Completo:</span>
                        <span class="info-value"><?= ucwords(strtolower($datos->nombre_empleado . " " . $datos->apellido)) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">DNI:</span>
                        <span class="info-value"><?= $datos->dni ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cargo:</span>
                        <span class="info-value"><?= ucwords(strtolower($datos->nombre_cargo)) ?></span>
                    </div>
                    <?php if($datos->correo): ?>
                    <div class="info-item">
                        <span class="info-label">Correo:</span>
                        <span class="info-value"><?= $datos->correo ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if($datos->telefono): ?>
                    <div class="info-item">
                        <span class="info-label">Teléfono:</span>
                        <span class="info-value"><?= $datos->telefono ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Información de Horario -->
        <div class="col-lg-6">
            <div class="card detalle-card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><span class="material-icons">schedule</span> Horario Asignado</h5>
                </div>
                <div class="card-body">
                    <?php if($datos->turno): ?>
                    <div class="info-item">
                        <span class="info-label">Turno:</span>
                        <span class="info-value"><?= $datos->turno ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Entrada Programada:</span>
                        <span class="info-value"><?= date('H:i', strtotime($datos->hora_entrada_programada)) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Salida Programada:</span>
                        <span class="info-value"><?= date('H:i', strtotime($datos->hora_salida_programada)) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Horas Programadas:</span>
                        <span class="info-value">
                            <?= floor($datos->minutos_programados / 60) ?>h <?= $datos->minutos_programados % 60 ?>m
                        </span>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning alert-custom">
                        <span class="material-icons">warning</span> 
                        No tiene horario asignado
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Segunda Fila: Registro de Asistencia y Historial Reciente -->
    <div class="row">
        <!-- Registro de Asistencia -->
        <div class="col-lg-6">
            <div class="card detalle-card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><span class="material-icons">access_time</span> Registro de Asistencia</h5>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="info-label">Fecha:</span>
                        <span class="info-value"><?= date('d/m/Y', strtotime($datos->fecha_asistencia)) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Hora de Entrada:</span>
                        <span class="info-value">
                            <?= date('H:i:s', strtotime($datos->entrada)) ?>
                            <?php if($datos->minutos_tardanza > 0): ?>
                                <br><small class="text-danger">
                                    <span class="material-icons" style="font-size: 12px;">schedule</span> Tardanza: <?= $datos->minutos_tardanza ?> minutos
                                </small>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Hora de Salida:</span>
                        <span class="info-value">
                            <?= $datos->salida ? date('H:i:s', strtotime($datos->salida)) : '<span class="text-warning">Aún en turno</span>' ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Estado:</span>
                        <span class="badge-modern <?= $claseEstado ?>">
                            <?= $iconoEstado ?> <?= $datos->estado ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tiempo Trabajado:</span>
                        <span class="info-value">
                            <?php
                            $horas = floor($datos->minutos_trabajados / 60);
                            $minutos = $datos->minutos_trabajados % 60;
                            echo $horas . 'h ' . $minutos . 'm';
                            ?>
                            <?= $datos->salida ? '' : ' <small class="text-muted">(en curso)</small>' ?>
                        </span>
                    </div>

                </div>
            </div>
        </div>

        <!-- Historial reciente (últimos 5 registros del empleado) -->
        <div class="col-lg-6">
            <div class="card detalle-card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><span class="material-icons">history</span> Historial Reciente (Últimos 5 registros)</h5>
                </div>
                <div class="card-body">
                    <?php
                    $historial = $conexion->query("SELECT
                        DATE(entrada) as fecha,
                        TIME(entrada) as hora_entrada,
                        TIME(salida) as hora_salida,
                        CASE 
                            WHEN salida IS NOT NULL 
                            THEN TIMESTAMPDIFF(MINUTE, entrada, salida)
                            ELSE NULL
                        END as minutos_trabajados,
                        CASE 
                            WHEN salida IS NULL THEN 'En curso'
                            ELSE 'Completa'
                        END as estado_simple
                        FROM asistencia 
                        WHERE id_empleado = {$datos->id_empleado} 
                        AND id_asistencia != {$datos->id_asistencia}
                        ORDER BY entrada DESC 
                        LIMIT 5");
                    ?>
                    
                    <?php if($historial->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Entrada</th>
                                    <th>Salida</th>
                                    <th>Horas Trabajadas</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($hist = $historial->fetch_object()): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($hist->fecha)) ?></td>
                                    <td><?= $hist->hora_entrada ?></td>
                                    <td><?= $hist->hora_salida ? $hist->hora_salida : '<span class="text-muted">-</span>' ?></td>
                                    <td>
                                        <?php if($hist->minutos_trabajados): ?>
                                            <?= floor($hist->minutos_trabajados / 60) ?>h <?= $hist->minutos_trabajados % 60 ?>m
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($hist->estado_simple == 'Completa'): ?>
                                            <span class="badge-modern badge-estado-completa">
                                                <span class="material-icons">check</span>
                                                <?= $hist->estado_simple ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-modern badge-estado-curso">
                                                <span class="material-icons">schedule</span>
                                                <?= $hist->estado_simple ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info alert-custom">
                        <span class="material-icons">info</span> 
                        No hay registros anteriores para este empleado.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>


    <!-- Verificar si hay justificaciones -->
    <?php
    $justificaciones = $conexion->query("SELECT 
        fecha, motivo, aprobado 
        FROM justificacion 
        WHERE id_empleado = {$datos->id_empleado} 
        AND fecha = '{$datos->fecha_asistencia}'");
    
    if($justificaciones->num_rows > 0):
    ?>
    <div class="row mt-3">
        <div class="col-12">
            <div class="card detalle-card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><span class="material-icons">description</span> Justificaciones</h5>
                </div>
                <div class="card-body">
                    <?php while($just = $justificaciones->fetch_object()): ?>
                    <div class="alert <?= $just->aprobado ? 'alert-success' : 'alert-warning' ?> alert-custom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>Motivo:</strong> <?= htmlspecialchars($just->motivo) ?>
                            </div>
                            <span class="badge <?= $just->aprobado ? 'badge-success' : 'badge-warning' ?>">
                                <?= $just->aprobado ? 'Aprobada' : 'Pendiente' ?>
                            </span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>