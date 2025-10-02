<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
  exit;
}
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<?php
include '../modelo/conexion.php';

// Incluir funciones del controlador para obtener datos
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

$estadisticas = obtenerEstadisticas($conexion);
?>

<style>
  /* Layout específico para proyectos.php */
  .toolbar-section {
    background: transparent;
    border-radius: 12px;
    margin-bottom: 1.5rem;
  }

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

  .page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
  }

  .page-content.sidebar-collapsed {
    margin-left: 60px;
    width: calc(100% - 60px);
  }

  /* Grid responsivo para estadísticas */
  .stats-grid {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    gap: 1.5rem !important;
  }

  .stats-card {
    flex: 1 !important;
    min-width: 0 !important;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    position: relative;
    overflow: hidden;
  }

  .stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
  }

  .stats-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
  }

  .stats-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.5px;
  }

  .stats-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    line-height: 1;
  }

  .stats-number.primary {
    color: #007bff;
  }

  .stats-number.success {
    color: #28a745;
  }

  .stats-number.warning {
    color: #ffc107;
  }

  .stats-number.danger {
    color: #dc3545;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .page-content {
      margin-left: 60px;
      margin-top: 70px;
      padding: 15px 20px;
      width: calc(100% - 60px);
    }

    .page-title {
      font-size: 1.5rem;
    }
    
    .stats-grid {
      display: flex !important;
      flex-direction: row !important;
      flex-wrap: wrap !important;
      gap: 1rem !important;
    }
    
    .stats-card {
      flex: 0 0 calc(50% - 0.5rem) !important;
      padding: 1rem;
      min-height: 100px;
    }
    
    .stats-number {
      font-size: 2rem;
    }
    
    .stats-label {
      font-size: 0.8rem;
    }
  }

  @media (max-width: 576px) {
    .page-content {
      margin-left: 50px;
      margin-top: 60px;
      padding: 10px 15px;
      width: calc(100% - 50px);
    }

    .page-title {
      font-size: 1.25rem;
    }
    
    .stats-grid {
      display: flex !important;
      flex-direction: row !important;
      flex-wrap: nowrap !important;
      gap: 0.5rem !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
    }
    
    .stats-card {
      flex: 0 0 120px !important;
      padding: 0.75rem;
      min-height: 80px;
      min-width: 120px;
    }
    
    .stats-number {
      font-size: 1.2rem;
    }
    
    .stats-label {
      font-size: 0.7rem;
    }
  }

  /* Tablas Responsivas */
  .table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #dee2e6;
    border-radius: 8px;
  }

  .table-responsive table {
    margin-bottom: 0;
    width: 100%;
    min-width: 600px;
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
    background-color: #f8f9fa;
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



  /* Botones minimalistas */
  .btn-agregar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
    border-radius: 6px !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.5rem !important;
    transition: all 0.2s ease !important;
    box-shadow: none !important;
  }

  .btn-agregar:hover {
    background: #2a2e2d !important;
    border-color: #2a2e2d !important;
    color: #ffffff !important;
    transform: none !important;
    box-shadow: none !important;
  }

  .btn-exportar {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: rgb(0, 0, 0) !important;
    padding: 0.5rem 1rem !important;
    border-radius: 6px !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.5rem !important;
    transition: all 0.2s ease !important;
    box-shadow: none !important;
  }

  .btn-exportar:hover {
    background: #f8f9fa !important;
    border-color: #adb5bd !important;
    color: rgb(0, 0, 0) !important;
    transform: none !important;
    box-shadow: none !important;
  }



  /* Botones de acción de tabla */
  .btn-outline-secondary {
    border: 1px solid #dee2e6;
    color: #6c757d;
    background: transparent;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    border-radius: 4px;
    transition: all 0.2s ease;
  }

  .btn-outline-secondary:hover {
    background: #f8f9fa;
    border-color: #adb5bd;
    color: #495057;
  }


  /* Estilos específicos para proyectos */
  .tab-content {
    min-height: 500px;
  }
  
  .badge-lg {
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
  }
  
  .progress {
    height: 10px;
  }
  
  .btn-group-sm > .btn, .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h1 class="page-title">Gestión de Proyectos</h1>

  <?php
  // Mostrar mensajes del controlador
  if (isset($_GET['msg'])) {
    $msg_parts = explode('|', urldecode($_GET['msg']));
    $tipo = $msg_parts[0];
    $mensaje = isset($msg_parts[1]) ? $msg_parts[1] : '';
    
    $clase_alert = 'alert-info';
    $icono = 'fa-info-circle';
    
    switch($tipo) {
      case 'success':
        $clase_alert = 'alert-success';
        $icono = 'fa-check-circle';
        break;
      case 'error':
        $clase_alert = 'alert-danger';
        $icono = 'fa-exclamation-triangle';
        break;
      case 'warning':
        $clase_alert = 'alert-warning';
        $icono = 'fa-exclamation-circle';
        break;
    }
    
    if (!empty($mensaje)) {
      echo "<div class='alert $clase_alert alert-dismissible fade show' role='alert'>
              <i class='fas $icono'></i> <strong>" . ucfirst($tipo) . ":</strong> $mensaje
              <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    }
  }
  ?>

  <!-- Sección de Estadísticas -->
  <div class="stats-grid">
    <div class="stats-card">
      <div class="stats-label">Proyectos Activos</div>
      <div class="stats-number primary"><?= $estadisticas['proyectos_activos'] ?></div>
    </div>
    <div class="stats-card">
      <div class="stats-label">Empleados Activos</div>
      <div class="stats-number success"><?= $estadisticas['empleados_activos'] ?></div>
    </div>
    <div class="stats-card">
      <div class="stats-label">Asignaciones Activas</div>
      <div class="stats-number warning"><?= $estadisticas['contratos_activos'] ?></div>
    </div>
    <div class="stats-card">
      <div class="stats-label">Personal Disponible</div>
      <div class="stats-number danger"><?= $estadisticas['empleados_disponibles'] ?></div>
    </div>
  </div>

  <!-- Navegación por Tabs -->
  <ul class="nav nav-tabs" id="proyectosTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="asignar-tab" data-bs-toggle="tab" data-bs-target="#asignar" type="button">
        <i class="fas fa-plus-circle"></i> Asignar Personal
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="gestionar-tab" data-bs-toggle="tab" data-bs-target="#gestionar" type="button">
        <i class="fas fa-tasks"></i> Gestionar Asignaciones
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="proyectos-tab" data-bs-toggle="tab" data-bs-target="#proyectos" type="button">
        <i class="fas fa-building"></i> Ver Proyectos
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="reportes-tab" data-bs-toggle="tab" data-bs-target="#reportes" type="button">
        <i class="fas fa-chart-bar"></i> Reportes
      </button>
    </li>
  </ul>

  <!-- Contenido de los Tabs -->
  <div class="tab-content" id="proyectosTabsContent">
    
    <!-- TAB 1: ASIGNAR PERSONAL -->
    <div class="tab-pane fade show active" id="asignar" role="tabpanel">
      <div class="row mt-4">
        
        <!-- Formulario de Asignación -->
        <div class="col-lg-6">
          <div class="card">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="fas fa-user-plus"></i> Asignar Personal al Proyecto</h5>
            </div>
            <div class="card-body">
              <form method="POST" action="controlador/controlador_asignar_personal_proyecto.php" id="formAsignar">
                
                <div class="mb-3">
                  <label class="form-label">Proyecto <span class="text-danger">*</span></label>
                  <select class="form-select" name="id_proyecto" id="selectProyecto" required>
                    <option value="">Seleccionar proyecto...</option>
                    <?php
                    $proyectos = $conexion->query("
                      SELECT p.*, COUNT(c.id_contrato) as total_personal
                      FROM proyecto p
                      LEFT JOIN contrato c ON p.id_proyecto = c.id_proyecto AND c.estado = 'activo'
                      WHERE p.estado = 'activo'
                      GROUP BY p.id_proyecto
                      ORDER BY p.nombre
                    ");
                    while ($proyecto = $proyectos->fetch_object()) {
                        echo "<option value='{$proyecto->id_proyecto}' data-personal='{$proyecto->total_personal}'>
                                {$proyecto->nombre} - {$proyecto->ubicacion} ({$proyecto->total_personal} asignados)
                              </option>";
                    }
                    ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label">Empleado <span class="text-danger">*</span></label>
                  <select class="form-select" name="id_empleado" required id="selectEmpleado">
                    <option value="">Seleccionar empleado...</option>
                    <?php
                    $empleados = $conexion->query("
                        SELECT e.*, c.nombre as cargo_nombre,
                               COUNT(cont.id_contrato) as proyectos_activos,
                               GROUP_CONCAT(p.nombre SEPARATOR ', ') as proyectos_actuales
                        FROM empleado e 
                        INNER JOIN cargo c ON e.cargo = c.id_cargo 
                        LEFT JOIN contrato cont ON e.id_empleado = cont.id_empleado AND cont.estado = 'activo'
                        LEFT JOIN proyecto p ON cont.id_proyecto = p.id_proyecto
                        WHERE e.estado = 1 
                        GROUP BY e.id_empleado
                        ORDER BY proyectos_activos ASC, e.nombre, e.apellido
                    ");
                    while ($empleado = $empleados->fetch_object()) {
                        $disponibilidad = $empleado->proyectos_activos == 0 ? '✅ Disponible' : "⚠️ {$empleado->proyectos_activos} proyecto(s)";
                        echo "<option value='{$empleado->id_empleado}' 
                                     data-disponibilidad='{$empleado->proyectos_activos}'
                                     data-cargo='{$empleado->cargo_nombre}'
                                     title='{$empleado->proyectos_actuales}'>
                                $disponibilidad - {$empleado->nombre} {$empleado->apellido} ({$empleado->cargo_nombre})
                              </option>";
                    }
                    ?>
                  </select>
                  <small class="form-text text-muted">
                    ✅ = Disponible | ⚠️ = Ya asignado a otro proyecto
                  </small>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <label class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="fecha_inicio" required 
                           value="<?= date('Y-m-d') ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Fecha Fin (Opcional)</label>
                    <input type="date" class="form-control" name="fecha_fin">
                  </div>
                </div>

                <div class="mb-3 mt-3">
                  <label class="form-label">Observaciones</label>
                  <textarea class="form-control" name="observaciones" rows="3" 
                           placeholder="Observaciones adicionales sobre la asignación..."></textarea>
                </div>

                <div class="d-grid gap-2">
                  <button type="submit" name="asignar_personal" class="btn btn-primary">
                    <i class="fas fa-save"></i> Asignar Personal al Proyecto
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Panel de Información del Proyecto -->
        <div class="col-lg-6">
          <div class="card">
            <div class="card-header bg-info text-white">
              <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información del Proyecto</h5>
            </div>
            <div class="card-body">
              <div id="infoProyecto" style="display: none;">
                <!-- La información se cargará aquí via JavaScript -->
              </div>
              <div id="sinSeleccion" class="text-center text-muted">
                <i class="fas fa-arrow-left fa-3x mb-3"></i>
                <p>Selecciona un proyecto para ver su información y personal asignado</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- TAB 2: GESTIONAR ASIGNACIONES -->
    <div class="tab-pane fade" id="gestionar" role="tabpanel">
      <div class="mt-4">
        <div class="card">
          <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="fas fa-tasks"></i> Gestionar Asignaciones Activas</h5>
          </div>
          <div class="card-body">
            <!-- Filtros -->
            <div class="row mb-3">
              <div class="col-md-4">
                <label class="form-label">Filtrar por Proyecto</label>
                <select class="form-select" id="filtroProyecto">
                  <option value="">Todos los proyectos</option>
                  <?php
                  $proyectos_filtro = $conexion->query("SELECT * FROM proyecto WHERE estado = 'activo' ORDER BY nombre");
                  while ($proy = $proyectos_filtro->fetch_object()) {
                      echo "<option value='{$proy->id_proyecto}'>{$proy->nombre}</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Filtrar por Cargo</label>
                <select class="form-select" id="filtroCargo">
                  <option value="">Todos los cargos</option>
                  <?php
                  $cargos_filtro = $conexion->query("SELECT * FROM cargo ORDER BY nombre");
                  while ($cargo = $cargos_filtro->fetch_object()) {
                      echo "<option value='{$cargo->id_cargo}'>{$cargo->nombre}</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Buscar</label>
                <input type="text" class="form-control" id="buscarEmpleado" placeholder="Nombre del empleado...">
              </div>
            </div>

            <!-- Tabla de Asignaciones -->
            <div class="table-responsive">
              <table class="table table-hover">
                <thead class="table-dark">
                  <tr>
                    <th>Empleado</th>
                    <th>Cargo</th>
                    <th>Proyecto</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $asignaciones = $conexion->query("
                      SELECT c.*, e.nombre, e.apellido, car.nombre as cargo_nombre, 
                             p.nombre as proyecto_nombre, p.ubicacion
                      FROM contrato c
                      INNER JOIN empleado e ON c.id_empleado = e.id_empleado
                      INNER JOIN cargo car ON e.cargo = car.id_cargo
                      INNER JOIN proyecto p ON c.id_proyecto = p.id_proyecto
                      WHERE c.estado = 'activo'
                      ORDER BY p.nombre, e.nombre, e.apellido
                  ");
                  
                  if ($asignaciones->num_rows > 0) {
                      while ($asign = $asignaciones->fetch_object()) {
                          $fecha_fin = $asign->fecha_fin ? date('d/m/Y', strtotime($asign->fecha_fin)) : 'Sin definir';
                          $badge_estado = $asign->estado == 'activo' ? 'badge bg-success' : 'badge bg-secondary';
                          
                          echo "<tr>
                                  <td>
                                      <strong>{$asign->nombre} {$asign->apellido}</strong>
                                  </td>
                                  <td>
                                      <span class='badge bg-primary'>{$asign->cargo_nombre}</span>
                                  </td>
                                  <td>
                                      <strong>{$asign->proyecto_nombre}</strong><br>
                                      <small class='text-muted'>{$asign->ubicacion}</small>
                                  </td>
                                  <td>" . date('d/m/Y', strtotime($asign->fecha_inicio)) . "</td>
                                  <td>$fecha_fin</td>
                                  <td><span class='$badge_estado'>" . ucfirst($asign->estado) . "</span></td>
                                  <td>
                                      <div class='btn-group btn-group-sm'>
                                          <button class='btn btn-outline-warning' title='Modificar'
                                                  onclick='modificarContrato({$asign->id_contrato})'>
                                              <i class='fas fa-edit'></i>
                                          </button>
                                          <button class='btn btn-outline-danger' title='Finalizar'
                                                  onclick='finalizarContrato({$asign->id_contrato})'>
                                              <i class='fas fa-stop'></i>
                                          </button>
                                      </div>
                                  </td>
                              </tr>";
                      }
                  } else {
                      echo "<tr><td colspan='7' class='text-center text-muted'>No hay asignaciones activas</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 3: VER PROYECTOS -->
    <div class="tab-pane fade" id="proyectos" role="tabpanel">
      <div class="row mt-4">
        <?php
        $proyectos_lista = $conexion->query("
            SELECT p.*, COUNT(c.id_contrato) as total_personal,
                   COUNT(DISTINCT e.cargo) as tipos_cargo
            FROM proyecto p
            LEFT JOIN contrato c ON p.id_proyecto = c.id_proyecto AND c.estado = 'activo'
            LEFT JOIN empleado e ON c.id_empleado = e.id_empleado
            WHERE p.estado = 'activo'
            GROUP BY p.id_proyecto
            ORDER BY p.fecha_inicio DESC
        ");

        while ($proyecto = $proyectos_lista->fetch_object()) {
            $progreso = $proyecto->fecha_fin ? 
                ((strtotime('now') - strtotime($proyecto->fecha_inicio)) / (strtotime($proyecto->fecha_fin) - strtotime($proyecto->fecha_inicio))) * 100 : 0;
            $progreso = max(0, min(100, $progreso));
            
            echo "<div class='col-lg-6 mb-4'>
                    <div class='card proyecto-card'>
                        <div class='card-body'>
                            <h5 class='card-title'>{$proyecto->nombre}</h5>
                            <p class='card-text'>
                                <i class='fas fa-map-marker-alt'></i> {$proyecto->ubicacion}
                            </p>
                            <div class='row mb-3'>
                                <div class='col-6'>
                                    <small class='text-muted'>Fecha Inicio</small><br>
                                    <strong>" . date('d/m/Y', strtotime($proyecto->fecha_inicio)) . "</strong>
                                </div>
                                <div class='col-6'>
                                    <small class='text-muted'>Fecha Fin</small><br>
                                    <strong>" . ($proyecto->fecha_fin ? date('d/m/Y', strtotime($proyecto->fecha_fin)) : 'No definida') . "</strong>
                                </div>
                            </div>";
            
            if ($proyecto->fecha_fin) {
                echo "<div class='mb-3'>
                        <small class='text-muted'>Progreso</small>
                        <div class='progress'>
                            <div class='progress-bar' style='width: {$progreso}%'></div>
                        </div>
                        <small>{$progreso}% completado</small>
                      </div>";
            }
            
            echo "<div class='row text-center'>
                    <div class='col-6'>
                        <h4 class='text-primary'>{$proyecto->total_personal}</h4>
                        <small>Personal Asignado</small>
                    </div>
                    <div class='col-6'>
                        <h4 class='text-success'>{$proyecto->tipos_cargo}</h4>
                        <small>Tipos de Cargo</small>
                    </div>
                  </div>
                  <div class='mt-3'>
                      <button class='btn btn-primary btn-sm' onclick='verDetalleProyecto({$proyecto->id_proyecto})'>
                          <i class='fas fa-eye'></i> Ver Detalle
                      </button>
                  </div>
                </div>
              </div>
          </div>";
        }
        ?>
      </div>
    </div>

    <!-- TAB 4: REPORTES -->
    <div class="tab-pane fade" id="reportes" role="tabpanel">
      <div class="mt-4">
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Reportes de Asignaciones</h5>
              </div>
              <div class="card-body">
                <!-- Gráfico de Personal por Proyecto -->
                <canvas id="chartPersonalProyecto" height="100"></canvas>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header bg-info text-white">
                <h6 class="mb-0">Resumen por Cargo</h6>
              </div>
              <div class="card-body">
                <?php
                $resumen_cargos = $conexion->query("
                    SELECT c.nombre as cargo_nombre, COUNT(cont.id_contrato) as total
                    FROM cargo c
                    LEFT JOIN empleado e ON c.id_cargo = e.cargo
                    LEFT JOIN contrato cont ON e.id_empleado = cont.id_empleado AND cont.estado = 'activo'
                    GROUP BY c.id_cargo, c.nombre
                    HAVING total > 0
                    ORDER BY total DESC
                ");
                
                while ($cargo_resumen = $resumen_cargos->fetch_object()) {
                    echo "<div class='d-flex justify-content-between mb-2'>
                            <span>{$cargo_resumen->cargo_nombre}</span>
                            <span class='badge bg-primary'>{$cargo_resumen->total}</span>
                          </div>";
                }
                ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

</div>

<!-- Modales -->
<!-- Modal para Finalizar Contrato -->
<div class="modal fade" id="modalFinalizarContrato" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Finalizar Asignación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
              <form method="POST" action="controlador/controlador_asignar_personal_proyecto.php">
        <div class="modal-body">
          <input type="hidden" name="id_contrato" id="idContratoFinalizar">
          <div class="mb-3">
            <label class="form-label">Fecha de Finalización <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="fecha_fin" required value="<?= date('Y-m-d') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Motivo de Finalización</label>
            <textarea class="form-control" name="motivo_finalizacion" rows="3" 
                     placeholder="Describa el motivo de la finalización..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" name="finalizar_contrato" class="btn btn-danger">
            <i class="fas fa-stop"></i> Finalizar Asignación
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal para Modificar Contrato -->
<div class="modal fade" id="modalModificarContrato" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Modificar Asignación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="controlador/controlador_asignar_personal_proyecto.php">
        <div class="modal-body">
          <input type="hidden" name="id_contrato" id="idContratoModificar">
          <div class="mb-3">
            <label class="form-label">Nueva Fecha de Fin</label>
            <input type="date" class="form-control" name="nueva_fecha_fin">
            <small class="form-text text-muted">Deje en blanco para asignación indefinida</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Observaciones</label>
            <textarea class="form-control" name="observaciones_mod" rows="3" 
                     placeholder="Observaciones sobre la modificación..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" name="modificar_contrato" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modificar Asignación
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// JavaScript para funcionalidades dinámicas
document.addEventListener('DOMContentLoaded', function() {
    
    // Manejar selección de proyecto
    document.getElementById('selectProyecto').addEventListener('change', function() {
        const proyectoId = this.value;
        const infoDiv = document.getElementById('infoProyecto');
        const sinSeleccionDiv = document.getElementById('sinSeleccion');
        
        if (proyectoId) {
            // Hacer petición AJAX para obtener información del proyecto
            fetch('controlador/controlador_asignar_personal_proyecto.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'ajax_empleados_proyecto=1&id_proyecto=' + proyectoId
            })
            .then(response => response.json())
            .then(data => {
                let html = '<h6>Personal Asignado:</h6>';
                if (data.length > 0) {
                    html += '<div class="list-group">';
                    data.forEach(function(empleado) {
                        html += `<div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">${empleado.nombre} ${empleado.apellido}</h6>
                                        <small class="text-muted">${empleado.fecha_inicio}</small>
                                    </div>
                                    <p class="mb-1">${empleado.cargo_nombre}</p>
                                    <small>Hasta: ${empleado.fecha_fin || 'Sin definir'}</small>
                                </div>`;
                    });
                    html += '</div>';
                } else {
                    html += '<p class="text-muted">No hay personal asignado a este proyecto</p>';
                }
                
                infoDiv.innerHTML = html;
                infoDiv.style.display = 'block';
                sinSeleccionDiv.style.display = 'none';
            })
            .catch(error => {
                console.error('Error:', error);
                infoDiv.innerHTML = '<p class="text-danger">Error al cargar la información del proyecto</p>';
                infoDiv.style.display = 'block';
                sinSeleccionDiv.style.display = 'none';
            });
        } else {
            infoDiv.style.display = 'none';
            sinSeleccionDiv.style.display = 'block';
        }
    });

    // Filtros para gestionar asignaciones
    const filtroProyecto = document.getElementById('filtroProyecto');
    const filtroCargo = document.getElementById('filtroCargo');
    const buscarEmpleado = document.getElementById('buscarEmpleado');
    
    function filtrarTabla() {
        const tabla = document.querySelector('#gestionar table tbody');
        const filas = tabla.querySelectorAll('tr');
        
        const proyectoSeleccionado = filtroProyecto.value.toLowerCase();
        const cargoSeleccionado = filtroCargo.value.toLowerCase();
        const busqueda = buscarEmpleado.value.toLowerCase();
        
        filas.forEach(function(fila) {
            const proyecto = fila.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const cargo = fila.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const empleado = fila.querySelector('td:nth-child(1)').textContent.toLowerCase();
            
            let mostrar = true;
            
            if (proyectoSeleccionado && !proyecto.includes(proyectoSeleccionado)) {
                mostrar = false;
            }
            
            if (cargoSeleccionado && !cargo.includes(cargoSeleccionado)) {
                mostrar = false;
            }
            
            if (busqueda && !empleado.includes(busqueda)) {
                mostrar = false;
            }
            
            fila.style.display = mostrar ? '' : 'none';
        });
    }
    
    if (filtroProyecto) filtroProyecto.addEventListener('change', filtrarTabla);
    if (filtroCargo) filtroCargo.addEventListener('change', filtrarTabla);
    if (buscarEmpleado) buscarEmpleado.addEventListener('input', filtrarTabla);
});

// Función para finalizar contrato
function finalizarContrato(idContrato) {
    document.getElementById('idContratoFinalizar').value = idContrato;
    const modal = new bootstrap.Modal(document.getElementById('modalFinalizarContrato'));
    modal.show();
}

// Función para modificar contrato
function modificarContrato(idContrato) {
    document.getElementById('idContratoModificar').value = idContrato;
    const modal = new bootstrap.Modal(document.getElementById('modalModificarContrato'));
    modal.show();
}

// Función para ver detalle del proyecto
function verDetalleProyecto(idProyecto) {
    // Cambiar al tab de gestionar y filtrar por proyecto
    const gestionarTab = document.getElementById('gestionar-tab');
    const filtroProyecto = document.getElementById('filtroProyecto');
    
    gestionarTab.click();
    
    setTimeout(function() {
        filtroProyecto.value = idProyecto;
        filtroProyecto.dispatchEvent(new Event('change'));
    }, 100);
}

// Gráfico para reportes
document.addEventListener('DOMContentLoaded', function() {
    // Verificar si Chart.js está disponible
    if (typeof Chart !== 'undefined') {
        const ctx = document.getElementById('chartPersonalProyecto');
        if (ctx) {
            // Obtener datos para el gráfico
            <?php
            $datos_grafico = $conexion->query("
                SELECT p.nombre, COUNT(c.id_contrato) as total_personal
                FROM proyecto p
                LEFT JOIN contrato c ON p.id_proyecto = c.id_proyecto AND c.estado = 'activo'
                WHERE p.estado = 'activo'
                GROUP BY p.id_proyecto, p.nombre
                ORDER BY total_personal DESC
            ");
            
            $nombres_proyectos = [];
            $cantidades_personal = [];
            
            while ($dato = $datos_grafico->fetch_object()) {
                $nombres_proyectos[] = $dato->nombre;
                $cantidades_personal[] = $dato->total_personal;
            }
            ?>
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($nombres_proyectos) ?>,
                    datasets: [{
                        label: 'Personal Asignado',
                        data: <?= json_encode($cantidades_personal) ?>,
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Personal por Proyecto'
                        },
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    }
});

// Validaciones del formulario
document.getElementById('formAsignar').addEventListener('submit', function(e) {
    const fechaInicio = new Date(document.querySelector('[name="fecha_inicio"]').value);
    const fechaFin = document.querySelector('[name="fecha_fin"]').value;
    
    if (fechaFin && new Date(fechaFin) <= fechaInicio) {
        e.preventDefault();
        alert('La fecha de fin debe ser posterior a la fecha de inicio.');
        return false;
    }
    
    const empleadoSelect = document.getElementById('selectEmpleado');
    const selectedOption = empleadoSelect.options[empleadoSelect.selectedIndex];
    const disponibilidad = selectedOption.getAttribute('data-disponibilidad');
    
    if (disponibilidad > 0) {
        if (!confirm('Este empleado ya está asignado a otro proyecto. ¿Desea continuar con la asignación?')) {
            e.preventDefault();
            return false;
        }
    }
});

// Funciones adicionales para mejorar la UX
function actualizarEstadisticas() {
    // Función para actualizar estadísticas en tiempo real (opcional)
    location.reload();
}

// Tooltip para elementos con información adicional
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips de Bootstrap si están disponibles
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});

// Función para exportar reportes (opcional)
function exportarReporte(tipo) {
    switch(tipo) {
        case 'excel':
            // Implementar exportación a Excel
            alert('Funcionalidad de exportación a Excel en desarrollo');
            break;
        case 'pdf':
            // Implementar exportación a PDF
            alert('Funcionalidad de exportación a PDF en desarrollo');
            break;
        default:
            alert('Tipo de exportación no válido');
    }
}
</script>

<?php require('./layout/footer.php'); ?>