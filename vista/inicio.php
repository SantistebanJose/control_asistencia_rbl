<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
  /* Layout específico para inicio.php */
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

  .page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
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

  /* Barra de herramientas moderna */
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
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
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

  /* Filtro de fecha moderno */
  .date-filter-wrapper {
    position: relative;
    min-width: 200px;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .date-filter-wrapper:hover {
    transform: translateY(-1px);
  }

  .date-filter-wrapper:hover .filter-select {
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

  /* Ocultar el icono de calendario nativo del navegador */
  .filter-select::-webkit-calendar-picker-indicator {
    display: none;
  }

  /* Icono de calendario Google Material Icons */
  .date-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.2rem;
    cursor: pointer;
    z-index: 10;
    transition: color 0.2s ease;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
  }

  .date-icon:hover {
    color: #1F2322;
    font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
  }

  /* Responsive para filtros */
  @media (max-width: 768px) {
    .toolbar-section {
      padding: 15px;
    }
    
    .search-container {
      flex-direction: column;
      gap: 12px;
    }
    
    .search-input-wrapper {
      min-width: 100%;
    }
  
  }

  @media (max-width: 576px) {
    .toolbar-section {
      padding: 12px;
      margin-bottom: 1rem;
    }
    
    .search-input, .filter-select {
      height: 40px;
      font-size: 0.85rem;
    }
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

  .badge-cargo {
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #bbdefb;
  }

  .badge-cargo .material-icons {
    color: #1976d2;
    font-size: 14px;
    margin-right: 2px;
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

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h1 class="page-title">Control de Asistencia</h1>

    <?php
    include '../modelo/conexion.php';
    
  // Obtener fecha del filtro o usar la fecha actual
  $fecha_hoy = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
  
  $stats_query = $conexion->query("SELECT 
    COUNT(*) as total,
    COUNT(CASE WHEN salida IS NULL THEN 1 END) as en_curso,
    COUNT(CASE WHEN salida IS NOT NULL THEN 1 END) as completas,
    COUNT(CASE WHEN salida IS NULL AND TIME(entrada) > '08:00:00' THEN 1 END) as tardanzas
    FROM asistencia 
    WHERE DATE(entrada) = '$fecha_hoy'");
  
  if (!$stats_query) {
    echo "<div class='alert alert-danger'>Error en consulta de estadísticas: " . $conexion->error . "</div>";
    $total = 0;
    $en_curso = 0;
    $tardanzas = 0;
    $puntuales = 0;
  } else {
    $stats = $stats_query->fetch_object();
    $total = $stats->total;
    $en_curso = $stats->en_curso;
    $tardanzas = $stats->tardanzas;
    $puntuales = $stats->completas - $stats->tardanzas;
  }
  ?>

  <!-- Sección de Estadísticas -->
  <div class="toolbar-section">
    <div class="stats-grid">
      <div class="stats-card">
        <div class="stats-label">Total Registros Hoy</div>
        <div class="stats-number primary"><?= $total ?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Personal en Turno</div>
        <div class="stats-number warning"><?= $en_curso ?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Tardanzas Hoy</div>
        <div class="stats-number danger"><?= $tardanzas ?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Puntuales</div>
        <div class="stats-number success"><?= $puntuales ?></div>
      </div>
    </div>
  </div>
  <!-- Barra de herramientas superior -->
  <div class="toolbar-section">
    <div class="search-container">
      <div class="search-input-wrapper">
        <input type="text" id="searchInput" class="search-input" placeholder="Buscar por empleado...">
        <span class="material-symbols-outlined search-icon">search</span>
      </div>
      <div class="date-filter-wrapper">
        <input type="date" id="fechaFilter" class="filter-select" value="<?= $fecha_hoy ?>">
        <span class="material-symbols-outlined date-icon">calendar_month</span>
      </div>
    </div>
  </div>

  <!-- Contenedor responsivo para la tabla -->
  <div class="toolbar-section  <div class="toolbar-section">
    <div class="table-responsive">
      <table class="table table-bordered table-hover w-100">
        <thead class="table-dark">
          <tr>
            <th scope="col">Empleado</th>
            <th scope="col" class="text-center">Dni</th>
            <th scope="col">Cargo</th>
            <th scope="col" class="text-center">Fecha</th>
            <th scope="col" class="text-center">Turno</th>
            <th scope="col" class="text-center">Entrada</th>
            <th scope="col" class="text-center">Salida</th>
            <th scope="col" class="text-center">Horas</th>
            <th scope="col" class="text-center">Estado</th>
            <th scope="col" class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = $conexion->query("
            SELECT a.*, e.nombre as nombre_empleado, e.apellido, e.dni, c.nombre as nombre_cargo,
                  h.descripcion as turno, h.hora_entrada as hora_entrada_programada, h.hora_salida as hora_salida_programada,
                  -- Calcular estado dinámicamente
                  CASE 
                    WHEN a.salida IS NULL THEN 'En curso'
                    WHEN h.hora_entrada IS NOT NULL AND TIME(a.entrada) > h.hora_entrada THEN 'Tardanza'
                    WHEN h.hora_salida IS NOT NULL AND a.salida IS NOT NULL AND TIME(a.salida) < h.hora_salida THEN 'Salida temprana'
                    WHEN a.salida IS NOT NULL THEN 'Completa'
                    ELSE 'Sin horario'
                  END as estado,
                  -- Calcular minutos de tardanza
                  CASE 
                    WHEN h.hora_entrada IS NOT NULL AND TIME(a.entrada) > h.hora_entrada 
                    THEN TIMESTAMPDIFF(MINUTE, CONCAT(DATE(a.entrada), ' ', h.hora_entrada), a.entrada)
                    ELSE 0
                  END as minutos_tardanza,
                  -- Calcular horas trabajadas
                  CASE 
                    WHEN a.salida IS NOT NULL 
                    THEN TIMEDIFF(a.salida, a.entrada)
                    ELSE NULL 
                  END as horas_trabajadas
            FROM asistencia a
            LEFT JOIN empleado e ON a.id_empleado = e.id_empleado
            LEFT JOIN cargo c ON e.cargo = c.id_cargo
            LEFT JOIN horario h ON e.id_horario = h.id_horario
            ORDER BY a.entrada DESC
          ");
          
          // Debug: Verificar si hay resultados
          if (!$sql) {
            echo "<tr><td colspan='10' class='text-center text-danger'>Error en la consulta: " . $conexion->error . "</td></tr>";
          } elseif ($sql->num_rows == 0) {
            echo "<tr><td colspan='10' class='text-center text-muted'>No hay asistencias registradas</td></tr>";
          }
          
          while ($datos = $sql->fetch_object()) { 
          ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div>
                    <strong><?= ucwords(strtolower($datos->nombre_empleado . " " . $datos->apellido)) ?></strong>
                  </div>
                </div>
              </td>
              <td class="text-center">
                <?= $datos->dni ?>
              </td>
              <td>
                <span class="badge-modern badge-cargo">
                  <span class="material-icons">work</span>
                  <?= ucwords(strtolower($datos->nombre_cargo)) ?>
                </span>
              </td>
              <td class="text-center">
                <?= date('d/m/Y', strtotime($datos->entrada)) ?>
              </td>
              <td class="text-center">
                <?php if($datos->turno): ?>
                  <div class="small">
                    <strong><?= $datos->turno ?></strong><br>
                    <span class="text-muted">
                    <?= date('H:i', strtotime($datos->hora_entrada_programada)) ?> - 
                    <?= date('H:i', strtotime($datos->hora_salida_programada)) ?>
                    </span>
                  </div>
                <?php else: ?>
                  <span class="badge bg-warning">Sin horario</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <?= date('H:i', strtotime($datos->entrada)) ?>
                <?php if($datos->minutos_tardanza > 0): ?>
                  <br><small class="text-danger">
                    <span class="material-icons" style="font-size: 12px;">schedule</span> +<?= $datos->minutos_tardanza ?> min
                  </small>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <?= $datos->salida ? date('H:i', strtotime($datos->salida)) : '<span class="text-warning">Pendiente</span>' ?>
              </td>
              <td class="text-center">
                <?php 
                if($datos->horas_trabajadas) {
                  $tiempo = explode(':', $datos->horas_trabajadas);
                  echo $tiempo[0] . 'h ' . $tiempo[1] . 'm';
                } else {
                  echo '<span class="text-muted">-</span>';
                }
                ?>
              </td>
              <td class="text-center">
                <?php
                $badgeClass = '';
                $iconoEstado = '';
                switch($datos->estado) {
                  case 'Completa':
                    $badgeClass = 'badge-estado-completa';
                    $iconoEstado = '<span class="material-icons">check</span>';
                    break;
                  case 'En curso':
                    $badgeClass = 'badge-estado-curso';
                    $iconoEstado = '<span class="material-icons">schedule</span>';
                    break;
                  case 'Tardanza':
                    $badgeClass = 'badge-estado-tardanza';
                    $iconoEstado = '<span class="material-icons">warning</span>';
                    break;
                  case 'Salida temprana':
                    $badgeClass = 'badge-estado-temprana';
                    $iconoEstado = '<span class="material-icons">arrow_back</span>';
                    break;
                }
                ?>
                <span class="badge-modern <?= $badgeClass ?>">
                  <?= $iconoEstado ?> <?= $datos->estado ?>
                </span>
              </td>
              <td class="text-center">
                <div class="btn-container">
                <a href="detalle_asistencia.php?id=<?= $datos->id_asistencia ?>" 
                  class="btn btn-info btn-sm" 
                  title="Ver detalles">
                    <span class="material-icons">visibility</span>
                </a>
                
                <?php if($datos->estado == 'Tardanza' || $datos->estado == 'Salida temprana'): ?>
                  <a href="justificar_asistencia.php?id=<?= $datos->id_asistencia ?>" 
                    class="btn btn-warning btn-sm" 
                    title="Justificar">
                      <span class="material-icons">description</span>
                  </a>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                  <a href="editar_asistencia.php?id=<?= $datos->id_asistencia ?>" 
                    class="btn btn-secondary btn-sm" 
                      title="Editar">
                      <span class="material-icons">edit</span>
                  </a>
                <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<!-- fin del contenido principal -->


<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>

<script>
// Funcionalidad de búsqueda y filtros
$(document).ready(function() {
  // Evento para búsqueda por empleado
  $('#searchInput').on('keyup', applyFilters);
  
  // Evento para filtro por fecha
  $('#fechaFilter').on('change', applyFilters);
  
  // Función para abrir el calendario
  function openDatePicker() {
    const dateInput = $('#fechaFilter')[0];
    
    // Método 1: showPicker() (navegadores modernos)
    if (dateInput && typeof dateInput.showPicker === 'function') {
      try {
        dateInput.showPicker();
        return;
      } catch (e) {
        console.log('showPicker no disponible');
      }
    }
    
    // Método 2: Focus y click
    dateInput.focus();
    dateInput.click();
    
    // Método 3: Disparar evento nativo
    const event = new MouseEvent('click', {
      view: window,
      bubbles: true,
      cancelable: true
    });
    dateInput.dispatchEvent(event);
  }

  // Hacer que todo el contenedor de fecha sea clickeable
  $('.date-filter-wrapper').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    openDatePicker();
  });

  
  // Evento para el icono de calendario Google Material Icons
  $('.date-icon').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $('#fechaFilter')[0].showPicker();
  });

  // Inicializar filtros al cargar la página
  applyFilters();
});

function applyFilters() {
  const searchTerm = $('#searchInput').val().toLowerCase();
  const fechaSeleccionada = $('#fechaFilter').val();
  
  $('tbody tr').each(function() {
    const row = $(this);
    let show = true;
    
    // Filtro de búsqueda por empleado (nombre y apellido)
    if (searchTerm !== '') {
      const empleadoCell = row.find('td:first-child').text().toLowerCase();
      if (empleadoCell.indexOf(searchTerm) === -1) {
        show = false;
      }
    }
    
    // Filtro por fecha
    if (fechaSeleccionada !== '') {
      const fechaCell = row.find('td:nth-child(4)').text().trim();
      
      // Convertir fecha de tabla (dd/mm/yyyy) a formato yyyy-mm-dd
      let fechaTablaFormateada = '';
      if (fechaCell.includes('/')) {
        const partes = fechaCell.split('/');
        if (partes.length === 3) {
          // Formato: dd/mm/yyyy -> yyyy-mm-dd
          fechaTablaFormateada = partes[2] + '-' + 
                                partes[1].padStart(2, '0') + '-' + 
                                partes[0].padStart(2, '0');
        }
      }
      
      // Comparación directa de strings
      if (fechaTablaFormateada !== fechaSeleccionada) {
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