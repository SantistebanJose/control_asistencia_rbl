<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    header('location:login/login.php');
}
?>
<?php require('./layout/topbar.php'); ?>
<?php require('./layout/sidebar.php'); ?>

<div class="page-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Registrar Asistencia</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        include "../modelo/conexion.php";
                        
                        // Procesar formulario
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $id_empleado = $_POST['id_empleado'];
                            $fecha = $_POST['fecha'];
                            $hora_entrada = $_POST['hora_entrada'];
                            $hora_salida = $_POST['hora_salida'];
                            $estado = $_POST['estado'];
                            $observaciones = $_POST['observaciones'];
                            
                            // Calcular horas trabajadas
                            $horas_trabajadas = null;
                            if ($hora_entrada && $hora_salida) {
                                $entrada = new DateTime($hora_entrada);
                                $salida = new DateTime($hora_salida);
                                $diff = $salida->diff($entrada);
                                $horas_trabajadas = $diff->h + ($diff->i / 60);
                            }
                            
                            // Insertar en la base de datos
                            $sql = $conexion->prepare("INSERT INTO asistencia (id_empleado, fecha, hora_entrada, hora_salida, horas_trabajadas, estado, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?)");
                            $sql->bind_param("isssdss", $id_empleado, $fecha, $hora_entrada, $hora_salida, $horas_trabajadas, $estado, $observaciones);
                            
                            if ($sql->execute()) {
                                echo '<div class="alert alert-success">Asistencia registrada correctamente</div>';
                            } else {
                                echo '<div class="alert alert-danger">Error al registrar la asistencia</div>';
                            }
                        }
                        ?>

                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="id_empleado">Empleado:</label>
                                <select name="id_empleado" class="form-control" required>
                                    <option value="">Seleccionar empleado...</option>
                                    <?php
                                    $empleados = $conexion->query("SELECT e.id_empleado, CONCAT(e.nombres, ' ', e.apellidos) as nombre_completo, c.nombre as cargo FROM empleado e INNER JOIN cargo c ON e.id_cargo = c.id_cargo WHERE e.estado = 'activo'");
                                    while ($emp = $empleados->fetch_object()) {
                                        echo "<option value='" . $emp->id_empleado . "'>" . $emp->nombre_completo . " - " . $emp->cargo . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="fecha">Fecha:</label>
                                <input type="date" name="fecha" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="hora_entrada">Hora de Entrada:</label>
                                        <input type="time" name="hora_entrada" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="hora_salida">Hora de Salida:</label>
                                        <input type="time" name="hora_salida" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="estado">Estado:</label>
                                <select name="estado" class="form-control" required>
                                    <option value="presente">Presente</option>
                                    <option value="ausente">Ausente</option>
                                    <option value="tardanza">Tardanza</option>
                                    <option value="permiso">Permiso</option>
                                    <option value="vacaciones">Vacaciones</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="observaciones">Observaciones:</label>
                                <textarea name="observaciones" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Registrar Asistencia</button>
                                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('./layout/footer.php'); ?>

<script>
// Auto-completar hora actual al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const currentTime = now.toTimeString().slice(0, 5);
    
    // Si no hay hora de entrada, usar la hora actual
    const horaEntrada = document.querySelector('input[name="hora_entrada"]');
    if (!horaEntrada.value) {
        horaEntrada.value = currentTime;
    }
});
</script>