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

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="text-secondary mb-0">EMPLEADOS DEL CARGO</h4>
      <h5 class="text-primary"><?=htmlspecialchars($cargo->nombre)?></h5>
    </div>
    <div>
      <a href="cargo.php" class="btn btn-outline-primary">
        <i class="fa-solid fa-arrow-left"></i> Volver a Cargos
      </a>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
          <i class="fa-solid fa-refresh"></i> Actualizar
        </button>
        <button type="button" class="btn btn-outline-info btn-sm" onclick="exportarEmpleados()">
          <i class="fa-solid fa-download"></i> Exportar Lista
        </button>
      </div>
    </div>
    <div class="col-md-6 text-end">
      <div class="input-group" style="max-width: 300px; margin-left: auto;">
        <span class="input-group-text"><i class="fa-solid fa-search"></i></span>
        <input type="text" class="form-control" id="buscarEmpleado" placeholder="Buscar empleado...">
      </div>
    </div>
  </div>

  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="tablaEmpleados">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">ID</th>
          <th scope="col">NOMBRE COMPLETO</th>
          <th scope="col" class="text-center">DNI</th>
          <th scope="col" class="text-center">TELÉFONO</th>
          <th scope="col" class="text-center">HORARIO</th>
          <th scope="col" class="text-center">TIPO CONTRATO</th>
          <th scope="col" class="text-center">ESTADO</th>
          <th scope="col" class="text-center">ACCIONES</th>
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
                <span class="badge bg-info" title="<?=$empleado->hora_entrada?> - <?=$empleado->hora_salida?>">
                  <?=htmlspecialchars($empleado->horario)?>
                </span>
              <?php else: ?>
                <span class="badge bg-secondary">Sin horario</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <span class="badge bg-<?=$empleado->tipo_contrato == 'fijo' ? 'primary' : 'warning'?>">
                <?=ucfirst($empleado->tipo_contrato)?>
              </span>
            </td>
            <td class="text-center">
              <span class="badge bg-<?=$estado_class?>">
                <?=$estado_texto?>
              </span>
            </td>
            <td class="text-center">
              <div class="btn-group" role="group">
                <button type="button" 
                        class="btn btn-info btn-sm" 
                        title="Ver detalles"
                        onclick="verDetallesEmpleado(<?=$empleado->id_empleado?>)">
                  <i class="fa-solid fa-eye"></i>
                </button>
                
                <a href="editar_empleado.php?id=<?=$empleado->id_empleado?>" 
                   class="btn btn-warning btn-sm" 
                   title="Editar empleado">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>
                
                <a href="asistencia_empleado.php?id=<?=$empleado->id_empleado?>" 
                   class="btn btn-success btn-sm" 
                   title="Ver asistencias">
                  <i class="fa-solid fa-clock"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php } ?>
        
        <?php if ($contador == 0): ?>
          <tr>
            <td colspan="8" class="text-center py-4">
              <div class="text-muted">
                <i class="fa-solid fa-users fa-3x mb-3"></i>
                <h5>No hay empleados asignados a este cargo</h5>
                <p>Puedes asignar empleados editando su información desde la sección de empleados.</p>
                <a href="empleado.php" class="btn btn-primary">
                  <i class="fa-solid fa-users"></i> Ir a Empleados
                </a>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($contador > 0): ?>
  <!-- Estadísticas del cargo -->
  <div class="row mt-4">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="fa-solid fa-chart-bar"></i> Estadísticas del Cargo: <?=htmlspecialchars($cargo->nombre)?>
          </h5>
        </div>
        <div class="card-body">
          <?php
          // Obtener estadísticas del cargo
          $stats_query = $conexion->query("
            SELECT 
              COUNT(*) as total_empleados,
              SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) as activos,
              SUM(CASE WHEN estado = 0 THEN 1 ELSE 0 END) as inactivos,
              SUM(CASE WHEN tipo_contrato = 'fijo' THEN 1 ELSE 0 END) as contrato_fijo,
              SUM(CASE WHEN tipo_contrato = 'proyecto' THEN 1 ELSE 0 END) as contrato_proyecto,
              SUM(CASE WHEN genero = 'masculino' THEN 1 ELSE 0 END) as masculino,
              SUM(CASE WHEN genero = 'femenino' THEN 1 ELSE 0 END) as femenino
            FROM empleado 
            WHERE cargo = $id_cargo
          ");
          $stats = $stats_query->fetch_object();
          ?>
          
          <div class="row text-center">
            <div class="col-md-2">
              <div class="border rounded p-3">
                <h4 class="text-primary"><?=$stats->total_empleados?></h4>
                <p class="mb-0">Total</p>
              </div>
            </div>
            <div class="col-md-2">
              <div class="border rounded p-3">
                <h4 class="text-success"><?=$stats->activos?></h4>
                <p class="mb-0">Activos</p>
              </div>
            </div>
            <div class="col-md-2">
              <div class="border rounded p-3">
                <h4 class="text-danger"><?=$stats->inactivos?></h4>
                <p class="mb-0">Inactivos</p>
              </div>
            </div>
            <div class="col-md-2">
              <div class="border rounded p-3">
                <h4 class="text-primary"><?=$stats->contrato_fijo?></h4>
                <p class="mb-0">C. Fijo</p>
              </div>
            </div>
            <div class="col-md-2">
              <div class="border rounded p-3">
                <h4 class="text-info"><?=$stats->masculino?></h4>
                <p class="mb-0">Hombres</p>
              </div>
            </div>
            <div class="col-md-2">
              <div class="border rounded p-3">
                <h4 class="text-warning"><?=$stats->femenino?></h4>
                <p class="mb-0">Mujeres</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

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
// Función de búsqueda en tiempo real
document.getElementById('buscarEmpleado').addEventListener('keyup', function() {
  var filtro = this.value.toLowerCase();
  var filas = document.querySelectorAll('#tablaEmpleados tbody tr');
  
  filas.forEach(function(fila) {
    var texto = fila.textContent.toLowerCase();
    if (texto.includes(filtro)) {
      fila.style.display = '';
    } else {
      fila.style.display = 'none';
    }
  });
});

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