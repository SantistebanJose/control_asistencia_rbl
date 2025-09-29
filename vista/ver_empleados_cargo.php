<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

// Verificar que se haya pasado el ID del cargo
if (!isset($_GET['id']) || empty($_GET['id'])) {
  header('location:cargo.php');
  exit;
}

$id_cargo = (int)$_GET['id'];
?>

<style>
  ul li:nth-child(4).activo{
    background: rgb(11, 150, 214) !important;
  }

  /* Tabla para empleados */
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

  /* Botón Agregar Empleado */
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


  /* Badges modernos con íconos */
  .badge-modern {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
  }

  .badge-horario {
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #bbdefb;
  }

  .badge-estado-activo {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
  }

  .badge-estado-inactivo {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
  }

  .badge-tipo-fijo {
    background: #f3e5f5;
    color: #7b1fa2;
    border: 1px solid #e1bee7;
  }

  .badge-tipo-proyecto {
    background: #fff3e0;
    color: #f57c00;
    border: 1px solid #ffcc02;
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
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <?php
  include '../modelo/conexion.php';
  
  // Obtener información del cargo
  $cargo_info = $conexion->query("SELECT nombre FROM cargo WHERE id_cargo = $id_cargo");
  if ($cargo_info->num_rows == 0) {
    echo "<div class='alert alert-danger'>
            <h4>Error</h4>
            <p>El cargo solicitado no existe.</p>
            <a href='cargo.php' class='btn btn-primary'>Volver a Cargos</a>
          </div>";
    require('./layout/footer.php');
    exit;
  }
  
  $cargo = $cargo_info->fetch_object();
  ?>

  <h1 class="page-title">Empleados del Cargo: <?=htmlspecialchars($cargo->nombre)?></h1>

  <!-- Barra de herramientas superior -->
  <div class="toolbar-section mb-4">
    <div class="d-flex justify-content-between align-items-center">
      <div class="search-container">
        <div class="search-input-wrapper">
          <input type="text" id="buscarEmpleado" class="form-control search-input" placeholder="Buscar empleados...">
          <i class="fa-solid fa-search search-icon"></i>
        </div>
      </div>
      <div class="action-buttons d-flex align-items-center gap-3">
        <button type="button" class="btn btn-exportar" onclick="exportarEmpleados()">
          <i class="fa-solid fa-download"></i> &nbsp; Exportar
        </button>
        <a href="registro_empleado.php" class="btn btn-agregar">
          <i class="fa-solid fa-plus"></i> &nbsp; Agregar Empleado
        </a>
        <a href="cargo.php" class="btn btn-exportar">
          <i class="fa-solid fa-arrow-left"></i> &nbsp; Volver a Cargos
        </a>
      </div>
    </div>
  </div>

  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="tablaEmpleados">
      <thead>
        <tr>
          <th scope="col" class="text-center">Id</th>
          <th scope="col">Nombre Completo</th>
          <th scope="col">DNI</th>
          <th scope="col">Teléfono</th>
          <th scope="col">Horario</th>
          <th scope="col">Tipo Contrato</th>
          <th scope="col">Estado</th>
          <th scope="col" class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        // Consulta para obtener empleados del cargo específico
        $sql = $conexion->query("
          SELECT 
            e.id_empleado,
            e.nombre,
            e.apellido,
            e.dni,
            e.telefono,
            e.correo,
            e.direccion,
            e.genero,
            e.fecha_nacimiento,
            e.fecha_ingreso,
            e.tipo_contrato,
            e.estado,
            h.descripcion as horario,
            h.hora_entrada,
            h.hora_salida
          FROM empleado e
          LEFT JOIN horario h ON e.id_horario = h.id_horario
          WHERE e.cargo = $id_cargo
          ORDER BY e.estado DESC, e.nombre ASC
        ");
        
        $contador = 0;
        while ($empleado = $sql->fetch_object()) { 
          $contador++;
          $nombre_completo = $empleado->nombre . ' ' . $empleado->apellido;
          $estado_class = $empleado->estado == 1 ? 'success' : 'danger';
          $estado_texto = $empleado->estado == 1 ? 'Activo' : 'Inactivo';
          ?>
          <tr class="<?=$empleado->estado == 0 ? 'table-secondary' : ''?>">
            <td class="text-center"><?=$empleado->id_empleado?></td>
            <td><?=htmlspecialchars($nombre_completo)?></td>
            <td class="text-center"><?=htmlspecialchars($empleado->dni)?></td>
            <td class="text-center"><?=htmlspecialchars($empleado->telefono ?: 'No registrado')?></td>
            <td class="text-center">
              <?php if ($empleado->horario): ?>
                <span class="badge-modern badge-horario" title="<?=$empleado->hora_entrada?> - <?=$empleado->hora_salida?>">
                  <i class="fa-solid fa-clock"></i>
                  <?=htmlspecialchars($empleado->horario)?>
                </span>
              <?php else: ?>
                <span class="badge-modern badge-horario">
                  <i class="fa-solid fa-clock"></i>
                  Sin horario
                </span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <span class="badge-modern badge-tipo-<?=$empleado->tipo_contrato?>">
                <i class="fa-solid fa-<?=$empleado->tipo_contrato == 'fijo' ? 'briefcase' : 'project-diagram'?>"></i>
                <?=ucfirst($empleado->tipo_contrato)?>
              </span>
            </td>
            <td class="text-center">
              <span class="badge-modern badge-estado-<?=$empleado->estado == 1 ? 'activo' : 'inactivo'?>">
                <i class="fa-solid fa-<?=$empleado->estado == 1 ? 'check' : 'times'?>"></i>
                <?=$estado_texto?>
              </span>
            </td>
            <td class="text-center">
              <div class="btn-group" role="group">
                <a href="editar_empleado.php?id=<?=$empleado->id_empleado?>" 
                   class="btn btn-outline-secondary btn-sm" 
                   title="Editar empleado">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>
                
                <button type="button" 
                        class="btn btn-outline-secondary btn-sm" 
                        title="<?=$empleado->estado == 1 ? 'Desactivar' : 'Activar'?> empleado"
                        onclick="toggleEmpleado(<?=$empleado->id_empleado?>, <?=$empleado->estado?>)">
                  <i class="fa-solid fa-<?=$empleado->estado == 1 ? 'eye-slash' : 'eye'?>"></i>
                </button>
                
                <button type="button" 
                        class="btn btn-outline-secondary btn-sm" 
                        title="Eliminar empleado"
                        onclick="eliminarEmpleado(<?=$empleado->id_empleado?>, '<?=addslashes($nombre_completo)?>')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </div>
            </td>
          </tr>
        <?php } ?>
        
        <?php if ($contador == 0): ?>
          <tr>
            <td colspan="8" class="text-center py-4">
              <div class="text-muted">
                <h5>No hay empleados asignados a este cargo</h5>
                <p>Puedes asignar empleados editando su información desde la sección de empleados.</p>
                <a href="empleado.php" class="btn btn-agregar">
                  <i class="fa-solid fa-users"></i> Ir a Empleados
                </a>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Contador de registros -->
  <div class="table-counter mt-3">
    <div class="d-flex justify-content-end align-items-center">
        <div class="pagination-controls d-flex align-items-center gap-3">
          <div class="counter-pages">
            <span class="text-muted">Página <span id="paginaActual">1</span> de <span id="totalPaginas"><?php echo ceil($contador / 7); ?></span></span>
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

<!-- Modal para ver detalles del empleado -->
<div class="modal fade" id="modalDetallesEmpleado" tabindex="-1" aria-labelledby="modalDetallesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetallesLabel">
          <i class="fa-solid fa-user"></i> Detalles del Empleado
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="contenidoDetalles">
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2">Cargando información del empleado...</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="btnEditarEmpleado" style="display: none;">
          <i class="fa-solid fa-edit"></i> Editar Empleado
        </button>
      </div>
    </div>
  </div>
</div>

<!-- fin del contenido principal -->

<script>
// Variables globales para paginación
let paginaActual = 1;
let totalPaginas = 1;
let totalRegistros = <?php echo $contador; ?>;

// Funcionalidad de búsqueda y límite de registros
$(document).ready(function() {
  // Calcular total de páginas
  totalPaginas = Math.ceil(totalRegistros / 7);
  
  // Limitar inicialmente a 7 registros
  limitarRegistros();
  
  // Generar números de página
  generarNumerosPagina();
  
  // Evento para búsqueda
  $('#buscarEmpleado').on('keyup', handleSearch);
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
  const searchTerm = $('#buscarEmpleado').val().toLowerCase();
  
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

// Función para ver detalles del empleado
function verDetallesEmpleado(idEmpleado) {
  var modal = new bootstrap.Modal(document.getElementById('modalDetallesEmpleado'));
  modal.show();
  
  // Realizar petición AJAX para obtener detalles
  fetch('ajax/obtener_empleado.php?id=' + idEmpleado)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        document.getElementById('contenidoDetalles').innerHTML = generarContenidoDetalles(data.empleado);
        document.getElementById('btnEditarEmpleado').style.display = 'inline-block';
        document.getElementById('btnEditarEmpleado').onclick = function() {
          window.location.href = 'editar_empleado.php?id=' + idEmpleado;
        };
      } else {
        document.getElementById('contenidoDetalles').innerHTML = 
          '<div class="alert alert-danger">Error al cargar los detalles del empleado.</div>';
      }
    })
    .catch(error => {
      document.getElementById('contenidoDetalles').innerHTML = 
        '<div class="alert alert-danger">Error de conexión. Inténtelo nuevamente.</div>';
    });
}

function generarContenidoDetalles(empleado) {
  var edad = calcularEdad(empleado.fecha_nacimiento);
  var antiguedad = calcularAntiguedad(empleado.fecha_ingreso);
  
  return `
    <div class="row">
      <div class="col-md-6">
        <h6 class="text-primary"><i class="fa-solid fa-user"></i> Información Personal</h6>
        <table class="table table-sm">
          <tr><td><strong>Nombre:</strong></td><td>${empleado.nombre} ${empleado.apellido}</td></tr>
          <tr><td><strong>DNI:</strong></td><td>${empleado.dni}</td></tr>
          <tr><td><strong>Género:</strong></td><td>${empleado.genero ? empleado.genero.charAt(0).toUpperCase() + empleado.genero.slice(1) : 'No especificado'}</td></tr>
          <tr><td><strong>Fecha Nacimiento:</strong></td><td>${empleado.fecha_nacimiento || 'No registrada'}</td></tr>
          <tr><td><strong>Edad:</strong></td><td>${edad} años</td></tr>
        </table>
      </div>
      <div class="col-md-6">
        <h6 class="text-primary"><i class="fa-solid fa-briefcase"></i> Información Laboral</h6>
        <table class="table table-sm">
          <tr><td><strong>Estado:</strong></td><td>
            <span class="badge bg-${empleado.estado == 1 ? 'success' : 'danger'}">
              ${empleado.estado == 1 ? 'Activo' : 'Inactivo'}
            </span>
          </td></tr>
          <tr><td><strong>Tipo Contrato:</strong></td><td>
            <span class="badge bg-${empleado.tipo_contrato == 'fijo' ? 'primary' : 'warning'}">
              ${empleado.tipo_contrato ? empleado.tipo_contrato.charAt(0).toUpperCase() + empleado.tipo_contrato.slice(1) : 'No especificado'}
            </span>
          </td></tr>
          <tr><td><strong>Fecha Ingreso:</strong></td><td>${empleado.fecha_ingreso || 'No registrada'}</td></tr>
          <tr><td><strong>Antigüedad:</strong></td><td>${antiguedad}</td></tr>
          <tr><td><strong>Horario:</strong></td><td>${empleado.horario || 'Sin asignar'}</td></tr>
        </table>
      </div>
    </div>
    <div class="row mt-3">
      <div class="col-md-12">
        <h6 class="text-primary"><i class="fa-solid fa-address-book"></i> Información de Contacto</h6>
        <table class="table table-sm">
          <tr><td><strong>Correo:</strong></td><td>${empleado.correo || 'No registrado'}</td></tr>
          <tr><td><strong>Teléfono:</strong></td><td>${empleado.telefono || 'No registrado'}</td></tr>
          <tr><td><strong>Dirección:</strong></td><td>${empleado.direccion || 'No registrada'}</td></tr>
        </table>
      </div>
    </div>
  `;
}

function calcularEdad(fechaNacimiento) {
  if (!fechaNacimiento) return 'No disponible';
  
  var hoy = new Date();
  var nacimiento = new Date(fechaNacimiento);
  var edad = hoy.getFullYear() - nacimiento.getFullYear();
  var mes = hoy.getMonth() - nacimiento.getMonth();
  
  if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
    edad--;
  }
  
  return edad;
}

function calcularAntiguedad(fechaIngreso) {
  if (!fechaIngreso) return 'No disponible';
  
  var hoy = new Date();
  var ingreso = new Date(fechaIngreso);
  var años = hoy.getFullYear() - ingreso.getFullYear();
  var meses = hoy.getMonth() - ingreso.getMonth();
  
  if (meses < 0) {
    años--;
    meses += 12;
  }
  
  if (años > 0) {
    return años + ' año' + (años > 1 ? 's' : '') + (meses > 0 ? ' y ' + meses + ' mes' + (meses > 1 ? 'es' : '') : '');
  } else if (meses > 0) {
    return meses + ' mes' + (meses > 1 ? 'es' : '');
  } else {
    return 'Menos de un mes';
  }
}

function exportarEmpleados() {
  var table = document.getElementById('tablaEmpleados');
  var csv = [];
  var rows = table.querySelectorAll('tr');
  
  for (var i = 0; i < rows.length; i++) {
    if (rows[i].style.display !== 'none') { // Solo exportar filas visibles
      var row = [], cols = rows[i].querySelectorAll('td, th');
      for (var j = 0; j < cols.length - 1; j++) { // Excluir columna de acciones
        var texto = cols[j].innerText.replace(/\n/g, ' ').replace(/"/g, '""');
        row.push('"' + texto + '"');
      }
      csv.push(row.join(','));
    }
  }
  
  var csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
  var downloadLink = document.createElement('a');
  downloadLink.download = 'empleados_cargo_<?=addslashes($cargo->nombre)?>_' + new Date().toISOString().slice(0, 10) + '.csv';
  downloadLink.href = window.URL.createObjectURL(csvFile);
  downloadLink.style.display = 'none';
  document.body.appendChild(downloadLink);
  downloadLink.click();
  document.body.removeChild(downloadLink);
}

// Función para alternar estado del empleado
function toggleEmpleado(idEmpleado, estadoActual) {
  var nuevoEstado = estadoActual == 1 ? 0 : 1;
  var accion = nuevoEstado == 1 ? 'activar' : 'desactivar';
  
  if (confirm('¿Estás seguro de que quieres ' + accion + ' este empleado?')) {
    // Aquí puedes agregar la lógica AJAX para cambiar el estado
    fetch('controlador/gestionar_usuario_estado.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'id_empleado=' + idEmpleado + '&nuevo_estado=' + nuevoEstado
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Error al cambiar el estado del empleado');
      }
    })
    .catch(error => {
      alert('Error de conexión');
    });
  }
}

// Función para eliminar empleado
function eliminarEmpleado(idEmpleado, nombreEmpleado) {
  if (confirm('¿Estás seguro de que quieres eliminar al empleado "' + nombreEmpleado + '"? Esta acción no se puede deshacer.')) {
    // Aquí puedes agregar la lógica AJAX para eliminar
    fetch('controlador/eliminar_empleado.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'id_empleado=' + idEmpleado
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Error al eliminar el empleado: ' + (data.message || 'Error desconocido'));
      }
    })
    .catch(error => {
      alert('Error de conexión');
    });
  }
}

// Tooltip para horarios
document.addEventListener('DOMContentLoaded', function() {
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>