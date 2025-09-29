<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}
?>

<style>

  /* Tabla para cargos */
  .table {
    border: none;
    border-radius: 0;
    overflow: hidden;
    background: #ffffff;
    box-shadow: none;
  }

  .table thead th {
    background: #ffffff;
    border-bottom: 1px solid #dee2e6;
    border-right: 1px solid #dee2e6;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
    padding: 0.75rem;
    color: rgb(0, 0, 0);
    font-weight: 600;
  }

  .table thead th:last-child {
    border-right: none;
  }

  .table tbody tr {
    border-bottom: 1px solid #dee2e6;
    background: #ffffff;
  }

  .table tbody tr:hover {
    background: #f8f9fa;
  }

  .table tbody td {
    padding: 0.75rem;
    border-bottom: 1px solid #e9ecef;
    border-right: 1px solid #e9ecef;
    color: #343a40;
    font-size: 0.875rem;
  }

  .table tbody td:last-child {
    border-right: none;
  }

  /* Estilos para barra de herramientas */
  .toolbar-section {
    background: transparent;
    border: none;
    padding: 0;
    box-shadow: none;
    margin-bottom: 0.5rem;
  }

  /* Botón Exportar */
  .btn-exportar {
    background: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    color: #343a40 !important;
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    height: 36px !important;
    transition: all 0.2s ease !important;
  }

  .btn-exportar:hover {
    background: #f8f9fa !important;
    border-color: #343a40 !important;
  }

  /* Botón Agregar Cargo */
  .btn-agregar {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    height: 36px !important;
    transition: all 0.2s ease !important;
  }

  .btn-agregar:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  /* Campo de búsqueda */
  .search-input-wrapper {
    height: 36px !important;
    width: auto !important;
    position: relative;
    margin-bottom: 10;
  }

  .search-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 0.875rem;
    z-index: 2;
    pointer-events: none;
  }

  .search-input {
    padding-left: 35px !important;
    border: 1px solid #dee2e6 !important;
    background: #ffffff !important;
    color: #343a40 !important;
    font-size: 0.875rem !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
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

  /* Estilos para estadísticas específicos de cargo */
  .stats-number.primary {
    color: #1F2322 !important;
    background: transparent !important;
  }

  .stats-number.success {
    color: #28a745 !important;
    background: transparent !important;
  }

  .stats-number.warning {
    color: #ffc107 !important;
    background: transparent !important;
  }

  /* Badges minimalistas para empleados asignados */
  .badge.bg-primary,
  .badge.bg-secondary {
    background: transparent !important;
    color: #343a40 !important;
    border: none !important;
    font-size: 0.875rem !important;
    padding: 0.25rem 0.75rem !important;
    border-radius: 4px !important;
  }

  /* Estilos para contador de tabla */
  .table-counter {
    background: transparent;
    border: none;
    padding: 0.75rem 0;
    width: 100%;
  }

  .counter-info,
  .counter-pages {
    font-size: 0.875rem;
    color: #6c757d;
  }

  /* Estilos para paginación modernos */
  .pagination {
    margin: 0;
    padding: 0;
    list-style: none;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .page-item {
    display: inline-block;
  }

  .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    background: #ffffff !important;
    color: rgb(0, 0, 0) !important;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.15s ease;
    cursor: pointer;
  }

  .page-link:hover {
    background: #f3f4f6 !important;
    color: rgb(5, 5, 5) !important;
    border-color: #d1d5db;
  }

  .page-item.active .page-link {
    background: #1F2322 !important;
    border-color: #1F2322 !important;
    color: #ffffff !important;
    font-weight: 600;
  }


  .page-item.disabled .page-link {
    background: #f9fafb;
    color: rgb(0, 0, 0);
    border-color: #e5e7eb;
    cursor: not-allowed;
  }

  .page-item.disabled .page-link:hover {
    background: #f9fafb;
    color: rgb(0, 0, 0);
    border-color: #e5e7eb;
  }

  /* Estilos específicos para botones de navegación */
  .page-item:first-child .page-link,
  .page-item:nth-child(2) .page-link,
  .page-item:nth-last-child(2) .page-link,
  .page-item:last-child .page-link {
    background: #f3f4f6 !important;
    color: rgb(0, 0, 0) !important;
    border-color: #e5e7eb;
  }

  .page-item:first-child .page-link:hover,
  .page-item:nth-child(2) .page-link:hover,
  .page-item:nth-last-child(2) .page-link:hover,
  .page-item:last-child .page-link:hover {
    background: #e5e7eb !important;
    color: rgb(5, 5, 5) !important;
    border-color: #d1d5db;
  }

  #numerosPagina {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pagination-controls {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    width: 100%;
    margin-left: auto;
    gap: 1rem;
  }

  .pagination-controls .pagination {
    margin: 0;
  }

  .pagination-controls .counter-pages {
    margin: 0;
    font-size: 0.875rem;
    color: #6c757d;
  }

  /* Estilos para elipsis */
  .page-link[style*="border:none"] {
    border: 1px solid #e1e5e9 !important;
    background: #ffffff !important;
    color: #6b7280 !important;
    font-weight: 400;
    padding: 0 12px;
    cursor: default;
  }

  .page-link[style*="border:none"]:hover {
    background: #ffffff !important;
    color: #6b7280 !important;
    border-color: #e1e5e9 !important;
  }

  /* Forzar colores con máxima especificidad */
  .pagination-controls .pagination .page-item .page-link {
    color: rgb(0, 0, 0) !important;
  }

  .pagination-controls .pagination .page-item .page-link:hover {
    color: rgb(5, 5, 5) !important;
  }

  .pagination-controls .pagination .page-item.active .page-link {
    color: #ffffff !important;
    background: #1F2322 !important;
  }

  /* Estilos  para el modal de edición */
  .form-group {
    margin-bottom: 15px;
  }

  .form-label-modern {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
    display: block;
    font-size: 14px;
  }

  .form-control-modern {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    font-size: 14px;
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

</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <h1 class="page-title">Gestión de Cargos</h1>

  <?php
  include '../modelo/conexion.php';
  
  // Obtener estadísticas y total de registros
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
  
  // Obtener total de registros para el contador
  $total_registros = $conexion->query("SELECT COUNT(*) as total FROM cargo")->fetch_object()->total;
  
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

  <!-- Estadísticas -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="stats-card">
        <div class="stats-label">Total Cargos</div>
        <div class="stats-number primary"><?=$stats->total_cargos?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stats-card">
        <div class="stats-label">Con Empleados</div>
        <div class="stats-number success"><?=$stats->cargos_utilizados?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stats-card">
        <div class="stats-label">Sin Empleados</div>
        <div class="stats-number warning"><?=$stats->cargos_sin_usar?></div>
      </div>
    </div>
  </div>
  
  <!-- Barra de herramientas superior -->
  <div class="toolbar-section mb-4">
    <div class="d-flex justify-content-between align-items-center">
      <div class="search-container">
        <div class="search-input-wrapper">
          <input type="text" id="searchInput" class="form-control search-input" placeholder="Buscar cargos...">
          <i class="fa-solid fa-search search-icon"></i>
        </div>
      </div>
      <div class="action-buttons d-flex align-items-center gap-3">
        <button type="button" class="btn btn-exportar" onclick="exportarTabla()">
          <i class="fa-solid fa-download"></i> &nbsp; Exportar
        </button>
        <a href="registro_cargo.php" class="btn btn-agregar">
          <i class="fa-solid fa-plus"></i> &nbsp; Agregar Cargo
        </a>
      </div>
    </div>
  </div>
  
  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="example">
      <thead>
        <tr>
          <th scope="col" class="text-center">Id</th>
          <th scope="col">Nombre del Cargo</th>
          <th scope="col" class="text-center">Cantidad de Empleados</th>
          <th scope="col" class="text-center">Acciones</th>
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
                        class="btn btn-outline-secondary btn-sm" 
                        title="Editar"
                        onclick="abrirModalEditar(<?=$datos->id_cargo?>, '<?=addslashes($datos->nombre)?>')">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
                
                <?php if ($datos->total_empleados == 0): ?>
                  <a href="cargo.php?action=delete&id=<?=$datos->id_cargo?>" 
                     class="btn btn-outline-secondary btn-sm" 
                     title="Eliminar"
                     onclick="return confirmarEliminacion('<?=addslashes($datos->nombre)?>')">
                    <i class="fa-solid fa-trash"></i>
                  </a>
                <?php else: ?>
                  <button class="btn btn-outline-secondary btn-sm" disabled title="No se puede eliminar - Tiene empleados asignados">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                <?php endif; ?>
                
                <a href="ver_empleados_cargo.php?id=<?=$datos->id_cargo?>" 
                   class="btn btn-outline-secondary btn-sm" title="Ver empleados">
                  <i class="fa-solid fa-users"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <!-- Contador de registros -->
  <div class="table-counter mt-3">
    <div class="d-flex justify-content-end align-items-center">
        <div class="pagination-controls d-flex align-items-center gap-3">
          <div class="counter-pages">
            <span class="text-muted">Página <span id="paginaActual">1</span> de <span id="totalPaginas"><?php echo ceil($total_registros / 7); ?></span></span>
          </div>
          <nav aria-label="Navegación de páginas">
            <ul class="pagination mb-0" id="paginationList">
              <!-- Se llenará completamente con JavaScript -->
            </ul>
          </nav>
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
        
        <div class="form-group">
          <label for="nombre_cargo_editar" class="form-label-modern">Nombre del Cargo <span class="required-field">*</span></label>
          <input type="text" 
                 class="form-control-modern" 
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
        <button type="button" class="btn-formulario" onclick="cerrarModal()">
          <i class="fa-solid fa-times"></i> Cancelar
        </button>
        <button type="submit" name="actualizar_cargo" class="btn-formulario">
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

// Variables globales para paginación
let paginaActual = 1;
let totalPaginas = 1;
let totalRegistros = <?php echo $total_registros; ?>;

// Funcionalidad de búsqueda y límite de registros
$(document).ready(function() {
  // Calcular total de páginas
  totalPaginas = Math.ceil(totalRegistros / 7);
  
  // Limitar inicialmente a 7 registros
  limitarRegistros();
  
  // Generar números de página
  generarNumerosPagina();
  
  // Evento para búsqueda
  $('#searchInput').on('keyup', handleSearch);
});

function limitarRegistros() {
  const registrosPorPagina = 7;
  let contador = 0;
  
  $('tbody tr').each(function() {
    if (contador >= registrosPorPagina) {
      $(this).hide();
    } else {
      $(this).show();
    }
    contador++;
  });
  
  // Actualizar contador
  actualizarContador(registrosPorPagina);
}

function handleSearch() {
  const searchTerm = $('#searchInput').val().toLowerCase();
  
  if (searchTerm === '') {
    // Si no hay búsqueda, volver al límite de 7
    limitarRegistros();
  } else {
    // Si hay búsqueda, mostrar todos los resultados
    let resultadosVisibles = 0;
    $('tbody tr').each(function() {
      const row = $(this);
      const rowText = row.text().toLowerCase();
      
      if (rowText.indexOf(searchTerm) === -1) {
        row.hide();
      } else {
        row.show();
        resultadosVisibles++;
      }
    });
    
    // Actualizar contador con resultados de búsqueda
    actualizarContador(resultadosVisibles, true);
  }
}

function actualizarContador(registrosVisibles, esBusqueda = false) {
  const registrosPorPagina = 7;
  
  if (esBusqueda) {
    $('#paginaActual').text('1');
    $('#totalPaginas').text(Math.ceil(registrosVisibles / registrosPorPagina));
  } else {
    $('#paginaActual').text(paginaActual);
    $('#totalPaginas').text(totalPaginas);
  }
}

function cambiarPagina(direccion) {
  const nuevaPagina = paginaActual + direccion;
  
  if (nuevaPagina >= 1 && nuevaPagina <= totalPaginas) {
    paginaActual = nuevaPagina;
    mostrarPagina(paginaActual);
    generarNumerosPagina();
    actualizarContador(7);
  }
}

function mostrarPagina(pagina) {
  const registrosPorPagina = 7;
  const inicio = (pagina - 1) * registrosPorPagina;
  const fin = inicio + registrosPorPagina;
  let contador = 0;
  
  $('tbody tr').each(function() {
    if (contador >= inicio && contador < fin) {
      $(this).show();
    } else {
      $(this).hide();
    }
    contador++;
  });
}

function generarNumerosPagina() {
  const container = $('#paginationList');
  container.empty();
  
  // Botón Anterior
  const btnAnteriorDisabled = paginaActual <= 1 ? 'disabled' : '';
  container.append(`
    <li class="page-item ${btnAnteriorDisabled}">
      <a class="page-link" href="#" onclick="cambiarPagina(-1)">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>
  `);
  
  // Mostrar páginas cercanas (máximo 5 páginas visibles)
  let inicio = Math.max(1, paginaActual - 2);
  let fin = Math.min(totalPaginas, paginaActual + 2);
  
  // Ajustar el rango si estamos cerca del inicio o final
  if (fin - inicio < 4) {
    if (inicio === 1) {
      fin = Math.min(totalPaginas, inicio + 4);
    } else if (fin === totalPaginas) {
      inicio = Math.max(1, fin - 4);
    }
  }
  
  // Mostrar primera página si no está en el rango
  if (inicio > 1) {
    container.append(crearBotonPagina(1));
    if (inicio > 2) {
      container.append('<li><span class="page-link" style="border:none;background:none;color:#6b7280;">...</span></li>');
    }
  }
  
  // Mostrar páginas del rango
  for (let i = inicio; i <= fin; i++) {
    container.append(crearBotonPagina(i));
  }
  
  // Mostrar última página si no está en el rango
  if (fin < totalPaginas) {
    if (fin < totalPaginas - 1) {
      container.append('<li><span class="page-link" style="border:none;background:none;color:#6b7280;">...</span></li>');
    }
    container.append(crearBotonPagina(totalPaginas));
  }
  
  // Botón Siguiente
  const btnSiguienteDisabled = paginaActual >= totalPaginas ? 'disabled' : '';
  container.append(`
    <li class="page-item ${btnSiguienteDisabled}">
      <a class="page-link" href="#" onclick="cambiarPagina(1)">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>
  `);
}

function crearBotonPagina(numero) {
  const activo = numero === paginaActual ? 'active' : '';
  const estiloActivo = numero === paginaActual ? 'style="background-color: #1F2322 !important; border-color: #1F2322 !important; color: #ffffff !important;"' : '';
  return `
    <li class="page-item ${activo}">
      <a class="page-link" href="#" onclick="irAPagina(${numero})" ${estiloActivo}>${numero}</a>
    </li>
  `;
}

function irAPagina(numero) {
  paginaActual = numero;
  mostrarPagina(paginaActual);
  generarNumerosPagina();
  actualizarContador(7);
}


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

function testModal() {
  console.log('=== PROBANDO MODAL ===');
  abrirModalEditar(999, 'Cargo de Prueba');
}

// 
console.log('Script del modal cargado. Usa testModal() para probar.');
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>