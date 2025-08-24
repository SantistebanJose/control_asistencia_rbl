<?php
// Incluir el archivo de conexión a la base de datos
include_once('../modelo/conexion.php');

if (!empty($_POST['btn-registrar'])) {
    
    // Validar campos obligatorios
    $campos_obligatorios = ['txtnombre', 'txtapellido', 'txtusuario', 'txtpassword', 'txtconfirmar_password', 'txtrol'];
    $campos_vacios = [];
    
    foreach($campos_obligatorios as $campo) {
        if (empty($_POST[$campo])) {
            $campos_vacios[] = str_replace('txt', '', $campo);
        }
    }
    
    if (!empty($campos_vacios)) {
        ?>
        <script>
            $(function notification() {
                new PNotify({
                    title: 'ERROR',
                    text: 'Los siguientes campos son obligatorios: <?php echo implode(", ", $campos_vacios); ?>',
                    type: 'error',
                    styling: 'bootstrap3'
                })
            })
        </script>
        <?php
    } else {
        // Obtener y limpiar datos
        $nombre = htmlspecialchars(trim($_POST['txtnombre']), ENT_QUOTES, 'UTF-8');
        $apellido = htmlspecialchars(trim($_POST['txtapellido']), ENT_QUOTES, 'UTF-8');
        $usuario = htmlspecialchars(trim($_POST['txtusuario']), ENT_QUOTES, 'UTF-8');
        $password = $_POST['txtpassword'];
        $confirmar_password = $_POST['txtconfirmar_password'];
        $email = !empty($_POST['txtemail']) ? filter_var(trim($_POST['txtemail']), FILTER_VALIDATE_EMAIL) : null;
        $telefono = !empty($_POST['txttelefono']) ? preg_replace('/[^0-9]/', '', $_POST['txttelefono']) : null;
        $rol = $_POST['txtrol'];
        $estado = isset($_POST['txtestado']) ? intval($_POST['txtestado']) : 1;
        
        // Validaciones adicionales
        $errores = [];
        
        // Validar longitudes
        if (strlen($usuario) < 3) {
            $errores[] = "El usuario debe tener al menos 3 caracteres";
        }
        
        if (strlen($password) < 6) {
            $errores[] = "La contraseña debe tener al menos 6 caracteres";
        }
        
        // Validar que las contraseñas coincidan
        if ($password !== $confirmar_password) {
            $errores[] = "Las contraseñas no coinciden";
        }
        
        // Validar email si se proporcionó
        if (!empty($_POST['txtemail']) && $email === false) {
            $errores[] = "El formato del email no es válido";
        }
        
        // Validar teléfono si se proporcionó
        if (!empty($_POST['txttelefono']) && strlen($telefono) !== 9) {
            $errores[] = "El teléfono debe tener exactamente 9 dígitos";
        }
        
        // Validar rol según permisos del usuario actual
        $roles_permitidos = ['usuario'];
        if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
            $roles_permitidos = ['usuario', 'supervisor', 'admin'];
        }
        
        if (!in_array($rol, $roles_permitidos)) {
            $errores[] = "No tiene permisos para asignar este rol";
        }
        
        if (!empty($errores)) {
            ?>
            <script>
                $(function notification() {
                    new PNotify({
                        title: 'ERRORES DE VALIDACIÓN',
                        text: '<?php echo implode("\\n", $errores); ?>',
                        type: 'error',
                        styling: 'bootstrap3'
                    })
                })
            </script>
            <?php
        } else {
            // Verificar si el usuario ya existe
            $verificar_usuario = $conexion->prepare("SELECT COUNT(*) FROM usuario WHERE usuario = ?");
            $verificar_usuario->bind_param("s", $usuario);
            $verificar_usuario->execute();
            $verificar_usuario->bind_result($count_usuario);
            $verificar_usuario->fetch();
            $verificar_usuario->close();
            
            // Verificar si el email ya existe (si se proporcionó)
            $count_email = 0;
            if ($email) {
                $verificar_email = $conexion->prepare("SELECT COUNT(*) FROM usuario WHERE email = ?");
                $verificar_email->bind_param("s", $email);
                $verificar_email->execute();
                $verificar_email->bind_result($count_email);
                $verificar_email->fetch();
                $verificar_email->close();
            }
            
            if ($count_usuario > 0) {
                ?>
                <script>
                    $(function notification() {
                        new PNotify({
                            title: 'ERROR',
                            text: 'El nombre de usuario ya existe',
                            type: 'error',
                            styling: 'bootstrap3'
                        })
                    })
                </script>
                <?php
            } else if ($count_email > 0) {
                ?>
                <script>
                    $(function notification() {
                        new PNotify({
                            title: 'ERROR',
                            text: 'El email ya está registrado',
                            type: 'error',
                            styling: 'bootstrap3'
                        })
                    })
                </script>
                <?php
            } else {
                // Encriptar la contraseña
                $password_hash = md5($password); // Para compatibilidad con tu sistema actual
                // Para mayor seguridad usar: $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Preparar la consulta para insertar el nuevo usuario
                $stmt = $conexion->prepare("INSERT INTO usuario (nombre, apellido, usuario, password, email, telefono, rol, estado, fecha_creacion, fecha_actualizacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
                
                $stmt->bind_param("sssssssi", $nombre, $apellido, $usuario, $password_hash, $email, $telefono, $rol, $estado);
                
                if ($stmt->execute()) {
                    // Registro exitoso
                    ?>
                    <script>
                        $(function notification() {
                            new PNotify({
                                title: 'ÉXITO',
                                text: 'Usuario registrado correctamente',
                                type: 'success',
                                styling: 'bootstrap3'
                            })
                        })
                        
                        // Limpiar el formulario después del registro exitoso
                        setTimeout(() => {
                            document.querySelector("form").reset();
                        }, 1500);
                    </script>
                    <?php
                } else {
                    // Error en la inserción
                    ?>
                    <script>
                        $(function notification() {
                            new PNotify({
                                title: 'ERROR',
                                text: 'Error al registrar el usuario: <?php echo $conexion->error; ?>',
                                type: 'error',
                                styling: 'bootstrap3'
                            })
                        })
                    </script>
                    <?php
                }
                $stmt->close();
            }
        }
    }
    
    // Para evitar que se recargue la página y se envíen los datos nuevamente 
    ?>
    <script>
        setTimeout(() => {
            window.history.replaceState(null, null, window.location.pathname)
        }, 0);
    </script>
    <?php
}
?>