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
    font-size: 1.5rem;
    font-weight: 400;
    color: #343a40;
    margin-bottom: 1.5rem;
    font-family: system-ui, -apple-system, sans-serif;
  }

  /* Tarjetas de estadísticas */
  .stats-card {
    background: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    text-align: left;
    box-shadow: none;
    transition: all 0.2s ease;
  }

  .stats-card:hover {
    border-color:rgb(255, 255, 255);
    transform: none;
    box-shadow: none;
  }
  
  .stats-label {
    font-size: 0.875rem;
    color: #6c757d;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  /* Contenedor principal */
  .empresa-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
  }

  /* Header de la empresa */
  .empresa-header {
    text-align: center;
    padding: 2rem 0;
    border-bottom: 1px solid #dee2e6;
    margin-bottom: 2rem;
  }

  .empresa-logo {
    background: #1F2322;
    border-radius: 50%;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
  }

  .empresa-iniciales {
    color: #ffffff;
    font-size: 1.5rem;
    font-weight: 600;
    letter-spacing: 1px;
  }

  .empresa-nombre {
    color: #343a40;
    font-size: 1.75rem;
    font-weight: 600;
    margin: 0 0 0.5rem 0;
  }

  .empresa-subtitulo {
    color: #6c757d;
    font-size: 0.875rem;
    margin: 0;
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

  /* Botón Editar - Estilo principal */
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

  /* Botones del formulario */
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

  /* Formularios minimalistas */
  .form-control {
    border: none;
    border-bottom: 2px solid #ffc107;
    border-radius: 0;
    padding: 0.5rem 0;
    font-size: 1rem;
    font-weight: 600;
    transition: all 0.2s ease;
    background: transparent;
    color: #343a40;
    box-shadow: none;
  }

  .form-control:focus {
    border-bottom-color: #ffc107;
    box-shadow: none;
    outline: none;
  }

  .form-label {
    font-weight: 600;
    color: #343a40;
    margin-bottom: 0.25rem;
    font-size: 0.875rem;
  }

  .form-text {
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 0.25rem;
    font-style: italic;
  }

  /* Contenedor de edición */
  .edit-mode {
    background: transparent;
    padding: 2rem;
    border-radius: 12px;
    margin-top: 1rem;
  }

  /* Logo de edición - circular negro */
  .edit-logo {
    background: #000000;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
  }

  .edit-logo i {
    color: #ffffff;
    font-size: 1.5rem;
  }

  /* Grupos de formulario */
  .form-group {
    margin-bottom: 1.5rem;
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

  /* Modo edición oculto por defecto */
  .edit-mode {
    display: none;
  }

  .edit-mode.active {
    display: block;
  }

  .view-mode.hidden {
    display: none;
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
      btnEdit.className = 'btn-edit';
    } else {
      // Activar edición
      editMode.classList.add('active');
      viewMode.classList.add('hidden');
      btnEdit.innerHTML = '<i class="fas fa-times"></i> Cancelar';
      btnEdit.className = 'btn-edit';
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
    <button id="btn-edit" class="btn-edit" onclick="toggleEditMode()">
      <i class="fas fa-edit"></i> Editar Datos
    </button>

    <!-- MODO VISTA -->
    <div id="view-mode" class="view-mode">
      <div class="empresa-header">
        <div class="empresa-logo">
          <span class="empresa-iniciales">RB</span>
        </div>
        <h2 class="empresa-nombre"><?php echo htmlspecialchars($datos_empresa['nombre']); ?></h2>
        <p class="empresa-subtitulo">Datos corporativos</p>
      </div>
      
      <div class="info-card-grid">
        <div class="info-card">
          <div class="info-card-icon">
            <i class="fas fa-building"></i>
          </div>
          <div class="info-card-content">
            <span class="info-card-label">NOMBRE DE LA EMPRESA</span>
            <p class="info-card-value"><?php echo htmlspecialchars($datos_empresa['nombre']); ?></p>
          </div>
        </div>

        <div class="info-card">
          <div class="info-card-icon">
            <i class="fas fa-id-card"></i>
          </div>
          <div class="info-card-content">
            <span class="info-card-label">RUC</span>
            <p class="info-card-value"><?php echo htmlspecialchars($datos_empresa['ruc'] ?? 'No registrado'); ?></p>
          </div>
        </div>

        <div class="info-card">
          <div class="info-card-icon">
            <i class="fas fa-phone"></i>
          </div>
          <div class="info-card-content">
            <span class="info-card-label">TELÉFONO</span>
            <p class="info-card-value"><?php echo htmlspecialchars($datos_empresa['telefono'] ?? 'No registrado'); ?></p>
          </div>
        </div>

        <div class="info-card">
          <div class="info-card-icon">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <div class="info-card-content">
            <span class="info-card-label">UBICACIÓN</span>
            <p class="info-card-value"><?php echo htmlspecialchars($datos_empresa['ubicacion'] ?? 'No registrada'); ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- MODO EDICIÓN -->
    <div id="edit-mode" class="edit-mode">
      <div class="empresa-header">
        <div class="empresa-logo edit-logo">
          <i class="fas fa-edit"></i>
        </div>
        <h2 style="color: #343a40; font-weight: 600; margin: 0;">Editar Datos de la Empresa</h2>
        <p style="color: #6c757d; margin: 0.5rem 0 0 0; font-size: 0.875rem;">Modifica la información de tu empresa</p>
      </div>

      <form action="" method="POST" onsubmit="return validarFormulario()">
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="form-group">
              <label class="form-label">Nombre de la Empresa</label>
              <input type="text" 
                     class="form-control" 
                     name="txtnombre" 
                     value="<?php echo htmlspecialchars($datos_empresa['nombre']); ?>" 
                     required>
              <small class="form-text">Nombre de la Empresa</small>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="form-group">
              <label class="form-label">RUC</label>
              <input type="text" 
                     id="ruc"
                     class="form-control" 
                     name="txtruc" 
                     value="<?php echo htmlspecialchars($datos_empresa['ruc'] ?? ''); ?>"
                     maxlength="11">
              <small class="form-text">Debe tener 11 dígitos</small>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="form-group">
              <label class="form-label">Teléfono</label>
              <input type="text" 
                     id="telefono"
                     class="form-control" 
                     name="txttelefono" 
                     value="<?php echo htmlspecialchars($datos_empresa['telefono'] ?? ''); ?>"
                     maxlength="9">
              <small class="form-text">Debe tener 9 dígitos</small>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="form-group">
              <label class="form-label">Ubicación</label>
              <input type="text" 
                     class="form-control" 
                     name="txtubicacion" 
                     value="<?php echo htmlspecialchars($datos_empresa['ubicacion'] ?? ''); ?>">
              <small class="form-text">Ubicación</small>
            </div>
          </div>
        </div>

        <div class="text-right mt-4">
          <button type="button" class="btn-form-cancel" onclick="toggleEditMode()">
            <i class="fas fa-times"></i> Cancelar
          </button>
          <button type="submit" class="btn-form-save" name="btn-actualizar">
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

<?php if (isset($mensaje_exito)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const notification = document.createElement('div');
  notification.className = 'notification success show';
  notification.textContent = '<?php echo $mensaje_exito; ?>';
  document.body.appendChild(notification);
  
  setTimeout(() => {
    notification.classList.remove('show');
    setTimeout(() => {
      document.body.removeChild(notification);
    }, 300);
  }, 3000);
});
</script>
<?php endif; ?>

<?php if (isset($mensaje_error)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const notification = document.createElement('div');
  notification.className = 'notification error show';
  notification.textContent = '<?php echo $mensaje_error; ?>';
  document.body.appendChild(notification);
  
  setTimeout(() => {
    notification.classList.remove('show');
    setTimeout(() => {
      document.body.removeChild(notification);
    }, 300);
  }, 5000);
});
</script>
<?php endif; ?>