<?php
// Archivo: eliminar_empleado.php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
  exit;
}

// Verificar que se recibió el ID y la confirmación
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header('location:empleado.php?error=id_invalido');
  exit;
}

$id_empleado = intval($_GET['id']);
include '../modelo/conexion.php';

// Obtener información del empleado antes de eliminar
$empleado_query = $conexion->prepare("
  SELECT e.*, c.nombre as cargo_nombre 
  FROM empleado e 
  LEFT JOIN cargo c ON e.cargo = c.id_cargo
  WHERE e.id_empleado = ?
");
$empleado_query->bind_param("i", $id_empleado);
$empleado_query->execute();
$empleado = $empleado_query->get_result()->fetch_object();

if (!$empleado) {
  header('location:empleado.php?error=empleado_no_encontrado');
  exit;
}

// Si se confirma la eliminación
if (isset($_POST['confirmar_eliminacion']) && $_POST['confirmar_eliminacion'] === 'SI') {
  
  // Verificar nuevamente si tiene registros de asistencia
  $check_asistencia = $conexion->prepare("SELECT COUNT(*) as count FROM asistencia WHERE id_empleado = ?");
  $check_asistencia->bind_param("i", $id_empleado);
  $check_asistencia->execute();
  $result_asistencia = $check_asistencia->get_result()->fetch_object();
  
  // Verificar si tiene justificaciones
  $check_justificaciones = $conexion->prepare("SELECT COUNT(*) as count FROM justificacion WHERE id_empleado = ?");
  $check_justificaciones->bind_param("i", $id_empleado);
  $check_justificaciones->execute();
  $result_justificaciones = $check_justificaciones->get_result()->fetch_object();
  
  $forzar_eliminacion = isset($_POST['forzar_eliminacion']) && $_POST['forzar_eliminacion'] === '1';
  
  if (($result_asistencia->count > 0 || $result_justificaciones->count > 0) && !$forzar_eliminacion) {
    $mensaje_error = "El empleado tiene registros asociados:";
    if ($result_asistencia->count > 0) {
      $mensaje_error .= "<br>• {$result_asistencia->count} registros de asistencia";
    }
    if ($result_justificaciones->count > 0) {
      $mensaje_error .= "<br>• {$result_justificaciones->count} justificaciones";
    }
    $mensaje_error .= "<br><br>¿Desea eliminar el empleado y todos sus registros asociados?";
    $mostrar_forzar = true;
  } else {
    // Iniciar transacción
    $conexion->autocommit(false);
    
    try {
      // Si se fuerza la eliminación, eliminar registros relacionados primero
      if ($forzar_eliminacion) {
        // Eliminar registros de asistencia
        $stmt_asistencia = $conexion->prepare("DELETE FROM asistencia WHERE id_empleado = ?");
        $stmt_asistencia->bind_param("i", $id_empleado);
        $stmt_asistencia->execute();
        
        // Eliminar justificaciones
        $stmt_justificaciones = $conexion->prepare("DELETE FROM justificacion WHERE id_empleado = ?");
        $stmt_justificaciones->bind_param("i", $id_empleado);
        $stmt_justificaciones->execute();
      }
      
      // Eliminar empleado
      $stmt_empleado = $conexion->prepare("DELETE FROM empleado WHERE id_empleado = ?");
      $stmt_empleado->bind_param("i", $id_empleado);
      
      if ($stmt_empleado->execute()) {
        $conexion->commit();
        
        // Registrar la acción en un log (opcional)
        $log_message = "Empleado eliminado: {$empleado->nombre} {$empleado->apellido} (ID: {$id_empleado}) por usuario: {$_SESSION['nombre']} {$_SESSION['apellido']}";
        error_log($log_message, 3, '../logs/eliminaciones.log');
        
        header('location:empleado.php?success=empleado_eliminado&nombre=' . urlencode($empleado->nombre . ' ' . $empleado->apellido));
        exit;
      } else {
        throw new Exception("Error al eliminar el empleado");
      }
      
    } catch (Exception $e) {
      $conexion->rollback();
      $mensaje_error = "Error al eliminar el empleado: " . $e->getMessage();
    }
    
    $conexion->autocommit(true);
  }
}
?>

<style>
  :root {
    --rbl-primary: #FFC107;
    --rbl-secondary: #424242;
    --rbl-danger: #F44336;
  }

  ul li:nth-child(3).activo{
    background: var(--rbl-primary) !important;
    color: var(--rbl-secondary) !important;
  }

  .card-danger {
    border-left: 4px solid var(--rbl-danger);
    box-shadow: 0 2px 4px rgba(244, 67, 54, 0.1);
  }

  .empleado-info {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 20px;
    border-left: 4px solid var(--rbl-primary);
  }

  .warning-box {
    background: #fff3cd;
    border: 1px solid #ffecb5;
    border-radius: 8px;
    padding: 15px;
    margin: 15px 0;
  }

  .danger-box {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    border-radius: 8px;
    padding: 15px;
    margin: 15px 0;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center" style="color: var(--rbl-danger); border-bottom: 3px solid var(--rbl-danger); padding-bottom: 10px; margin-bottom: 30px;">
    <i class="fa-solid fa-user-minus me-2"></i>
    ELIMINAR EMPLEADO - RBL CONSTRUCTORA
  </h4>

  <?php if (isset($mensaje_error)): ?>
    <div class="alert alert-danger" role="alert">
      <i class="fa-solid fa-exclamation-triangle me-2"></i>
      <?= $mensaje_error ?>
    </div>
  <?php endif; ?>

  <div class="row justify-content-center">
    <div class="col-md-8">
      
      <!-- Información del empleado a eliminar -->
      <div class="empleado-info mb-4">
        <div class="row align-items-center">
          <div class="col-md-2 text-center">
            <div class="avatar-initial rounded-circle" 
                 style="background: var(--rbl-primary); color: var(--rbl-secondary); width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold;">
              <?=strtoupper(substr($empleado->nombre, 0, 1) . substr($empleado->apellido, 0, 1))?>
            </div>
          </div>
          <div class="col-md-10">
            <h3 style="color: var(--rbl-secondary);"><?=ucwords(strtolower($empleado->nombre . ' ' . $empleado->apellido))?></h3>
            <div class="row">
              <div class="col-md-6">
                <p class="mb-1"><strong>ID:</strong> <?=$empleado->id_empleado?></p>
                <p class="mb-1"><strong>DNI:</strong> <?=$empleado->dni?></p>
                <p class="mb-1"><strong>Cargo:</strong> <?=ucwords($empleado->cargo_nombre ?? 'Sin cargo')?></p>
              </div>
              <div class="col-md-6">
                <?php if ($empleado->correo): ?>
                  <p class="mb-1"><strong>Email:</strong> <?=$empleado->correo?></p>
                <?php endif; ?>
                <?php if ($empleado->telefono): ?>
                  <p class="mb-1"><strong>Teléfono:</strong> <?=$empleado->telefono?></p>
                <?php endif; ?>
                <?php if ($empleado->fecha_nacimiento): ?>
                  <p class="mb-1"><strong>Fecha de Nacimiento:</strong> <?=date('d/m/Y', strtotime($empleado->fecha_nacimiento))?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Verificar registros relacionados -->
      <?php
      $registros_relacionados = [];
      
      // Verificar asistencias
      $check_asistencia = $conexion->prepare("SELECT COUNT(*) as count FROM asistencia WHERE id_empleado = ?");
      $check_asistencia->bind_param("i", $id_empleado);
      $check_asistencia->execute();
      $asistencias_count = $check_asistencia->get_result()->fetch_object()->count;
      
      if ($asistencias_count > 0) {
        $registros_relacionados[] = "{$asistencias_count} registros de asistencia";
      }
      
      // Verificar justificaciones
      $check_justificaciones = $conexion->prepare("SELECT COUNT(*) as count FROM justificacion WHERE id_empleado = ?");
      $check_justificaciones->bind_param("i", $id_empleado);
      $check_justificaciones->execute();
      $justificaciones_count = $check_justificaciones->get_result()->fetch_object()->count;
      
      if ($justificaciones_count > 0) {
        $registros_relacionados[] = "{$justificaciones_count} justificaciones";
      }
      ?>

      <!-- Mostrar advertencias según los registros encontrados -->
      <?php if (!empty($registros_relacionados)): ?>
        <div class="danger-box">
          <h5 class="text-danger">
            <i class="fa-solid fa-exclamation-triangle me-2"></i>
            ¡ATENCIÓN! Este empleado tiene registros asociados
          </h5>
          <p class="mb-2">El empleado tiene los siguientes registros en el sistema:</p>
          <ul class="mb-3">
            <?php foreach ($registros_relacionados as $registro): ?>
              <li><?= $registro ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="text-danger mb-0">
            <strong>Al eliminar el empleado, también se eliminarán todos estos registros de forma permanente.</strong>
          </p>
        </div>
      <?php else: ?>
        <div class="warning-box">
          <h5 class="text-warning">
            <i class="fa-solid fa-info-circle me-2"></i>
            Confirmación de eliminación
          </h5>
          <p class="mb-0">Este empleado no tiene registros asociados y puede ser eliminado sin problemas.</p>
        </div>
      <?php endif; ?>

      <!-- Formulario de confirmación -->
      <div class="card card-danger">
        <div class="card-header bg-danger text-white">
          <h6 class="mb-0">
            <i class="fa-solid fa-trash me-2"></i>
            Confirmar Eliminación
          </h6>
        </div>
        <div class="card-body">
          <form method="POST" action="" id="formEliminar">
            
            <?php if (!empty($registros_relacionados) && !isset($mostrar_forzar)): ?>
              <!-- Primera confirmación: mostrar que tiene registros -->
              <div class="alert alert-warning">
                <p class="mb-3">
                  <strong>¿Está seguro de que desea eliminar este empleado?</strong>
                </p>
                <p class="mb-0">Esta acción eliminará el empleado y todos sus registros asociados de forma permanente.</p>
              </div>
              
              <div class="text-center">
                <button type="submit" name="confirmar_eliminacion" value="SI" class="btn btn-danger me-3">
                  <i class="fa-solid fa-exclamation-triangle me-2"></i>
                  Sí, eliminar empleado y todos sus registros
                </button>
                <a href="empleado.php" class="btn btn-secondary">
                  <i class="fa-solid fa-times me-2"></i>
                  Cancelar
                </a>
              </div>
              
            <?php elseif (isset($mostrar_forzar)): ?>
              <!-- Segunda confirmación: forzar eliminación -->
              <div class="alert alert-danger">
                <h6 class="text-danger">⚠️ CONFIRMACIÓN FINAL</h6>
                <p class="mb-3">
                  Está a punto de eliminar permanentemente:
                </p>
                <ul class="mb-3">
                  <li>Al empleado: <strong><?= $empleado->nombre . ' ' . $empleado->apellido ?></strong></li>
                  <?php if ($result_asistencia->count > 0): ?>
                    <li><?= $result_asistencia->count ?> registros de asistencia</li>
                  <?php endif; ?>
                  <?php if ($result_justificaciones->count > 0): ?>
                    <li><?= $result_justificaciones->count ?> justificaciones</li>
                  <?php endif; ?>
                </ul>
                <p class="text-danger mb-0">
                  <strong>Esta acción NO se puede deshacer.</strong>
                </p>
              </div>
              
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="confirmarAccion" required>
                <label class="form-check-label text-danger" for="confirmarAccion">
                  <strong>Entiendo que esta acción es irreversible y acepto eliminar todos los registros</strong>
                </label>
              </div>
              
              <div class="text-center">
                <button type="submit" name="confirmar_eliminacion" value="SI" class="btn btn-danger me-3" id="btnEliminarFinal" disabled>
                  <i class="fa-solid fa-trash me-2"></i>
                  ELIMINAR DEFINITIVAMENTE
                </button>
                <a href="empleado.php" class="btn btn-secondary">
                  <i class="fa-solid fa-times me-2"></i>
                  Cancelar
                </a>
                <input type="hidden" name="forzar_eliminacion" value="1">
              </div>
              
            <?php else: ?>
              <!-- Empleado sin registros asociados -->
              <div class="alert alert-info">
                <p class="mb-3">
                  <strong>¿Está seguro de que desea eliminar este empleado?</strong>
                </p>
                <p class="mb-0">El empleado no tiene registros asociados, por lo que puede ser eliminado sin problemas.</p>
              </div>
              
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="confirmarEliminacion" required>
                <label class="form-check-label" for="confirmarEliminacion">
                  Confirmo que deseo eliminar este empleado
                </label>
              </div>
              
              <div class="text-center">
                <button type="submit" name="confirmar_eliminacion" value="SI" class="btn btn-danger me-3" id="btnEliminar" disabled>
                  <i class="fa-solid fa-trash me-2"></i>
                  Eliminar Empleado
                </button>
                <a href="empleado.php" class="btn btn-secondary">
                  <i class="fa-solid fa-times me-2"></i>
                  Cancelar
                </a>
              </div>
            <?php endif; ?>
            
          </form>
        </div>
      </div>

      <!-- Información adicional -->
      <div class="card mt-4">
        <div class="card-header" style="background-color: var(--rbl-secondary); color: white;">
          <h6 class="mb-0">
            <i class="fa-solid fa-info-circle me-2"></i>
            Información Importante
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <h6 class="text-danger">⚠️ Antes de eliminar:</h6>
              <ul class="small">
                <li>Verifique que realmente desea eliminar este empleado</li>
                <li>Considere exportar los datos de asistencia antes de eliminar</li>
                <li>Esta acción no se puede deshacer</li>
                <li>Se perderá todo el historial laboral</li>
              </ul>
            </div>
            <div class="col-md-6">
              <h6 class="text-info">💡 Alternativas:</h6>
              <ul class="small">
                <li>Puede editar la información en lugar de eliminar</li>
                <li>Considere crear un estado "Inactivo" para empleados</li>
                <li>Exporte los reportes antes de proceder</li>
                <li>Consulte con su supervisor si es necesario</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
$(document).ready(function() {
  // Habilitar botón de eliminar cuando se marque el checkbox
  $('#confirmarEliminacion').on('change', function() {
    $('#btnEliminar').prop('disabled', !this.checked);
  });
  
  $('#confirmarAccion').on('change', function() {
    $('#btnEliminarFinal').prop('disabled', !this.checked);
  });
  
  // Confirmar antes de enviar el formulario
  $('#formEliminar').on('submit', function(e) {
    let confirmacion = confirm('¿ESTÁ COMPLETAMENTE SEGURO? Esta acción NO se puede deshacer.');
    if (!confirmacion) {
      e.preventDefault();
      return false;
    }
    
    // Mostrar indicador de carga
    let btnSubmit = $(this).find('button[type="submit"]');
    btnSubmit.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Eliminando...');
  });
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>