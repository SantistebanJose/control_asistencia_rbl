<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
  exit;
}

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
  /* Activo en sidebar específico para proyectos */
  ul li:nth-child(5).activo {
    background: #1F2322 !important;
    color: #ffffff !important;
  }

  /* Tabla minimalista específica para proyectos */
  .table {
    border: none;
    border-radius: 0;
    box-shadow: none;
  }

  .table thead th {
    background: #ffffff;
    border-bottom: 1px solid #dee2e6;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
    text-align: left;
    padding: 0.75rem;
    color: rgb(0, 0, 0);
    font-weight: 600;
    border-right: 1px solid #dee2e6;
  }

  .table thead th:last-child {
    border-right: none;
  }

  .table thead th:not(.text-center):not(.text-right) {
    text-align: left !important;
  }

  .table tbody td {
    border-top: 1px solid #e9ecef;
    padding: 0.75rem;
    vertical-align: middle;
    font-size: 0.875rem;
    color: #343a40;
    border-right: 1px solid #e9ecef;
  }

  .table tbody td:last-child {
    border-right: none;
  }

  .table tbody tr:hover {
    background-color: #f8f9fa;
  }

  /* Título de página minimalista */
  .page-title {
    color: #343a40;
    font-weight: 400;
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    font-family: system-ui, -apple-system, sans-serif;
  }

  /* Estadísticas minimalistas */
  .stats-card {
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1.5rem;
    text-align: left;
    box-shadow: none;
    transition: none;
  }

  .stats-number {
    font-size: 2.5rem;
    font-weight: 300;
    margin-bottom: 0.5rem;
    font-family: system-ui, -apple-system, sans-serif;
  }

  .stats-number.primary {
    color: #1F2322 !important;
    background: transparent !important;
  }

  .stats-number.success {
    color: #28a745 !important;
    background: transparent !important;
  }

  .stats-number.warning {
    color: #ffc107 !important;
    background: transparent !important;
  }

  .stats-number.danger {
    color: #dc3545 !important;
    background: transparent !important;
  }

  .stats-label {
    color: #6c757d;
    font-size: 0.875rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0;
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

  /* Barra de herramientas */
  .toolbar-section {
    background: transparent;
    border: none;
    padding: 0;
    margin-bottom: 1.5rem;
    box-shadow: none;
  }

  .search-filters-container {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .search-input-wrapper {
    position: relative;
    flex: 1;
    max-width: 300px;
  }

  .search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 0.875rem;
  }

  .search-input {
    width: 100%;
    padding: 0.5rem 0.75rem 0.5rem 2.5rem;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    font-size: 0.875rem;
    background: #ffffff;
    color: rgb(0, 0, 0);
    transition: border-color 0.2s ease;
  }

  .search-input:focus {
    outline: none;
    border-color: #1F2322;
    box-shadow: 0 0 0 2px rgba(31, 35, 34, 0.1);
  }

  .action-buttons {
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  /* Badges minimalistas */
  .badge-rol, .badge-estado {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-weight: 400;
    gap: 0.5rem;
    background: #f5f5f5 !important;
    color: #343a40 !important;
    border: none !important;
  }

  .badge-estado.badge-activo::before {
    content: "●";
    color: #28a745;
  }

  .badge-estado.badge-inactivo::before {
    content: "●";
    color: #dc3545;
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

  /* Contador de tabla */
  .table-counter {
    background: transparent;
    border: none;
    padding: 0.75rem 0;
    width: 100%;
  }

  .counter-pages {
    font-size: 0.875rem;
    color: #6c757d;
  }

  /* Estilos para paginación modernos */
  .pagination {
    margin: 0;
    padding: 0;
    list-style: none;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .page-item {
    display: inline-block;
  }

  .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    background: #ffffff !important;
    color: rgb(0, 0, 0) !important;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.15s ease;
    cursor: pointer;
  }

  .page-link:hover {
    background: #f3f4f6 !important;
    color: rgb(5, 5, 5) !important;
    border-color: #d1d5db;
  }

  .page-item.active .page-link {
    background: #1F2322 !important;
    border-color: #1F2322 !important;
    color: #ffffff !important;
    font-weight: 600;
  }

  /* Forzar el color activo con mayor especificidad */
  .pagination .page-item.active .page-link {
    background-color: #1F2322 !important;
    border-color: #1F2322 !important;
    color: #ffffff !important;
  }

  .page-item.disabled .page-link {
    background: #f9fafb;
    color: rgb(0, 0, 0);
    border-color: #e5e7eb;
    cursor: not-allowed;
  }

  .page-item.disabled .page-link:hover {
    background: #f9fafb;
    color: rgb(0, 0, 0);
    border-color: #e5e7eb;
  }

  /* Estilos específicos para botones de navegación */
  .page-item:first-child .page-link,
  .page-item:nth-child(2) .page-link,
  .page-item:nth-last-child(2) .page-link,
  .page-item:last-child .page-link {
    background: #f3f4f6 !important;
    color: rgb(0, 0, 0) !important;
    border-color: #e5e7eb;
  }

  .page-item:first-child .page-link:hover,
  .page-item:nth-child(2) .page-link:hover,
  .page-item:nth-last-child(2) .page-link:hover,
  .page-item:last-child .page-link:hover {
    background: #e5e7eb !important;
    color: rgb(5, 5, 5) !important;
    border-color: #d1d5db;
  }

  .pagination-controls {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    width: 100%;
    margin-left: auto;
    gap: 1rem;
  }

  .pagination-controls .pagination {
    margin: 0;
  }

  .pagination-controls .counter-pages {
    margin: 0;
    font-size: 0.875rem;
    color: #6c757d;
  }

  /* Estilos para elipsis */
  .page-link[style*="border:none"] {
    border: 1px solid #e1e5e9 !important;
    background: #ffffff !important;
    color: #6b7280 !important;
    font-weight: 400;
    padding: 0 12px;
    cursor: default;
  }

  .page-link[style*="border:none"]:hover {
    background: #ffffff !important;
    color: #6b7280 !important;
    border-color: #e1e5e9 !important;
  }

  /* Forzar colores con máxima especificidad */
  .pagination-controls .pagination .page-item .page-link {
    color: rgb(0, 0, 0) !important;
  }

  .pagination-controls .pagination .page-item .page-link:hover {
    color: rgb(5, 5, 5) !important;
  }

  .pagination-controls .pagination .page-item.active .page-link {
    color: #ffffff !important;
    background: #1F2322 !important;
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

  <!-- Estadísticas Rápidas -->
  <div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
      <div class="stats-card">
        <div class="stats-number primary"><?= $estadisticas['proyectos_activos'] ?></div>
        <div class="stats-label">Proyectos Activos</div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
      <div class="stats-card">
        <div class="stats-number success"><?= $estadisticas['empleados_activos'] ?></div>
        <div class="stats-label">Empleados Activos</div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
      <div class="stats-card">
        <div class="stats-number warning"><?= $estadisticas['contratos_activos'] ?></div>
        <div class="stats-label">Asignaciones Activas</div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
      <div class="stats-card">
        <div class="stats-number danger"><?= $estadisticas['empleados_disponibles'] ?></div>
        <div class="stats-label">Personal Disponible</div>
      </div>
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