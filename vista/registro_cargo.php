<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}
?>

<style>
  ul li:nth-child(4).activo{
    background: rgb(11, 150, 214) !important;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center text-secondary">REGISTRAR CARGO</h4>

  <?php
  include '../modelo/conexion.php';
  
  if (isset($_POST['registrar_cargo'])) {
    $nombre_cargo = trim($_POST['nombre_cargo']);
    
    // Validaciones
    if (empty($nombre_cargo)) {
      echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
              <strong>Error:</strong> El nombre del cargo es obligatorio.
              <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    } elseif (strlen($nombre_cargo) > 100) {
      echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
              <strong>Error:</strong> El nombre del cargo no puede tener más de 100 caracteres.
              <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    } else {
      // Verificar si ya existe un cargo con ese nombre
      $verificar = $conexion->prepare("SELECT COUNT(*) as total FROM cargo WHERE LOWER(nombre) = LOWER(?)");
      $verificar->bind_param("s", $nombre_cargo);
      $verificar->execute();
      $resultado = $verificar->get_result()->fetch_object();
      
      if ($resultado->total > 0) {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>Advertencia:</strong> Ya existe un cargo con ese nombre.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
      } else {
        // Insertar el nuevo cargo
        $insertar = $conexion->prepare("INSERT INTO cargo (nombre) VALUES (?)");
        $insertar->bind_param("s", $nombre_cargo);
        
        if ($insertar->execute()) {
          echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                  <strong>Éxito:</strong> Cargo registrado correctamente.
                  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
          // Limpiar el formulario
          $_POST = array();
        } else {
          echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                  <strong>Error:</strong> No se pudo registrar el cargo.
                  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
        }
      }
    }
  }
  ?>

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="fa-solid fa-briefcase"></i> Información del Cargo
          </h5>
        </div>
        <div class="card-body">
          <form action="" method="POST">
            <div class="mb-3">
              <label for="nombre_cargo" class="form-label">
                Nombre del Cargo <span class="text-danger">*</span>
              </label>
              <input type="text" 
                     class="form-control" 
                     id="nombre_cargo" 
                     name="nombre_cargo" 
                     placeholder="Ej: Ingeniero Civil, Arquitecto, etc."
                     value="<?= isset($_POST['nombre_cargo']) ? htmlspecialchars($_POST['nombre_cargo']) : '' ?>"
                     maxlength="100"
                     required>
              <div class="form-text">Máximo 100 caracteres</div>
            </div>

            <div class="d-flex justify-content-between">
              <a href="cargo.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Volver
              </a>
              <button type="submit" name="registrar_cargo" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Registrar Cargo
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Mostrar cargos existentes para referencia -->
  <div class="row mt-4">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Cargos Existentes</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <?php
            $cargos = $conexion->query("SELECT nombre FROM cargo ORDER BY nombre ASC");
            $contador = 0;
            while ($cargo = $cargos->fetch_object()) {
              if ($contador % 3 == 0 && $contador > 0) echo '</div><div class="row">';
              echo '<div class="col-md-4 mb-2">
                      <span class="badge bg-light text-dark border">' . htmlspecialchars($cargo->nombre) . '</span>
                    </div>';
              $contador++;
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
// Validación en tiempo real
document.getElementById('nombre_cargo').addEventListener('input', function() {
  var valor = this.value;
  var contador = document.getElementById('contador');
  
  if (valor.length > 100) {
    this.classList.add('is-invalid');
  } else {
    this.classList.remove('is-invalid');
  }
});

// Convertir a título la primera letra de cada palabra
document.getElementById('nombre_cargo').addEventListener('blur', function() {
  this.value = this.value.replace(/\w\S*/g, function(txt) {
    return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
  });
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>