<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}
?>

<style>
  :root {
    --yellow-accent: #FFC107;
    --green-success: #28a745;
    --orange-warning: #fd7e14;
    --red-danger:rgba(220, 53, 70, 0.51);
    --gray-light: #f8f9fa;
    --gray-medium: #6c757d;
    --gray-dark: #343a40;
    --black: #000000;
    --white: #ffffff;
  }

  /* Activo en sidebar */
  ul li:nth-child(1).activo {
    background: var(--yellow-accent) !important;
    color: var(--black) !important;
  }
  
  /* Estados de filas */
  .estado-completa, .estado-curso, .estado-tardanza, .estado-temprana {
    background: var(--white) !important;
    color: var(--gray-dark);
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

  .badge-estado-curso {
    background: #fff3e0;
    color: #f57c00;
    border: 1px solid #ffcc02;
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
  
  /* Horas trabajadas */
  .horas-trabajadas {
    font-weight: 600;
    color: var(--gray-dark);
    font-family: 'SF Mono', Monaco, 'Cascadia Code', 'Roboto Mono', Consolas, 'Courier New', monospace;
  }
  
  /* Botones pequeños */
  .btn-sm {
    padding: 0.4rem 0.6rem;
    font-size: 0.8rem;
    border-radius: 4px;
    margin: 0 1px;
    border: 1px solidrgb(82, 122, 163);
    background: var(--white);
    color: var(--gray-dark);
    transition: none;
  }

  .btn-sm:hover {
    background: var(--gray-light);
    border-color: #adb5bd;
  }

  /* Tabla */
  .table {
    border: none;
    border-radius: 0;
    overflow: hidden;
    background: var(--white);
    box-shadow: none;
  }

  .table thead th {
    background: var(--gray-light) !important;
    color: var(--gray-dark) !important;
    font-weight: 600;
    font-size: 0.875rem;
    border: none;
    border-bottom: 1px solid #dee2e6;
    padding: 12px 16px;
    text-align: center;
  }

  .table tbody tr {
    border-bottom: 1px solid #dee2e6;
    background: var(--white);
  }

  .table tbody tr:hover {
    background: var(--gray-light);
  }

  .table tbody td {
    padding: 12px 16px;
    vertical-align: middle;
    border: none;
    color: var(--gray-dark);
    font-size: 0.875rem;
  }

  /* Título */
  .page-title {
    color: var(--gray-dark);
    font-weight: 400;
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    text-align: center;
  }

  /* Tarjetas de estadísticas */
  .stats-card {
    background: var(--white);
    border: 1px solid #E0E0E0;
    border-radius: 8px;
    padding: 1.5rem;
    text-align: left;
    margin-bottom: 1rem;
    box-shadow: none;
  }

  .stats-number {
    font-size: 3rem;
    font-weight: 300;
    margin-bottom: 0.5rem;
    line-height: 1;
    margin-top: 0.5rem;
  }

  .stats-number.primary { color: var(--yellow-accent); }
  .stats-number.success { color: var(--green-success); }
  .stats-number.warning { color: var(--orange-warning); }
  .stats-number.danger { color: var(--red-danger); }

  .stats-label {
    color: #616161;
    font-weight: 500;
    font-size: 0.875rem;
    margin-bottom: 0;
  }

  /* Botones específicos */
  .btn-info { background: var(--black); border-color: var(--black); color: var(--white); }
  .btn-warning { background: var(--orange-warning); border-color: var(--orange-warning); color: var(--white); }
  .btn-secondary { background: var(--gray-medium); border-color: var(--gray-medium); color: var(--white); }
  .btn-danger { background: var(--red-danger); border-color: var(--red-danger); color: var(--white); }

  /* Responsive */
  @media (max-width: 768px) {
    .btn-sm { padding: 0.3rem 0.5rem; font-size: 0.75rem; }
    .stats-number { font-size: 2rem; }
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h1 class="page-title">Control de Asistencia</h1>

  <!-- Resumen del día -->
  <div class="row mb-4">
    <?php
    include '../modelo/conexion.php';
    
    // Consulta simplificada para estadísticas del día actual
    $hoy = date('Y-m-d');
    
    // Total de registros del día
    $total_query = $conexion->query("SELECT COUNT(*) as total FROM asistencia WHERE DATE(entrada) = '$hoy'");
    $total = $total_query->fetch_object()->total ?? 0;
    
    // Registros sin salida (en curso)
    $en_curso_query = $conexion->query("SELECT COUNT(*) as en_curso FROM asistencia WHERE DATE(entrada) = '$hoy' AND salida IS NULL");
    $en_curso = $en_curso_query->fetch_object()->en_curso ?? 0;
    
    // Tardanzas (simplificado)
    $tardanzas_query = $conexion->query("SELECT COUNT(*) as tardanzas FROM asistencia a 
      INNER JOIN empleado e ON a.id_empleado = e.id_empleado 
      INNER JOIN horario h ON e.id_horario = h.id_horario 
      WHERE DATE(a.entrada) = '$hoy' AND TIME(a.entrada) > h.hora_entrada");
    $tardanzas = $tardanzas_query->fetch_object()->tardanzas ?? 0;
    
    // Puntuales
    $puntuales = $total - $tardanzas;
    ?>
      <div class="col-md-3">
        <div class="stats-card">
          <div class="stats-label">Total Registros Hoy</div>
          <div class="stats-number primary"><?= $total ?></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card">
          <div class="stats-label">Personal en Turno</div>
          <div class="stats-number warning"><?= $en_curso ?></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card">
          <div class="stats-label">Tardanzas Hoy</div>
          <div class="stats-number danger"><?= $tardanzas ?></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card">
          <div class="stats-label">Puntuales</div>
          <div class="stats-number success"><?= $puntuales ?></div>
        </div>
      </div>
  </div>

  <?php
  // Consulta mejorada con datos adicionales
  $sql = $conexion->query("SELECT
    asistencia.id_asistencia,
    asistencia.entrada,
    asistencia.salida,
    DATE(asistencia.entrada) as fecha_asistencia,
    empleado.nombre as 'nombre_empleado',
    empleado.apellido,
    empleado.dni,
    cargo.nombre as 'nombre_cargo',
    horario.descripcion as 'turno',
    horario.hora_entrada as 'hora_entrada_programada',
    horario.hora_salida as 'hora_salida_programada',
    -- Calcular horas trabajadas
    CASE 
      WHEN asistencia.salida IS NOT NULL 
      THEN TIMEDIFF(asistencia.salida, asistencia.entrada)
      ELSE NULL 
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
    END as 'minutos_tardanza'
    FROM asistencia
    INNER JOIN empleado ON asistencia.id_empleado = empleado.id_empleado
    INNER JOIN cargo ON empleado.cargo = cargo.id_cargo
    LEFT JOIN horario ON empleado.id_horario = horario.id_horario
    ORDER BY asistencia.entrada DESC");
  ?>

  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">Id</th>
          <th scope="col" class="text-center">Empleado</th>
          <th scope="col" class="text-center">Dni</th>
          <th scope="col" class="text-center">Cargo</th>
          <th scope="col" class="text-center">Fecha</th>
          <th scope="col" class="text-center">Turno</th>
          <th scope="col" class="text-center">Entrada</th>
          <th scope="col" class="text-center">Salida</th>
          <th scope="col" class="text-center">Horas</th>
          <th scope="col" class="text-center">Estado</th>
          <th scope="col" class="text-center">Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php
        while ($datos = $sql->fetch_object()) { 
          // Determinar clase CSS según el estado
          $claseEstado = '';
          $iconoEstado = '';
          switch($datos->estado) {
            case 'Completa':
              $claseEstado = 'estado-completa';
              $iconoEstado = '<i class="fa-solid fa-check-circle"></i>';
              break;
            case 'En curso':
              $claseEstado = 'estado-curso';
              $iconoEstado = '<i class="fa-solid fa-clock"></i>';
              break;
            case 'Tardanza':
              $claseEstado = 'estado-tardanza';
              $iconoEstado = '<i class="fa-solid fa-exclamation-triangle"></i>';
              break;
            case 'Salida temprana':
              $claseEstado = 'estado-temprana';
              $iconoEstado = '<i class="fa-solid fa-arrow-left"></i>';
              break;
            default:
              $iconoEstado = '<i class="fa-solid fa-question"></i>';
          }
        ?>
          <tr class="<?= $claseEstado ?>">
            <td class="text-center"><?= $datos->id_asistencia ?></td>
            <td><?= ucwords(strtolower($datos->nombre_empleado . " " . $datos->apellido)) ?></td>
            <td class="text-center"><?= $datos->dni ?></td>
            <td><?= ucwords(strtolower($datos->nombre_cargo)) ?></td>
            <td class="text-center"><?= date('d/m/Y', strtotime($datos->fecha_asistencia)) ?></td>
            <td class="text-center">
              <?= $datos->turno ? $datos->turno : 'Sin asignar' ?>
              <?php if($datos->turno): ?>
                <br><small class="text-muted">
                  <?= date('H:i', strtotime($datos->hora_entrada_programada)) ?> - 
                  <?= date('H:i', strtotime($datos->hora_salida_programada)) ?>
                </small>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?= date('H:i', strtotime($datos->entrada)) ?>
              <?php if($datos->minutos_tardanza > 0): ?>
                <br><small class="text-danger">
                  <i class="fa-solid fa-clock"></i> +<?= $datos->minutos_tardanza ?> min
                </small>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?= $datos->salida ? date('H:i', strtotime($datos->salida)) : '<span class="text-warning">Pendiente</span>' ?>
            </td>
            <td class="text-center horas-trabajadas">
              <?php 
              if($datos->horas_trabajadas) {
                // Convertir tiempo a horas y minutos legibles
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
                  $iconoEstado = '<i class="fa-solid fa-check"></i>';
                  break;
                case 'En curso':
                  $badgeClass = 'badge-estado-curso';
                  $iconoEstado = '<i class="fa-solid fa-clock"></i>';
                  break;
                case 'Tardanza':
                  $badgeClass = 'badge-estado-tardanza';
                  $iconoEstado = '<i class="fa-solid fa-exclamation-triangle"></i>';
                  break;
                case 'Salida temprana':
                  $badgeClass = 'badge-estado-temprana';
                  $iconoEstado = '<i class="fa-solid fa-arrow-left"></i>';
                  break;
              }
              ?>
              <span class="badge-modern <?= $badgeClass ?>">
                <?= $iconoEstado ?> <?= $datos->estado ?>
              </span>
            </td>
            <td class="text-center">
              <!-- Botón para ver detalles -->
              <a href="detalle_asistencia.php?id=<?= $datos->id_asistencia ?>" 
                 class="btn btn-info btn-sm" 
                 title="Ver detalles">
                <i class="fa-solid fa-eye"></i>
              </a>
              
              <!-- Botón para justificar (solo si hay tardanza o problema) -->
              <?php if($datos->estado == 'Tardanza' || $datos->estado == 'Salida temprana'): ?>
                <a href="justificar_asistencia.php?id=<?= $datos->id_asistencia ?>" 
                   class="btn btn-warning btn-sm" 
                   title="Justificar">
                  <i class="fa-solid fa-file-text"></i>
                </a>
              <?php endif; ?>
              
              <!-- Botón de edición (solo para administradores) -->
              <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                <a href="editar_asistencia.php?id=<?= $datos->id_asistencia ?>" 
                   class="btn btn-secondary btn-sm" 
                   title="Editar (solo correcciones)">
                  <i class="fa-solid fa-edit"></i>
                </a>
              <?php endif; ?>
            </td>
          </tr>
        <?php }
        ?>
      </tbody>
    </table>
  </div>

</div>
<!-- fin del contenido principal -->

<!-- Scripts específicos para esta página -->
<script>
// Scripts específicos para la página de inicio (si se necesitan en el futuro)
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>