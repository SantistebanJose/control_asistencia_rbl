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

<style>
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
    border-bottom: 3px solid var(--rbl-primary);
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
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center page-title">
    <i class="fa-solid fa-calendar-check me-2"></i>
    HISTORIAL DE ASISTENCIA - RBL CONSTRUCTORA
  </h4>

  <!-- Información del Empleado -->
  <div class="empleado-info">
    <div class="row align-items-center">
      <div class="col-md-2 text-center">
        <div class="avatar-initial rounded-circle bg-white" 
             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; color: var(--rbl-secondary);">
          <?=strtoupper(substr($empleado->nombre, 0, 1) . substr($empleado->apellido, 0, 1))?>
        </div>
      </div>
      <div class="col-md-10">
        <h3 class="mb-1"><?=ucwords(strtolower($empleado->nombre . ' ' . $empleado->apellido))?></h3>
        <div class="row">
          <div class="col-md-6">
            <p class="mb-1"><strong>DNI:</strong> <?=$empleado->dni?></p>
            <p class="mb-1"><strong>Cargo:</strong> <?=ucwords($empleado->cargo_nombre)?></p>
          </div>
          <div class="col-md-6">
            <?php if ($empleado->horario_desc): ?>
              <p class="mb-1"><strong>Horario:</strong> <?=$empleado->horario_desc?></p>
              <p class="mb-1"><strong>Entrada:</strong> <?=date('H:i', strtotime($empleado->hora_entrada))?> - <strong>Salida:</strong> <?=date('H:i', strtotime($empleado->hora_salida))?></p>
            <?php else: ?>
              <p class="mb-1 text-warning"><strong>Sin horario asignado</strong></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtros -->
  <div class="card card-rbl mb-4">
    <div class="card-header" style="background-color: var(--rbl-secondary); color: white;">
      <h6 class="mb-0"><i class="fa-solid fa-filter me-2"></i>Filtros de Búsqueda</h6>
    </div>
    <div class="card-body">
      <form method="GET" action="">
        <input type="hidden" name="id" value="<?=$id_empleado?>">
        <div class="row">
          <div class="col-md-3">
            <label class="form-label">Mes</label>
            <select class="form-select" name="mes" onchange="this.form.submit()">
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
          <div class="col-md-3">
            <label class="form-label">Fecha Inicio</label>
            <input type="date" class="form-control" name="fecha_inicio" value="<?=$fecha_inicio?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Fin</label>
            <input type="date" class="form-control" name="fecha_fin" value="<?=$fecha_fin?>">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-rbl-primary me-2">
              <i class="fa-solid fa-search"></i> Buscar
            </button>
            <a href="ver_asistencia.php?id=<?=$id_empleado?>" class="btn btn-outline-secondary">
              <i class="fa-solid fa-refresh"></i> Limpiar
            </a>
          </div>
        </div>
      </form>
    </div>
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

  // Calcular estadísticas
  $total_dias = 0;
  $dias_completos = 0;
  $llegadas_tarde = 0;
  $salidas_temprano = 0;
  $total_horas = 0;
  $dias_sin_salida = 0;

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

  <!-- Estadísticas -->
  <div class="row mb-4">
    <div class="col-md-2">
      <div class="stat-card">
        <i class="fa-solid fa-calendar-days fa-2x text-primary mb-2"></i>
        <h4 style="color: var(--rbl-secondary);"><?=$total_dias?></h4>
        <small class="text-muted">Total Días</small>
      </div>
    </div>
    <div class="col-md-2">
      <div class="stat-card">
        <i class="fa-solid fa-check-circle fa-2x text-success mb-2"></i>
        <h4 style="color: var(--rbl-secondary);"><?=$dias_completos?></h4>
        <small class="text-muted">Días Completos</small>
      </div>
    </div>
    <div class="col-md-2">
      <div class="stat-card">
        <i class="fa-solid fa-clock fa-2x text-warning mb-2"></i>
        <h4 style="color: var(--rbl-secondary);"><?=$llegadas_tarde?></h4>
        <small class="text-muted">Llegadas Tarde</small>
      </div>
    </div>
    <div class="col-md-2">
      <div class="stat-card">
        <i class="fa-solid fa-door-open fa-2x text-danger mb-2"></i>
        <h4 style="color: var(--rbl-secondary);"><?=$salidas_temprano?></h4>
        <small class="text-muted">Salidas Tempranas</small>
      </div>
    </div>
    <div class="col-md-2">
      <div class="stat-card">
        <i class="fa-solid fa-exclamation-triangle fa-2x text-warning mb-2"></i>
        <h4 style="color: var(--rbl-secondary);"><?=$dias_sin_salida?></h4>
        <small class="text-muted">Sin Registro Salida</small>
      </div>
    </div>
    <div class="col-md-2">
      <div class="stat-card">
        <i class="fa-solid fa-business-time fa-2x text-info mb-2"></i>
        <h4 style="color: var(--rbl-secondary);"><?=number_format($promedio_horas, 1)?></h4>
        <small class="text-muted">Promedio Horas/Día</small>
      </div>
    </div>
  </div>

  <!-- Controles -->
  <div class="row mb-3">
    <div class="col-md-6">
      <a href="empleado.php" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver al Listado
      </a>
    </div>
    <div class="col-md-6 text-end">
      <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-success btn-sm" onclick="exportarAsistencia()">
          <i class="fa-solid fa-file-excel"></i> Exportar Excel
        </button>
        <button type="button" class="btn btn-outline-danger btn-sm" onclick="generarReporte()">
          <i class="fa-solid fa-file-pdf"></i> Generar PDF
        </button>
      </div>
    </div>
  </div>

  <!-- Tabla de Asistencias -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="tablaAsistencia">
      <thead class="table-rbl">
        <tr>
          <th scope="col" class="text-center">FECHA</th>
          <th scope="col" class="text-center">DÍA</th>
          <th scope="col" class="text-center">ENTRADA</th>
          <th scope="col" class="text-center">SALIDA</th>
          <th scope="col" class="text-center">HORAS TRABAJADAS</th>
          <th scope="col" class="text-center">ESTADO</th>
          <th scope="col" class="text-center">OBSERVACIONES</th>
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

  <!-- Resumen del período -->
  <?php if (!empty($registros_array)): ?>
  <div class="card card-rbl mt-4">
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
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>