<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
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
    color: rgb(31, 35, 34);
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

  /* Estilos para la sección de cargos existentes */
  .cargos-container {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
    margin-top: 20px;
  }

  .cargos-header {
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    padding: 10px 14px;
  }

  .cargos-header h5 {
    color: rgb(31, 35, 34);
    font-weight: 600;
    font-size: 15px;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .cargos-body {
    padding: 14px;
  }

  .badge-cargo {
    background: #e9ecef !important;
    color: #495057 !important;
    border: 1px solid #dee2e6 !important;
    padding: 8px 12px !important;
    border-radius: 6px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    margin: 4px !important;
    display: inline-block !important;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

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

  <div class="form-container">
    <div class="form-section">
      <h4 class="lbl-titulo">
        Registrar Cargo
      </h4>
    </div>
    
    <form action="" method="POST">
      <div class="form-body">
        <div class="form-group">
          <label for="nombre_cargo">Nombre del Cargo <span class="required-field">*</span></label>
          <input type="text" 
                 class="form-control-modern" 
                 id="nombre_cargo" 
                 name="nombre_cargo" 
                 placeholder="Ej: Ingeniero Civil, Arquitecto, etc."
                 value="<?= isset($_POST['nombre_cargo']) ? htmlspecialchars($_POST['nombre_cargo']) : '' ?>"
                 maxlength="100"
                 required>
          <div class="form-text">Máximo 100 caracteres</div>
        </div>
      </div>

      <!-- Acciones del Formulario -->
      <div class="form-actions">
        <div>
          <small class="text-muted"><span class="required-field">*</span> Campos obligatorios</small>
        </div>
        <div class="btn-group">
          <button type="submit" name="registrar_cargo" class="btn-formulario">
            <i class="fa-solid fa-save"></i> Registrar Cargo
          </button>
          
          <a href="cargo.php" class="btn-formulario">
            <i class="fa-solid fa-arrow-left"></i> Volver al Listado
          </a>
        </div>
      </div>
    </form>
  </div>

  <!-- Mostrar cargos existentes para referencia -->
  <div class="cargos-container">
    <div class="cargos-header">
      <h5><i class="fa-solid fa-list"></i> Cargos Existentes</h5>
    </div>
    <div class="cargos-body">
      <?php
      $cargos = $conexion->query("SELECT nombre FROM cargo ORDER BY nombre ASC");
      while ($cargo = $cargos->fetch_object()) {
        echo '<span class="badge-cargo">' . htmlspecialchars($cargo->nombre) . '</span>';
      }
      ?>
    </div>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación en tiempo real del nombre del cargo
    const nombreCargoField = document.getElementById('nombre_cargo');
    if (nombreCargoField) {
        nombreCargoField.addEventListener('input', function() {
            if (this.value.length > 100) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        // Convertir a título la primera letra de cada palabra
        nombreCargoField.addEventListener('blur', function() {
            this.value = this.value.replace(/\w\S*/g, function(txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        });
    }

    // Validación del formulario antes de enviar
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const nombreCargo = document.getElementById('nombre_cargo').value.trim();
        
        if (!nombreCargo) {
            e.preventDefault();
            alert('Por favor ingrese el nombre del cargo');
            return false;
        }
        
        if (nombreCargo.length > 100) {
            e.preventDefault();
            alert('El nombre del cargo no puede tener más de 100 caracteres');
            return false;
        }
    });
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>