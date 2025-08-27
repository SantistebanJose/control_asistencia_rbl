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

<style>
  :root {
    --rbl-primary: #FFC107;
    --rbl-secondary: #424242;
    --rbl-accent: #FF9800;
    --rbl-success: #4CAF50;
    --rbl-danger: #F44336;
    --rbl-info: #2196F3;
    --rbl-dark: #212529;
  }

  .page-title {
    color: var(--rbl-secondary);
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 15px;
  }

  .page-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(135deg, var(--rbl-primary), var(--rbl-accent));
    border-radius: 2px;
  }

  .card-rbl {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border-left: 5px solid var(--rbl-primary);
    overflow: hidden;
  }

  .card-header-rbl {
    background: linear-gradient(135deg, var(--rbl-secondary), var(--rbl-dark));
    color: white;
    padding: 1.5rem;
    border-bottom: none;
  }

  .btn-rbl-primary {
    background: linear-gradient(135deg, var(--rbl-primary), var(--rbl-accent));
    border: none;
    color: var(--rbl-dark);
    font-weight: 600;
    border-radius: 10px;
    padding: 12px 25px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
  }

  .btn-rbl-primary:hover {
    background: linear-gradient(135deg, var(--rbl-accent), #F57C00);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 152, 0, 0.4);
  }

  .btn-rbl-secondary {
    background: linear-gradient(135deg, var(--rbl-secondary), var(--rbl-dark));
    border: none;
    color: white;
    border-radius: 10px;
    padding: 12px 25px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(66, 66, 66, 0.3);
  }

  .btn-rbl-secondary:hover {
    background: linear-gradient(135deg, var(--rbl-dark), #000);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(33, 37, 41, 0.4);
  }

  .btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
    border-radius: 10px;
    padding: 10px 20px;
    transition: all 0.3s ease;
  }

  .btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
  }

  .form-control, .form-select {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 12px 15px;
    transition: all 0.3s ease;
  }

  .form-control:focus, .form-select:focus {
    border-color: var(--rbl-primary);
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
  }

  .form-label {
    color: var(--rbl-secondary);
    font-weight: 600;
    margin-bottom: 8px;
  }

  .avatar-preview {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, var(--rbl-primary), var(--rbl-accent));
    color: var(--rbl-dark);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: bold;
    margin: 0 auto 20px;
    box-shadow: 0 10px 25px rgba(255, 193, 7, 0.3);
  }

  .section-title {
    color: var(--rbl-secondary);
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 10px;
    border-bottom: 2px solid #f8f9fa;
  }

  .section-title i {
    margin-right: 10px;
  }

  .action-buttons {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 15px;
    margin-top: 2rem;
  }

  .btn-group-custom {
    gap: 15px;
    display: flex;
    align-items: center;
  }

  .employee-info-card {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center page-title">
    <i class="fa-solid fa-user-edit me-3"></i>
    EDITAR EMPLEADO - RBL CONSTRUCTORA
  </h4>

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

  <div class="row justify-content-center">
    <div class="col-lg-11">
      <div class="card card-rbl">
        <div class="card-header-rbl">
          <h5 class="mb-0">
            <i class="fa-solid fa-user-gear me-2"></i>
            Información del Empleado
          </h5>
        </div>
        <div class="card-body p-4">
          
          <!-- Avatar e información básica del empleado -->
          <div class="employee-info-card text-center">
            <div class="avatar-preview">
              <?= strtoupper(substr($empleado->nombre, 0, 1) . substr($empleado->apellido, 0, 1)) ?>
            </div>
            <h5 class="text-muted mb-0">ID: <?= $empleado->id_empleado ?></h5>
            <p class="text-muted small">Empleado desde: <?= date('d/m/Y', strtotime($empleado->fecha_nacimiento ?? 'now')) ?></p>
          </div>

          <form method="POST" action="">
            <div class="row">
              
              <!-- Información Personal -->
              <div class="col-lg-6">
                <h6 class="section-title">
                  <i class="fa-solid fa-user text-primary"></i>Información Personal
                </h6>
                
                <div class="mb-3">
                  <label class="form-label">Nombre *</label>
                  <input type="text" name="nombre" class="form-control" 
                         value="<?= htmlspecialchars($empleado->nombre) ?>" required
                         placeholder="Ingrese el nombre">
                </div>

                <div class="mb-3">
                  <label class="form-label">Apellido *</label>
                  <input type="text" name="apellido" class="form-control" 
                         value="<?= htmlspecialchars($empleado->apellido) ?>" required
                         placeholder="Ingrese el apellido">
                </div>

                <div class="mb-3">
                  <label class="form-label">DNI *</label>
                  <input type="text" name="dni" class="form-control" 
                         value="<?= htmlspecialchars($empleado->dni) ?>" required maxlength="8"
                         placeholder="12345678">
                </div>

                <div class="mb-3">
                  <label class="form-label">Género</label>
                  <select name="genero" class="form-select">
                    <option value="">Seleccionar género</option>
                    <option value="masculino" <?= $empleado->genero == 'masculino' ? 'selected' : '' ?>>
                      <i class="fa-solid fa-mars"></i> Masculino
                    </option>
                    <option value="femenino" <?= $empleado->genero == 'femenino' ? 'selected' : '' ?>>
                      <i class="fa-solid fa-venus"></i> Femenino
                    </option>
                  </select>
                </div>

                <div class="mb-4">
                  <label class="form-label">Fecha de Nacimiento</label>
                  <input type="date" name="fecha_nacimiento" class="form-control" 
                         value="<?= $empleado->fecha_nacimiento ?>">
                </div>
              </div>

              <!-- Información Laboral y Contacto -->
              <div class="col-lg-6">
                <h6 class="section-title">
                  <i class="fa-solid fa-briefcase text-success"></i>Información Laboral
                </h6>

                <div class="mb-3">
                  <label class="form-label">Cargo *</label>
                  <select name="cargo" class="form-select" required>
                    <option value="">Seleccionar cargo</option>
                    <?php foreach($cargos as $cargo): ?>
                      <option value="<?= $cargo['id_cargo'] ?>" 
                              <?= $empleado->cargo == $cargo['id_cargo'] ? 'selected' : '' ?>>
                        <?= ucwords($cargo['nombre']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="mb-4">
                  <label class="form-label">Horario de Trabajo</label>
                  <select name="id_horario" class="form-select">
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

                <h6 class="section-title">
                  <i class="fa-solid fa-address-book text-info"></i>Información de Contacto
                </h6>

                <div class="mb-3">
                  <label class="form-label">Correo Electrónico</label>
                  <div class="input-group">
                    <span class="input-group-text">
                      <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="correo" class="form-control" 
                           value="<?= htmlspecialchars($empleado->correo) ?>"
                           placeholder="ejemplo@correo.com">
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Teléfono</label>
                  <div class="input-group">
                    <span class="input-group-text">
                      <i class="fa-solid fa-phone"></i>
                    </span>
                    <input type="text" name="telefono" class="form-control" 
                           value="<?= htmlspecialchars($empleado->telefono) ?>"
                           placeholder="987654321">
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Dirección</label>
                  <div class="input-group">
                    <span class="input-group-text">
                      <i class="fa-solid fa-map-marker-alt"></i>
                    </span>
                    <textarea name="direccion" class="form-control" rows="3" 
                              placeholder="Dirección completa"><?= htmlspecialchars($empleado->direccion) ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <!-- Botones de acción -->
            <div class="action-buttons">
              <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0">
                  <a href="empleado.php" class="btn btn-rbl-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>Volver al Listado
                  </a>
                </div>
                
                <div class="btn-group-custom">
                  <button type="reset" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-undo me-2"></i>Restablecer
                  </button>
                  <button type="submit" class="btn btn-rbl-primary">
                    <i class="fa-solid fa-save me-2"></i>Actualizar Empleado
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
// Validación en tiempo real del DNI
document.querySelector('input[name="dni"]').addEventListener('input', function() {
  this.value = this.value.replace(/[^0-9]/g, '');
  if (this.value.length > 8) {
    this.value = this.value.substring(0, 8);
  }
  
  // Validación visual
  if (this.value.length === 8) {
    this.classList.add('is-valid');
    this.classList.remove('is-invalid');
  } else {
    this.classList.add('is-invalid');
    this.classList.remove('is-valid');
  }
});

// Validación del teléfono
document.querySelector('input[name="telefono"]').addEventListener('input', function() {
  this.value = this.value.replace(/[^0-9]/g, '');
  if (this.value.length > 9) {
    this.value = this.value.substring(0, 9);
  }
});

// Validación del email
document.querySelector('input[name="correo"]').addEventListener('input', function() {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (this.value && emailRegex.test(this.value)) {
    this.classList.add('is-valid');
    this.classList.remove('is-invalid');
  } else if (this.value) {
    this.classList.add('is-invalid');
    this.classList.remove('is-valid');
  } else {
    this.classList.remove('is-valid', 'is-invalid');
  }
});

// Confirmación antes de enviar
document.querySelector('form').addEventListener('submit', function(e) {
  const confirmUpdate = confirm('¿Estás seguro de actualizar la información de este empleado?');
  if (!confirmUpdate) {
    e.preventDefault();
  }
});

// Actualizar avatar cuando cambie el nombre
function updateAvatar() {
  const nombre = document.querySelector('input[name="nombre"]').value;
  const apellido = document.querySelector('input[name="apellido"]').value;
  const avatar = document.querySelector('.avatar-preview');
  
  if (nombre && apellido) {
    avatar.textContent = (nombre.charAt(0) + apellido.charAt(0)).toUpperCase();
  }
}

document.querySelector('input[name="nombre"]').addEventListener('input', updateAvatar);
document.querySelector('input[name="apellido"]').addEventListener('input', updateAvatar);
</script>

<!-- por último se carga el footer -->
<?php require('./layout/footer.php'); ?>