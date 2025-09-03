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
$stmt = $conexion->prepare("SELECT * FROM usuario WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    header('location: usuario.php');
    exit();
}

$usuario_data = $resultado->fetch_object();
$stmt->close();

// Verificar rol del usuario actual - CORREGIR AQUÍ
$rol_actual = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'usuario';

// Procesar edición
include '../controlador/controlador_editar_usuario.php';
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
    <div class="col-md-10">
      <div class="card">
        <div class="card-header bg-warning text-dark">
          <h5 class="mb-0">
            <i class="fa-solid fa-user-edit"></i> 
            Editar Usuario - ID: <?=$usuario_data->id_usuario?>
          </h5>
        </div>
        <div class="card-body">
          
          <form method="POST" id="formEditarUsuario">
            <input type="hidden" name="id_usuario" value="<?=$id_usuario?>">
            
            <div class="row">
              <!-- Información Personal -->
              <div class="col-md-6">
                <div class="card mb-3">
                  <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fa-solid fa-user"></i> Información Personal</h6>
                  </div>
                  <div class="card-body">
                    
                    <div class="mb-3">
                      <label for="txtnombre" class="form-label">Nombre: <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="txtnombre" id="txtnombre" 
                             value="<?=htmlspecialchars($usuario_data->nombre)?>" required>
                    </div>

                    <div class="mb-3">
                      <label for="txtapellido" class="form-label">Apellido: <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="txtapellido" id="txtapellido" 
                             value="<?=htmlspecialchars($usuario_data->apellido)?>" required>
                    </div>

                    <div class="mb-3">
                      <label for="txtemail" class="form-label">Email:</label>
                      <input type="email" class="form-control" name="txtemail" id="txtemail" 
                             value="<?=htmlspecialchars($usuario_data->email)?>" 
                             placeholder="usuario@ejemplo.com">
                    </div>

                    <div class="mb-3">
                      <label for="txttelefono" class="form-label">Teléfono:</label>
                      <input type="tel" class="form-control" name="txttelefono" id="txttelefono" 
                             value="<?=htmlspecialchars($usuario_data->telefono)?>" 
                             placeholder="987654321" maxlength="9">
                    </div>

                  </div>
                </div>
              </div>

              <!-- Configuración de Cuenta -->
              <div class="col-md-6">
                <div class="card mb-3">
                  <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fa-solid fa-cog"></i> Configuración de Cuenta</h6>
                  </div>
                  <div class="card-body">
                    
                    <div class="mb-3">
                      <label for="txtusuario" class="form-label">Usuario: <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="txtusuario" id="txtusuario" 
                             value="<?=htmlspecialchars($usuario_data->usuario)?>" required>
                      <div class="form-text">Solo letras, números y guiones bajos</div>
                    </div>

                    <?php if ($rol_actual == 'admin' || ($rol_actual == 'supervisor' && $usuario_data->rol == 'usuario')): ?>
                    <div class="mb-3">
                      <label for="txtrol" class="form-label">Rol: <span class="text-danger">*</span></label>
                      <select class="form-control" name="txtrol" id="txtrol" required>
                        <option value="">Seleccionar rol</option>
                        <option value="usuario" <?=$usuario_data->rol == 'usuario' ? 'selected' : ''?>>Usuario</option>
                        <?php if ($rol_actual == 'admin'): ?>
                          <option value="supervisor" <?=$usuario_data->rol == 'supervisor' ? 'selected' : ''?>>Supervisor</option>
                          <option value="admin" <?=$usuario_data->rol == 'admin' ? 'selected' : ''?>>Administrador</option>
                        <?php endif; ?>
                      </select>
                    </div>
                    <?php else: ?>
                      <input type="hidden" name="txtrol" value="<?=$usuario_data->rol?>">
                      <div class="mb-3">
                        <label class="form-label">Rol:</label>
                        <input type="text" class="form-control" value="<?=ucfirst($usuario_data->rol)?>" readonly>
                        <div class="form-text">No tienes permisos para cambiar este rol</div>
                      </div>
                    <?php endif; ?>

                    <div class="mb-3">
                      <label for="txtestado" class="form-label">Estado:</label>
                      <select class="form-control" name="txtestado" id="txtestado">
                        <option value="1" <?=$usuario_data->estado == 1 ? 'selected' : ''?>>Activo</option>
                        <option value="0" <?=$usuario_data->estado == 0 ? 'selected' : ''?>>Inactivo</option>
                      </select>
                    </div>

                    <!-- Información de seguridad (solo lectura) -->
                    <div class="mb-3">
                      <label class="form-label">Intentos Fallidos:</label>
                      <input type="text" class="form-control" 
                             value="<?=$usuario_data->intentos_fallidos?>" readonly>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Estado de Bloqueo:</label>
                      <input type="text" class="form-control" 
                             value="<?=$usuario_data->bloqueado == 1 ? 'Bloqueado' : 'Normal'?>" readonly>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <!-- Información de Fechas -->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-3">
                  <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fa-solid fa-clock"></i> Información de Fechas</h6>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-4">
                        <label class="form-label">Fecha de Creación:</label>
                        <input type="text" class="form-control" 
                               value="<?=date('d/m/Y H:i', strtotime($usuario_data->fecha_creacion))?>" readonly>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">Última Actualización:</label>
                        <input type="text" class="form-control" 
                               value="<?=date('d/m/Y H:i', strtotime($usuario_data->fecha_actualizacion))?>" readonly>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">Último Acceso:</label>
                        <input type="text" class="form-control" 
                               value="<?=$usuario_data->ultimo_acceso ? date('d/m/Y H:i', strtotime($usuario_data->ultimo_acceso)) : 'Nunca'?>" readonly>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Botones de acción -->
            <div class="row">
              <div class="col-md-12">
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                  <button type="submit" name="btn-actualizar-usuario" class="btn btn-success me-md-2">
                    <i class="fa-solid fa-save"></i> Actualizar Usuario
                  </button>
                  
                 <!-- <a href="cambiar_password.php?id=<?=$id_usuario?>" class="btn btn-primary me-md-2">
                    <i class="fa-solid fa-key"></i> Cambiar Contraseña
                  </a> -->

                  <?php if ($usuario_data->bloqueado == 1): ?>
                    <a href="usuario.php?action=unlock&id=<?=$id_usuario?>" class="btn btn-info me-md-2" 
                       onclick="return confirm('¿Desbloquear este usuario?')">
                      <i class="fa-solid fa-unlock"></i> Desbloquear
                    </a>
                  <?php endif; ?>
                  <a href="usuario.php" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Volver al Listado
                  </a>
                </div>
              </div>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación en tiempo real del teléfono
    const telefonoField = document.getElementById('txttelefono');
    if (telefonoField) {
        telefonoField.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 9) {
                this.value = this.value.slice(0, 9);
            }
        });
    }

    // Validación del formulario antes de enviar
    const form = document.getElementById('formEditarUsuario');
    form.addEventListener('submit', function(e) {
        const nombre = document.getElementById('txtnombre').value.trim();
        const apellido = document.getElementById('txtapellido').value.trim();
        const usuario = document.getElementById('txtusuario').value.trim();
        
        if (!nombre || !apellido || !usuario) {
            e.preventDefault();
            alert('Por favor complete todos los campos obligatorios');
            return false;
        }
        
        if (usuario.length < 3) {
            e.preventDefault();
            alert('El usuario debe tener al menos 3 caracteres');
            return false;
        }
    });
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>