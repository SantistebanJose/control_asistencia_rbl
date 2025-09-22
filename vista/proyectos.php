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

  <h4 class="text-center text-secondary">GESTIÓN DE PROYECTOS Y ASIGNACION</h4>

  <?php
  include '../modelo/conexion.php';
  include '../controlador/gestionar_usuario_estado.php';
  
  
  ?>

  

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>