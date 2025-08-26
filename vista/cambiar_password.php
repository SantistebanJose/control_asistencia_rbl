<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    header('location:login/login.php');
}

include '../modelo/conexion.php';

// Obtener ID del usuario
$id_usuario = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_usuario == 0) {
    header('location: usuario.php');
    exit();
}

// Obtener datos del usuario
$stmt = $conexion->prepare("SELECT nombre, apellido, usuario FROM usuario WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    header('location: usuario.php');
    exit();
}

$usuario_data = $resultado->fetch_object();
$stmt->close();

// Procesar cambio de contraseña
include '../controlador/controlador_cambiar_password.php';
?>

<style>
  ul li:nth-child(2).activo{
    background: rgb(11, 150, 214) !important;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">
            <i class="fa-solid fa-key"></i> 
            Cambiar Contraseña - <?=htmlspecialchars($usuario_data->nombre . ' ' . $usuario_data->apellido)?>
          </h5>
        </div>
        <div class="card-body">
          
          <form method="POST" id="formCambiarPassword">
            <input type="hidden" name="id_usuario" value="<?=$id_usuario?>">
            
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="txtusuario" class="form-label">Usuario:</label>
                <input type="text" class="form-control" value="<?=htmlspecialchars($usuario_data->usuario)?>" readonly>
              </div>
              <div class="col-md-6">
                <label for="txtnombre" class="form-label">Nombre Completo:</label>
                <input type="text" class="form-control" value="<?=htmlspecialchars($usuario_data->nombre . ' ' . $usuario_data->apellido)?>" readonly>
              </div>
            </div>

            <?php if ($_SESSION['rol'] == 'admin' || $_SESSION['id_usuario'] == $id_usuario): ?>
              <div class="mb-3">
                <label for="txtpassword" class="form-label">Nueva Contraseña: <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="password" class="form-control" name="txtpassword" id="txtpassword" 
                         placeholder="Mínimo 8 caracteres" required>
                  <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('txtpassword')">
                    <i class="fa-solid fa-eye" id="icon-txtpassword"></i>
                  </button>
                </div>
                <div class="form-text">
                  La contraseña debe tener al menos 8 caracteres, incluyendo mayúsculas, minúsculas y números.
                </div>
              </div>

              <div class="mb-3">
                <label for="txtconfirmar_password" class="form-label">Confirmar Nueva Contraseña: <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="password" class="form-control" name="txtconfirmar_password" id="txtconfirmar_password" 
                         placeholder="Repita la contraseña" required>
                  <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('txtconfirmar_password')">
                    <i class="fa-solid fa-eye" id="icon-txtconfirmar_password"></i>
                  </button>
                </div>
              </div>

              <!-- Indicador de fortaleza de contraseña -->
              <div class="mb-3">
                <label class="form-label">Fortaleza de la contraseña:</label>
                <div class="progress" style="height: 10px;">
                  <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%"></div>
                </div>
                <small id="passwordHelp" class="form-text text-muted">Ingrese una contraseña</small>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <button type="submit" name="btn-cambiar-password" class="btn btn-success w-100">
                    <i class="fa-solid fa-save"></i> Cambiar Contraseña
                  </button>
                </div>
                <div class="col-md-6">
                  <a href="usuario.php" class="btn btn-secondary w-100">
                    <i class="fa-solid fa-arrow-left"></i> Volver al Listado
                  </a>
                </div>
              </div>
            <?php else: ?>
              <div class="alert alert-warning">
                <i class="fa-solid fa-exclamation-triangle"></i>
                No tienes permisos para cambiar la contraseña de este usuario.
              </div>
              <a href="usuario.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Volver al Listado
              </a>
            <?php endif; ?>

          </form>

        </div>
      </div>
    </div>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
function togglePassword(fieldId) {
  const field = document.getElementById(fieldId);
  const icon = document.getElementById('icon-' + fieldId);
  
  if (field.type === 'password') {
    field.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    field.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}

// Validador de fortaleza de contraseña en tiempo real
document.addEventListener('DOMContentLoaded', function() {
  const passwordField = document.getElementById('txtpassword');
  const confirmField = document.getElementById('txtconfirmar_password');
  const strengthBar = document.getElementById('passwordStrength');
  const helpText = document.getElementById('passwordHelp');

  if (passwordField) {
    passwordField.addEventListener('input', function() {
      const password = this.value;
      const strength = calculatePasswordStrength(password);
      updatePasswordStrength(strength);
      validatePasswordMatch();
    });
  }

  if (confirmField) {
    confirmField.addEventListener('input', validatePasswordMatch);
  }

  function calculatePasswordStrength(password) {
    let score = 0;
    if (password.length >= 8) score += 25;
    if (password.match(/[a-z]/)) score += 25;
    if (password.match(/[A-Z]/)) score += 25;
    if (password.match(/[0-9]/)) score += 25;
    if (password.match(/[^a-zA-Z0-9]/)) score += 15; // Símbolos especiales bonus
    
    return Math.min(score, 100);
  }

  function updatePasswordStrength(strength) {
    strengthBar.style.width = strength + '%';
    
    if (strength < 25) {
      strengthBar.className = 'progress-bar bg-danger';
      helpText.textContent = 'Contraseña muy débil';
      helpText.className = 'form-text text-danger';
    } else if (strength < 50) {
      strengthBar.className = 'progress-bar bg-warning';
      helpText.textContent = 'Contraseña débil';
      helpText.className = 'form-text text-warning';
    } else if (strength < 75) {
      strengthBar.className = 'progress-bar bg-info';
      helpText.textContent = 'Contraseña moderada';
      helpText.className = 'form-text text-info';
    } else {
      strengthBar.className = 'progress-bar bg-success';
      helpText.textContent = 'Contraseña fuerte';
      helpText.className = 'form-text text-success';
    }
  }

  function validatePasswordMatch() {
    const password = passwordField.value;
    const confirm = confirmField.value;
    
    if (confirm && password !== confirm) {
      confirmField.classList.add('is-invalid');
      confirmField.classList.remove('is-valid');
    } else if (confirm && password === confirm) {
      confirmField.classList.remove('is-invalid');
      confirmField.classList.add('is-valid');
    }
  }
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>