<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}
?>

<style>
  /* Activo en sidebar específico para usuarios */
  ul li:nth-child(2).activo {
    background: #FFC107 !important;
    color: #000000 !important;
  }

  /* Tabla minimalista específica para usuarios */
  .table {
    border: none;
    border-radius: 0;
    overflow: hidden;
    background: #ffffff;
    box-shadow: none;
  }

  .table thead th {
    background: #f8f9fa !important;
    color: #343a40 !important;
    font-weight: 600;
    font-size: 0.875rem;
    border: none;
    border-bottom: 1px solid #dee2e6;
    border-right: 1px solid #dee2e6;
    padding: 12px 16px;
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
    padding: 12px 16px;
    vertical-align: middle;
    border: none;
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

  /* Levantar botones de acción de la tabla */
  .table-responsive {
    margin-top: 20px;
  }

  .table tbody td:last-child {
    padding-top: 8px;
    padding-bottom: 8px;
  }

  .btn-group .btn {
    margin-top: -5px;
    transform: translateY(-3px);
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

  /* Botón Agregar Usuario */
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

  /* Filtro de estado */
  .filter-select {
    border: 1px solid #dee2e6 !important;
    border-radius: 4px !important;
    background: #ffffff !important;
    color: #343a40 !important;
    font-size: 0.875rem !important;
    height: 36px !important;
    min-width: 140px !important;
    transition: all 0.2s ease !important;
  }

  .filter-select:focus {
    border-color: #343a40 !important;
    box-shadow: none !important;
    outline: none !important;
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

  /* Badges de Rol */
  .badge-rol-admin {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #f9a8d4;
  }

  .badge-rol-supervisor {
    background: #dbeafe;
    color: #1d4ed8;
    border: 1px solid #93c5fd;
  }

  .badge-rol-usuario {
    background: #fef3c7;
    color: #d97706;
    border: 1px solid #fcd34d;
  }

  /* Badges de Estado */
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

  .badge-estado-bloqueado {
    background: #f3e5f5;
    color: #7b1fa2;
    border: 1px solid #e1bee7;
  }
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

  <h1 class="page-title">Gestión de Usuarios</h1>

  <?php
  include '../modelo/conexion.php';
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
      <div class="stats-card">
        <div class="stats-label">Total Usuarios</div>
        <div class="stats-number primary"><?=$stats->total?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-label">Activos</div>
        <div class="stats-number success"><?=$stats->activos?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-label">Inactivos</div>
        <div class="stats-number warning"><?=$stats->inactivos?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-label">Bloqueados</div>
        <div class="stats-number danger"><?=$stats->bloqueados?></div>
      </div>
    </div>
  </div>

  <!-- Barra de herramientas superior -->
  <div class="toolbar-section mb-4">
    <div class="d-flex justify-content-between align-items-center">
      <div class="search-container">
        <div class="search-input-wrapper">
          <input type="text" id="searchInput" class="form-control search-input" placeholder="Buscar usuarios...">
          <i class="fa-solid fa-search search-icon"></i>
        </div>
      </div>
      <div class="action-buttons d-flex align-items-center gap-3">
        <select id="estadoFilter" class="form-select filter-select">
          <option value="">Todos los estados</option>
          <option value="activo">Activo</option>
          <option value="inactivo">Inactivo</option>
        </select>
        <button type="button" class="btn btn-exportar" onclick="exportarTabla()">
          <i class="fa-solid fa-download"></i> &nbsp; Exportar
        </button>
        <a href="registro_usuario.php" class="btn btn-agregar">
          <i class="fa-solid fa-plus"></i> &nbsp; Agregar Usuario
        </a>
      </div>
    </div>
  </div>
  
  <!-- Contenedor responsivo para la tabla -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover w-100">
      <thead class="table-dark">
        <tr>
          <th scope="col" class="text-center">Id</th>
          <th scope="col">Nombre Completo</th>
          <th scope="col">Usuario</th>
          <th scope="col">Email</th>
          <th scope="col">Teléfono</th>
          <th scope="col" class="text-center">Rol</th>
          <th scope="col" class="text-center">Último Acceso</th>
          <th scope="col" class="text-center">Estado</th>
          <th scope="col" class="text-center">Acciones</th>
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
                  echo '<span class="badge-modern badge-rol-admin"><i class="fa-solid fa-crown"></i> Administrador</span>';
                  break;
                case 'supervisor':
                  echo '<span class="badge-modern badge-rol-supervisor"><i class="fa-solid fa-user-shield"></i> Supervisor</span>';
                  break;
                default:
                  echo '<span class="badge-modern badge-rol-usuario"><i class="fa-solid fa-user"></i> Usuario</span>';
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
                echo '<span class="badge-modern badge-estado-bloqueado"><i class="fa-solid fa-lock"></i> Bloqueado</span>';
              } else {
                echo $datos->estado == 1 ? 
                  '<span class="badge-modern badge-estado-activo"><i class="fa-solid fa-check"></i> Activo</span>' : 
                  '<span class="badge-modern badge-estado-inactivo"><i class="fa-solid fa-times"></i> Inactivo</span>';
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
                
               <!--  <a href="cambiar_password.php?id= ?=$datos->id_usuario?>"  
                   class="btn btn-primary btn-sm" title="Cambiar Contraseña">
                  <i class="fa-solid fa-key"></i>
                </a> -->
                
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

<!-- Scripts específicos para esta página -->
<script>
$(document).ready(function() {
  // Evento para búsqueda
  $('#searchInput').on('keyup', handleSearch);
  
  // Evento para filtro por estado
  $('#estadoFilter').on('change', handleFilter);
});


function handleSearch() {
  applyFilters();
}

function handleFilter() {
  applyFilters();
}

function applyFilters() {
  const searchTerm = $('#searchInput').val().toLowerCase();
  const estadoFilter = $('#estadoFilter').val().toLowerCase();
  
  $('tbody tr').each(function() {
    const row = $(this);
    const rowText = row.text().toLowerCase();
    let show = true;
    
    // Filtro de búsqueda
    if (searchTerm !== '' && rowText.indexOf(searchTerm) === -1) {
      show = false;
    }
    
    // Filtro por estado
    if (estadoFilter !== '') {
      const estadoText = row.find('.badge-estado').text().toLowerCase();
      if (estadoText.indexOf(estadoFilter) === -1) {
        show = false;
      }
    }
    
    // Mostrar/ocultar fila
    if (show) {
      row.show();
    } else {
      row.hide();
    }
  });
}


function exportarTabla() {
  // Función para exportar la tabla a Excel (requiere librería adicional)
  alert('Funcionalidad de exportación pendiente de implementar');
}
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>