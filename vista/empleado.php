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
  /* Tabla minimalista específica para empleados */
  .table {
    border: none;
    border-radius: 0;
    overflow: hidden;
    background: #ffffff;
    box-shadow: none;
  }

  .table thead th {
    background: #ffffff;
    border-bottom: 1px solid #dee2e6;
    border-right: 1px solid #dee2e6;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
    padding: 0.75rem;
    color:rgb(0, 0, 0);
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
  }

  .table tbody td:last-child {
    border-right: none;
  }

  /* Estilos para barra de herramientas */
  .toolbar-section {
    background: transparent;
    border: none;
    padding: 0;
    box-shadow: none;
    margin-bottom: 0.5rem;
  }

  /* Botón Exportar */
  .btn-exportar {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: #343a40 !important;
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    height: 36px !important;
    transition: all 0.2s ease !important;
  }

  .btn-exportar:hover {
    background: #f8f9fa !important;
    border-color: #343a40 !important;
  }

  /* Botón Agregar Empleado */
  .btn-agregar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    height: 36px !important;
    transition: all 0.2s ease !important;
  }

  .btn-agregar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  /* Campo de búsqueda */
  .search-input-wrapper {
    height: 36px !important;
    width: auto !important;
    position: relative;
    margin-bottom: 10;
  }

  .search-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 0.875rem;
    z-index: 2;
    pointer-events: none;
  }

  .search-input {
    padding-left: 35px !important;
    border: 1px solid #dee2e6 !important;
    background: #ffffff !important;
    color: #343a40 !important;
    font-size: 0.875rem !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
  }

  /* Filtro de estado */
  .filter-select {
    border: 1px solid #dee2e6 !important;
    border-radius: 4px !important;
    background: #ffffff !important;
    color: #343a40 !important;
    font-size: 0.875rem !important;
    height: 36px !important;
    min-width: 140px !important;
    transition: all 0.2s ease !important;
  }

  .filter-select:focus {
    border-color: #343a40 !important;
    box-shadow: none !important;
    outline: none !important;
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

  /* Badges de Cargo */
  .badge-cargo {
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #bbdefb;
  }

  /* Badges de Estado */
  .badge-estado-activo {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
  }

  .badge-estado-inactivo {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
  }

  /* Tabla minimalista - exactamente como usuario.php */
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
    color:rgb(0, 0, 0);
    font-weight: 600;
  }

  .table thead th:last-child {
    border-right: none;
  }

  .table tbody td {
    padding: 0.75rem;
    border-bottom: 1px solid #e9ecef;
    border-right: 1px solid #e9ecef;
    font-weight: 400;
    vertical-align: middle;
  }

  .table tbody td:last-child {
    border-right: none;
  }

  .table tbody tr:hover {
    background-color: #f8f9fa;
  }

  /* Estilos para empleados inactivos */
  .empleado-inactivo {
    opacity: 0.6;
    background-color: #f8f9fa !important;
  }

  .empleado-inactivo td {
    color: #6c757d !important;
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

  // Funcionalidad de búsqueda y filtros
  $(document).ready(function() {
    // Evento para búsqueda
    $('#searchInput').on('keyup', handleSearch);
    
    // Evento para filtro por estado
    $('#estadoFilter').on('change', handleFilter);
  });

  function handleSearch() {
    applyFilters();
  }

  function handleFilter() {
    applyFilters();
  }

  function applyFilters() {
    const searchTerm = $('#searchInput').val().toLowerCase();
    const estadoFilter = $('#estadoFilter').val().toLowerCase();
    
    $('tbody tr').each(function() {
      const row = $(this);
      const rowText = row.text().toLowerCase();
      let show = true;
      
      // Filtro de búsqueda
      if (searchTerm !== '' && rowText.indexOf(searchTerm) === -1) {
        show = false;
      }
      
      // Filtro por estado
      if (estadoFilter !== '') {
        const estadoText = row.find('.badge-estado').text().toLowerCase();
        if (estadoText.indexOf(estadoFilter) === -1) {
          show = false;
        }
      }
      
      // Mostrar/ocultar fila
      if (show) {
        row.show();
      } else {
        row.hide();
      }
    });
  }
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h1 class="page-title">Gestión de Empleados</h1>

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

  
  ?>

  <!-- Estadísticas -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-label">Total Empleados</div>
        <div class="stats-number primary"><?=$statsEmpleados->total_empleados?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-label">Activos</div>
        <div class="stats-number success"><?=$statsEmpleados->activos?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-label">Inactivos</div>
        <div class="stats-number warning"><?=$statsEmpleados->inactivos?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-label">Con Horario</div>
        <div class="stats-number danger"><?=$statsEmpleados->con_horario?></div>
      </div>
    </div>
  </div>

  <!-- Barra de herramientas superior -->
  <div class="toolbar-section mb-4">
    <div class="d-flex justify-content-between align-items-center">
      <div class="search-container">
        <div class="search-input-wrapper">
          <input type="text" id="searchInput" class="form-control search-input" placeholder="Buscar empleados...">
          <i class="fa-solid fa-search search-icon"></i>
        </div>
      </div>
      <div class="action-buttons d-flex align-items-center gap-3">
        <select id="estadoFilter" class="form-select filter-select">
          <option value="">Todos los estados</option>
          <option value="activo">Activo</option>
          <option value="inactivo">Inactivo</option>
        </select>
        <button type="button" class="btn btn-exportar" onclick="exportarTabla()">
          <i class="fa-solid fa-download"></i> &nbsp; Exportar
        </button>
        <a href="registro_empleado.php" class="btn btn-agregar">
          <i class="fa-solid fa-plus"></i> &nbsp; Agregar Empleado
        </a>
      </div>
    </div>
  </div>

  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">Id</th>
          <th scope="col">Nombre Completo</th>
          <th scope="col" class="text-center">Dni</th>
          <th scope="col">Cargo</th>
          <th scope="col" class="text-center">Email</th>
          <th scope="col" class="text-center">Teléfono</th>
          <th scope="col" class="text-center">Género</th>
          <th scope="col" class="text-center">Horario</th>
          <th scope="col" class="text-center">Estado</th>
          <th scope="col" class="text-center">Acciones</th>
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
              <?=$datos->dni?>
            </td>
            <td>
              <span class="badge-modern badge-cargo">
                <i class="fa-solid fa-briefcase"></i>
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
                <span class="badge-modern badge-estado-activo">
                  <i class="fa-solid fa-check"></i>
                  Activo
                </span>
              <?php else: ?>
                <span class="badge-modern badge-estado-inactivo">
                  <i class="fa-solid fa-times"></i>
                  Inactivo
                </span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div class="btn-group" role="group">
                <a href="editar_empleado.php?id=<?=$datos->id_empleado?>" 
                   class="btn btn-outline-secondary btn-sm" title="Editar">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>
                
                <a href="ver_asistencia.php?id=<?=$datos->id_empleado?>" 
                   class="btn btn-outline-secondary btn-sm" title="Ver Asistencia">
                  <i class="fa-solid fa-calendar-check"></i>
                </a>
                
                <button type="button" 
                        class="btn btn-outline-secondary btn-sm" 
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