<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}

// Incluir la conexión a la base de datos
include('../modelo/conexion.php');

$id_usuario = $_SESSION['id'];

// Obtener los datos del usuario y empleado
$query_usuario = "SELECT u.*, e.*, c.nombre as nombre_cargo, h.descripcion as descripcion_horario, h.hora_entrada, h.hora_salida
                  FROM usuario u 
                  LEFT JOIN empleado e ON u.id_empleado = e.id_empleado 
                  LEFT JOIN cargo c ON e.cargo = c.id_cargo
                  LEFT JOIN horario h ON e.id_horario = h.id_horario
                  WHERE u.id_usuario = $id_usuario";
$resultado_usuario = mysqli_query($conexion, $query_usuario);
$datos_usuario = mysqli_fetch_assoc($resultado_usuario);

// Procesar formulario de actualización de datos personales
if (isset($_POST['btn-actualizar-personal'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['txtnombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['txtapellido']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['txttelefono']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['txtdireccion']);
    
    // Actualizar datos del empleado
    $query_update_empleado = "UPDATE empleado SET 
                             nombre = '$nombre', 
                             apellido = '$apellido',
                             telefono = '$telefono', 
                             direccion = '$direccion'
                             WHERE id_empleado = {$datos_usuario['id_empleado']}";
    
    // Actualizar datos del usuario
    $query_update_usuario = "UPDATE usuario SET 
                            nombre = '$nombre', 
                            apellido = '$apellido',
                            telefono = '$telefono'
                            WHERE id_usuario = $id_usuario";
    
    if (mysqli_query($conexion, $query_update_empleado) && mysqli_query($conexion, $query_update_usuario)) {
        $_SESSION['nombre'] = $nombre;
        $_SESSION['apellido'] = $apellido;
        $mensaje_exito = "Datos personales actualizados correctamente";
        $tipo_mensaje = "success";
        // Recargar los datos actualizados
        $resultado_usuario = mysqli_query($conexion, $query_usuario);
        $datos_usuario = mysqli_fetch_assoc($resultado_usuario);
    } else {
        $mensaje_error = "Error al actualizar los datos: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// Procesar formulario de cambio de contraseña
if (isset($_POST['btn-cambiar-password'])) {
    $password_actual = md5($_POST['password_actual']);
    $password_nueva = md5($_POST['password_nueva']);
    $password_confirmar = md5($_POST['password_confirmar']);
    
    // Verificar contraseña actual
    $query_verificar = "SELECT password FROM usuario WHERE id_usuario = $id_usuario AND password = '$password_actual'";
    $resultado_verificar = mysqli_query($conexion, $query_verificar);
    
    if (mysqli_num_rows($resultado_verificar) > 0) {
        if ($_POST['password_nueva'] === $_POST['password_confirmar']) {
            $query_update_password = "UPDATE usuario SET password = '$password_nueva' WHERE id_usuario = $id_usuario";
            
            if (mysqli_query($conexion, $query_update_password)) {
                $mensaje_exito = "Contraseña actualizada correctamente";
                $tipo_mensaje = "success";
            } else {
                $mensaje_error = "Error al actualizar la contraseña";
                $tipo_mensaje = "error";
            }
        } else {
            $mensaje_error = "Las contraseñas nuevas no coinciden";
            $tipo_mensaje = "error";
        }
    } else {
        $mensaje_error = "La contraseña actual es incorrecta";
        $tipo_mensaje = "error";
    }
}
?>

<style>
  .profile-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
  }
  
  /* Presentacion superior inicial */
  .profile-header {
    text-align: center;
    padding: 2rem 2rem 1rem 2rem;
    background: #ffffff;
    border-bottom: none;
  }

  .profile-avatar-large {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #1F2322;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 auto 0.75rem;
  }

  .profile-role-badge {
    display: inline-block;
    background: #1F2322;
    color: #ffffff;
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
  }

  .profile-date {
    color: #6c757d;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
  }

  /* Seccion horitonzal con los tabs */
  .profile-tabs {
    display: flex;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 12px;
    padding: 0.25rem;
    margin: 0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  }

  .profile-tab {
    flex: 1;
    padding: 1rem 1.5rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    font-weight: 500;
    font-size: 0.9rem;
    border: none;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border-radius: 8px;
    margin: 0.25rem;
  }

  .profile-tab.active {
    background: #343a40;
    color: #ffffff;
  }

  .profile-tab:not(.active) {
    background: #e9ecef;
    color: #6c757d;
  }

  .profile-tab:hover:not(.active) {
    background: #dee2e6;
  }

  /* Seccion de contenido principal */
  .profile-content {
    padding: 2rem;
    background: #ffffff;
  }

  .tab-content {
    display: none;
  }

  .tab-content.active {
    display: block;
  }

  /* Secciones de información */
  .info-section {
    background: transparent;
    padding: 0;
    margin-bottom: 2rem;
    position: relative;
    overflow: visible;
  }

  .info-section h5 {
    color: #343a40;
    margin-bottom: 0.5rem;
    font-weight: 700;
    font-size: 1.5rem;
  }

  .info-section .section-subtitle {
    color: #6c757d;
    font-size: 0.875rem;
    margin-bottom: 2rem;
    font-weight: 400;
  }

  /* Cajas de información */
  .info-card-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 1rem;
  }

  .info-card {
    background: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border-left: 4px solid #343a40;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
  }

  .info-card:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    transform: translateY(-1px);
  }

  .info-card-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #343a40;
    font-size: 1.1rem;
    flex-shrink: 0;
    border: 1px solid #e9ecef;
  }

  .info-card-content {
    flex: 1;
  }

  .info-card-label {
    color: #6c757d;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
    display: block;
  }

  .info-card-value {
    color: #343a40;
    font-size: 1rem;
    font-weight: 500;
    margin: 0;
  }

  .info-icon {
    width: 40px;
    height: 40px;
    background: #f8f9fa;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1F2322;
    font-size: 1rem;
    flex-shrink: 0;
  }

  .info-content h6 {
    margin: 0 0 0.25rem 0;
    color: #6c757d;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
  }

  .info-content p {
    margin: 0;
    font-size: 1rem;
    font-weight: 500;
    color: #343a40;
  }

  .info-item {
    background: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    border-left: 4px solid #343a40;
  }

  /* Modos de vista y edición */
  .edit-mode {
    display: none;
  }

  .edit-mode.active {
    display: block;
  }

  .view-mode.hidden {
    display: none;
  }
  /* Botone editar estilo principal */
  .btn-edit {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: #1F2322;
    border: 1px solid #1F2322;
    color: #ffffff;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s ease;
    box-shadow: none;
  }

  .btn-edit:hover,
  .btn-edit:focus,
  .btn-edit:active {
    background: #2a2e2d;
    border-color: #2a2e2d;
    color: #ffffff;
    transform: none;
    box-shadow: none;
  }


  /* Botones del resto del formulario */
  .btn-form-cancel,
  .btn-form-save {
    background: #1F2322;
    border: 1px solid #1F2322;
    color: #ffffff;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s ease;
    box-shadow: none;
    margin-left: 0.5rem;
  }

  .btn-form-cancel:hover,
  .btn-form-save:hover {
    background: #2a2e2d;
    border-color: #2a2e2d;
    color: #ffffff;
    transform: none;
    box-shadow: none;
  }

  /* Password - ver contraseña */
  .password-input-wrapper {
    position: relative;
  }

  .password-field {
    padding-right: 2.5rem;
  }

  .password-toggle {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #6c757d;
    font-size: 0.875rem;
    transition: color 0.2s ease;
  }

  .password-toggle:hover {
    color: #343a40;
  }

  /* Responsive design para las tarjetas de información */
  @media (max-width: 768px) {
    .info-card-grid {
      grid-template-columns: 1fr;
      gap: 0.75rem;
    }
    
    .info-card {
      padding: 1rem;
    }
    
    .info-card-icon {
      width: 36px;
      height: 36px;
      font-size: 1rem;
    }
    
    .info-card-value {
      font-size: 0.9rem;
    }
  }



</style>

<script>
  function toggleEditMode(section) {
    const viewMode = document.getElementById(section + '-view-mode');
    const editMode = document.getElementById(section + '-edit-mode');
    const btnEdit = document.getElementById(section + '-btn-edit');
    
    if (editMode.classList.contains('active')) {
      // Cancelar edición
      editMode.classList.remove('active');
      viewMode.classList.remove('hidden');
      btnEdit.innerHTML = '<i class="fas fa-edit"></i> Editar';
      btnEdit.className = 'btn-edit';
    } else {
      // Activar edición
      editMode.classList.add('active');
      viewMode.classList.add('hidden');
      btnEdit.innerHTML = '<i class="fas fa-times"></i> Cancelar';
      btnEdit.className = 'btn-edit';
    }
  }

  function switchTab(tabName) {
    // Ocultar todos los contenidos de tabs
    document.querySelectorAll('.tab-content').forEach(content => {
      content.classList.remove('active');
    });
    
    // Remover clase active de todos los profile-tabs
    document.querySelectorAll('.profile-tab').forEach(tab => {
      tab.classList.remove('active');
    });
    
    // Mostrar el contenido seleccionado y activar el tab
    document.getElementById(tabName + '-content').classList.add('active');
    document.querySelector(`[onclick="switchTab('${tabName}')"]`).classList.add('active');
  }

  function validarPassword() {
    const passwordNueva = document.getElementById('password_nueva').value;
    const passwordConfirmar = document.getElementById('password_confirmar').value;
    
    if (passwordNueva.length < 6) {
      alert('La contraseña debe tener al menos 6 caracteres');
      return false;
    }
    
    if (passwordNueva !== passwordConfirmar) {
      alert('Las contraseñas no coinciden');
      return false;
    }
    
    return true;
  }

  function validarTelefono(telefono) {
    const regex = /^[0-9]{9}$/;
    return regex.test(telefono);
  }

  function validarFormulario() {
    const telefono = document.getElementById('telefono').value;

    if (telefono && !validarTelefono(telefono)) {
      alert('El teléfono debe tener 9 dígitos');
      return false;
    }

    return true;
  }

  function togglePassword(icon) {
    const input = icon.parentElement.querySelector('.password-field');
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }

  function limpiarCamposPassword() {
    // Limpiar todos los campos de contraseña
    document.getElementById('password_actual').value = '';
    document.getElementById('password_nueva').value = '';
    document.getElementById('password_confirmar').value = '';
    
    // Asegurar que todos los campos estén en modo password
    const passwordFields = document.querySelectorAll('.password-field');
    passwordFields.forEach(field => {
      field.type = 'password';
    });
    
    // Asegurar que todos los iconos estén en modo ojo cerrado
    const passwordIcons = document.querySelectorAll('.password-toggle');
    passwordIcons.forEach(icon => {
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    });
  }

  // Mostrar notificaciones
  <?php if (isset($mensaje_exito) || isset($mensaje_error)): ?>
  window.addEventListener('load', function() {
    const notification = document.createElement('div');
    notification.className = 'notification <?php echo isset($tipo_mensaje) ? $tipo_mensaje : ""; ?>';
    notification.innerHTML = '<?php echo isset($mensaje_exito) ? $mensaje_exito : (isset($mensaje_error) ? $mensaje_error : ""); ?>';
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 100);
    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => document.body.removeChild(notification), 300);
    }, 4000);
  });
  <?php endif; ?>
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
  <div class="page-content ">
    <div class="profile-card">
      <!-- Header del perfil -->
      <div class="profile-header">
        <div class="profile-avatar-large">
          <?php echo strtoupper(substr($datos_usuario['nombre'], 0, 1) . substr($datos_usuario['apellido'], 0, 1)); ?>
        </div>
        <div class="profile-role-badge"><?php echo strtoupper($datos_usuario['rol']); ?></div>
        <div class="profile-date">
          <i class="fas fa-calendar"></i>
          Miembro desde: <?php echo date('d/m/Y', strtotime($datos_usuario['fecha_creacion'])); ?>
        </div>
      </div>

      <!-- Tabs horizontales -->
      <div class="profile-tabs">
        <button class="profile-tab active" onclick="switchTab('personal')">
          <i class="fas fa-user"></i> Datos Personales
        </button>
        <button class="profile-tab" onclick="switchTab('laboral')">
          <i class="fas fa-briefcase"></i> Información Laboral
        </button>
        <button class="profile-tab" onclick="switchTab('seguridad')">
          <i class="fas fa-shield-alt"></i> Seguridad
        </button>
      </div>

      <!-- Contenido principal -->
      <div class="profile-content">
          <!-- Contenido Tab: Información Personal -->
          <div id="personal-content" class="tab-content active">
        <div class="info-section" style="position: relative;">
          <button id="personal-btn-edit" class="btn-edit" onclick="toggleEditMode('personal')">
            <i class="fas fa-edit"></i> Editar
          </button>

          <h5>Información Personal</h5>
          <p class="section-subtitle">Actualiza tu información personal y de contacto</p>

          <!-- MODO VISTA -->
          <div id="personal-view-mode" class="view-mode">
            <div class="info-card-grid">
              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-user"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Nombre Completo</span>
                  <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['nombre'] . ' ' . $datos_usuario['apellido']); ?></p>
                </div>
              </div>

              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-id-card"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">DNI</span>
                  <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['dni'] ?? 'No registrado'); ?></p>
                </div>
              </div>

              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-envelope"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Correo Electrónico</span>
                  <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['email'] ?? $datos_usuario['correo'] ?? 'No registrado'); ?></p>
                </div>
              </div>

              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Dirección</span>
                  <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['direccion'] ?? 'No registrada'); ?></p>
                </div>
              </div>

              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-venus-mars"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Género</span>
                  <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['genero'] ?? 'No especificado'); ?></p>
                </div>
              </div>

              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-phone"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Teléfono</span>
                  <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['telefono'] ?? 'No registrado'); ?></p>
                </div>
              </div>
            </div>
          </div>


          <!-- MODO EDICIÓN -->
          <div id="personal-edit-mode" class="edit-mode">
            <form action="" method="POST" onsubmit="return validarFormulario()">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Nombre</label>
                    <input type="text" 
                          class="form-control" 
                          name="txtnombre" 
                          value="<?php echo htmlspecialchars($datos_usuario['nombre']); ?>" 
                          required>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Apellido</label>
                    <input type="text" 
                          class="form-control" 
                          name="txtapellido" 
                          value="<?php echo htmlspecialchars($datos_usuario['apellido']); ?>" 
                          required>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" 
                          class="form-control" 
                          name="txtemail" 
                          value="<?php echo htmlspecialchars($datos_usuario['email'] ?? $datos_usuario['correo'] ?? ''); ?>">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">DNI</label>
                    <input type="text" 
                          class="form-control" 
                          name="txtdni" 
                          value="<?php echo htmlspecialchars($datos_usuario['dni'] ?? ''); ?>"
                          disabled>
                    <small class="form-text">El DNI no se puede modificar</small>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Cargo</label>
                    <input type="text" 
                          class="form-control" 
                          name="txtcargo" 
                          value="<?php echo htmlspecialchars($datos_usuario['nombre_cargo'] ?? ''); ?>"
                          disabled>
                    <small class="form-text">El cargo es asignado por el administrador</small>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Teléfono</label>
                    <input type="text" 
                          id="telefono"
                          class="form-control" 
                          name="txttelefono" 
                          value="<?php echo htmlspecialchars($datos_usuario['telefono'] ?? ''); ?>"
                          maxlength="9">
                  </div>
                </div>
              </div>

              <div class="text-right mt-4">
                 <button type="button" class="btn-form-cancel" onclick="toggleEditMode('personal')">
                   <i class="fas fa-times"></i> Cancelar
                 </button>
                <button type="submit" name="btn-actualizar-personal" class="btn-form-save">
                  <i class="fas fa-save"></i> Guardar Cambios
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Contenido Tab: Información Laboral -->
      <div id="laboral-content" class="tab-content">
        <div class="info-section">
          <h5><i class="fas fa-briefcase"></i> Información Laboral</h5>
          
          <div class="info-card-grid">
            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-user-tie"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Cargo</span>
                <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['nombre_cargo'] ?? 'Sin cargo asignado'); ?></p>
              </div>
            </div>

            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-clock"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Horario</span>
                <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['descripcion_horario'] ?? 'Sin horario asignado'); ?></p>
              </div>
            </div>

            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-calendar-plus"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Fecha de Ingreso</span>
                <p class="info-card-value"><?php echo $datos_usuario['fecha_ingreso'] ? date('d/m/Y', strtotime($datos_usuario['fecha_ingreso'])) : 'No registrada'; ?></p>
              </div>
            </div>

            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-file-contract"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Tipo de Contrato</span>
                <p class="info-card-value"><?php echo htmlspecialchars(ucfirst($datos_usuario['tipo_contrato'] ?? 'No especificado')); ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contenido Tab: Seguridad -->
      <div id="seguridad-content" class="tab-content">
        <div class="info-section">
          <h5>Seguridad</h5>
          <p class="section-subtitle">Cambia tu contraseña para mantener tu cuenta segura</p>
          
          <form action="" method="POST" onsubmit="return validarPassword()">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label class="form-label">Contraseña Actual</label>
                  <div class="password-input-wrapper">
                    <input type="password" 
                          class="form-control password-field" 
                          name="password_actual" 
                          required>
                    <i class="fas fa-eye password-toggle" onclick="togglePassword(this)"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label class="form-label">Nueva Contraseña</label>
                  <div class="password-input-wrapper">
                    <input type="password" 
                          id="password_nueva"
                          class="form-control password-field" 
                          name="password_nueva" 
                          required>
                    <i class="fas fa-eye password-toggle" onclick="togglePassword(this)"></i>
                  </div>
                  <small class="form-text">Mínimo 8 caracteres</small>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label class="form-label">Confirmar Nueva Contraseña</label>
                  <div class="password-input-wrapper">
                    <input type="password" 
                          id="password_confirmar"
                          class="form-control password-field" 
                          name="password_confirmar" 
                          required>
                    <i class="fas fa-eye password-toggle" onclick="togglePassword(this)"></i>
                  </div>
                </div>
              </div>
            </div>

            <div class="text-right mt-4">
              <button type="button" class="btn-form-cancel" onclick="limpiarCamposPassword()">
                <i class="fas fa-times"></i> Cancelar
              </button>
              <button type="submit" name="btn-cambiar-password" class="btn-form-save">
                <i class="fas fa-key"></i> Cambiar Contraseña
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>