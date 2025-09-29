<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}
?>

<style>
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

  .btn-formulario {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    border-radius: 4px;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    height: 36px !important;
    transition: all 0.2s ease !important;
  }
  .btn-formulario:hover {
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

  @media (max-width: 768px) {
    .form-actions {
      flex-direction: column;
      align-items: stretch;
    }
    
    .form-actions .btn-group {
      justify-content: center;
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
    if (select) {
      fetch('../controlador/obtener_empleados.php')
        .then(response => response.json())
        .then(data => {
          select.innerHTML = '<option value="">Seleccionar empleado (opcional)</option>';
          data.forEach(empleado => {
            const option = document.createElement('option');
            option.value = empleado.id_empleado;
            option.textContent = `${empleado.nombre} ${empleado.apellido} - ${empleado.cargo}`;
            select.appendChild(option);
          });
        })
        .catch(error => {
          console.error('Error cargando empleados:', error);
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
          <a href="usuario.php" class="btn-formulario">
            <i class="fa-solid fa-times"></i> Cancelar
          </a>
          <button type="reset" class="btn-formulario">
            <i class="fa-solid fa-eraser"></i> Limpiar
          </button>
          <button type="submit" value="ok" name="btn-registrar" class="btn-formulario">
            <i class="fa-solid fa-save"></i> Guardar Usuario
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