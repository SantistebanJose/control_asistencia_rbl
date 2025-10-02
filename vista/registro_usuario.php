<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}
?>

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
  /* Layout específico para registro_usuario.php */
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
    color:rgb(31, 35, 34);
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
    border-color:rgb(194, 199, 204);
    box-shadow: 0 0 0 3px rgba(31, 121, 216, 0.1);
  }

  .form-control-modern:invalid {
    border-color:rgb(163, 163, 163);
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

  /* Botón Cancelar */
  .btn-cancelar {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: #1F2322 !important;
  }

  .btn-cancelar:hover {
    background: #f8f9fa !important;
    color: #1F2322 !important;
  }

  /* Botón Limpiar */
  .btn-limpiar {
    background: #6c757d !important;
    border: 1px solid #6c757d !important;
    color: #ffffff !important;
  }

  .btn-limpiar:hover {
    background: #5a6268 !important;
    border-color: #5a6268 !important;
    color: #ffffff !important;
  }

  /* Botón Guardar */
  .btn-guardar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
  }

  .btn-guardar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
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

<script>
  function advertencia(event) {
    var not = confirm("¿Está seguro de eliminar este registro?");
    if (!not) {
      event.preventDefault();
    }
    return not;
  }

  // Validación en tiempo real
  function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
  }

  function validarTelefono(telefono) {
    const regex = /^[0-9]{9}$/; // 9 dígitos para Perú
    return regex.test(telefono);
  }

  function validarFormulario() {
    const email = document.getElementById('email').value;
    const telefono = document.getElementById('telefono').value;
    const password = document.getElementById('password').value;
    const confirmarPassword = document.getElementById('confirmar_password').value;

    // Validar email
    if (email && !validarEmail(email)) {
      alert('Por favor ingrese un email válido');
      return false;
    }

    // Validar teléfono
    if (telefono && !validarTelefono(telefono)) {
      alert('El teléfono debe tener 9 dígitos');
      return false;
    }

    // Validar contraseñas
    if (password !== confirmarPassword) {
      alert('Las contraseñas no coinciden');
      return false;
    }

    if (password.length < 6) {
      alert('La contraseña debe tener al menos 6 caracteres');
      return false;
    }

    return true;
  }

  // Función para cargar empleados via AJAX
  function cargarEmpleados() {
    const select = document.getElementById('empleado_select');
    const loading = document.getElementById('empleado-loading');
    
    if (select) {
      // Mostrar indicador de carga
      if (loading) {
        loading.style.display = 'block';
      }
      
      fetch('../controlador/obtener_empleados.php')
        .then(response => {
          if (!response.ok) {
            throw new Error('Error en la respuesta del servidor: ' + response.status);
          }
          return response.json();
        })
        .then(data => {
          console.log('Datos recibidos:', data);
          
          // Ocultar indicador de carga
          if (loading) {
            loading.style.display = 'none';
          }
          
          select.innerHTML = '<option value="">Seleccionar empleado (opcional)</option>';
          
          if (data.error) {
            console.error('Error del servidor:', data.error);
            select.innerHTML = '<option value="">Error al cargar empleados</option>';
            return;
          }
          
          if (data.length === 0) {
            select.innerHTML = '<option value="">No hay empleados disponibles</option>';
            return;
          }
          
          data.forEach(empleado => {
            const option = document.createElement('option');
            option.value = empleado.id_empleado;
            
            if (empleado.tiene_usuario == 1) {
              // Empleado con usuario - mostrar pero deshabilitado
              option.textContent = `${empleado.nombre} ${empleado.apellido} - ${empleado.cargo} (Ya tiene usuario)`;
              option.disabled = true;
              option.style.color = '#999';
            } else {
              // Empleado sin usuario - disponible para selección
              option.textContent = `${empleado.nombre} ${empleado.apellido} - ${empleado.cargo}`;
            }
            
            select.appendChild(option);
          });
        })
        .catch(error => {
          console.error('Error cargando empleados:', error);
          
          // Ocultar indicador de carga
          if (loading) {
            loading.style.display = 'none';
          }
          
          select.innerHTML = '<option value="">Error al cargar empleados</option>';
        });
    }
  }

  // Cargar empleados al cargar la página
  document.addEventListener('DOMContentLoaded', cargarEmpleados);
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <?php 
  include_once('../controlador/controlador_registrar_usuario.php');
  ?>

  <div class="form-container">
    <div class="form-section">
      <h4 class="lbl-titulo">
        Registro de Usuarios
      </h4>
    </div>
    
    <form action="" method="POST" onsubmit="return validarFormulario()">
      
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
                <label for="txtnombre">Nombre <span class="required-field">*</span></label>
                <input type="text" id="txtnombre" class="form-control-modern" name="txtnombre" required>
              </div>
              
              <div class="form-group">
                <label for="txtapellido">Apellido <span class="required-field">*</span></label>
                <input type="text" id="txtapellido" class="form-control-modern" name="txtapellido" required>
              </div>
              
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" class="form-control-modern" name="txtemail">
                <div class="form-text">Opcional - Para recuperar contraseña</div>
              </div>
              
              <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" class="form-control-modern" name="txttelefono" maxlength="9" placeholder="9 dígitos">
                <div class="form-text">Opcional - Solo números</div>
              </div>
            </div>

            <!-- Relación con Empleado -->
            <div class="form-section">
              <h5><i class="fa-solid fa-link"></i> Relación con Empleado</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="empleado_select">Empleado</label>
                <select id="empleado_select" class="form-control-modern" name="txtid_empleado">
                  <option value="">Cargando empleados...</option>
                </select>
                <div class="form-text">Opcional - Vincular este usuario con un empleado existente</div>
                <div class="form-text" style="color: #6c757d; font-size: 11px; margin-top: 2px;">
                  <i class="fas fa-info-circle"></i> Los empleados con usuario aparecen deshabilitados
                </div>
                <div id="empleado-loading" style="display: none; color: #6c757d; font-size: 12px; margin-top: 5px;">
                  <i class="fas fa-spinner fa-spin"></i> Cargando empleados...
                </div>
              </div>
            </div>
          </div>

          <!-- Columna Derecha -->
          <div class="col-lg-6">
            <!-- Información de Acceso -->
            <div class="form-section">
              <h5><i class="fa-solid fa-key"></i> Información de Acceso</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="txtusuario">Nombre de Usuario <span class="required-field">*</span></label>
                <input type="text" id="txtusuario" class="form-control-modern" name="txtusuario" required minlength="3">
                <div class="form-text">Mínimo 3 caracteres</div>
              </div>
              
              <div class="form-group">
                <label for="txtrol">Rol <span class="required-field">*</span></label>
                <select id="txtrol" class="form-control-modern" name="txtrol" required>
                  <option value="">Seleccionar Rol</option>
                  <option value="usuario">Usuario</option>
                  <?php if($_SESSION['rol'] == 'admin'): ?>
                    <option value="supervisor">Supervisor</option>
                    <option value="admin">Administrador</option>
                  <?php endif; ?>
                </select>
              </div>
              
              <div class="form-group">
                <label for="password">Contraseña <span class="required-field">*</span></label>
                <input type="password" id="password" class="form-control-modern" name="txtpassword" required minlength="6">
                <div class="form-text">Mínimo 6 caracteres</div>
              </div>
              
              <div class="form-group">
                <label for="confirmar_password">Confirmar Contraseña <span class="required-field">*</span></label>
                <input type="password" id="confirmar_password" class="form-control-modern" name="txtconfirmar_password" required minlength="6">
              </div>
            </div>

            <!-- Estado del Usuario -->
            <div class="form-section">
              <h5><i class="fa-solid fa-toggle-on"></i> Estado del Usuario</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="txtestado">Estado</label>
                <select id="txtestado" class="form-control-modern" name="txtestado">
                  <option value="1" selected>Activo</option>
                  <option value="0">Inactivo</option>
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
          <a href="usuario.php" class="btn-modern btn-cancelar">
            <span class="material-icons">close</span> Cancelar
          </a>
          <button type="reset" class="btn-modern btn-limpiar">
            <span class="material-icons">clear</span> Limpiar
          </button>
          <button type="submit" value="ok" name="btn-registrar" class="btn-modern btn-guardar">
            <span class="material-icons">save</span> Guardar Usuario
          </button>
        </div>
      </div>

    </form>
  </div>

</div>

</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>