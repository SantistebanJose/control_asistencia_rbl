<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    header('location:login/login.php');
}

// Verificar si se proporcionó el ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('location:inicio.php');
    exit;
}

$id_asistencia = $_GET['id'];
$mensaje = '';
$tipo_mensaje = '';
?>

<style>
    ul li:nth-child(1).activo {
        background: rgb(11, 150, 214) !important;
    }
    
    .justificacion-card {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        margin-bottom: 20px;
    }
    
    .estado-badge {
        font-size: 1em;
        padding: 0.5em 1em;
        border-radius: 20px;
    }
    
    .estado-tardanza {
        background-color: #dc3545;
        color: white;
    }
    
    .estado-temprana {
        background-color: #6c757d;
        color: white;
    }
    
    .highlight-box {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn-custom {
        border-radius: 25px;
        padding: 10px 30px;
        font-weight: 600;
    }
    
    .motivo-sugerido {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .motivo-sugerido:hover {
        background-color: #e9ecef;
        border-color: #007bff;
    }
    
    .info-resumen {
        background: #f8f9fa;
        border-left: 4px solid #007bff;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    
    .alert-custom {
        border-radius: 10px;
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .textarea-counter {
        position: absolute;
        bottom: 10px;
        right: 15px;
        font-size: 0.8em;
        color: #6c757d;
    }
    
    .form-group {
        position: relative;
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
    
    // Procesar el formulario si se envió
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $motivo = trim($_POST['motivo']);
        $id_empleado = $_POST['id_empleado'];
        $fecha = $_POST['fecha'];
        
        if (!empty($motivo) && strlen($motivo) >= 10) {
            // Verificar si ya existe una justificación para este empleado en esta fecha
            $existe = $conexion->query("SELECT id_justificacion FROM justificacion 
                                       WHERE id_empleado = $id_empleado AND fecha = '$fecha'");
            
            if ($existe->num_rows > 0) {
                // Actualizar justificación existente
                $sql_justificacion = "UPDATE justificacion SET 
                                     motivo = '" . $conexion->real_escape_string($motivo) . "',
                                     aprobado = 0
                                     WHERE id_empleado = $id_empleado AND fecha = '$fecha'";
                $mensaje = "La justificación ha sido actualizada correctamente. Está pendiente de aprobación.";
            } else {
                // Crear nueva justificación
                $sql_justificacion = "INSERT INTO justificacion (id_empleado, fecha, motivo, aprobado) 
                                     VALUES ($id_empleado, '$fecha', '" . $conexion->real_escape_string($motivo) . "', 0)";
                $mensaje = "La justificación ha sido registrada correctamente. Está pendiente de aprobación.";
            }
            
            if ($conexion->query($sql_justificacion)) {
                $tipo_mensaje = 'success';
            } else {
                $mensaje = "Error al guardar la justificación: " . $conexion->error;
                $tipo_mensaje = 'danger';
            }
        } else {
            $mensaje = "El motivo debe tener al menos 10 caracteres.";
            $tipo_mensaje = 'warning';
        }
    }
    
    // Obtener información de la asistencia
    $sql = $conexion->query("SELECT
        asistencia.id_asistencia,
        asistencia.entrada,
        asistencia.salida,
        DATE(asistencia.entrada) as fecha_asistencia,
        empleado.id_empleado,
        empleado.nombre as 'nombre_empleado',
        empleado.apellido,
        empleado.dni,
        cargo.nombre as 'nombre_cargo',
        horario.descripcion as 'turno',
        horario.hora_entrada as 'hora_entrada_programada',
        horario.hora_salida as 'hora_salida_programada',
        -- Estado de la jornada
        CASE 
            WHEN asistencia.salida IS NULL THEN 'En curso'
            WHEN horario.hora_entrada IS NOT NULL AND TIME(asistencia.entrada) > horario.hora_entrada THEN 'Tardanza'
            WHEN horario.hora_salida IS NOT NULL AND asistencia.salida IS NOT NULL AND TIME(asistencia.salida) < horario.hora_salida THEN 'Salida temprana'
            WHEN asistencia.salida IS NOT NULL THEN 'Completa'
            ELSE 'Sin horario'
        END as 'estado',
        -- Minutos de tardanza
        CASE 
            WHEN horario.hora_entrada IS NOT NULL AND TIME(asistencia.entrada) > horario.hora_entrada 
            THEN TIMESTAMPDIFF(MINUTE, CONCAT(DATE(asistencia.entrada), ' ', horario.hora_entrada), asistencia.entrada)
            ELSE 0
        END as 'minutos_tardanza',
        -- Minutos de salida temprana
        CASE 
            WHEN horario.hora_salida IS NOT NULL AND asistencia.salida IS NOT NULL AND TIME(asistencia.salida) < horario.hora_salida 
            THEN TIMESTAMPDIFF(MINUTE, asistencia.salida, CONCAT(DATE(asistencia.salida), ' ', horario.hora_salida))
            ELSE 0
        END as 'minutos_temprano'
        FROM asistencia
        INNER JOIN empleado ON asistencia.id_empleado = empleado.id_empleado
        INNER JOIN cargo ON empleado.cargo = cargo.id_cargo
        LEFT JOIN horario ON empleado.id_horario = horario.id_horario
        WHERE asistencia.id_asistencia = $id_asistencia
        AND (
            (horario.hora_entrada IS NOT NULL AND TIME(asistencia.entrada) > horario.hora_entrada) OR
            (horario.hora_salida IS NOT NULL AND asistencia.salida IS NOT NULL AND TIME(asistencia.salida) < horario.hora_salida)
        )");
    
    if ($sql->num_rows == 0) {
        echo '<div class="alert alert-warning">Este registro no requiere justificación o no se encontró.</div>';
        echo '<a href="inicio.php" class="btn btn-primary">Volver al listado</a>';
        exit;
    }
    
    $datos = $sql->fetch_object();
    
    // Verificar si ya tiene justificación
    $justificacion_actual = $conexion->query("SELECT motivo, aprobado 
                                             FROM justificacion 
                                             WHERE id_empleado = {$datos->id_empleado} 
                                             AND fecha = '{$datos->fecha_asistencia}'");
    $tiene_justificacion = $justificacion_actual->num_rows > 0;
    $justificacion_data = $tiene_justificacion ? $justificacion_actual->fetch_object() : null;
    ?>

    <!-- Encabezado -->
    <div class="highlight-box">
        <h3><i class="fa-solid fa-file-text"></i> Justificar Asistencia</h3>
        <p class="mb-0">Empleado: <?= ucwords(strtolower($datos->nombre_empleado . " " . $datos->apellido)) ?></p>
        <small><?= date('d/m/Y', strtotime($datos->fecha_asistencia)) ?></small>
    </div>

    <!-- Mostrar mensaje si existe -->
    <?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo_mensaje ?> alert-custom alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-<?= $tipo_mensaje == 'success' ? 'check-circle' : ($tipo_mensaje == 'warning' ? 'exclamation-triangle' : 'times-circle') ?>"></i>
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Botones de navegación -->
    <div class="mb-3">
        <a href="detalle_asistencia.php?id=<?= $datos->id_asistencia ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Volver a Detalles
        </a>
        <a href="inicio.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-list"></i> Ver Listado
        </a>
    </div>

    <div class="row">
        <!-- Resumen de la Incidencia -->
        <div class="col-lg-5">
            <div class="card justificacion-card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fa-solid fa-exclamation-triangle"></i> Resumen de la Incidencia</h5>
                </div>
                <div class="card-body">
                    <div class="info-resumen">
                        <strong>Empleado:</strong><br>
                        <?= ucwords(strtolower($datos->nombre_empleado . " " . $datos->apellido)) ?>
                        <br><small class="text-muted">DNI: <?= $datos->dni ?> | <?= ucwords(strtolower($datos->nombre_cargo)) ?></small>
                    </div>
                    
                    <div class="info-resumen">
                        <strong>Fecha:</strong> <?= date('d/m/Y', strtotime($datos->fecha_asistencia)) ?><br>
                        <strong>Turno:</strong> <?= $datos->turno ? $datos->turno : 'No asignado' ?>
                        <?php if($datos->turno): ?>
                        <br><small class="text-muted">
                            <?= date('H:i', strtotime($datos->hora_entrada_programada)) ?> - 
                            <?= date('H:i', strtotime($datos->hora_salida_programada)) ?>
                        </small>
                        <?php endif; ?>
                    </div>

                    <div class="info-resumen">
                        <strong>Problema identificado:</strong><br>
                        <span class="estado-badge <?= $datos->estado == 'Tardanza' ? 'estado-tardanza' : 'estado-temprana' ?>">
                            <i class="fa-solid fa-<?= $datos->estado == 'Tardanza' ? 'clock' : 'arrow-left' ?>"></i>
                            <?= $datos->estado ?>
                        </span>
                        
                        <?php if($datos->estado == 'Tardanza' && $datos->minutos_tardanza > 0): ?>
                        <br><small class="text-danger mt-2 d-block">
                            <strong>Tardanza:</strong> <?= $datos->minutos_tardanza ?> minutos
                            <br>Entrada: <?= date('H:i', strtotime($datos->entrada)) ?> 
                            (Programada: <?= date('H:i', strtotime($datos->hora_entrada_programada)) ?>)
                        </small>
                        <?php endif; ?>
                        
                        <?php if($datos->estado == 'Salida temprana' && $datos->minutos_temprano > 0): ?>
                        <br><small class="text-warning mt-2 d-block">
                            <strong>Salida temprana:</strong> <?= $datos->minutos_temprano ?> minutos antes
                            <br>Salida: <?= date('H:i', strtotime($datos->salida)) ?> 
                            (Programada: <?= date('H:i', strtotime($datos->hora_salida_programada)) ?>)
                        </small>
                        <?php endif; ?>
                    </div>

                    <?php if($tiene_justificacion): ?>
                    <div class="alert alert-info alert-custom">
                        <h6><i class="fa-solid fa-info-circle"></i> Justificación Actual:</h6>
                        <p class="mb-2"><?= htmlspecialchars($justificacion_data->motivo) ?></p>
                        <span class="badge <?= $justificacion_data->aprobado ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= $justificacion_data->aprobado ? 'Aprobada' : 'Pendiente de aprobación' ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Formulario de Justificación -->
        <div class="col-lg-7">
            <div class="card justificacion-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fa-solid fa-pen"></i> 
                        <?= $tiene_justificacion ? 'Modificar Justificación' : 'Registrar Justificación' ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" id="formJustificacion">
                        <input type="hidden" name="id_empleado" value="<?= $datos->id_empleado ?>">
                        <input type="hidden" name="fecha" value="<?= $datos->fecha_asistencia ?>">
                        
                        <!-- Motivos sugeridos -->
                        <div class="mb-4">
                            <label class="form-label"><strong>Motivos frecuentes (opcional):</strong></label>
                            <div class="row">
                                <?php 
                                $motivos_sugeridos = [
                                    'Problemas de transporte público',
                                    'Emergencia médica personal',
                                    'Cita médica programada',
                                    'Emergencia familiar',
                                    'Problemas de tráfico excepcional',
                                    'Fallo de alarma/despertador',
                                    'Problemas con vehículo personal',
                                    'Trámite administrativo urgente'
                                ];
                                
                                foreach($motivos_sugeridos as $motivo): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="card motivo-sugerido" onclick="seleccionarMotivo('<?= $motivo ?>')">
                                        <div class="card-body p-2 text-center">
                                            <small><?= $motivo ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Área de texto para el motivo -->
                        <div class="form-group mb-4">
                            <label for="motivo" class="form-label">
                                <strong>Detalle del motivo de la <?= strtolower($datos->estado) ?>: *</strong>
                            </label>
                            <textarea class="form-control" 
                                      id="motivo" 
                                      name="motivo" 
                                      rows="6" 
                                      maxlength="500" 
                                      placeholder="Describa detalladamente el motivo de su <?= strtolower($datos->estado) ?>. Sea específico y honesto en su explicación..."
                                      required
                                      oninput="contarCaracteres()"><?= $tiene_justificacion ? htmlspecialchars($justificacion_data->motivo) : '' ?></textarea>
                            <div class="textarea-counter">
                                <span id="contador">0</span>/500 caracteres
                            </div>
                            <small class="form-text text-muted">
                                Mínimo 10 caracteres. Sea claro y específico en su explicación.
                            </small>
                        </div>

                        <!-- Información adicional -->
                        <div class="alert alert-info alert-custom">
                            <h6><i class="fa-solid fa-info-circle"></i> Importante:</h6>
                            <ul class="mb-0 ps-3">
                                <li>La justificación será revisada por su supervisor</li>
                                <li>Proporcione información veraz y detallada</li>
                                <li>Puede adjuntar documentos de respaldo posteriormente</li>
                                <li><?= $tiene_justificacion ? 'Al modificar, el estado volverá a "Pendiente"' : 'Una vez enviada, podrá ser modificada hasta su aprobación' ?></li>
                            </ul>
                        </div>

                        <!-- Botones de acción -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" class="btn btn-outline-secondary btn-custom" onclick="limpiarFormulario()">
                                <i class="fa-solid fa-eraser"></i> Limpiar
                            </button>
                            <button type="submit" class="btn btn-primary btn-custom" id="btnEnviar">
                                <i class="fa-solid fa-paper-plane"></i> 
                                <?= $tiene_justificacion ? 'Actualizar Justificación' : 'Enviar Justificación' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Historial de justificaciones del empleado -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card justificacion-card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fa-solid fa-history"></i> Historial de Justificaciones</h5>
                </div>
                <div class="card-body">
                    <?php
                    $historial_just = $conexion->query("SELECT 
                        j.fecha, 
                        j.motivo, 
                        j.aprobado,
                        a.entrada,
                        a.salida
                        FROM justificacion j
                        LEFT JOIN asistencia a ON j.id_empleado = a.id_empleado AND j.fecha = DATE(a.entrada)
                        WHERE j.id_empleado = {$datos->id_empleado} 
                        AND j.fecha != '{$datos->fecha_asistencia}'
                        ORDER BY j.fecha DESC 
                        LIMIT 5");
                    ?>
                    
                    <?php if($historial_just->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Motivo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($hist_j = $historial_just->fetch_object()): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($hist_j->fecha)) ?></td>
                                    <td>
                                        <?= strlen($hist_j->motivo) > 50 ? substr($hist_j->motivo, 0, 50) . '...' : $hist_j->motivo ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $hist_j->aprobado ? 'bg-success' : 'bg-warning text-dark' ?>">
                                            <?= $hist_j->aprobado ? 'Aprobada' : 'Pendiente' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info alert-custom">
                        <i class="fa-solid fa-info-circle"></i> 
                        No hay justificaciones anteriores registradas.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- JavaScript personalizado -->
<script>
function seleccionarMotivo(motivo) {
    document.getElementById('motivo').value = motivo + '. ';
    document.getElementById('motivo').focus();
    contarCaracteres();
}

function contarCaracteres() {
    const textarea = document.getElementById('motivo');
    const contador = document.getElementById('contador');
    const longitud = textarea.value.length;
    
    contador.textContent = longitud;
    
    // Cambiar color según la longitud
    if (longitud < 10) {
        contador.style.color = '#dc3545'; // Rojo
    } else if (longitud < 50) {
        contador.style.color = '#ffc107'; // Amarillo
    } else {
        contador.style.color = '#28a745'; // Verde
    }
    
    // Validar botón de envío
    const btnEnviar = document.getElementById('btnEnviar');
    btnEnviar.disabled = longitud < 10;
}

function limpiarFormulario() {
    if (confirm('¿Está seguro de limpiar el formulario?')) {
        document.getElementById('motivo').value = '';
        contarCaracteres();
    }
}

// Validación del formulario
document.getElementById('formJustificacion').addEventListener('submit', function(e) {
    const motivo = document.getElementById('motivo').value.trim();
    
    if (motivo.length < 10) {
        e.preventDefault();
        alert('El motivo debe tener al menos 10 caracteres.');
        return false;
    }
    
    if (!confirm('¿Está seguro de enviar esta justificación?')) {
        e.preventDefault();
        return false;
    }
});

// Contar caracteres al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    contarCaracteres();
});
</script>

<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>