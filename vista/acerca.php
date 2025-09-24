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
  /* Activo en sidebar específico para acerca */
  ul li:nth-child(6).activo {
    background: #1F2322 !important;
    color: #ffffff !important;
  }

  /* Título de página minimalista */
  .page-title {
    color: #343a40;
    font-weight: 400;
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    font-family: system-ui, -apple-system, sans-serif;
  }

  /* Tarjeta de empresa minimalista */
  .empresa-card {
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 2rem;
    margin-bottom: 1.5rem;
    box-shadow: none;
    position: relative;
  }
  
  .empresa-header {
    text-align: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #dee2e6;
  }
  
  .empresa-logo {
    width: 60px;
    height: 60px;
    background: #1F2322;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: #ffffff;
    font-size: 1.25rem;
    font-weight: 600;
  }
  
  .info-item {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding: 1rem;
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    border-left: 3px solid #1F2322;
  }
  
  .info-icon {
    width: 36px;
    height: 36px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: #1F2322;
    font-size: 0.875rem;
  }
  
  .info-content h6 {
    margin: 0;
    color: #6c757d;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 500;
  }
  
  .info-content p {
    margin: 0.25rem 0 0 0;
    font-size: 0.875rem;
    font-weight: 400;
    color: #343a40;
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
    position: absolute !important;
    top: 1.5rem !important;
    right: 1.5rem !important;
    background: #000000 !important;
    border: 1px solid #000000 !important;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
    border-radius: 6px !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.5rem !important;
    transition: all 0.2s ease !important;
    box-shadow: none !important;
  }

  .btn-edit:hover,
  .btn-edit:focus,
  .btn-edit:active {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
    transform: none !important;
    box-shadow: none !important;
  }

  /* Forzar estilos con máxima especificidad */
  button.btn-edit,
  .empresa-card button.btn-edit,
  .page-content button.btn-edit {
    background: #000000 !important;
    border-color: #000000 !important;
    color: #ffffff !important;
  }

  button.btn-edit:hover,
  .empresa-card button.btn-edit:hover,
  .page-content button.btn-edit:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  /* Botones minimalistas */
  .btn-primary {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
    border-radius: 6px !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    transition: all 0.2s ease !important;
    box-shadow: none !important;
  }

  .btn-primary:hover {
    background: #2a2e2d !important;
    border-color: #2a2e2d !important;
    color: #ffffff !important;
    transform: none !important;
    box-shadow: none !important;
  }

  .btn-secondary {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: rgb(0, 0, 0) !important;
    padding: 0.5rem 1rem !important;
    border-radius: 6px !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    transition: all 0.2s ease !important;
    box-shadow: none !important;
  }

  .btn-secondary:hover {
    background: #f8f9fa !important;
    border-color: #adb5bd !important;
    color: rgb(0, 0, 0) !important;
    transform: none !important;
    box-shadow: none !important;
  }

  /* Formularios minimalistas */
  .form-control {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    background: #ffffff;
    color: #343a40;
    transition: border-color 0.2s ease;
  }

  .form-control:focus {
    outline: none;
    border-color: #1F2322;
    box-shadow: 0 0 0 2px rgba(31, 35, 34, 0.1);
  }

  .form-label {
    color: #343a40;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
  }
  
  /* Estilos para notificaciones */
  .notification {
    position: fixed;
    top: 1.5rem;
    right: 1.5rem;
    padding: 1rem 1.5rem;
    border-radius: 6px;
    color: #ffffff;
    font-weight: 500;
    font-size: 0.875rem;
    z-index: 1000;
    border: none;
    box-shadow: none;
    transform: translateX(400px);
    transition: transform 0.3s ease-in-out;
  }
  
  .notification.show {
    transform: translateX(0);
  }
  
  .notification.success {
    background: #28a745;
  }
  
  .notification.error {
    background: #dc3545;
  }
  
  .notification i {
    margin-right: 0.5rem;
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
    
    // Forzar estilos después del cambio
    setTimeout(() => {
      forceButtonStyles();
    }, 100);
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
        <h2 style="color: #343a40; font-weight: 600; margin: 0;"><?php echo htmlspecialchars($datos_empresa['nombre']); ?></h2>
        <p style="color: #6c757d; margin: 0.5rem 0 0 0; font-size: 0.875rem;">Datos corporativos</p>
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
        <h2 style="color: #343a40; font-weight: 600; margin: 0;">Editar Datos de la Empresa</h2>
        <p style="color: #6c757d; margin: 0.5rem 0 0 0; font-size: 0.875rem;">Modifica la información de tu empresa</p>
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
          <button type="su  bmit" name="btn-actualizar" class="btn btn-success btn-rounded">
            <i class="fas fa-save"></i> Guardar Cambios
          </button>
        </div>
      </form>
    </div>

  </div>


</div>

<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>