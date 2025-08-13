<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}

?>

<style>
  ul li:nth-child(1).activo {
    background: rgb(11, 150, 214) !important;
  }
</style>
<!-- <script>
  function advertencia() {
    var not=confirm("¿Está seguro de eliminar este registro?");
    return not; // Devuelve true si el usuario confirma, false si cancela
  }
</script> -->


<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center text-secondary">ASISTENCIA DE PERSONAL</h4>

  <?php
  include '../modelo/conexion.php';
  include '../controlador/eliminar_asistencia.php';
  $sql = $conexion->query("SELECT
  asistencia.id_asistencia,
  asistencia.id_empleado,
  asistencia.entrada,
  asistencia.salida,
  empleado.id_empleado,
  empleado.nombre as 'nombre_empleado',
  empleado.apellido,
  empleado.dni,
  empleado.cargo,
  cargo.id_cargo,
  cargo.nombre as 'nombre_cargo'
  FROM
  asistencia
  INNER JOIN empleado ON asistencia.id_empleado=empleado.id_empleado
  INNER JOIN cargo ON empleado.cargo = cargo.id_cargo");

  ?>

  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="example">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">ID</th>
          <th scope="col">EMPLEADO</th>
          <th scope="col" class="text-center">DNI</th>
          <th scope="col">CARGO</th>
          <th scope="col" class="text-center">ENTRADA</th>
          <th scope="col" class="text-center">SALIDA</th>
          <th scope="col" class="text-center">ACCIÓN</th>
        </tr>
      </thead>
      <tbody>
        <?php
        while ($datos = $sql->fetch_object()) { ?>
          <tr>
            <td class="text-center"><?= $datos->id_asistencia ?></td>
            <td><?= ucwords(strtolower($datos->nombre_empleado . " " . $datos->apellido)) ?></td>
            <td class="text-center"><?= $datos->dni ?></td>
            <td><?= ucwords(strtolower($datos->nombre_cargo)) ?></td>
            <td class="text-center"><?= $datos->entrada ?></td>
            <td class="text-center"><?= $datos->salida ?></td>
            <td class="text-center">
              <a href="inicio.php?id=<?= $datos->id_asistencia ?>" class="btn btn-danger btn-sm" onclick=" advertencia(event)">
                <i class="fa-solid fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php }
        ?>
      </tbody>
    </table>
  </div>

</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>