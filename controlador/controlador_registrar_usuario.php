<?php
if (!empty($_POST['btn-registrar'])) {
    // Aquí iría la lógica para registrar al usuario
    // Por ejemplo, validar los datos y guardarlos en la base de datos
    if (!empty($_POST['txtnombre']) and !empty($_POST['txtapellido']) and !empty($_POST['txtusuario']) and !empty($_POST['txtpassword'])) {
        // Procesar el registro del usuario
        $nombre = $_POST['txtnombre'];
        $apellido = $_POST['txtapellido'];
        $usuario = $_POST['txtusuario'];
        $password = $_POST['txtpassword'];

        // Aquí podrías agregar la lógica para guardar estos datos en la base de datos
        // Por ejemplo, usando una función que inserte los datos en una tabla de usuarios
        $sql = $conexion->query("SELECT COUNT(*) from usuario (nombre, apellido, usuario, password) VALUES ('$nombre', '$apellido', '$usuario', '$password')");
    } else { ?>

        <script>
            $(function notification() {
                new PNotify({
                    title: 'ERROR',
                    text: 'Los campos no pueden estar vacíos',
                    type: 'error',
                    styling: 'bootstrap3'
                })
            })
        </script>
    <?php }
    ?>
    // para evitar que se recargue la página y se envíen los datos nuevamente 
    <script>
        setTimeout(() => {
            window.history.replaceState(null, null, window.location.pathname)
        }, 0);
    </script>
<?php

}
