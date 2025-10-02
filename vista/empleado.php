<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<?php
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
    } else {
      $mensaje_error = "Error al cambiar el estado del empleado.";
    }
  }
}
?>

<style>
  /* Layout específico para empleado.php */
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

  /* Estilos para barra de herramientas */
  .toolbar-section {
    background: transparent;
    border-radius: 12px;
    margin-bottom: 1.5rem;
  }

  .search-container {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
  }

  /* Campo de búsqueda moderno */
  .search-input-wrapper {
    position: relative;
    flex: 1;
    min-width: 280px;
  }

  .search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.2rem;
    z-index: 2;
    pointer-events: none;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 20px;
    width: 20px;
  }

  .search-input {
    width: 100%;
    height: 44px;
    padding: 12px 12px 12px 40px;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    background: #ffffff;
    color: #2c3e50;
    font-size: 0.9rem;
    font-weight: 400;
    transition: all 0.3s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  }

  .search-input:focus {
    border-color: #1F2322;
    box-shadow: 0 0 0 3px rgba(31, 35, 34, 0.1);
    outline: none;
  }

  .search-input::placeholder {
    color: #6c757d;
    font-weight: 400;
  }

  /* Filtros modernos */
  .filter-wrapper {
    position: relative;
    min-width: 200px;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .filter-wrapper:hover {
    transform: translateY(-1px);
  }

  .filter-wrapper:hover .filter-select {
    border-color: #1F2322;
    box-shadow: 0 2px 8px rgba(31, 35, 34, 0.15);
  }

  .filter-select {
    width: 100%;
    height: 44px;
    padding: 12px 40px 12px 12px;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    background: #ffffff;
    color: #2c3e50;
    font-size: 0.9rem;
    font-weight: 400;
    transition: all 0.3s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    cursor: pointer;
  }

  .filter-select:focus {
    border-color: #1F2322;
    box-shadow: 0 0 0 3px rgba(31, 35, 34, 0.1);
    outline: none;
  }

  .filter-select option {
    padding: 8px 12px;
    background: #ffffff;
    color: #2c3e50;
  }

  /* Botones modernos de la sección de herramientas */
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

  /* Botón Exportar */
  .btn-exportar {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: #1F2322 !important;
  }

  .btn-exportar:hover {
    background: #f8f9fa !important;
    color: #1F2322 !important;
  }

  /* Botón Agregar */
  .btn-agregar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
  }

  .btn-agregar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }



  /* Badges modernos con íconos - Tamaño uniforme como usuario.php */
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

  .badge-estado-activo .material-icons {
    color: #16a34a;
    font-size: 14px;
    margin-right: 2px;
  }

  .badge-estado-inactivo {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
  }

  .badge-estado-inactivo .material-icons {
    color: #ef4444;
    font-size: 14px;
    margin-right: 2px;
  }

  .badge-cargo .material-icons {
    color: #1976d2;
    font-size: 14px;
    margin-right: 2px;
  }


  /* Estilos para empleados inactivos */
  .empleado-inactivo {
    opacity: 0.6;
    background-color: #f8f9fa !important;
  }

  .empleado-inactivo td {
    color: #6c757d !important;
  }

  /* Botones de acción estilo imagen */
  .btn-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
    background: #ffffff;
    color: #1F2322;
    transition: all 0.2s ease;
    text-decoration: none;
    box-shadow: none;
    font-size: 0;
  }

  .btn-sm:hover {
    background: #f8f9fa;
    border-color: #1F2322;
    color: #1F2322;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .btn-sm:active {
    transform: translateY(0);
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
  }

  .btn-sm .material-icons {
    font-size: 16px;
    color: #1F2322;
  }

  .btn-sm:hover .material-icons {
    color: #1F2322;
  }

  /* Contenedor de botones */
  .btn-container {
    display: flex;
    flex-direction: row;
    gap: 4px;
    align-items: center;
    justify-content: center;
    min-height: 40px;
  }

  /* Responsive para filtros */
  @media (max-width: 768px) {
    .toolbar-section {
      padding: 15px;
    }

    .search-container {
      flex-direction: column;
      gap: 10px;
    }

    .search-input-wrapper {
      min-width: 100%;
    }

    /* Botones responsivos */
    .d-flex.justify-content-center {
      flex-direction: column;
      align-items: center;
      gap: 15px;
    }
    
    .btn-modern {
      width: 100%;
      max-width: 250px;
      justify-content: center;
    }
  }

  /* Responsive para botones */
  @media (max-width: 576px) {
    .btn-container {
      gap: 4px;
      min-height: 30px;
    }

    .btn-sm {
      width: 28px;
      height: 28px;
    }

    .btn-sm .material-icons {
      font-size: 14px;
    }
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
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const cargoFilter = document.getElementById('cargoFilter');
    const estadoFilter = document.getElementById('estadoFilter');
    
    if (searchInput) {
      searchInput.addEventListener('keyup', applyFilters);
    }
    
    if (cargoFilter) {
      cargoFilter.addEventListener('change', applyFilters);
    }
    
    if (estadoFilter) {
      estadoFilter.addEventListener('change', applyFilters);
    }
    
    // Inicializar filtros al cargar la página
    applyFilters();
  });

  function applyFilters() {
    const searchInput = document.getElementById('searchInput');
    const cargoFilter = document.getElementById('cargoFilter');
    const estadoFilter = document.getElementById('estadoFilter');
    
    const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
    const cargoValue = cargoFilter ? cargoFilter.value.toLowerCase() : '';
    const estadoValue = estadoFilter ? estadoFilter.value.toLowerCase() : '';
    
    const rows = document.querySelectorAll('tbody tr');
    let visibleCount = 0;
    let totalCount = 0;
    
    rows.forEach(function(row) {
      const rowText = row.textContent.toLowerCase();
      let show = true;
      
      totalCount++;
      
      // Filtro de búsqueda
      if (searchTerm !== '' && rowText.indexOf(searchTerm) === -1) {
        show = false;
      }
      
      // Filtro por cargo
      if (cargoValue !== '') {
        const cargoCell = row.children[2]; // Columna de cargo (índice 2)
        if (cargoCell) {
          const cargoText = cargoCell.textContent.toLowerCase();
          if (cargoText.indexOf(cargoValue) === -1) {
            show = false;
          }
        }
      }
      
      // Filtro por estado
      if (estadoValue !== '') {
        const estadoCell = row.children[7]; // Columna de estado (índice 7)
        if (estadoCell) {
          const estadoText = estadoCell.textContent.toLowerCase().trim();
          
          // Verificar si el texto contiene la palabra exacta
          if (estadoValue === 'activo') {
            // Buscar específicamente "activo" pero no "inactivo"
            const isActivo = estadoText.includes('activo') && !estadoText.includes('inactivo');
            if (!isActivo) {
              show = false;
            }
          } else if (estadoValue === 'inactivo') {
            if (!estadoText.includes('inactivo')) {
              show = false;
            }
          }
        }
      }
      
      // Mostrar/ocultar fila
      if (show) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });
    
    // Actualizar información de filtros
    updateFilterInfo(visibleCount, totalCount, searchTerm, cargoValue, estadoValue);
  }

  function updateFilterInfo(visible, total, search, cargo, estado) {
    if (search !== '') {
      info += ` (filtrado por: "${search}")`;
    }
    if (cargo !== '') {
      info += ` (cargo: ${cargo})`;
    }
    if (estado !== '') {
      info += ` (estado: ${estado})`;
    }
    
    // Crear o actualizar elemento de información
    let filterInfo = document.getElementById('filterInfo');
    if (!filterInfo) {
      const toolbarSection = document.querySelector('.toolbar-section');
      if (toolbarSection) {
        const filterInfoDiv = document.createElement('div');
        filterInfoDiv.className = 'filter-info mb-3';
        filterInfoDiv.innerHTML = '<small class="text-muted" id="filterInfo"></small>';
        toolbarSection.parentNode.insertBefore(filterInfoDiv, toolbarSection.nextSibling);
        filterInfo = document.getElementById('filterInfo');
      }
    }
    if (filterInfo) {
      filterInfo.textContent = info;
    }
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
      <span class="material-icons me-2" style="font-size: 18px;">check_circle</span>
      <?= $mensaje_success ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (isset($mensaje_error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <span class="material-icons me-2" style="font-size: 18px;">error</span>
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

  <!-- Sección de Estadísticas -->
  <div class="toolbar-section">
    <div class="stats-grid">
      <div class="stats-card">
        <div class="stats-label">Total Empleados</div>
        <div class="stats-number primary"><?=$statsEmpleados->total_empleados?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Activos</div>
        <div class="stats-number success"><?=$statsEmpleados->activos?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Inactivos</div>
        <div class="stats-number warning"><?=$statsEmpleados->inactivos?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Con Horario</div>
        <div class="stats-number danger"><?=$statsEmpleados->con_horario?></div>
      </div>
    </div>
  </div>

  <!-- Barra de herramientas superior -->
  <div class="toolbar-section">
    <div class="search-container">
      <div class="search-input-wrapper">
        <input type="text" id="searchInput" class="search-input" placeholder="Buscar por empleado...">
        <span class="material-icons search-icon">search</span>
      </div>
      <div class="filter-wrapper">
        <select id="cargoFilter" class="filter-select">
          <option value="">Todos los cargos</option>
          <?php
          $cargos = $conexion->query("SELECT DISTINCT c.nombre FROM cargo c ORDER BY c.nombre");
          while ($cargo = $cargos->fetch_object()) {
            echo "<option value='" . strtolower($cargo->nombre) . "'>" . ucwords($cargo->nombre) . "</option>";
          }
          ?>
        </select>
      </div>
      <div class="filter-wrapper">
        <select id="estadoFilter" class="filter-select">
          <option value="">Todos los estados</option>
          <option value="activo">Activo</option>
          <option value="inactivo">Inactivo</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Sección de botones de acción -->
  <div class="toolbar-section">
    <div class="d-flex justify-content-center align-items-center flex-wrap gap-3">
      <button type="button" class="btn btn-exportar btn-modern" onclick="exportarTabla()">
        <span class="material-icons me-2">download</span>
        Exportar
      </button>
      <a href="registro_empleado.php" class="btn btn-agregar btn-modern">
        <span class="material-icons me-2">person_add</span>
        Agregar Empleado
      </a>
    </div>
  </div>

  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100">
      <thead class="table-dark">
        <tr>
          <th scope="col">Nombre Completo</th>
          <th scope="col" class="text-center">Dni</th>
          <th scope="col" class="text-center">Cargo</th>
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
                <span class="material-icons">work</span>
                <?=ucwords($datos->cargo_nombre ?: 'Sin cargo')?>
              </span>
            </td>
            <td>
              <?php if ($datos->correo): ?>
                <a href="mailto:<?=$datos->correo?>" class="text-decoration-none">
                  <span class="material-icons me-1" style="font-size: 16px;">email</span>
                  <?=$datos->correo?>
                </a>
              <?php else: ?>
                <span class="text-muted">No especificado</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($datos->telefono): ?>
                <a href="tel:<?=$datos->telefono?>" class="text-decoration-none">
                  <span class="material-icons me-1" style="font-size: 16px;">phone</span>
                  <?=$datos->telefono?>
                </a>
              <?php else: ?>
                <span class="text-muted">No especificado</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($datos->genero): ?>
                <span class="material-icons me-1" style="font-size: 16px; color: <?=$datos->genero == 'masculino' ? '#007bff' : '#dc3545'?>;"><?=$datos->genero == 'masculino' ? 'male' : 'female'?></span>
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
                <span class="badge bg-warning">
                  <span class="material-icons me-1" style="font-size: 12px;">schedule</span>
                  Sin horario
                </span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($datos->estado == 1): ?>
                <span class="badge-modern badge-estado-activo">
                  <span class="material-icons">check</span>
                  Activo
                </span>
              <?php else: ?>
                <span class="badge-modern badge-estado-inactivo">
                  <span class="material-icons">close</span>
                  Inactivo
                </span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div class="btn-container">
                <a href="editar_empleado.php?id=<?=$datos->id_empleado?>" 
                   class="btn btn-warning btn-sm" title="Editar">
                  <span class="material-icons">edit</span>
                </a>
                
                <a href="ver_asistencia.php?id=<?=$datos->id_empleado?>" 
                   class="btn btn-info btn-sm" title="Ver Asistencia">
                  <span class="material-icons">schedule</span>
                </a>
                
                <button type="button" 
                        class="btn btn-<?=$datos->estado == 1 ? 'secondary' : 'success'?> btn-sm" 
                        onclick="toggleEstado(<?=$datos->id_empleado?>, <?=$datos->estado?>)"
                        title="<?=$datos->estado == 1 ? 'Desactivar' : 'Activar'?>">
                  <span class="material-icons"><?=$datos->estado == 1 ? 'visibility_off' : 'visibility'?></span>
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
      <span class="material-icons" style="font-size: 64px; color: #6c757d;">people</span>
      <h5 class="text-muted">No hay empleados registrados</h5>
      <p class="text-muted">Comienza agregando el primer empleado a tu sistema</p>
      <a href="registro_empleado.php" class="btn btn-rbl-primary">
        <span class="material-icons me-2" style="font-size: 18px;">person_add</span>Agregar Primer Empleado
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