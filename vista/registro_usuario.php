<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}
?>

<style>
  ul li:nth-child(2).activo {
    background: rgb(11, 150, 214) !important;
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

  <h4 class="text-center text-secondary">REGISTRO DE USUARIOS</h4>
  <?php 
  include_once('../controlador/controlador_registrar_usuario.php');
  ?>

  <div class="row">
    <form action="" method="POST" onsubmit="return validarFormulario()">
      
      <!-- Información Personal -->
      <div class="col-12 mb-3">
        <h5 class="text-secondary border-bottom pb-2">Información Personal</h5>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <input type="text" placeholder="Nombre *" class="input input__text" name="txtnombre" required>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <input type="text" placeholder="Apellido *" class="input input__text" name="txtapellido" required>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <input type="email" id="email" placeholder="Email" class="input input__text" name="txtemail">
        <small class="text-muted">Opcional - Para recuperar contraseña</small>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <input type="text" id="telefono" placeholder="Teléfono (9 dígitos)" class="input input__text" name="txttelefono" maxlength="9">
        <small class="text-muted">Opcional - Solo números</small>
      </div>

      <!-- Relación con Empleado -->
      <div class="col-12 mb-3 mt-4">
        <h5 class="text-secondary border-bottom pb-2">Relación con Empleado</h5>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12">
        <select id="empleado_select" class="input input__text" name="txtid_empleado">
          <option value="">Cargando empleados...</option>
        </select>
        <small class="text-muted">Opcional - Vincular este usuario con un empleado existente</small>
      </div>

      <!-- Información de Acceso -->
      <div class="col-12 mb-3 mt-4">
        <h5 class="text-secondary border-bottom pb-2">Información de Acceso</h5>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <input type="text" placeholder="Nombre de Usuario *" class="input input__text" name="txtusuario" required minlength="3">
        <small class="text-muted">Mínimo 3 caracteres</small>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <select class="input input__text" name="txtrol" required>
          <option value="">Seleccionar Rol *</option>
          <option value="usuario">Usuario</option>
          <?php if($_SESSION['rol'] == 'admin'): ?>
            <option value="supervisor">Supervisor</option>
            <option value="admin">Administrador</option>
          <?php endif; ?>
        </select>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <input type="password" id="password" placeholder="Contraseña *" class="input input__text" name="txtpassword" required minlength="6">
        <small class="text-muted">Mínimo 6 caracteres</small>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <input type="password" id="confirmar_password" placeholder="Confirmar Contraseña *" class="input input__text" name="txtconfirmar_password" required minlength="6">
      </div>

      <!-- Estado del Usuario -->
      <div class="col-12 mb-3 mt-4">
        <h5 class="text-secondary border-bottom pb-2">Estado del Usuario</h5>
      </div>

      <div class="fl-flex-label mb-4 px-2 col-12 col-md-6">
        <select class="input input__text" name="txtestado">
          <option value="1" selected>Activo</option>
          <option value="0">Inactivo</option>
        </select>
      </div>

      <!-- Campos obligatorios -->
      <div class="col-12 mb-3">
        <small class="text-muted">* Campos obligatorios</small>
      </div>

      <!-- Botones -->
      <div class="text-right p-2 col-12">
        <a href="usuario.php" class="btn btn-secondary btn-rounded">Cancelar</a>
        <button type="reset" class="btn btn-warning btn-rounded">Limpiar</button>
        <button type="submit" value="ok" name="btn-registrar" class="btn btn-primary btn-rounded">Guardar Usuario</button>
      </div>

    </form>
  </div>

</div>

</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>