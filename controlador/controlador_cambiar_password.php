<?php
// Archivo: controlador/controlador_cambiar_password.php

if (!empty($_POST['btn-cambiar-password'])) {
    
    $id_usuario = intval($_POST['id_usuario']);
    $password = $_POST['txtpassword'];
    $confirmar_password = $_POST['txtconfirmar_password'];
    
    // Verificar que las variables de sesión existan
    $session_rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : '';
    $session_id_usuario = isset($_SESSION['id_usuario']) ? intval($_SESSION['id_usuario']) : 0;
    
    // Verificar permisos
    $tiene_permisos = ($session_rol == 'admin') || ($session_id_usuario == $id_usuario);
    
    if (!$tiene_permisos) {
        ?>
        <script>
            $(function notification() {
                new PNotify({
                    title: 'SIN PERMISOS',
                    text: 'No tiene permisos para cambiar la contraseña de este usuario',
                    type: 'error',
                    styling: 'bootstrap3'
                })
            })
        </script>
        <?php
        exit();
    }
    
    // Validaciones
    $errores = [];
    
    if (empty($password)) {
        $errores[] = "La nueva contraseña es obligatoria";
    }
    
    if (strlen($password) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres";
    }
    
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
        $errores[] = "La contraseña debe contener al menos una minúscula, una mayúscula y un número";
    }
    
    if ($password !== $confirmar_password) {
        $errores[] = "Las contraseñas no coinciden";
    }
    
    if (!empty($errores)) {
        ?>
        <script>
            $(function notification() {
                new PNotify({
                    title: 'ERRORES DE VALIDACIÓN',
                    text: '<?php echo implode("\\n• ", $errores); ?>',
                    type: 'error',
                    styling: 'bootstrap3'
                })
            })
        </script>
        <?php
    } else {
        try {
            // Verificar que el usuario existe
            $stmt = $conexion->prepare("SELECT nombre, apellido FROM usuario WHERE id_usuario = ?");
            $stmt->bind_param("i", $id_usuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            if ($resultado->num_rows > 0) {
                $usuario_info = $resultado->fetch_assoc();
                
                // Encriptar nueva contraseña
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Actualizar contraseña y resetear intentos fallidos
                $stmt_update = $conexion->prepare("UPDATE usuario SET password = ?, bloqueado = 0, intentos_fallidos = 0, fecha_actualizacion = NOW() WHERE id_usuario = ?");
                $stmt_update->bind_param("si", $password_hash, $id_usuario);
                
                if ($stmt_update->execute()) {
                    // Registro de auditoría (solo si existe la tabla)
                    if ($conexion->query("SHOW TABLES LIKE 'log_usuarios'")->num_rows > 0) {
                        $stmt_log = $conexion->prepare("INSERT INTO log_usuarios (accion, id_usuario_afectado, id_usuario_ejecutor, fecha, detalles) VALUES ('CAMBIO_PASSWORD', ?, ?, NOW(), ?)");
                        $detalles = "Contraseña cambiada para: " . $usuario_info['nombre'] . " " . $usuario_info['apellido'];
                        $id_ejecutor = $session_id_usuario;
                        $stmt_log->bind_param("iis", $id_usuario, $id_ejecutor, $detalles);
                        $stmt_log->execute();
                        $stmt_log->close();
                    }
                    
                    ?>
                    <script>
                        $(function notification() {
                            new PNotify({
                                title: '¡CONTRASEÑA ACTUALIZADA!',
                                text: 'La contraseña se ha cambiado exitosamente',
                                type: 'success',
                                styling: 'bootstrap3'
                            })
                        })
                        
                        setTimeout(() => {
                            window.location.href = 'usuario.php';
                        }, 2000);
                    </script>
                    <?php
                } else {
                    ?>
                    <script>
                        $(function notification() {
                            new PNotify({
                                title: 'ERROR',
                                text: 'No se pudo actualizar la contraseña',
                                type: 'error',
                                styling: 'bootstrap3'
                            })
                        })
                    </script>
                    <?php
                }
                $stmt_update->close();
            } else {
                ?>
                <script>
                    $(function notification() {
                        new PNotify({
                            title: 'USUARIO NO ENCONTRADO',
                            text: 'El usuario especificado no existe',
                            type: 'error',
                            styling: 'bootstrap3'
                        })
                    })
                    setTimeout(() => {
                        window.location.href = 'usuario.php';
                    }, 1500);
                </script>
                <?php
            }
            $stmt->close();
            
        } catch (Exception $e) {
            ?>
            <script>
                $(function notification() {
                    new PNotify({
                        title: 'ERROR INTERNO',
                        text: 'Error al procesar la solicitud: <?php echo addslashes($e->getMessage()); ?>',
                        type: 'error',
                        styling: 'bootstrap3'
                    })
                })
            </script>
            <?php
        }
    }
}
?>