<?php
if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    $sql = $conexion->query("DELETE FROM asistencia WHERE id_asistencia=$id");
    if ($sql == true) { ?>
        <script>
            $(function notification() {
                new PNotify({
                    title: 'Éxito',
                    text: 'Registro eliminado correctamente',
                    type: 'success',
                    styling: 'bootstrap3'
                })
            })
        </script>
    <?php } else { ?>
        <script>
            $(function notification() {
                new PNotify({
                    title: 'INCORRECTO',
                    text: 'Error al eliminar asistencia',
                    type: 'ERROR',
                    styling: 'bootstrap3'
                })
            })
        </script>
    <?php
    }

    ?>
    <script>
        setTimeout(() => {
            window.history.replaceState(null, null, window.location.pathname)
        }, 0);
    </script>
<?php
}
