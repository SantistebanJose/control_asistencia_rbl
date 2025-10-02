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
  /* Layout específico para acerca.php */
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

  /* Mejoras en la distribución */
  .page-header {
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e9ecef;
  }

  .page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
  }

  .page-subtitle {
    color: #6c757d;
    font-size: 0.95rem;
    margin-bottom: 0;
  }

  .content-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
    overflow: hidden;
  }

  .section-header {
    padding: 1.25rem 1.5rem;
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .section-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .section-content {
    padding: 1.5rem;
  }

  .page-content.sidebar-collapsed {
    margin-left: 60px;
    width: calc(100% - 60px);
  }

  /* Desktop - 4 columnas horizontales */
  @media (min-width: 769px) {
    .row {
      display: flex !important;
      flex-wrap: nowrap !important;
      gap: 1rem !important;
    }
    
    .row .col-md-3 {
      flex: 0 0 25% !important;
      max-width: 25% !important;
      width: 25% !important;
      padding: 0 0.5rem !important;
    }
    
    .stats-card {
      padding: 1.5rem;
      margin-bottom: 1rem;
      height: auto;
    }
    
    .stats-number {
      font-size: 3rem;
    }
    
    .stats-label {
      font-size: 0.875rem;
    }
  }

  /* Responsive */
  @media (max-width: 768px) {
    .page-content {
      margin-left: 60px;
      margin-top: 70px;
      padding: 15px 20px;
      width: calc(100% - 60px);
    }

    .page-header {
      margin-bottom: 1.5rem;
    }

    .page-title {
      font-size: 1.5rem;
    }

    .section-header {
      padding: 1rem 1.25rem;
    }

    .section-content {
      padding: 1.25rem;
    }
    
    /* Tarjetas responsivas - 2x2 en tablet */
    .row .col-md-3 {
      flex: 0 0 50%;
      max-width: 50%;
      margin-bottom: 1rem;
    }
    
    .stats-card {
      padding: 0.75rem;
      margin-bottom: 0.5rem;
      height: auto;
      min-height: 80px;
    }
    
    .stats-number {
      font-size: 2rem;
    }
    
    .stats-label {
      font-size: 0.8rem;
    }
  }

  @media (max-width: 576px) {
    .page-content {
      margin-left: 50px;
      margin-top: 60px;
      padding: 10px 15px;
      width: calc(100% - 50px);
    }

    .page-header {
      margin-bottom: 1rem;
    }

    .page-title {
      font-size: 1.25rem;
    }

    .section-header {
      padding: 0.875rem 1rem;
    }

    .section-content {
      padding: 1rem;
    }
    
    /* Tarjetas responsivas - 1x4 en móvil */
    .row .col-md-3 {
      flex: 0 0 100%;
      max-width: 100%;
      margin-bottom: 0.5rem;
    }
    
    .stats-card {
      padding: 0.6rem;
      margin-bottom: 0.5rem;
      min-height: 70px;
    }
    
    .stats-number {
      font-size: 1.5rem;
    }
    
    .stats-label {
      font-size: 0.75rem;
    }

    .stats-card {
      padding: 0.5rem;
      min-height: 60px;
    }
  }

  /* Tablas Responsivas */
  .table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #dee2e6;
    border-radius: 8px;
  }

  .table-responsive table {
    margin-bottom: 0;
    width: 100%;
    min-width: 500px;
  }

  /* Ocultar columnas menos importantes en móvil */
  @media (max-width: 768px) {
    .table th:nth-child(3),
    .table td:nth-child(3),
    .table th:nth-child(4),
    .table td:nth-child(4) {
      display: none;
    }
  }

  @media (max-width: 576px) {
    .table th:nth-child(2),
    .table td:nth-child(2),
    .table th:nth-child(5),
    .table td:nth-child(5) {
      display: none;
    }
  }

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

  /* Estilos para campos de entrada en tarjetas */
  .info-card-input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #e1e5e9;
    border-radius: 6px;
    font-size: 0.9rem;
    background: #ffffff;
    color: #2c3e50;
    transition: all 0.3s ease;
    margin-top: 0.25rem;
  }

  .info-card-input:focus {
    outline: none;
    border-color: #1F2322;
    box-shadow: 0 0 0 2px rgba(31, 35, 34, 0.1);
  }

  .form-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
  }
</style>

<script>
  // Función para activar modo edición
  function activarEdicion() {
    // Ocultar textos y mostrar campos de entrada
    document.getElementById('nombre-display').style.display = 'none';
    document.getElementById('nombre-input').style.display = 'block';
    
    document.getElementById('ruc-display').style.display = 'none';
    document.getElementById('ruc-input').style.display = 'block';
    
    document.getElementById('telefono-display').style.display = 'none';
    document.getElementById('telefono-input').style.display = 'block';
    
    document.getElementById('ubicacion-display').style.display = 'none';
    document.getElementById('ubicacion-input').style.display = 'block';
    
    // Mostrar botones de acción
    document.getElementById('action-buttons').style.display = 'flex';
    
    // Cambiar texto del botón editar
    const editButton = document.getElementById('btn-edit');
    editButton.innerHTML = '<span class="material-icons">close</span>Cancelar';
    editButton.onclick = cancelarEdicion;
  }

  // Función para cancelar edición
  function cancelarEdicion() {
    // Mostrar textos y ocultar campos de entrada
    document.getElementById('nombre-display').style.display = 'block';
    document.getElementById('nombre-input').style.display = 'none';
    
    document.getElementById('ruc-display').style.display = 'block';
    document.getElementById('ruc-input').style.display = 'none';
    
    document.getElementById('telefono-display').style.display = 'block';
    document.getElementById('telefono-input').style.display = 'none';
    
    document.getElementById('ubicacion-display').style.display = 'block';
    document.getElementById('ubicacion-input').style.display = 'none';
    
    // Ocultar botones de acción
    document.getElementById('action-buttons').style.display = 'none';
    
    // Restaurar botón editar
    const editButton = document.getElementById('btn-edit');
    editButton.innerHTML = '<span class="material-icons">edit</span>Editar Datos';
    editButton.onclick = activarEdicion;
  }

  // Función para guardar cambios
  function guardarCambios() {
    // Validar campos obligatorios
    const nombre = document.getElementById('nombre-input').value.trim();
    const ruc = document.getElementById('ruc-input').value.trim();
    const telefono = document.getElementById('telefono-input').value.trim();
    const ubicacion = document.getElementById('ubicacion-input').value.trim();
    
    if (nombre === '') {
      alert('El nombre de la empresa es obligatorio');
      return;
    }
    
    // Validar RUC si se proporciona
    if (ruc && !validarRUC(ruc)) {
      alert('El RUC debe tener 11 dígitos');
      return;
    }
    
    // Validar teléfono si se proporciona
    if (telefono && !validarTelefono(telefono)) {
      alert('El teléfono debe tener 9 dígitos');
      return;
    }
    
    // Llenar el formulario oculto
    document.getElementById('form-nombre').value = nombre;
    document.getElementById('form-ruc').value = ruc;
    document.getElementById('form-telefono').value = telefono;
    document.getElementById('form-ubicacion').value = ubicacion;
    
    // Actualizar los valores mostrados inmediatamente
    actualizarValoresMostrados();
    
    // Enviar formulario
    document.getElementById('update-form').submit();
  }

  // Función para actualizar los valores mostrados después de guardar
  function actualizarValoresMostrados() {
    const nombre = document.getElementById('nombre-input').value.trim();
    const ruc = document.getElementById('ruc-input').value.trim();
    const telefono = document.getElementById('telefono-input').value.trim();
    const ubicacion = document.getElementById('ubicacion-input').value.trim();
    
    // Actualizar los valores mostrados
    document.getElementById('nombre-display').textContent = nombre || 'No registrado';
    document.getElementById('ruc-display').textContent = ruc || 'No registrado';
    document.getElementById('telefono-display').textContent = telefono || 'No registrado';
    document.getElementById('ubicacion-display').textContent = ubicacion || 'No registrada';
  }

  function validarRUC(ruc) {
    const regex = /^[0-9]{11}$/;
    return regex.test(ruc);
  }

  function validarTelefono(telefono) {
    const regex = /^[0-9]{9}$/;
    return regex.test(telefono);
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
    <button id="btn-edit" class="btn-edit" onclick="activarEdicion()">
      <span class="material-icons">edit</span> Editar Datos
    </button>

    <!-- MODO VISTA/EDICIÓN -->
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
          <div class="info-card-value">
            <span id="nombre-display"><?php echo htmlspecialchars($datos_empresa['nombre']); ?></span>
            <input type="text" id="nombre-input" class="info-card-input" value="<?php echo htmlspecialchars($datos_empresa['nombre']); ?>" style="display: none;">
          </div>
        </div>
      </div>

      <div class="info-card">
        <div class="info-card-icon">
          <i class="fas fa-id-card"></i>
        </div>
        <div class="info-card-content">
          <span class="info-card-label">RUC</span>
          <div class="info-card-value">
            <span id="ruc-display"><?php echo htmlspecialchars($datos_empresa['ruc'] ?? 'No registrado'); ?></span>
            <input type="text" id="ruc-input" class="info-card-input" value="<?php echo htmlspecialchars($datos_empresa['ruc'] ?? ''); ?>" maxlength="11" style="display: none;">
          </div>
        </div>
      </div>

      <div class="info-card">
        <div class="info-card-icon">
          <i class="fas fa-phone"></i>
        </div>
        <div class="info-card-content">
          <span class="info-card-label">TELÉFONO</span>
          <div class="info-card-value">
            <span id="telefono-display"><?php echo htmlspecialchars($datos_empresa['telefono'] ?? 'No registrado'); ?></span>
            <input type="text" id="telefono-input" class="info-card-input" value="<?php echo htmlspecialchars($datos_empresa['telefono'] ?? ''); ?>" maxlength="9" style="display: none;">
          </div>
        </div>
      </div>

      <div class="info-card">
        <div class="info-card-icon">
          <i class="fas fa-map-marker-alt"></i>
        </div>
        <div class="info-card-content">
          <span class="info-card-label">UBICACIÓN</span>
          <div class="info-card-value">
            <span id="ubicacion-display"><?php echo htmlspecialchars($datos_empresa['ubicacion'] ?? 'No registrada'); ?></span>
            <input type="text" id="ubicacion-input" class="info-card-input" value="<?php echo htmlspecialchars($datos_empresa['ubicacion'] ?? ''); ?>" style="display: none;">
          </div>
        </div>
      </div>
    </div>
    
    <!-- Botones de acción (ocultos por defecto) -->
    <div id="action-buttons" class="form-actions" style="display: none;">
      <button type="button" class="btn-form-cancel" onclick="cancelarEdicion()">
        <span class="material-icons">close</span>
        Cancelar
      </button>
      <button type="button" class="btn-form-save" onclick="guardarCambios()">
        <span class="material-icons">save</span>
        Guardar Cambios
      </button>
    </div>
    
    <!-- Formulario oculto para enviar datos -->
    <form id="update-form" action="" method="POST" style="display: none;">
      <input type="hidden" name="txtnombre" id="form-nombre">
      <input type="hidden" name="txtruc" id="form-ruc">
      <input type="hidden" name="txttelefono" id="form-telefono">
      <input type="hidden" name="txtubicacion" id="form-ubicacion">
      <input type="hidden" name="btn-actualizar" value="1">
    </form>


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