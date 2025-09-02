<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}

// Incluir la conexión a la base de datos
include('../modelo/conexion.php');

// Obtener los datos de la empresa
$query_empresa = "SELECT * FROM empresa WHERE id_empresa = 1";
$resultado_empresa = mysqli_query($conexion, $query_empresa);
$datos_empresa = mysqli_fetch_assoc($resultado_empresa);

// Procesar formulario de actualización
if (isset($_POST['btn-actualizar'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['txtnombre']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['txttelefono']);
    $ubicacion = mysqli_real_escape_string($conexion, $_POST['txtubicacion']);
    $ruc = mysqli_real_escape_string($conexion, $_POST['txtruc']);
    
    $query_update = "UPDATE empresa SET 
                     nombre = '$nombre', 
                     telefono = '$telefono', 
                     ubicacion = '$ubicacion', 
                     ruc = '$ruc' 
                     WHERE id_empresa = 1";
    
    if (mysqli_query($conexion, $query_update)) {
        $mensaje_exito = "Datos de la empresa actualizados correctamente";
        $tipo_mensaje = "success";
        // Recargar los datos actualizados
        $resultado_empresa = mysqli_query($conexion, $query_empresa);
        $datos_empresa = mysqli_fetch_assoc($resultado_empresa);
    } else {
        $mensaje_error = "Error al actualizar los datos de la empresa: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}
?>

<style>
  ul li:nth-child(5).activo {
    background: rgb(11, 150, 214) !important;
  }
  
  .empresa-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    padding: 30px;
    margin-bottom: 20px;
  }
  
  .empresa-header {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e9ecef;
  }
  
  .empresa-logo {
    width: 80px;
    height: 80px;
    background: linear-gradient(45deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 24px;
    font-weight: bold;
  }
  
  .info-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #007bff;
  }
  
  .info-icon {
    width: 40px;
    height: 40px;
    background: #007bff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: white;
  }
  
  .info-content h6 {
    margin: 0;
    color: #6c757d;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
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
  
  .notification i {
    margin-right: 10px;
  }
</style>

<script>
  function toggleEditMode() {
    const viewMode = document.getElementById('view-mode');
    const editMode = document.getElementById('edit-mode');
    const btnEdit = document.getElementById('btn-edit');
    
    if (editMode.classList.contains('active')) {
      // Cancelar edición
      editMode.classList.remove('active');
      viewMode.classList.remove('hidden');
      btnEdit.innerHTML = '<i class="fas fa-edit"></i> Editar Datos';
      btnEdit.className = 'btn btn-primary btn-sm btn-edit';
    } else {
      // Activar edición
      editMode.classList.add('active');
      viewMode.classList.add('hidden');
      btnEdit.innerHTML = '<i class="fas fa-times"></i> Cancelar';
      btnEdit.className = 'btn btn-secondary btn-sm btn-edit';
    }
  }

  function validarRUC(ruc) {
    const regex = /^[0-9]{11}$/;
    return regex.test(ruc);
  }

  function validarTelefono(telefono) {
    const regex = /^[0-9]{9}$/;
    return regex.test(telefono);
  }

  function validarFormulario() {
    const telefono = document.getElementById('telefono').value;
    const ruc = document.getElementById('ruc').value;

    if (telefono && !validarTelefono(telefono)) {
      alert('El teléfono debe tener 9 dígitos');
      return false;
    }

    if (ruc && !validarRUC(ruc)) {
      alert('El RUC debe tener 11 dígitos');
      return false;
    }

    return true;
  }
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <div class="empresa-card" style="position: relative;">
    
    <!-- Botón de editar -->
    <button id="btn-edit" class="btn btn-primary btn-sm btn-edit" onclick="toggleEditMode()">
      <i class="fas fa-edit"></i> Editar Datos
    </button>

    <!-- MODO VISTA -->
    <div id="view-mode" class="view-mode">
      <div class="empresa-header">
        <div class="empresa-logo">
          <?php echo strtoupper(substr($datos_empresa['nombre'], 0, 2)); ?>
        </div>
        <h2 class="text-primary mb-0"><?php echo htmlspecialchars($datos_empresa['nombre']); ?></h2>
        <p class="text-muted">Información de la Empresa</p>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-building"></i>
            </div>
            <div class="info-content">
              <h6>Nombre de la Empresa</h6>
              <p><?php echo htmlspecialchars($datos_empresa['nombre']); ?></p>
            </div>
          </div>
        </div>

        <div class="col-md-6 mb-3">
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-id-card"></i>
            </div>
            <div class="info-content">
              <h6>RUC</h6>
              <p><?php echo htmlspecialchars($datos_empresa['ruc'] ?? 'No registrado'); ?></p>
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
              <p><?php echo htmlspecialchars($datos_empresa['telefono'] ?? 'No registrado'); ?></p>
            </div>
          </div>
        </div>

        <div class="col-md-6 mb-3">
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="info-content">
              <h6>Ubicación</h6>
              <p><?php echo htmlspecialchars($datos_empresa['ubicacion'] ?? 'No registrada'); ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- MODO EDICIÓN -->
    <div id="edit-mode" class="edit-mode">
      <div class="empresa-header">
        <div class="empresa-logo">
          <i class="fas fa-edit"></i>
        </div>
        <h2 class="text-primary mb-0">Editar Datos de la Empresa</h2>
        <p class="text-muted">Modifica la información de tu empresa</p>
      </div>

      <form action="" method="POST" onsubmit="return validarFormulario()">
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="fl-flex-label">
              <input type="text" 
                     placeholder="Nombre de la Empresa *" 
                     class="input input__text" 
                     name="txtnombre" 
                     value="<?php echo htmlspecialchars($datos_empresa['nombre']); ?>" 
                     required>
              <label>Nombre de la Empresa</label>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="fl-flex-label">
              <input type="text" 
                     id="ruc"
                     placeholder="RUC (11 dígitos)" 
                     class="input input__text" 
                     name="txtruc" 
                     value="<?php echo htmlspecialchars($datos_empresa['ruc'] ?? ''); ?>"
                     maxlength="11">
              <label>RUC</label>
              <small class="text-muted">Debe tener 11 dígitos</small>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="fl-flex-label">
              <input type="text" 
                     id="telefono"
                     placeholder="Teléfono (9 dígitos)" 
                     class="input input__text" 
                     name="txttelefono" 
                     value="<?php echo htmlspecialchars($datos_empresa['telefono'] ?? ''); ?>"
                     maxlength="9">
              <label>Teléfono</label>
              <small class="text-muted">Debe tener 9 dígitos</small>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="fl-flex-label">
              <input type="text" 
                     placeholder="Ubicación de la empresa" 
                     class="input input__text" 
                     name="txtubicacion" 
                     value="<?php echo htmlspecialchars($datos_empresa['ubicacion'] ?? ''); ?>">
              <label>Ubicación</label>
            </div>
          </div>
        </div>

        <div class="text-right mt-4">
          <button type="button" class="btn btn-secondary btn-rounded" onclick="toggleEditMode()">
            <i class="fas fa-times"></i> Cancelar
          </button>
          <button type="submit" name="btn-actualizar" class="btn btn-success btn-rounded">
            <i class="fas fa-save"></i> Guardar Cambios
          </button>
        </div>
      </form>
    </div>

  </div>

  <!-- Información adicional -->
  <div class="row">
    <div class="col-md-12">
      <div class="empresa-card">
        <h5 class="text-secondary border-bottom pb-2 mb-3">
          <i class="fas fa-info-circle"></i> Información del Sistema
        </h5>
        <div class="row">
          <div class="col-md-4">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-users"></i>
              </div>
              <div class="info-content">
                <h6>Empleados Registrados</h6>
                <p>
                  <?php 
                  $query_empleados = "SELECT COUNT(*) as total FROM empleado WHERE estado = 1";
                  $resultado_empleados = mysqli_query($conexion, $query_empleados);
                  $total_empleados = mysqli_fetch_assoc($resultado_empleados);
                  echo $total_empleados['total'];
                  ?>
                </p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-project-diagram"></i>
              </div>
              <div class="info-content">
                <h6>Proyectos Activos</h6>
                <p>
                  <?php 
                  $query_proyectos = "SELECT COUNT(*) as total FROM proyecto WHERE estado = 'activo'";
                  $resultado_proyectos = mysqli_query($conexion, $query_proyectos);
                  $total_proyectos = mysqli_fetch_assoc($resultado_proyectos);
                  echo $total_proyectos['total'];
                  ?>
                </p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="info-item">
              <div class="info-icon">
                <i class="fas fa-user-shield"></i>
              </div>
              <div class="info-content">
                <h6>Usuarios del Sistema</h6>
                <p>
                  <?php 
                  $query_usuarios = "SELECT COUNT(*) as total FROM usuario WHERE estado = 1";
                  $resultado_usuarios = mysqli_query($conexion, $query_usuarios);
                  $total_usuarios = mysqli_fetch_assoc($resultado_usuarios);
                  echo $total_usuarios['total'];
                  ?>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>