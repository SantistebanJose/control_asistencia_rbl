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
  ul li:nth-child(6).activo {
    background: rgb(11, 150, 214) !important;
  }
  
  .perfil-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    padding: 30px;
    margin-bottom: 25px;
    position: relative;
    overflow: hidden;
  }
  
  .perfil-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(45deg, #007bff, #0056b3);
  }
  
  .perfil-header {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e9ecef;
  }
  
  .avatar-container {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
  }
  
  .perfil-avatar {
    width: 120px;
    height: 120px;
    background: linear-gradient(45deg, #007bff, #28a745);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 36px;
    font-weight: bold;
    border: 5px solid white;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  }
  
  .rol-badge {
    position: absolute;
    bottom: 10px;
    right: -5px;
    background: #28a745;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
  }
  
  .info-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    border-left: 5px solid #007bff;
  }
  
  .info-section h5 {
    color: #495057;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    font-weight: 600;
  }
  
  .info-section h5 i {
    margin-right: 10px;
    color: #007bff;
  }
  
  .info-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding: 15px;
    background: white;
    border-radius: 8px;
    transition: all 0.3s ease;
  }
  
  .info-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }
  
  .info-icon {
    width: 45px;
    height: 45px;
    background: linear-gradient(45deg, #007bff, #0056b3);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: white;
  }
  
  .info-content h6 {
    margin: 0;
    color: #6c757d;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
  }
  
  .info-content p {
    margin: 5px 0 0 0;
    font-size: 16px;
    font-weight: 500;
    color: #495057;
  }
  
  .edit-mode {
    display: none;
  }
  
  .edit-mode.active {
    display: block;
  }
  
  .view-mode.hidden {
    display: none;
  }
  
  .btn-edit {
    position: absolute;
    top: 20px;
    right: 20px;
    z-index: 10;
  }
  
  .password-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-left-color: #667eea;
  }
  
  .password-section h5 {
    color: white;
  }
  
  .password-section .info-item {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
  }
  
  .password-section .info-content h6 {
    color: rgba(255, 255, 255, 0.8);
  }
  
  .password-section .info-content p {
    color: white;
  }
  
  /* Estilos para notificaciones */
  .notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    z-index: 9999;
    transform: translateX(400px);
    transition: transform 0.3s ease-in-out;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }
  
  .notification.show {
    transform: translateX(0);
  }
  
  .notification.success {
    background: linear-gradient(45deg, #28a745, #20c997);
  }
  
  .notification.error {
    background: linear-gradient(45deg, #dc3545, #fd7e14);
  }
  
  .tabs {
    display: flex;
    background: #f8f9fa;
    border-radius: 10px;
    padding: 5px;
    margin-bottom: 25px;
  }
  
  .tab {
    flex: 1;
    text-align: center;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
  }
  
  .tab.active {
    background: #007bff;
    color: white;
  }
  
  .tab-content {
    display: none;
  }
  
  .tab-content.active {
    display: block;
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
      btnEdit.className = 'btn btn-primary btn-sm btn-edit';
    } else {
      // Activar edición
      editMode.classList.add('active');
      viewMode.classList.add('hidden');
      btnEdit.innerHTML = '<i class="fas fa-times"></i> Cancelar';
      btnEdit.className = 'btn btn-secondary btn-sm btn-edit';
    }
  }

  function switchTab(tabName) {
    // Ocultar todos los contenidos de tabs
    document.querySelectorAll('.tab-content').forEach(content => {
      content.classList.remove('active');
    });
    
    // Remover clase active de todos los tabs
    document.querySelectorAll('.tab').forEach(tab => {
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
<div class="page-content">

  <!-- Header del perfil -->
  <div class="perfil-card">
    <div class="perfil-header">
      <div class="avatar-container">
        <div class="perfil-avatar">
          <?php echo strtoupper(substr($datos_usuario['nombre'], 0, 1) . substr($datos_usuario['apellido'], 0, 1)); ?>
        </div>
        <div class="rol-badge"><?php echo ucfirst($datos_usuario['rol']); ?></div>
      </div>
      <h2 class="text-primary mb-0"><?php echo htmlspecialchars($datos_usuario['nombre'] . ' ' . $datos_usuario['apellido']); ?></h2>
      <p class="text-muted mb-2"><?php echo htmlspecialchars($datos_usuario['nombre_cargo'] ?? 'Sin cargo asignado'); ?></p>
      <small class="text-muted">
        <i class="fas fa-calendar"></i> 
        Miembro desde: <?php echo date('d/m/Y', strtotime($datos_usuario['fecha_creacion'])); ?>
      </small>
    </div>

    <!-- Tabs de navegación -->
    <div class="tabs">
      <div class="tab active" onclick="switchTab('personal')">
        <i class="fas fa-user"></i> Datos Personales
      </div>
      <div class="tab" onclick="switchTab('laboral')">
        <i class="fas fa-briefcase"></i> Información Laboral
      </div>
      <div class="tab" onclick="switchTab('seguridad')">
        <i class="fas fa-shield-alt"></i> Seguridad
      </div>
    </div>

    <!-- Contenido Tab: Datos Personales -->
    <div id="personal-content" class="tab-content active">
      <div class="info-section" style="position: relative;">
        <button id="personal-btn-edit" class="btn btn-primary btn-sm btn-edit" onclick="toggleEditMode('personal')">
          <i class="fas fa-edit"></i> Editar
        </button>

        <h5><i class="fas fa-user"></i> Información Personal</h5>

        <!-- MODO VISTA -->
        <div id="personal-view-mode" class="view-mode">
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-user"></i>
                </div>
                <div class="info-content">
                  <h6>Nombre Completo</h6>
                  <p><?php echo htmlspecialchars($datos_usuario['nombre'] . ' ' . $datos_usuario['apellido']); ?></p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-id-card"></i>
                </div>
                <div class="info-content">
                  <h6>DNI</h6>
                  <p><?php echo htmlspecialchars($datos_usuario['dni'] ?? 'No registrado'); ?></p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-envelope"></i>
                </div>
                <div class="info-content">
                  <h6>Correo Electrónico</h6>
                  <p><?php echo htmlspecialchars($datos_usuario['email'] ?? $datos_usuario['correo'] ?? 'No registrado'); ?></p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-phone"></i>
                </div>
                <div class="info-content">
                  <h6>Teléfono</h6>
                  <p><?php echo htmlspecialchars($datos_usuario['telefono'] ?? 'No registrado'); ?></p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="info-content">
                  <h6>Dirección</h6>
                  <p><?php echo htmlspecialchars($datos_usuario['direccion'] ?? 'No registrada'); ?></p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-venus-mars"></i>
                </div>
                <div class="info-content">
                  <h6>Género</h6>
                  <p><?php echo htmlspecialchars(ucfirst($datos_usuario['genero'] ?? 'No especificado')); ?></p>
                </div>
              </div>
            </div>

            <?php if ($datos_usuario['fecha_nacimiento']): ?>
            <div class="col-md-6 mb-3">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-birthday-cake"></i>
                </div>
                <div class="info-content">
                  <h6>Fecha de Nacimiento</h6>
                  <p><?php echo date('d/m/Y', strtotime($datos_usuario['fecha_nacimiento'])); ?></p>
                </div>
              </div>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- MODO EDICIÓN -->
        <div id="personal-edit-mode" class="edit-mode">
          <form action="" method="POST" onsubmit="return validarFormulario()">
            <div class="row">
              <div class="col-md-6 mb-4">
                <div class="fl-flex-label">
                  <input type="text" 
                         placeholder="Nombre *" 
                         class="input input__text" 
                         name="txtnombre" 
                         value="<?php echo htmlspecialchars($datos_usuario['nombre']); ?>" 
                         required>
                  <label>Nombre</label>
                </div>
              </div>

              <div class="col-md-6 mb-4">
                <div class="fl-flex-label">
                  <input type="text" 
                         placeholder="Apellido *" 
                         class="input input__text" 
                         name="txtapellido" 
                         value="<?php echo htmlspecialchars($datos_usuario['apellido']); ?>" 
                         required>
                  <label>Apellido</label>
                </div>
              </div>

              <div class="col-md-6 mb-4">
                <div class="fl-flex-label">
                  <input type="text" 
                         id="telefono"
                         placeholder="Teléfono (9 dígitos)" 
                         class="input input__text" 
                         name="txttelefono" 
                         value="<?php echo htmlspecialchars($datos_usuario['telefono'] ?? ''); ?>"
                         maxlength="9">
                  <label>Teléfono</label>
                </div>
              </div>

              <div class="col-md-6 mb-4">
                <div class="fl-flex-label">
                  <input type="text" 
                         placeholder="Dirección" 
                         class="input input__text" 
                         name="txtdireccion" 
                         value="<?php echo htmlspecialchars($datos_usuario['direccion'] ?? ''); ?>">
                  <label>Dirección</label>
                </div>
              </div>
            </div>

            <div class="text-right mt-4">
              <button type="button" class="btn btn-secondary btn-rounded" onclick="toggleEditMode('personal')">
                <i class="fas fa-times"></i> Cancelar
              </button>
              <button type="submit" name="btn-actualizar-personal" class="btn btn-success btn-rounded">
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
        
        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-user-tie"></i>
              </div>
              <div class="info-content">
                <h6>Cargo</h6>
                <p><?php echo htmlspecialchars($datos_usuario['nombre_cargo'] ?? 'Sin cargo asignado'); ?></p>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-clock"></i>
              </div>
              <div class="info-content">
                <h6>Horario</h6>
                <p><?php echo htmlspecialchars($datos_usuario['descripcion_horario'] ?? 'Sin horario asignado'); ?></p>
              </div>
            </div>
          </div>

          <?php if ($datos_usuario['hora_entrada'] && $datos_usuario['hora_salida']): ?>
          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-sign-in-alt"></i>
              </div>
              <div class="info-content">
                <h6>Hora de Entrada</h6>
                <p><?php echo date('H:i', strtotime($datos_usuario['hora_entrada'])); ?></p>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-sign-out-alt"></i>
              </div>
              <div class="info-content">
                <h6>Hora de Salida</h6>
                <p><?php echo date('H:i', strtotime($datos_usuario['hora_salida'])); ?></p>
              </div>
            </div>
          </div>
          <?php endif; ?>

          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-calendar-plus"></i>
              </div>
              <div class="info-content">
                <h6>Fecha de Ingreso</h6>
                <p><?php echo $datos_usuario['fecha_ingreso'] ? date('d/m/Y', strtotime($datos_usuario['fecha_ingreso'])) : 'No registrada'; ?></p>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-file-contract"></i>
              </div>
              <div class="info-content">
                <h6>Tipo de Contrato</h6>
                <p><?php echo htmlspecialchars(ucfirst($datos_usuario['tipo_contrato'] ?? 'No especificado')); ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contenido Tab: Seguridad -->
    <div id="seguridad-content" class="tab-content">
      <div class="info-section password-section">
        <h5><i class="fas fa-shield-alt"></i> Configuración de Seguridad</h5>
        
        <div class="row mb-4">
          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-user"></i>
              </div>
              <div class="info-content">
                <h6>Usuario</h6>
                <p><?php echo htmlspecialchars($datos_usuario['usuario']); ?></p>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-clock"></i>
              </div>
              <div class="info-content">
                <h6>Último Acceso</h6>
                <p><?php echo $datos_usuario['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($datos_usuario['ultimo_acceso'])) : 'Nunca'; ?></p>
              </div>
            </div>
          </div>
        </div>

        <h6 class="mb-3" style="color: white;"><i class="fas fa-key"></i> Cambiar Contraseña</h6>
        
        <form action="" method="POST" onsubmit="return validarPassword()">
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="fl-flex-label">
                <input type="password" 
                       placeholder="Contraseña actual" 
                       class="input input__text" 
                       name="password_actual" 
                       required>
                <label>Contraseña Actual</label>
              </div>
            </div>

            <div class="col-md-4 mb-3">
              <div class="fl-flex-label">
                <input type="password" 
                       id="password_nueva"
                       placeholder="Nueva contraseña" 
                       class="input input__text" 
                       name="password_nueva" 
                       required>
                <label>Nueva Contraseña</label>
              </div>
            </div>

            <div class="col-md-4 mb-3">
              <div class="fl-flex-label">
                <input type="password" 
                       id="password_confirmar"
                       placeholder="Confirmar contraseña" 
                       class="input input__text" 
                       name="password_confirmar" 
                       required>
                <label>Confirmar Contraseña</label>
              </div>
            </div>
          </div>

          <div class="text-right mt-3">
            <button type="submit" name="btn-cambiar-password" class="btn btn-warning btn-rounded">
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