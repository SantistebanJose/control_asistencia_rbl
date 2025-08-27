<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

// Procesar acciones
if (isset($_GET['action'])) {
  include '../modelo/conexion.php';
  
  if ($_GET['action'] == 'toggle' && isset($_GET['id']) && isset($_GET['estado'])) {
    $id = intval($_GET['id']);
    $nuevo_estado = intval($_GET['estado']);
    
    $stmt = $conexion->prepare("UPDATE empleado SET estado = ? WHERE id_empleado = ?");
    $stmt->bind_param("ii", $nuevo_estado, $id);
    
    if ($stmt->execute()) {
      $accion = $nuevo_estado == 1 ? 'activado' : 'desactivado';
      $mensaje_success = "Empleado $accion correctamente.";
    } else {
      $mensaje_error = "Error al cambiar el estado del empleado.";
    }
  }
  

}
?>

<style>
  :root {
    --rbl-primary: #FFC107; /* Amarillo corporativo RBL */
    --rbl-secondary: #424242; /* Gris oscuro corporativo RBL */
    --rbl-accent: #FF9800; /* Naranja complementario */
    --rbl-success: #4CAF50;
    --rbl-danger: #F44336;
    --rbl-warning: #FF9800;
    --rbl-info: #2196F3;
  }

  ul li:nth-child(3).activo{
    background: var(--rbl-primary) !important;
    color: var(--rbl-secondary) !important;
  }

  .btn-rbl-primary {
    background-color: var(--rbl-primary);
    border-color: var(--rbl-primary);
    color: var(--rbl-secondary);
    font-weight: 600;
  }

  .btn-rbl-primary:hover {
    background-color: var(--rbl-accent);
    border-color: var(--rbl-accent);
    color: white;
  }

  .card-rbl {
    border-left: 4px solid var(--rbl-primary);
  }

  .table-rbl thead {
    background-color: var(--rbl-secondary) !important;
    color: white !important;
  }

  .badge-rbl-admin {
    background-color: var(--rbl-danger) !important;
  }

  .badge-rbl-supervisor {
    background-color: var(--rbl-primary) !important;
    color: var(--rbl-secondary) !important;
  }

  .badge-rbl-usuario {
    background-color: var(--rbl-info) !important;
  }

  .page-title {
    color: var(--rbl-secondary);
    border-bottom: 3px solid var(--rbl-primary);
    padding-bottom: 10px;
    margin-bottom: 30px;
  }

  /* Estilos para empleados inactivos */
  .empleado-inactivo {
    opacity: 0.6;
    background-color: #f8f9fa !important;
  }

  .empleado-inactivo td {
    color: #6c757d !important;
  }

  /* Estilos para DataTables */
  .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: var(--rbl-primary) !important;
    border-color: var(--rbl-primary) !important;
    color: var(--rbl-secondary) !important;
  }

  .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--rbl-accent) !important;
    border-color: var(--rbl-accent) !important;
    color: white !important;
  }
</style>

<script>
  function toggleEstado(id, estadoActual) {
    var nuevoEstado = estadoActual == 1 ? 0 : 1;
    var accion = nuevoEstado == 1 ? 'activar' : 'desactivar';
    var mensaje = nuevoEstado == 1 ? 
      '¿Está seguro de ACTIVAR este empleado?\n\nPodrá registrar asistencias nuevamente.' :
      '¿Está seguro de DESACTIVAR este empleado?\n\nNo podrá registrar nuevas asistencias, pero se mantendrá su historial.';
    
    if(confirm(mensaje)) {
      window.location.href = `empleado.php?action=toggle&id=${id}&estado=${nuevoEstado}`;
    }
  }

  function exportarTabla() {
    alert('Funcionalidad de exportación en desarrollo');
  }

  function filtrarEmpleados() {
    var filtro = document.getElementById('filtroEstado').value;
    var table = $('#tablaEmpleados').DataTable();
    
    if (filtro === 'todos') {
      table.search('').draw();
    } else if (filtro === 'activos') {
      table.column(8).search('Activo').draw(); // Buscar en columna de estado
    } else if (filtro === 'inactivos') {
      table.column(8).search('Inactivo').draw();
    }
  }
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center page-title">
    <i class="fa-solid fa-users me-2"></i>
    LISTADO DE EMPLEADOS - RBL CONSTRUCTORA
  </h4>

  <!-- Mensajes de alerta -->
  <?php if (isset($mensaje_success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fa-solid fa-check-circle me-2"></i>
      <?= $mensaje_success ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (isset($mensaje_error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="fa-solid fa-exclamation-triangle me-2"></i>
      <?= $mensaje_error ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php
  include '../modelo/conexion.php';
  
  // Obtener estadísticas de empleados
  $statsEmpleados = $conexion->query("SELECT 
    COUNT(*) as total_empleados,
    COUNT(CASE WHEN estado = 1 THEN 1 END) as activos,
    COUNT(CASE WHEN estado = 0 THEN 1 END) as inactivos,
    COUNT(CASE WHEN genero = 'masculino' AND estado = 1 THEN 1 END) as masculinos,
    COUNT(CASE WHEN genero = 'femenino' AND estado = 1 THEN 1 END) as femeninos,
    COUNT(CASE WHEN id_horario IS NOT NULL AND estado = 1 THEN 1 END) as con_horario
    FROM empleado")->fetch_object();

  // Obtener estadísticas por cargo (solo activos)
  $statsCargos = $conexion->query("SELECT 
    c.nombre as cargo_nombre,
    COUNT(e.id_empleado) as cantidad
    FROM cargo c
    LEFT JOIN empleado e ON c.id_cargo = e.cargo AND e.estado = 1
    GROUP BY c.id_cargo, c.nombre
    ORDER BY cantidad DESC")->fetch_all(MYSQLI_ASSOC);
  ?>

  <!-- Estadísticas -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card card-rbl text-white" style="background: linear-gradient(135deg, #FFC107, #FF9800);">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="fa-solid fa-users fa-2x me-3"></i>
            <div>
              <h4 class="mb-0"><?=$statsEmpleados->total_empleados?></h4>
              <small>Total Empleados</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-rbl text-white" style="background: linear-gradient(135deg, #4CAF50, #388E3C);">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="fa-solid fa-user-check fa-2x me-3"></i>
            <div>
              <h4 class="mb-0"><?=$statsEmpleados->activos?></h4>
              <small>Empleados Activos</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-rbl text-white" style="background: linear-gradient(135deg, #F44336, #D32F2F);">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="fa-solid fa-user-xmark fa-2x me-3"></i>
            <div>
              <h4 class="mb-0"><?=$statsEmpleados->inactivos?></h4>
              <small>Empleados Inactivos</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-rbl text-white" style="background: linear-gradient(135deg, #2196F3, #1976D2);">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="fa-solid fa-clock fa-2x me-3"></i>
            <div>
              <h4 class="mb-0"><?=$statsEmpleados->con_horario?></h4>
              <small>Con Horario</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Distribución por cargos -->
  <div class="row mb-4">
    <div class="col-md-12">
      <div class="card card-rbl">
        <div class="card-header" style="background-color: var(--rbl-secondary); color: white;">
          <h6 class="mb-0"><i class="fa-solid fa-chart-bar me-2"></i>Distribución por Cargos (Solo Activos)</h6>
        </div>
        <div class="card-body">
          <div class="row">
            <?php foreach($statsCargos as $cargo): ?>
              <div class="col-md-3 mb-2">
                <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background-color: #f8f9fa;">
                  <span class="small"><?=ucwords($cargo['cargo_nombre'])?></span>
                  <span class="badge" style="background-color: var(--rbl-primary); color: var(--rbl-secondary);">
                    <?=$cargo['cantidad']?>
                  </span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <a href="registro_empleado.php" class="btn btn-rbl-primary btn-rounded">
        <i class="fa-solid fa-plus"></i> &nbsp; Agregar Empleado
      </a>
    </div>
    <div class="col-md-4">
      <select class="form-select" id="filtroEstado" onchange="filtrarEmpleados()">
        <option value="todos">Todos los empleados</option>
        <option value="activos">Solo activos</option>
        <option value="inactivos">Solo inactivos</option>
      </select>
    </div>
    <div class="col-md-4 text-end">
      <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
          <i class="fa-solid fa-refresh"></i> Actualizar
        </button>
        <button type="button" class="btn btn-outline-warning btn-sm" onclick="exportarTabla()">
          <i class="fa-solid fa-download"></i> Exportar
        </button>
      </div>
    </div>
  </div>
  
  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="tablaEmpleados">
      <thead class="table-rbl">
        <tr>
          <th scope="col" class="text-center">ID</th>
          <th scope="col">NOMBRE COMPLETO</th>
          <th scope="col" class="text-center">DNI</th>
          <th scope="col">CARGO</th>
          <th scope="col">EMAIL</th>
          <th scope="col" class="text-center">TELÉFONO</th>
          <th scope="col" class="text-center">GÉNERO</th>
          <th scope="col" class="text-center">HORARIO</th>
          <th scope="col" class="text-center">ESTADO</th>
          <th scope="col" class="text-center">ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $sql = $conexion->query("
          SELECT e.*, c.nombre as cargo_nombre, h.descripcion as horario_desc, 
                 h.hora_entrada, h.hora_salida,
                 COALESCE(e.estado, 1) as estado
          FROM empleado e 
          LEFT JOIN cargo c ON e.cargo = c.id_cargo
          LEFT JOIN horario h ON e.id_horario = h.id_horario
          ORDER BY e.estado DESC, e.id_empleado DESC
        ");
        
        while ($datos = $sql->fetch_object()) { 
          $esInactivo = $datos->estado == 0;
          $claseRow = $esInactivo ? 'empleado-inactivo' : '';
        ?>
          <tr class="<?=$claseRow?>">
            <td class="text-center">
              <span class="badge" style="background-color: var(--rbl-primary); color: var(--rbl-secondary);">
                <?=$datos->id_empleado?>
              </span>
            </td>
            <td>
              <div class="d-flex align-items-center">
                <div class="avatar-initial rounded-circle me-2" 
                     style="background: <?=$esInactivo ? '#6c757d' : 'var(--rbl-primary)'?>; color: <?=$esInactivo ? 'white' : 'var(--rbl-secondary)'?>; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                  <?=strtoupper(substr($datos->nombre, 0, 1) . substr($datos->apellido, 0, 1))?>
                </div>
                <div>
                  <strong><?=ucwords(strtolower($datos->nombre . ' ' . $datos->apellido))?></strong>
                  <?php if ($datos->fecha_nacimiento): ?>
                    <br><small class="text-muted">
                      <?php 
                      $edad = date_diff(date_create($datos->fecha_nacimiento), date_create('today'))->y;
                      echo "Edad: $edad años";
                      ?>
                    </small>
                  <?php endif; ?>
                </div>
              </div>
            </td>
            <td class="text-center">
              <code><?=$datos->dni?></code>
            </td>
            <td>
              <span class="badge bg-info">
                <?=ucwords($datos->cargo_nombre ?: 'Sin cargo')?>
              </span>
            </td>
            <td>
              <?php if ($datos->correo): ?>
                <a href="mailto:<?=$datos->correo?>" class="text-decoration-none">
                  <i class="fa-solid fa-envelope me-1"></i>
                  <?=$datos->correo?>
                </a>
              <?php else: ?>
                <span class="text-muted">No especificado</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($datos->telefono): ?>
                <a href="tel:<?=$datos->telefono?>" class="text-decoration-none">
                  <i class="fa-solid fa-phone me-1"></i>
                  <?=$datos->telefono?>
                </a>
              <?php else: ?>
                <span class="text-muted">No especificado</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($datos->genero): ?>
                <i class="fa-solid fa-<?=$datos->genero == 'masculino' ? 'mars text-primary' : 'venus text-danger'?> me-1"></i>
                <?=ucfirst($datos->genero)?>
              <?php else: ?>
                <span class="text-muted">No especificado</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($datos->horario_desc): ?>
                <div class="small">
                  <strong><?=$datos->horario_desc?></strong><br>
                  <span class="text-muted">
                    <?=date('H:i', strtotime($datos->hora_entrada))?> - 
                    <?=date('H:i', strtotime($datos->hora_salida))?>
                  </span>
                </div>
              <?php else: ?>
                <span class="badge bg-warning">Sin horario</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($datos->estado == 1): ?>
                <span class="badge bg-success">
                  <i class="fa-solid fa-check me-1"></i>Activo
                </span>
              <?php else: ?>
                <span class="badge bg-danger">
                  <i class="fa-solid fa-times me-1"></i>Inactivo
                </span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div class="btn-group" role="group">
                <a href="editar_empleado.php?id=<?=$datos->id_empleado?>" 
                   class="btn btn-warning btn-sm" title="Editar">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>
                
                <a href="ver_asistencia.php?id=<?=$datos->id_empleado?>" 
                   class="btn btn-info btn-sm" title="Ver Asistencia">
                  <i class="fa-solid fa-calendar-check"></i>
                </a>
                
                <button type="button" 
                        class="btn btn-<?=$datos->estado == 1 ? 'secondary' : 'success'?> btn-sm" 
                        onclick="toggleEstado(<?=$datos->id_empleado?>, <?=$datos->estado?>)"
                        title="<?=$datos->estado == 1 ? 'Desactivar' : 'Activar'?>">
                  <i class="fa-solid fa-<?=$datos->estado == 1 ? 'user-slash' : 'user-check'?>"></i>
                </button>
              </div>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <?php if ($sql->num_rows == 0): ?>
    <div class="text-center py-5">
      <i class="fa-solid fa-users fa-4x text-muted mb-3"></i>
      <h5 class="text-muted">No hay empleados registrados</h5>
      <p class="text-muted">Comienza agregando el primer empleado a tu sistema</p>
      <a href="registro_empleado.php" class="btn btn-rbl-primary">
        <i class="fa-solid fa-plus me-2"></i>Agregar Primer Empleado
      </a>
    </div>
  <?php endif; ?>

</div>
<!-- fin del contenido principal -->

<script>
// Verificar si DataTable ya existe antes de inicializar
$(document).ready(function() {
  // Destruir DataTable existente si existe
  if ($.fn.DataTable.isDataTable('#tablaEmpleados')) {
    $('#tablaEmpleados').DataTable().destroy();
  }
  
  // Inicializar DataTable con colores corporativos
  $('#tablaEmpleados').DataTable({
    "language": {
      "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
    },
    "responsive": true,
    "pageLength": 10,
    "order": [[ 8, "desc" ], [ 0, "desc" ]], // Primero por estado, luego por ID
    "columnDefs": [
      {
        "targets": [9], // Columna de acciones
        "orderable": false
      }
    ]
  });
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>