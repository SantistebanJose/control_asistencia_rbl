<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

include '../modelo/conexion.php';

// Obtener ID del empleado
$id_empleado = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_empleado === 0) {
  header('location:empleado.php');
  exit();
}

// Obtener datos del empleado
$stmt = $conexion->prepare("SELECT * FROM empleado WHERE id_empleado = ?");
$stmt->bind_param("i", $id_empleado);
$stmt->execute();
$empleado = $stmt->get_result()->fetch_object();

if (!$empleado) {
  header('location:empleado.php');
  exit();
}

// Procesar formulario si se envía
if ($_POST) {
  $nombre = $_POST['nombre'];
  $apellido = $_POST['apellido'];
  $dni = $_POST['dni'];
  $cargo = $_POST['cargo'];
  $correo = $_POST['correo'];
  $telefono = $_POST['telefono'];
  $direccion = $_POST['direccion'];
  $genero = $_POST['genero'];
  $fecha_nacimiento = $_POST['fecha_nacimiento'];
  $id_horario = $_POST['id_horario'];

  // Validar DNI único (excluyendo el empleado actual)
  $stmt_dni = $conexion->prepare("SELECT id_empleado FROM empleado WHERE dni = ? AND id_empleado != ?");
  $stmt_dni->bind_param("si", $dni, $id_empleado);
  $stmt_dni->execute();
  $dni_existe = $stmt_dni->get_result()->fetch_object();

  if ($dni_existe) {
    $error = "El DNI ya está registrado para otro empleado.";
  } else {
    // Actualizar empleado
    $stmt_update = $conexion->prepare("UPDATE empleado SET nombre=?, apellido=?, dni=?, cargo=?, correo=?, telefono=?, direccion=?, genero=?, fecha_nacimiento=?, id_horario=? WHERE id_empleado=?");
    $stmt_update->bind_param("sssssssssii", $nombre, $apellido, $dni, $cargo, $correo, $telefono, $direccion, $genero, $fecha_nacimiento, $id_horario, $id_empleado);
    
    if ($stmt_update->execute()) {
      $success = "Empleado actualizado correctamente.";
      // Recargar datos del empleado
      $stmt->execute();
      $empleado = $stmt->get_result()->fetch_object();
    } else {
      $error = "Error al actualizar el empleado.";
    }
  }
}

// Obtener cargos
$cargos = $conexion->query("SELECT * FROM cargo ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);

// Obtener horarios
$horarios = $conexion->query("SELECT * FROM horario ORDER BY descripcion")->fetch_all(MYSQLI_ASSOC);
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
  /* Layout específico para editar_empleado.php */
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

  ul li:nth-child(2).activo{
    background: rgb(11, 150, 214) !important;
  }

  /* Estilos modernos para el formulario de editar empleado */
  .form-container {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
    margin-bottom: 30px;
  }

  .form-section {
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    padding: 10px 14px;
    margin: 0;
  }

  .form-section h5 {
    color: rgb(31, 35, 34);
    font-weight: 600;
    font-size: 15px;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .lbl-titulo {
    color: #1F2322;
    font-size: 20px;
    font-weight: 400;
    margin: 0;
    padding: 4px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .form-body {
    padding: 14px;
    font-size: 14px;
  }

  .form-group {
    margin-bottom: 10px;
  }

  .form-group label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
    display: block;
    font-size: 12px;
  }

  .form-control-modern {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    font-size: 13px;
    transition: all 0.3s ease;
    background: #ffffff;
  }

  .form-control-modern:focus {
    outline: none;
    border-color: rgb(194, 199, 204);
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
  }

  .form-control-modern:invalid {
    border-color: #495057;
  }

  .form-text {
    color: #6c757d;
    margin-top: 2px;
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

  /* Botón Actualizar */
  .btn-actualizar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
  }

  .btn-actualizar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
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

  .required-field {
    color: #dc3545;
  }

  .form-actions {
    background: #f8f9fa;
    padding: 20px 24px;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .form-actions .btn-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  /* Responsive para botones */
  @media (max-width: 768px) {
    .form-actions {
      flex-direction: column;
      gap: 15px;
      align-items: stretch;
    }

    .btn-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
      width: 100%;
    }

    .btn-modern {
      width: 100%;
      justify-content: center;
    }
  }

  @media (max-width: 576px) {
    .form-actions {
      padding: 15px 20px;
    }

    .btn-group {
      gap: 8px;
    }

    .btn-modern {
      height: 40px;
      min-height: 40px;
      font-size: 0.85rem;
      padding: 10px 16px;
    }

    .btn-modern .material-icons {
      font-size: 1rem;
    }
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fa-solid fa-check-circle me-2"></i>
      <?= $success ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="fa-solid fa-exclamation-triangle me-2"></i>
      <?= $error ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="form-container">
    <div class="form-section">
      <h4 class="lbl-titulo">
        Editar Empleado
      </h4>
    </div>
    
    <form method="POST" action="">
      

      <!-- Formulario en 2 columnas principales -->
      <div class="form-body">
        <div class="row">
          <!-- Columna Izquierda -->
          <div class="col-lg-6">
            <!-- Información Personal -->
            <div class="form-section">
              <h5><i class="fa-solid fa-user"></i> Información Personal</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="nombre">Nombre <span class="required-field">*</span></label>
                <input type="text" id="nombre" name="nombre" class="form-control-modern" 
                       value="<?= htmlspecialchars($empleado->nombre) ?>" required
                       placeholder="Ingrese el nombre">
              </div>
              
              <div class="form-group">
                <label for="apellido">Apellido <span class="required-field">*</span></label>
                <input type="text" id="apellido" name="apellido" class="form-control-modern" 
                       value="<?= htmlspecialchars($empleado->apellido) ?>" required
                       placeholder="Ingrese el apellido">
              </div>
              
              <div class="form-group">
                <label for="dni">DNI <span class="required-field">*</span></label>
                <input type="text" id="dni" name="dni" class="form-control-modern" 
                       value="<?= htmlspecialchars($empleado->dni) ?>" required maxlength="8"
                       placeholder="12345678">
              </div>
              
              <div class="form-group">
                <label for="genero">Género</label>
                <select id="genero" name="genero" class="form-control-modern">
                  <option value="">Seleccionar género</option>
                  <option value="masculino" <?= $empleado->genero == 'masculino' ? 'selected' : '' ?>>Masculino</option>
                  <option value="femenino" <?= $empleado->genero == 'femenino' ? 'selected' : '' ?>>Femenino</option>
                </select>
              </div>
              
              <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control-modern" 
                       value="<?= $empleado->fecha_nacimiento ?>">
              </div>
            </div>

            <!-- Información de Contacto -->
            <div class="form-section">
              <h5><i class="fa-solid fa-address-book"></i> Información de Contacto</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="correo">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" class="form-control-modern" 
                       value="<?= htmlspecialchars($empleado->correo) ?>"
                       placeholder="ejemplo@correo.com">
              </div>
              
              <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" class="form-control-modern" 
                       value="<?= htmlspecialchars($empleado->telefono) ?>"
                       placeholder="987654321">
              </div>
              
              <div class="form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" class="form-control-modern" rows="2" 
                          placeholder="Dirección completa"><?= htmlspecialchars($empleado->direccion) ?></textarea>
              </div>
            </div>
          </div>

          <!-- Columna Derecha -->
          <div class="col-lg-6">
            <!-- Información Laboral -->
            <div class="form-section">
              <h5><i class="fa-solid fa-briefcase"></i> Información Laboral</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="cargo">Cargo <span class="required-field">*</span></label>
                <select id="cargo" name="cargo" class="form-control-modern" required>
                  <option value="">Seleccionar cargo</option>
                  <?php foreach($cargos as $cargo): ?>
                    <option value="<?= $cargo['id_cargo'] ?>" 
                            <?= $empleado->cargo == $cargo['id_cargo'] ? 'selected' : '' ?>>
                      <?= ucwords($cargo['nombre']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              
              <div class="form-group">
                <label for="id_horario">Horario de Trabajo</label>
                <select id="id_horario" name="id_horario" class="form-control-modern">
                  <option value="">Sin horario asignado</option>
                  <?php foreach($horarios as $horario): ?>
                    <option value="<?= $horario['id_horario'] ?>" 
                            <?= $empleado->id_horario == $horario['id_horario'] ? 'selected' : '' ?>>
                      <?= $horario['descripcion'] ?> 
                      (<?= date('H:i', strtotime($horario['hora_entrada'])) ?> - 
                       <?= date('H:i', strtotime($horario['hora_salida'])) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Acciones del Formulario -->
      <div class="form-actions">
        <div>
          <small class="text-muted"><span class="required-field">*</span> Campos obligatorios</small>
        </div>
        <div class="btn-group">
          <a href="empleado.php" class="btn-modern btn-volver">
            <span class="material-icons">arrow_back</span> Volver al Listado
          </a>
          <button type="submit" name="btn-actualizar-empleado" class="btn-modern btn-actualizar">
            <span class="material-icons">save</span> Actualizar Empleado
          </button>
        </div>
      </div>
    </form>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación en tiempo real del DNI
    const dniField = document.getElementById('dni');
    if (dniField) {
        dniField.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 8) {
                this.value = this.value.slice(0, 8);
            }
        });
    }

    // Validación del teléfono
    const telefonoField = document.getElementById('telefono');
    if (telefonoField) {
        telefonoField.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 9) {
                this.value = this.value.slice(0, 9);
            }
        });
    }

    // Validación del formulario antes de enviar
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        const apellido = document.getElementById('apellido').value.trim();
        const dni = document.getElementById('dni').value.trim();
        const cargo = document.getElementById('cargo').value.trim();
        
        if (!nombre || !apellido || !dni || !cargo) {
            e.preventDefault();
            alert('Por favor complete todos los campos obligatorios');
            return false;
        }
        
        if (dni.length !== 8) {
            e.preventDefault();
            alert('El DNI debe tener 8 dígitos');
            return false;
        }
    });
});
</script>

<!-- por último se carga el footer -->
<?php require('./layout/footer.php'); ?>