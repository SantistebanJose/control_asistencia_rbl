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
  
  /* Estilos para el modal personalizado */
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: none;
  }
  
  .modal-container {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    max-width: 500px;
    width: 90%;
    z-index: 10000;
    animation: modalAppear 0.3s ease-out;
  }
  
  @keyframes modalAppear {
    from {
      opacity: 0;
      transform: translate(-50%, -60%);
    }
    to {
      opacity: 1;
      transform: translate(-50%, -50%);
    }
  }
  
  .modal-header-custom {
    padding: 20px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .modal-title-custom {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 500;
    color: #333;
  }
  
  .modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #999;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .modal-close:hover {
    color: #333;
  }
  
  .modal-body-custom {
    padding: 20px;
  }
  
  .modal-footer-custom {
    padding: 20px;
    border-top: 1px solid #dee2e6;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h4 class="text-center text-secondary">LISTAR CARGOS</h4>

  <?php
  include '../modelo/conexion.php';
  
  // Procesar actualización de cargo
  if (isset($_POST['actualizar_cargo'])) {
    $id_cargo = (int)$_POST['id_cargo'];
    $nombre_cargo = trim($_POST['nombre_cargo']);
    
    if (!empty($nombre_cargo)) {
      // Verificar que no exista otro cargo con el mismo nombre
      $verificar_nombre = $conexion->query("SELECT id_cargo FROM cargo WHERE nombre = '$nombre_cargo' AND id_cargo != $id_cargo");
      
      if ($verificar_nombre->num_rows > 0) {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>Advertencia:</strong> Ya existe un cargo con ese nombre.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
      } else {
        $actualizar = $conexion->query("UPDATE cargo SET nombre = '$nombre_cargo' WHERE id_cargo = $id_cargo");
        
        if ($actualizar) {
          echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                  <strong>Éxito:</strong> Cargo actualizado correctamente.
                  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
        } else {
          echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                  <strong>Error:</strong> No se pudo actualizar el cargo. " . $conexion->error . "
                  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
        }
      }
    } else {
      echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
              <strong>Error:</strong> El nombre del cargo no puede estar vacío.
              <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    }
  }
  
  // Procesar eliminación si se solicita
  if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id_cargo = (int)$_GET['id'];
    
    // Verificar si el cargo está siendo usado por empleados
    $verificar = $conexion->query("SELECT COUNT(*) as total FROM empleado WHERE cargo = $id_cargo AND estado = 1");
    $resultado = $verificar->fetch_object();
    
    if ($resultado->total > 0) {
      echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
              <strong>Error:</strong> No se puede eliminar el cargo porque está siendo utilizado por " . $resultado->total . " empleado(s) activo(s).
              <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    } else {
      $eliminar = $conexion->query("DELETE FROM cargo WHERE id_cargo = $id_cargo");
      if ($eliminar) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <strong>Éxito:</strong> Cargo eliminado correctamente.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        // Redireccionar para evitar re-eliminación al recargar
        echo "<script>
                setTimeout(function() {
                  window.location.href = 'cargo.php';
                }, 2000);
              </script>";
      } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <strong>Error:</strong> No se pudo eliminar el cargo. " . $conexion->error . "
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
      }
    }
  }
  ?>

  <div class="row mb-3">
    <div class="col-md-6">
      <a href="registro_cargo.php" class="btn btn-primary btn-rounded">
        <i class="fa-solid fa-plus"></i> &nbsp; Agregar Cargo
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
          <th scope="col">NOMBRE DEL CARGO</th>
          <th scope="col" class="text-center">EMPLEADOS ASIGNADOS</th>
          <th scope="col" class="text-center">ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        // Consulta para obtener cargos con el número de empleados asignados
        $sql = $conexion->query("
          SELECT c.id_cargo, c.nombre, COUNT(e.id_empleado) as total_empleados
          FROM cargo c
          LEFT JOIN empleado e ON c.id_cargo = e.cargo AND e.estado = 1
          GROUP BY c.id_cargo, c.nombre
          ORDER BY c.id_cargo ASC
        ");
        
        while ($datos = $sql->fetch_object()) { ?>
          <tr>
            <td class="text-center"><?=$datos->id_cargo?></td>
            <td><?=htmlspecialchars($datos->nombre)?></td>
            <td class="text-center">
              <span class="badge bg-<?=$datos->total_empleados > 0 ? 'primary' : 'secondary'?>">
                <?=$datos->total_empleados?> empleado(s)
              </span>
            </td>
            <td class="text-center">
              <div class="btn-group" role="group">
                <button type="button" 
                        class="btn btn-warning btn-sm" 
                        title="Editar"
                        onclick="abrirModalEditar(<?=$datos->id_cargo?>, '<?=addslashes($datos->nombre)?>')">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
                
                <?php if ($datos->total_empleados == 0): ?>
                  <a href="cargo.php?action=delete&id=<?=$datos->id_cargo?>" 
                     class="btn btn-danger btn-sm" 
                     title="Eliminar"
                     onclick="return confirmarEliminacion('<?=addslashes($datos->nombre)?>')">
                    <i class="fa-solid fa-trash"></i>
                  </a>
                <?php else: ?>
                  <button class="btn btn-danger btn-sm" disabled title="No se puede eliminar - Tiene empleados asignados">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                <?php endif; ?>
                
                <a href="ver_empleados_cargo.php?id=<?=$datos->id_cargo?>" 
                   class="btn btn-info btn-sm" title="Ver empleados">
                  <i class="fa-solid fa-users"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <?php
  // Mostrar estadísticas
  $stats = $conexion->query("
    SELECT 
      COUNT(*) as total_cargos,
      SUM(CASE WHEN total_empleados > 0 THEN 1 ELSE 0 END) as cargos_utilizados,
      SUM(CASE WHEN total_empleados = 0 THEN 1 ELSE 0 END) as cargos_sin_usar
    FROM (
      SELECT COUNT(e.id_empleado) as total_empleados
      FROM cargo c
      LEFT JOIN empleado e ON c.id_cargo = e.cargo AND e.estado = 1
      GROUP BY c.id_cargo
    ) as subquery
  ")->fetch_object();
  ?>

  <div class="row mt-4">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Estadísticas de Cargos</h5>
        </div>
        <div class="card-body">
          <div class="row text-center">
            <div class="col-md-4">
              <div class="border rounded p-3">
                <h4 class="text-primary"><?=$stats->total_cargos?></h4>
                <p class="mb-0">Total de Cargos</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="border rounded p-3">
                <h4 class="text-success"><?=$stats->cargos_utilizados?></h4>
                <p class="mb-0">Cargos con Empleados</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="border rounded p-3">
                <h4 class="text-secondary"><?=$stats->cargos_sin_usar?></h4>
                <p class="mb-0">Cargos sin Empleados</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- Modal personalizado -->
<div id="modalOverlay" class="modal-overlay" onclick="cerrarModal()">
  <div class="modal-container" onclick="event.stopPropagation()">
    <div class="modal-header-custom">
      <h5 class="modal-title-custom">
        <i class="fa-solid fa-pen-to-square"></i> Editar Cargo
      </h5>
      <button type="button" class="modal-close" onclick="cerrarModal()">
        &times;
      </button>
    </div>
    
    <form method="POST" action="cargo.php" id="formEditarCargo">
      <div class="modal-body-custom">
        <input type="hidden" id="id_cargo_editar" name="id_cargo">
        
        <div class="mb-3">
          <label for="nombre_cargo_editar" class="form-label">Nombre del Cargo <span class="text-danger">*</span></label>
          <input type="text" 
                 class="form-control" 
                 id="nombre_cargo_editar" 
                 name="nombre_cargo" 
                 required 
                 maxlength="100"
                 placeholder="Ingrese el nombre del cargo">
        </div>
        
        <div class="alert alert-info">
          <i class="fa-solid fa-info-circle"></i>
          <strong>Nota:</strong> Asegúrese de que el nombre del cargo sea único y descriptivo.
        </div>
      </div>
      
      <div class="modal-footer-custom">
        <button type="button" class="btn btn-secondary" onclick="cerrarModal()">
          <i class="fa-solid fa-times"></i> Cancelar
        </button>
        <button type="submit" name="actualizar_cargo" class="btn btn-primary">
          <i class="fa-solid fa-save"></i> Guardar Cambios
        </button>
      </div>
    </form>
  </div>
</div>

<!-- fin del contenido principal -->

<script>
// Variables globales
let modalAbierto = false;

// Función para abrir el modal - JAVASCRIPT PURO
function abrirModalEditar(idCargo, nombreCargo) {
  console.log('Abriendo modal para cargo:', idCargo, nombreCargo);
  
  // Llenar los campos
  document.getElementById('id_cargo_editar').value = idCargo;
  document.getElementById('nombre_cargo_editar').value = nombreCargo;
  
  // Mostrar el modal
  const modal = document.getElementById('modalOverlay');
  modal.style.display = 'block';
  modalAbierto = true;
  
  // Prevenir scroll en el body
  document.body.style.overflow = 'hidden';
  
  // Enfocar el campo después de un momento
  setTimeout(function() {
    const input = document.getElementById('nombre_cargo_editar');
    if (input) {
      input.focus();
      input.select();
    }
  }, 100);
  
  console.log('Modal abierto');
}

// Función para cerrar el modal
function cerrarModal() {
  console.log('Cerrando modal');
  
  const modal = document.getElementById('modalOverlay');
  modal.style.display = 'none';
  modalAbierto = false;
  
  // Restaurar scroll en el body
  document.body.style.overflow = '';
  
  // Limpiar formulario
  document.getElementById('formEditarCargo').reset();
  
  console.log('Modal cerrado');
}

// Función simple de confirmación
function confirmarEliminacion(nombreCargo) {
  var mensaje = "¿Está seguro de eliminar el cargo '" + nombreCargo + "'?\n\nEsta acción no se puede deshacer.";
  return confirm(mensaje);
}

function exportarTabla() {
  // Función básica de exportación a CSV
  var table = document.getElementById('example');
  var csv = [];
  var rows = table.querySelectorAll('tr');
  
  for (var i = 0; i < rows.length; i++) {
    var row = [], cols = rows[i].querySelectorAll('td, th');
    for (var j = 0; j < cols.length - 1; j++) { // Excluir columna de acciones
      row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
    }
    csv.push(row.join(','));
  }
  
  var csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
  var downloadLink = document.createElement('a');
  downloadLink.download = 'cargos_' + new Date().toISOString().slice(0, 10) + '.csv';
  downloadLink.href = window.URL.createObjectURL(csvFile);
  downloadLink.style.display = 'none';
  document.body.appendChild(downloadLink);
  downloadLink.click();
  document.body.removeChild(downloadLink);
}

// Eventos cuando la página carga
document.addEventListener('DOMContentLoaded', function() {
  console.log('Página cargada, inicializando eventos del modal');
  
  // Validación del formulario
  const form = document.getElementById('formEditarCargo');
  const nombreInput = document.getElementById('nombre_cargo_editar');
  
  if (form && nombreInput) {
    form.addEventListener('submit', function(e) {
      const nombreCargo = nombreInput.value.trim();
      
      if (nombreCargo === '') {
        e.preventDefault();
        alert('Por favor, ingrese un nombre para el cargo.');
        nombreInput.focus();
        return;
      }
      
      if (nombreCargo.length < 3) {
        e.preventDefault();
        alert('El nombre del cargo debe tener al menos 3 caracteres.');
        nombreInput.focus();
        return;
      }
      
      console.log('Formulario válido, enviando...');
    });
  }
  
  // Cerrar con ESC
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modalAbierto) {
      cerrarModal();
    }
  });
  
  console.log('Eventos inicializados correctamente');
});

// Función de prueba
function testModal() {
  console.log('=== PROBANDO MODAL ===');
  abrirModalEditar(999, 'Cargo de Prueba');
}

// Debug - mostrar cuando la página esté lista
console.log('Script del modal cargado. Usa testModal() para probar.');
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>