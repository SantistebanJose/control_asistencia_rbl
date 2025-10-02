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

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
  /* Layout específico para editar_usuario.php */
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

  ul li:nth-child(2).activo{
    background: rgb(11, 150, 214) !important;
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
    color: rgb(37, 35, 34);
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
    border-color: rgb(194, 199, 204);
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
  }

  .form-control-modern:invalid {
    border-color: #495057;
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

  /* Botón Actualizar */
  .btn-actualizar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
  }

  .btn-actualizar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  /* Botón Desbloquear */
  .btn-desbloquear {
    background: #28a745 !important;
    border: 1px solid #28a745 !important;
    color: #ffffff !important;
  }

  .btn-desbloquear:hover {
    background: #218838 !important;
    border-color: #218838 !important;
    color: #ffffff !important;
  }

  /* Botón Volver */
  .btn-volver {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: #1F2322 !important;
  }

  .btn-volver:hover {
    background: #f8f9fa !important;
    color: #1F2322 !important;
  }

  .required-field {
    color: #dc3545;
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

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <div class="form-container">
    <div class="form-section">
      <h4 class="lbl-titulo">
        Editar Usuario
      </h4>
    </div>
    
    <form method="POST" id="formEditarUsuario">
      <input type="hidden" name="id_usuario" value="<?=$id_usuario?>">
      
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
                <input type="text" id="txtnombre" class="form-control-modern" name="txtnombre" 
                       value="<?=htmlspecialchars($usuario_data->nombre)?>" required>
              </div>
              
              <div class="form-group">
                <label for="txtapellido">Apellido <span class="required-field">*</span></label>
                <input type="text" id="txtapellido" class="form-control-modern" name="txtapellido" 
                       value="<?=htmlspecialchars($usuario_data->apellido)?>" required>
              </div>
              
              <div class="form-group">
                <label for="txtemail">Email</label>
                <input type="email" id="txtemail" class="form-control-modern" name="txtemail" 
                       value="<?=htmlspecialchars($usuario_data->email)?>" 
                       placeholder="usuario@ejemplo.com">
              </div>
              
              <div class="form-group">
                <label for="txttelefono">Teléfono</label>
                <input type="tel" id="txttelefono" class="form-control-modern" name="txttelefono" 
                       value="<?=htmlspecialchars($usuario_data->telefono)?>" 
                       placeholder="987654321" maxlength="9">
              </div>
            </div>

            <!-- Información de Seguridad -->
            <div class="form-section">
              <h5><i class="fa-solid fa-shield-alt"></i> Información de Seguridad</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label>Intentos Fallidos</label>
                <input type="text" class="form-control-modern" 
                       value="<?=$usuario_data->intentos_fallidos?>" readonly>
              </div>
              
              <div class="form-group">
                <label>Estado de Bloqueo</label>
                <input type="text" class="form-control-modern" 
                       value="<?=$usuario_data->bloqueado == 1 ? 'Bloqueado' : 'Normal'?>" readonly>
              </div>
            </div>
          </div>

          <!-- Columna Derecha -->
          <div class="col-lg-6">
            <!-- Configuración de Cuenta -->
            <div class="form-section">
              <h5><i class="fa-solid fa-cog"></i> Configuración de Cuenta</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="txtusuario">Usuario <span class="required-field">*</span></label>
                <input type="text" id="txtusuario" class="form-control-modern" name="txtusuario" 
                       value="<?=htmlspecialchars($usuario_data->usuario)?>" required>
                <div class="form-text">Solo letras, números y guiones bajos</div>
              </div>
              
              <?php if ($rol_actual == 'admin' || ($rol_actual == 'supervisor' && $usuario_data->rol == 'usuario')): ?>
              <div class="form-group">
                <label for="txtrol">Rol <span class="required-field">*</span></label>
                <select id="txtrol" class="form-control-modern" name="txtrol" required>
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
                <div class="form-group">
                  <label>Rol</label>
                  <input type="text" class="form-control-modern" value="<?=ucfirst($usuario_data->rol)?>" readonly>
                  <div class="form-text">No tienes permisos para cambiar este rol</div>
                </div>
              <?php endif; ?>
              
              <div class="form-group">
                <label for="txtestado">Estado</label>
                <select id="txtestado" class="form-control-modern" name="txtestado">
                  <option value="1" <?=$usuario_data->estado == 1 ? 'selected' : ''?>>Activo</option>
                  <option value="0" <?=$usuario_data->estado == 0 ? 'selected' : ''?>>Inactivo</option>
                </select>
              </div>
            </div>

            <!-- Información de Fechas -->
            <div class="form-section">
              <h5><i class="fa-solid fa-clock"></i> Información de Fechas</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label>Fecha de Creación</label>
                <input type="text" class="form-control-modern" 
                       value="<?=date('d/m/Y H:i', strtotime($usuario_data->fecha_creacion))?>" readonly>
              </div>
              
              <div class="form-group">
                <label>Última Actualización</label>
                <input type="text" class="form-control-modern" 
                       value="<?=date('d/m/Y H:i', strtotime($usuario_data->fecha_actualizacion))?>" readonly>
              </div>
              
              <div class="form-group">
                <label>Último Acceso</label>
                <input type="text" class="form-control-modern" 
                       value="<?=$usuario_data->ultimo_acceso ? date('d/m/Y H:i', strtotime($usuario_data->ultimo_acceso)) : 'Nunca'?>" readonly>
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
          <a href="usuario.php" class="btn-modern btn-volver">
            <span class="material-icons">arrow_back</span> Volver al Listado
          </a>
          <?php if ($usuario_data->bloqueado == 1): ?>
            <a href="usuario.php?action=unlock&id=<?=$id_usuario?>" class="btn-modern btn-desbloquear" 
               onclick="return confirm('¿Desbloquear este usuario?')">
              <span class="material-icons">lock_open</span> Desbloquear
            </a>
          <?php endif; ?>
          <button type="submit" name="btn-actualizar-usuario" class="btn-modern btn-actualizar">
            <span class="material-icons">save</span> Actualizar Usuario
          </button>
        </div>
      </div>

    </form>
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