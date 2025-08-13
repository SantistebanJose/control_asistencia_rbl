<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}

?>

<style>
  ul li:nth-child(2).activo{
    background: rgb(11, 150, 214) !important;
  }
</style>

<script>
  function advertencia(event) {
    var not = confirm("¿Está seguro de eliminar este registro?");
    if (!not) {
      event.preventDefault(); // Previene el enlace si el usuario cancela
    }
    return not;
  }
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center text-secondary">LISTA DE USUARIOS</h4>

  <?php
  include '../modelo/conexion.php';
  include '../controlador/eliminar_asistencia.php'; // Usando el archivo existente
  $sql = $conexion->query("SELECT * from usuario");
  ?>
  
  <a href="registro_usuario.php" class="btn btn-primary btn-rounded mb-3">
    <i class="fa-solid fa-plus"></i> &nbsp; Agregar Usuario
  </a>
  
  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="example">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">ID</th>
          <th scope="col">NOMBRE</th>
          <th scope="col">APELLIDO</th>
          <th scope="col">USUARIO</th>
          <th scope="col" class="text-center">FECHA CREACIÓN</th>
          <th scope="col" class="text-center">ESTADO</th>
          <th scope="col" class="text-center">ACCIÓN</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        while ($datos = $sql->fetch_object()) { ?>
          <tr>
            <td class="text-center"><?=$datos->id_usuario?></td>
            <td><?=ucwords(strtolower($datos->nombre))?></td>
            <td><?=ucwords(strtolower($datos->apellido))?></td>
            <td class="text-center"><?=$datos->usuario?></td>
            <td class="text-center">
              <?php 
              // Si tienes campo fecha_creacion en tu BD, úsalo. Si no, puedes omitir esta columna
              echo isset($datos->fecha_creacion) ? date('d/m/Y', strtotime($datos->fecha_creacion)) : 'N/A';
              ?>
            </td>
            <td class="text-center">
              <span class="badge bg-success">Activo</span>
              <?php 
              // Si tienes campo estado en tu BD, puedes usar:
              // echo $datos->estado == 1 ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-danger">Inactivo</span>';
              ?>
            </td>
            <td class="text-center">
              <a href="editar_usuario.php?id=<?=$datos->id_usuario?>" class="btn btn-warning btn-sm" title="Editar">
                <i class="fa-solid fa-pen-to-square"></i>
              </a>
              <a href="inicio.php?id=<?=$datos->id_usuario?>" class="btn btn-danger btn-sm" onclick="advertencia(event)" title="Eliminar">
                <i class="fa-solid fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>