<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}
?>

<style>
  ul li:nth-child(2).activo{
    background: rgb(11, 150, 214) !important;
  }
  .estado-activo { color: #28a745; }
  .estado-inactivo { color: #dc3545; }
  .estado-bloqueado { color: #ffc107; }
</style>

<script>
  function advertencia(event) {
    var not = confirm("¿Está seguro de eliminar este registro?");
    if (!not) {
      event.preventDefault();
    }
    return not;
  }

  function toggleEstado(id, estadoActual) {
    var nuevoEstado = estadoActual == 1 ? 0 : 1;
    var accion = nuevoEstado == 1 ? 'activar' : 'desactivar';
    
    if(confirm(`¿Está seguro de ${accion} este usuario?`)) {
      window.location.href = `usuario.php?action=toggle&id=${id}&estado=${nuevoEstado}`;
    }
  }

  function desbloquear(id) {
    if(confirm('¿Está seguro de desbloquear este usuario?')) {
      window.location.href = `usuario.php?action=unlock&id=${id}`;
    }
  }
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center text-secondary">GESTIÓN DE USUARIOS</h4>

  <?php
  include '../modelo/conexion.php';
  include '../controlador/eliminar_usuario.php';
  include '../controlador/gestionar_usuario_estado.php';
  
  // Obtener estadísticas
  $stats = $conexion->query("SELECT 
    COUNT(*) as total,
    SUM(estado = 1) as activos,
    SUM(estado = 0) as inactivos,
    SUM(bloqueado = 1) as bloqueados
    FROM usuario")->fetch_object();
  ?>

  <!-- Estadísticas -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card bg-primary text-white">
        <div class="card-body">
          <h5><?=$stats->total?></h5>
          <small>Total Usuarios</small>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-success text-white">
        <div class="card-body">
          <h5><?=$stats->activos?></h5>
          <small>Activos</small>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-secondary text-white">
        <div class="card-body">
          <h5><?=$stats->inactivos?></h5>
          <small>Inactivos</small>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-warning text-white">
        <div class="card-body">
          <h5><?=$stats->bloqueados?></h5>
          <small>Bloqueados</small>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <a href="registro_usuario.php" class="btn btn-primary btn-rounded">
        <i class="fa-solid fa-plus"></i> &nbsp; Agregar Usuario
      </a>
    </div>
    <div class="col-md-6 text-end">
      <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
          <i class="fa-solid fa-refresh"></i> Actualizar
        </button>
        <button type="button" class="btn btn-outline-info btn-sm" onclick="exportarTabla()">
          <i class="fa-solid fa-download"></i> Exportar
        </button>
      </div>
    </div>
  </div>
  
  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="example">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">ID</th>
          <th scope="col">NOMBRE COMPLETO</th>
          <th scope="col">USUARIO</th>
          <th scope="col">EMAIL</th>
          <th scope="col">TELÉFONO</th>
          <th scope="col" class="text-center">ROL</th>
          <th scope="col" class="text-center">ÚLTIMO ACCESO</th>
          <th scope="col" class="text-center">ESTADO</th>
          <th scope="col" class="text-center">ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $sql = $conexion->query("SELECT * FROM usuario ORDER BY id_usuario DESC");
        while ($datos = $sql->fetch_object()) { ?>
          <tr>
            <td class="text-center"><?=$datos->id_usuario?></td>
            <td><?=ucwords(strtolower($datos->nombre . ' ' . $datos->apellido))?></td>
            <td><?=$datos->usuario?></td>
            <td><?=$datos->email ?: 'No especificado'?></td>
            <td class="text-center"><?=$datos->telefono ?: 'No especificado'?></td>
            <td class="text-center">
              <?php
              switch($datos->rol) {
                case 'admin':
                  echo '<span class="badge bg-danger">Administrador</span>';
                  break;
                case 'supervisor':
                  echo '<span class="badge bg-warning">Supervisor</span>';
                  break;
                default:
                  echo '<span class="badge bg-info">Usuario</span>';
              }
              ?>
            </td>
            <td class="text-center">
              <?php 
              if ($datos->ultimo_acceso) {
                $fecha = new DateTime($datos->ultimo_acceso);
                echo $fecha->format('d/m/Y H:i');
              } else {
                echo '<span class="text-muted">Nunca</span>';
              }
              ?>
            </td>
            <td class="text-center">
              <?php 
              if ($datos->bloqueado == 1) {
                echo '<span class="badge bg-warning">Bloqueado</span>';
              } else {
                echo $datos->estado == 1 ? 
                  '<span class="badge bg-success">Activo</span>' : 
                  '<span class="badge bg-secondary">Inactivo</span>';
              }
              
              if ($datos->intentos_fallidos > 0) {
                echo '<br><small class="text-danger">Intentos: ' . $datos->intentos_fallidos . '</small>';
              }
              ?>
            </td>
            <td class="text-center">
              <div class="btn-group" role="group">
                <a href="editar_usuario.php?id=<?=$datos->id_usuario?>" 
                   class="btn btn-warning btn-sm" title="Editar">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>
                
                <?php if ($datos->bloqueado == 1): ?>
                  <button onclick="desbloquear(<?=$datos->id_usuario?>)" 
                          class="btn btn-info btn-sm" title="Desbloquear">
                    <i class="fa-solid fa-unlock"></i>
                  </button>
                <?php else: ?>
                  <button onclick="toggleEstado(<?=$datos->id_usuario?>, <?=$datos->estado?>)" 
                          class="btn btn-<?=$datos->estado == 1 ? 'secondary' : 'success'?> btn-sm" 
                          title="<?=$datos->estado == 1 ? 'Desactivar' : 'Activar'?>">
                    <i class="fa-solid fa-<?=$datos->estado == 1 ? 'eye-slash' : 'eye'?>"></i>
                  </button>
                <?php endif; ?>
                
                <a href="cambiar_password.php?id=<?=$datos->id_usuario?>" 
                   class="btn btn-primary btn-sm" title="Cambiar Contraseña">
                  <i class="fa-solid fa-key"></i>
                </a>
                
                <?php if ($datos->rol != 'admin' || $stats->total > 1): ?>
                  <a href="usuario.php?action=delete&id=<?=$datos->id_usuario?>" 
                     class="btn btn-danger btn-sm" onclick="advertencia(event)" title="Eliminar">
                    <i class="fa-solid fa-trash"></i>
                  </a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
function exportarTabla() {
  // Función para exportar la tabla a Excel (requiere librería adicional)
  alert('Funcionalidad de exportación pendiente de implementar');
}
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>