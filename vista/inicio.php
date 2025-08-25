<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}
?>

<style>
  ul li:nth-child(1).activo {
    background: rgb(11, 150, 214) !important;
  }
  
  /* Estilos para indicadores de estado */
  .estado-completa {
    background-color: #d4edda !important;
    color: #155724;
  }
  
  .estado-curso {
    background-color: #fff3cd !important;
    color: #856404;
  }
  
  .estado-tardanza {
    background-color: #f8d7da !important;
    color: #721c24;
  }
  
  .estado-temprana {
    background-color: #e2e3e5 !important;
    color: #383d41;
  }
  
  .badge-estado {
    font-size: 0.75em;
    padding: 0.25em 0.5em;
  }
  
  .horas-trabajadas {
    font-weight: bold;
    color: #007bff;
  }
  
  .btn-sm {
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

  <h4 class="text-center text-secondary">CONTROL DE ASISTENCIA DE PERSONAL</h4>

  <?php
  include '../modelo/conexion.php';
  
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
    <table class="table table-bordered table-hover w-100" id="example">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">ID</th>
          <th scope="col">EMPLEADO</th>
          <th scope="col" class="text-center">DNI</th>
          <th scope="col">CARGO</th>
          <th scope="col" class="text-center">FECHA</th>
          <th scope="col" class="text-center">TURNO</th>
          <th scope="col" class="text-center">ENTRADA</th>
          <th scope="col" class="text-center">SALIDA</th>
          <th scope="col" class="text-center">HORAS</th>
          <th scope="col" class="text-center">ESTADO</th>
          <th scope="col" class="text-center">ACCIÓN</th>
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
              <span class="badge badge-estado <?= $claseEstado ?>">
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

  <!-- Resumen estadístico opcional -->
  <div class="row mt-4">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">Resumen del Día</h5>
        </div>
        <div class="card-body">
          <?php
          // Consulta para estadísticas del día actual
          $hoy = date('Y-m-d');
          $estadisticas = $conexion->query("SELECT
            COUNT(*) as total_registros,
            SUM(CASE WHEN salida IS NULL THEN 1 ELSE 0 END) as en_curso,
            SUM(CASE WHEN TIME(entrada) > (SELECT hora_entrada FROM horario WHERE id_horario = empleado.id_horario) THEN 1 ELSE 0 END) as tardanzas
            FROM asistencia 
            INNER JOIN empleado ON asistencia.id_empleado = empleado.id_empleado
            WHERE DATE(entrada) = '$hoy'");
          
          if($stats = $estadisticas->fetch_object()):
          ?>
            <div class="row">
              <div class="col-md-3">
                <div class="text-center">
                  <h4 class="text-primary"><?= $stats->total_registros ?></h4>
                  <small>Total Registros Hoy</small>
                </div>
              </div>
              <div class="col-md-3">
                <div class="text-center">
                  <h4 class="text-warning"><?= $stats->en_curso ?></h4>
                  <small>Personal en Turno</small>
                </div>
              </div>
              <div class="col-md-3">
                <div class="text-center">
                  <h4 class="text-danger"><?= $stats->tardanzas ?></h4>
                  <small>Tardanzas Hoy</small>
                </div>
              </div>
              <div class="col-md-3">
                <div class="text-center">
                  <h4 class="text-success"><?= ($stats->total_registros - $stats->tardanzas) ?></h4>
                  <small>Puntuales</small>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>