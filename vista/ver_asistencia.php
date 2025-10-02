<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

// Verificar que se recibió el ID del empleado
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header('location:empleado.php');
  exit;
}

$id_empleado = intval($_GET['id']);

// Inicializar variables de estadísticas
$total_dias = 0;
$dias_completos = 0;
$llegadas_tarde = 0;
$salidas_temprano = 0;
$total_horas = 0;
$dias_sin_salida = 0;
$promedio_horas = 0;

include '../modelo/conexion.php';

// Obtener información del empleado
$empleado_query = $conexion->prepare("
  SELECT e.*, c.nombre as cargo_nombre, h.descripcion as horario_desc, 
         h.hora_entrada, h.hora_salida
  FROM empleado e 
  LEFT JOIN cargo c ON e.cargo = c.id_cargo
  LEFT JOIN horario h ON e.id_horario = h.id_horario
  WHERE e.id_empleado = ?
");
$empleado_query->bind_param("i", $id_empleado);
$empleado_query->execute();
$empleado = $empleado_query->get_result()->fetch_object();

if (!$empleado) {
  header('location:empleado.php');
  exit;
}

// Obtener filtros
$fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01'); // Primer día del mes actual
$fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-t'); // Último día del mes actual
$mes_actual = $_GET['mes'] ?? date('Y-m');

// Si se seleccionó un mes específico, ajustar las fechas
if ($mes_actual !== date('Y-m')) {
  $fecha_inicio = $mes_actual . '-01';
  $fecha_fin = date('Y-m-t', strtotime($fecha_inicio));
}
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
  /* Layout específico para ver_asistencia.php */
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
  }

  :root {
    --rbl-primary: #FFC107;
    --rbl-secondary: #424242;
    --rbl-accent: #FF9800;
    --rbl-success: #4CAF50;
    --rbl-danger: #F44336;
    --rbl-warning: #FF9800;
    --rbl-info: #2196F3;
  }

  ul li:nth-child(3).activo{
    background: var(--rbl-primary) !important;
    color: var(--rbl-secondary) !important;
  }

  /* Botones modernos consistentes con otras páginas */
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

  /* Botón Buscar */
  .btn-buscar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
  }

  .btn-buscar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  /* Botón Limpiar */
  .btn-limpiar {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: #1F2322 !important;
  }

  .btn-limpiar:hover {
    background: #f8f9fa !important;
    color: #1F2322 !important;
  }

  /* Botón Volver */
  .btn-volver {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: #1F2322 !important;
  }

  .btn-volver:hover {
    background: #f8f9fa !important;
    color: #1F2322 !important;
  }

  /* Botón Exportar */
  .btn-exportar {
    background: #28a745 !important;
    border: 1px solid #28a745 !important;
    color: #ffffff !important;
  }

  .btn-exportar:hover {
    background: #218838 !important;
    border-color: #218838 !important;
    color: #ffffff !important;
  }

  /* Botón PDF */
  .btn-pdf {
    background: #dc3545 !important;
    border: 1px solid #dc3545 !important;
    color: #ffffff !important;
  }

  .btn-pdf:hover {
    background: #c82333 !important;
    border-color: #c82333 !important;
    color: #ffffff !important;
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
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .page-title {
    color: var(--rbl-secondary);
    padding-bottom: 10px;
    margin-bottom: 30px;
  }

  .empleado-info {
    background: linear-gradient(135deg, #FFC107, #FF9800);
    color: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
  }

  .stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border-left: 4px solid var(--rbl-primary);
  }

  .attendance-badge {
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
  }

  .time-display {
    font-family: 'Courier New', monospace;
    font-weight: bold;
  }

  .late-entry {
    background-color: #fff3cd !important;
    border-left: 4px solid #ffc107 !important;
  }

  .early-exit {
    background-color: #f8d7da !important;
    border-left: 4px solid #dc3545 !important;
  }

  .perfect-attendance {
    background-color: #d1edff !important;
    border-left: 4px solid #0dcaf0 !important;
  }

  .table-rbl thead {
    background-color: var(--rbl-secondary) !important;
    color: white !important;
  }

  /* Barra de herramientas moderna */
  .toolbar-section {
    background: transparent !important;
    border-radius: 12px;
    margin-bottom: 1.5rem;
  }


  /* Estilos para estadísticas (copiados de inicio.php) */
  .stats-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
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

  .search-container {
    display: flex;
    align-items: end;
    gap: 20px;
    flex-wrap: wrap;
    padding: 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  /* Estilos para botones de controles */
  .btn-modern {
    background: #1F2322;
    color: #ffffff;
    border: 1px solid #1F2322;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(31, 35, 34, 0.2);
    cursor: pointer;
    flex-shrink: 1;
    min-width: 0;
    white-space: nowrap;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .btn-modern:hover {
    background: #2c3e50;
    border-color: #2c3e50;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(31, 35, 34, 0.3);
    text-decoration: none;
  }

  .btn-modern:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(31, 35, 34, 0.2);
  }

  .btn-modern .material-icons {
    font-size: 1.1rem;
  }

  /* Estilos específicos para botones de controles */
  .btn-volver {
    background: #6c757d;
    border-color: #6c757d;
    color: #ffffff;
  }

  .btn-volver:hover {
    background: #5a6268;
    border-color: #5a6268;
    color: #ffffff;
  }

  .btn-exportar {
    background: #28a745;
    border-color: #28a745;
    color: #ffffff;
  }

  .btn-exportar:hover {
    background: #218838;
    border-color: #218838;
    color: #ffffff;
  }

  .btn-pdf {
    background: #dc3545;
    border-color: #dc3545;
    color: #ffffff;
  }

  .btn-pdf:hover {
    background: #c82333;
    border-color: #c82333;
    color: #ffffff;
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

  /* Formulario de filtros */
  .filter-form {
    display: flex;
    align-items: end;
    gap: 20px;
    flex-wrap: wrap;
    width: 100%;
  }

  /* Grupo de filtros */
  .filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 180px;
    flex: 1;
  }

  .filter-label {
    font-size: 0.9rem;
    font-weight: 500;
    color: #2c3e50;
    margin: 0;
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


  .filter-select:focus {
    border-color: #1F2322;
    box-shadow: 0 0 0 3px rgba(31, 35, 34, 0.1);
    outline: none;
  }


  /* Acciones de filtros */
  .filter-actions {
    display: flex;
    gap: 12px;
    align-items: end;
    flex-shrink: 0;
    flex-wrap: wrap;
    justify-content: flex-start;
    width: 100%;
  }

  /* Botones de controles horizontales */
  .filter-actions .btn-modern {
    flex: 1;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
  }

  /* Contenedor de botones de acción */
  .search-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-bottom: 1.5rem;
  }


  /* Responsive para filtros */
  @media (max-width: 1200px) {
    .stats-card {
      flex: 0 0 calc(33.333% - 1rem) !important;
      min-width: 200px;
    }

    /* Botones en pantallas grandes */
    .filter-actions {
      gap: 10px;
    }

    .btn-modern {
      padding: 0.625rem 1.25rem;
      font-size: 0.85rem;
      flex: 1;
      min-width: 120px;
      max-width: 200px;
    }
  }

  @media (max-width: 992px) {
    .stats-card {
      flex: 0 0 calc(50% - 1rem) !important;
      min-width: 180px;
    }

    /* Botones en pantallas medianas */
    .filter-actions {
      gap: 8px;
    }

    .btn-modern {
      padding: 0.5rem 1rem;
      font-size: 0.8rem;
      flex: 1;
      min-width: 100px;
      max-width: 180px;
    }
  }

  @media (max-width: 768px) {
    .search-container {
      padding: 15px;
      gap: 15px;
    }
    
    .filter-form {
      flex-direction: column;
      gap: 15px;
    }
    
    .filter-group {
      min-width: 100%;
      flex: none;
    }
    
    .filter-actions {
      justify-content: center;
      width: 100%;
    }

    /* Botones de controles responsivos */
    .filter-actions {
      flex-direction: column;
      gap: 0.75rem;
    }

    .filter-actions .btn-modern {
      width: 100%;
      justify-content: center;
      padding: 0.75rem 1rem;
      font-size: 0.85rem;
      max-width: 100%;
      box-sizing: border-box;
    }


    .stats-grid {
      flex-direction: column;
      gap: 1rem;
    }

    .stats-card {
      flex: 1 !important;
      width: 100% !important;
      min-width: auto !important;
      padding: 1.25rem;
      min-height: 120px;
    }
    
    .stats-label {
      font-size: 0.9rem;
    }
    
    .stats-number {
      font-size: 2.25rem;
    }
  }

  @media (max-width: 576px) {
    .search-container {
      padding: 12px;
      gap: 12px;
    }
    
    .filter-form {
      gap: 12px;
    }
    
    .filter-group {
      min-width: 100%;
    }
    
    .filter-select {
      height: 40px;
      font-size: 0.85rem;
    }
    
    .filter-actions {
      flex-direction: column;
      gap: 8px;
    }
    
    .btn-modern {
      width: 100%;
      justify-content: center;
      padding: 0.75rem 0.5rem;
      font-size: 0.8rem;
      max-width: 100%;
      box-sizing: border-box;
      min-width: 0;
    }

    /* Botones de controles en móvil pequeño */
    .filter-actions {
      flex-direction: column;
      gap: 0.5rem;
    }

    .filter-actions .btn-modern {
      width: 100%;
      padding: 0.625rem 0.5rem;
      font-size: 0.8rem;
    }

    /* Tabla responsiva */
    .table-responsive {
      font-size: 0.8rem;
    }

    .table th,
    .table td {
      padding: 0.5rem 0.25rem;
    }


    .stats-grid {
      flex-direction: column;
      gap: 0.75rem;
    }

    .stats-card {
      flex: 1 !important;
      width: 100% !important;
      min-width: auto !important;
      padding: 1rem;
      min-height: 100px;
    }
    
    .stats-label {
      font-size: 0.8rem;
    }
    
    .stats-number {
      font-size: 2rem;
    }
  }

  /* Pantallas muy pequeñas - asegurar que botones nunca se salgan */
  @media (max-width: 480px) {
    .filter-actions {
      flex-direction: column;
      gap: 0.375rem;
    }

    .filter-actions .btn-modern {
      width: 100%;
      padding: 0.5rem 0.375rem;
      font-size: 0.75rem;
      max-width: 100%;
      box-sizing: border-box;
      min-width: 0;
      overflow: hidden;
      text-overflow: ellipsis;
    }
  }

  /* Móviles extra pequeños */
  @media (max-width: 360px) {
    .filter-actions .btn-modern {
      padding: 0.375rem 0.25rem;
      font-size: 0.7rem;
    }
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <h1 class="page-title">
    Historial de Asistencia
  </h1>

  <!-- Estadísticas -->
  <div class="toolbar-section">
    <div class="stats-grid">
      <div class="stats-card">
        <div class="stats-label">Total Días</div>
        <div class="stats-number primary"><?=$total_dias?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Días Completos</div>
        <div class="stats-number success"><?=$dias_completos?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Llegadas Tarde</div>
        <div class="stats-number danger"><?=$llegadas_tarde?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Salidas Tempranas</div>
        <div class="stats-number warning"><?=$salidas_temprano?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Sin Registro Salida</div>
        <div class="stats-number warning"><?=$dias_sin_salida?></div>
      </div>
      <div class="stats-card">
        <div class="stats-label">Promedio Horas/Día</div>
        <div class="stats-number primary"><?=number_format($promedio_horas, 1)?></div>
      </div>
    </div>
  </div>

  <!-- Barra de herramientas superior -->
  <div class="toolbar-section">

      <form method="GET" action="" class="filter-form">
        <input type="hidden" name="id" value="<?=$id_empleado?>">
        <!-- Filtro por Mes -->
        <div class="filter-group">
          <label class="filter-label">Mes</label>
          <select class="filter-select" name="mes" onchange="this.form.submit()">
            <?php
            // Generar opciones de los últimos 12 meses
            for ($i = 11; $i >= 0; $i--) {
              $fecha_option = date('Y-m', strtotime("-$i months"));
              $fecha_texto = date('F Y', strtotime("-$i months"));
              $selected = ($mes_actual == $fecha_option) ? 'selected' : '';
              
              // Traducir nombres de meses
              $meses_es = [
                'January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo',
                'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
                'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre',
                'October' => 'Octubre', 'November' => 'Noviembre', 'December' => 'Diciembre'
              ];
              
              foreach ($meses_es as $en => $es) {
                $fecha_texto = str_replace($en, $es, $fecha_texto);
              }
              
              echo "<option value='$fecha_option' $selected>$fecha_texto</option>";
            }
            ?>
          </select>
        </div>

        <!-- Filtro Fecha Inicio -->
        <div class="filter-group">
          <label class="filter-label">Fecha Inicio</label>
          <div class="date-filter-wrapper">
            <input type="date" id="fechaInicioFilter" class="filter-select" name="fecha_inicio" value="<?=$fecha_inicio?>">
            <span class="material-symbols-outlined date-icon">calendar_month</span>
          </div>
        </div>

        <!-- Filtro Fecha Fin -->
        <div class="filter-group">
          <label class="filter-label">Fecha Fin</label>
          <div class="date-filter-wrapper">
            <input type="date" id="fechaFinFilter" class="filter-select" name="fecha_fin" value="<?=$fecha_fin?>">
            <span class="material-symbols-outlined date-icon">calendar_month</span>
          </div>
        </div>
      </form>
  </div>

  <?php
  // Obtener registros de asistencia
  $asistencia_query = $conexion->prepare("
    SELECT * FROM asistencia 
    WHERE id_empleado = ? 
    AND DATE(entrada) BETWEEN ? AND ?
    ORDER BY entrada DESC
  ");
  $asistencia_query->bind_param("iss", $id_empleado, $fecha_inicio, $fecha_fin);
  $asistencia_query->execute();
  $asistencias = $asistencia_query->get_result();

  // Calcular estadísticas (las variables ya están inicializadas arriba)

  $registros_array = [];
  while ($registro = $asistencias->fetch_object()) {
    $registros_array[] = $registro;
    $total_dias++;
    
    if ($empleado->hora_entrada && $registro->entrada) {
      $hora_entrada_esperada = strtotime($empleado->hora_entrada);
      $hora_entrada_real = strtotime(date('H:i:s', strtotime($registro->entrada)));
      
      if ($hora_entrada_real > $hora_entrada_esperada + 300) { // 5 minutos de tolerancia
        $llegadas_tarde++;
      }
    }
    
    if ($registro->salida) {
      $horas_trabajadas = (strtotime($registro->salida) - strtotime($registro->entrada)) / 3600;
      $total_horas += $horas_trabajadas;
      $dias_completos++;
      
      if ($empleado->hora_salida) {
        $hora_salida_esperada = strtotime($empleado->hora_salida);
        $hora_salida_real = strtotime(date('H:i:s', strtotime($registro->salida)));
        
        if ($hora_salida_real < $hora_salida_esperada - 300) { // 5 minutos de tolerancia
          $salidas_temprano++;
        }
      }
    } else {
      $dias_sin_salida++;
    }
  }

  $promedio_horas = $dias_completos > 0 ? $total_horas / $dias_completos : 0;
  ?>

  <!-- Controles -->
  <div class="toolbar-section">
      <div class="filter-actions">
        <a href="empleado.php" class="btn-modern btn-volver">
          <span class="material-icons">arrow_back</span> Volver al Listado
        </a>
        <button type="button" class="btn-modern btn-exportar" onclick="exportarAsistencia()">
          <span class="material-icons">file_download</span> Exportar Excel
        </button>
        <button type="button" class="btn-modern btn-pdf" onclick="generarReporte()">
          <span class="material-icons">picture_as_pdf</span> Generar PDF
        </button>
      </div>
  </div>

  <!-- Tabla de Asistencias -->
  <div class="toolbar-section">
    <div class="table-responsive">
      <table class="table table-bordered table-hover w-100" id="tablaAsistencia">
        <thead class="table-dark">
          <tr>
            <th scope="col" class="text-center">Fecha</th>
            <th scope="col" class="text-center">Día</th>
            <th scope="col" class="text-center">Entrada</th>
            <th scope="col" class="text-center">Salida</th>
            <th scope="col" class="text-center">Horas Trabajadas</th>
            <th scope="col" class="text-center">Estado</th>
            <th scope="col" class="text-center">Observaciones</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if (empty($registros_array)) {
            echo "<tr><td colspan='7' class='text-center text-muted py-4'>No hay registros de asistencia en el período seleccionado</td></tr>";
          } else {
            foreach ($registros_array as $registro) {
              $fecha_registro = date('Y-m-d', strtotime($registro->entrada));
              $dia_semana = date('l', strtotime($registro->entrada));
              
              // Traducir día de la semana
              $dias_es = [
                'Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles',
                'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'
              ];
              $dia_semana_es = $dias_es[$dia_semana] ?? $dia_semana;
              
              // Calcular estado del registro
              $estado_clase = '';
              $estado_texto = '';
              $observaciones = [];
              
              // Verificar llegada tarde
              $llegada_tarde = false;
              if ($empleado->hora_entrada && $registro->entrada) {
                $hora_entrada_esperada = strtotime($empleado->hora_entrada);
                $hora_entrada_real = strtotime(date('H:i:s', strtotime($registro->entrada)));
                $diferencia_entrada = ($hora_entrada_real - $hora_entrada_esperada) / 60; // en minutos
                
                if ($diferencia_entrada > 5) {
                  $llegada_tarde = true;
                  $observaciones[] = "Llegada tarde (" . number_format($diferencia_entrada, 0) . " min)";
                }
              }
              
              // Verificar salida temprana
              $salida_temprana = false;
              if ($empleado->hora_salida && $registro->salida) {
                $hora_salida_esperada = strtotime($empleado->hora_salida);
                $hora_salida_real = strtotime(date('H:i:s', strtotime($registro->salida)));
                $diferencia_salida = ($hora_salida_esperada - $hora_salida_real) / 60; // en minutos
                
                if ($diferencia_salida > 5) {
                  $salida_temprana = true;
                  $observaciones[] = "Salida temprana (" . number_format($diferencia_salida, 0) . " min)";
                }
              }
              
              // Determinar clase CSS y estado
              if (!$registro->salida) {
                $estado_clase = 'table-warning';
                $estado_texto = '<span class="badge bg-warning">Sin Salida</span>';
                $observaciones[] = "Falta registro de salida";
              } elseif ($llegada_tarde || $salida_temprana) {
                $estado_clase = $llegada_tarde ? 'late-entry' : 'early-exit';
                $estado_texto = '<span class="badge bg-warning">Irregular</span>';
              } else {
                $estado_clase = 'perfect-attendance';
                $estado_texto = '<span class="badge bg-success">Completo</span>';
              }
              
              // Calcular horas trabajadas
              $horas_trabajadas = '';
              if ($registro->salida) {
                $segundos_trabajados = strtotime($registro->salida) - strtotime($registro->entrada);
                $horas = floor($segundos_trabajados / 3600);
                $minutos = floor(($segundos_trabajados % 3600) / 60);
                $horas_trabajadas = "{$horas}h {$minutos}m";
              } else {
                $horas_trabajadas = '<span class="text-muted">--</span>';
              }
              
              echo "<tr class='{$estado_clase}'>";
              echo "<td class='text-center'><strong>" . date('d/m/Y', strtotime($registro->entrada)) . "</strong></td>";
              echo "<td class='text-center'>{$dia_semana_es}</td>";
              echo "<td class='text-center time-display'>" . date('H:i:s', strtotime($registro->entrada)) . "</td>";
              echo "<td class='text-center time-display'>" . ($registro->salida ? date('H:i:s', strtotime($registro->salida)) : '<span class="text-muted">--</span>') . "</td>";
              echo "<td class='text-center'><strong>{$horas_trabajadas}</strong></td>";
              echo "<td class='text-center'>{$estado_texto}</td>";
              echo "<td class='text-center'>";
              if (empty($observaciones)) {
                echo '<span class="text-muted">Normal</span>';
              } else {
                echo '<small>' . implode('<br>', $observaciones) . '</small>';
              }
              echo "</td>";
              echo "</tr>";
            }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Resumen del período -->
  <?php if (!empty($registros_array)): ?>
  <div class="toolbar-section">
    <div class="card card-rbl">
      <div class="card-header" style="background-color: var(--rbl-secondary); color: white;">
        <h6 class="mb-0"><i class="fa-solid fa-chart-line me-2"></i>Resumen del Período</h6>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3">
            <h6>Total de Horas Trabajadas</h6>
            <h4 style="color: var(--rbl-primary);"><?=number_format($total_horas, 1)?> horas</h4>
          </div>
          <div class="col-md-3">
            <h6>Porcentaje de Asistencia Completa</h6>
            <h4 style="color: var(--rbl-success);">
              <?=$total_dias > 0 ? number_format(($dias_completos / $total_dias) * 100, 1) : 0?>%
            </h4>
          </div>
          <div class="col-md-3">
            <h6>Porcentaje de Puntualidad</h6>
            <h4 style="color: var(--rbl-info);">
              <?=$total_dias > 0 ? number_format((($total_dias - $llegadas_tarde) / $total_dias) * 100, 1) : 0?>%
            </h4>
          </div>
          <div class="col-md-3">
            <h6>Días Laborales</h6>
            <h4 style="color: var(--rbl-secondary);"><?=$total_dias?> días</h4>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

</div>
<!-- fin del contenido principal -->

<script>
$(document).ready(function() {
  // Inicializar DataTable
  if ($.fn.DataTable.isDataTable('#tablaAsistencia')) {
    $('#tablaAsistencia').DataTable().destroy();
  }
  
  $('#tablaAsistencia').DataTable({
    "language": {
      "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
    },
    "responsive": true,
    "pageLength": 25,
    "order": [[ 0, "desc" ]],
    "columnDefs": [
      {
        "targets": [0, 1, 2, 3, 4, 5, 6],
        "className": "text-center"
      }
    ]
  });
});

function exportarAsistencia() {
  let empleadoId = <?=$id_empleado?>;
  let fechaInicio = '<?=$fecha_inicio?>';
  let fechaFin = '<?=$fecha_fin?>';
  
  window.open(`exportar_asistencia.php?id=${empleadoId}&fecha_inicio=${fechaInicio}&fecha_fin=${fechaFin}`, '_blank');
}

function generarReporte() {
  let empleadoId = <?=$id_empleado?>;
  let fechaInicio = '<?=$fecha_inicio?>';
  let fechaFin = '<?=$fecha_fin?>';
  
  window.open(`reporte_asistencia_pdf.php?id=${empleadoId}&fecha_inicio=${fechaInicio}&fecha_fin=${fechaFin}`, '_blank');
}

// Función para aplicar filtros automáticamente
function aplicarFiltros() {
  const form = document.querySelector('.filter-form');
  const formData = new FormData(form);
  const params = new URLSearchParams();
  
  // Agregar todos los parámetros del formulario
  for (let [key, value] of formData.entries()) {
    params.append(key, value);
  }
  
  // Redirigir con los nuevos parámetros
  window.location.href = `ver_asistencia.php?${params.toString()}`;
}

// Funcionalidad de filtros con estilo
document.addEventListener('DOMContentLoaded', function() {
  // Evento para filtro por fecha inicio
  const fechaInicioInput = document.getElementById('fechaInicioFilter');
  if (fechaInicioInput) {
    fechaInicioInput.addEventListener('change', function() {
      aplicarFiltros();
    });
  }
  
  // Evento para filtro por fecha fin
  const fechaFinInput = document.getElementById('fechaFinFilter');
  if (fechaFinInput) {
    fechaFinInput.addEventListener('change', function() {
      aplicarFiltros();
    });
  }

  // Función para abrir el calendario (fecha inicio)
  function openDatePickerInicio() {
    const dateInput = document.getElementById('fechaInicioFilter');
    if (!dateInput) return;
    
    // Método 1: showPicker() (navegadores modernos)
    if (typeof dateInput.showPicker === 'function') {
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
  }

  // Función para abrir el calendario (fecha fin)
  function openDatePickerFin() {
    const dateInput = document.getElementById('fechaFinFilter');
    if (!dateInput) return;
    
    // Método 1: showPicker() (navegadores modernos)
    if (typeof dateInput.showPicker === 'function') {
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
  }

  // Hacer que todo el contenedor de fecha inicio sea clickeable
  const fechaInicioWrapper = document.querySelector('.date-filter-wrapper:first-of-type');
  if (fechaInicioWrapper) {
    fechaInicioWrapper.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      openDatePickerInicio();
    });
  }

  // Hacer que todo el contenedor de fecha fin sea clickeable
  const fechaFinWrapper = document.querySelector('.date-filter-wrapper:last-of-type');
  if (fechaFinWrapper) {
    fechaFinWrapper.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      openDatePickerFin();
    });
  }
  
  // Evento para el icono de calendario Google Material Icons (fecha inicio)
  const fechaInicioIcon = document.querySelector('.date-filter-wrapper:first-of-type .date-icon');
  if (fechaInicioIcon) {
    fechaInicioIcon.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const dateInput = document.getElementById('fechaInicioFilter');
      if (dateInput && typeof dateInput.showPicker === 'function') {
        dateInput.showPicker();
      } else {
        dateInput.focus();
        dateInput.click();
      }
    });
  }

  // Evento para el icono de calendario Google Material Icons (fecha fin)
  const fechaFinIcon = document.querySelector('.date-filter-wrapper:last-of-type .date-icon');
  if (fechaFinIcon) {
    fechaFinIcon.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const dateInput = document.getElementById('fechaFinFilter');
      if (dateInput && typeof dateInput.showPicker === 'function') {
        dateInput.showPicker();
      } else {
        dateInput.focus();
        dateInput.click();
      }
    });
  }
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>