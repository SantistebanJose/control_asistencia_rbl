<?php
// Archivo: controlador/controlador_registrar_usuario.php
include_once('../modelo/conexion.php');

if (!empty($_POST['btn-registrar'])) {
    
    // Validar campos obligatorios
    $campos_obligatorios = ['txtnombre', 'txtapellido', 'txtusuario', 'txtpassword', 'txtconfirmar_password', 'txtrol'];
    $campos_vacios = [];
    
    foreach($campos_obligatorios as $campo) {
        if (empty($_POST[$campo])) {
            $campos_vacios[] = str_replace('txt', '', ucfirst($campo));
        }
    }
    
    if (!empty($campos_vacios)) {
        ?>
        <script>
            $(function notification() {
                new PNotify({
                    title: 'CAMPOS OBLIGATORIOS',
                    text: 'Complete los siguientes campos: <?php echo implode(", ", $campos_vacios); ?>',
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
        
        // Validar formato de nombres (solo letras y espacios)
        if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $nombre)) {
            $errores[] = "El nombre solo debe contener letras";
        }
        
        if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $apellido)) {
            $errores[] = "El apellido solo debe contener letras";
        }
        
        // Validar longitudes
        if (strlen($usuario) < 3 || strlen($usuario) > 20) {
            $errores[] = "El usuario debe tener entre 3 y 20 caracteres";
        }
        
        // Validar formato de usuario (solo letras, números y guiones bajos)
        if (!preg_match("/^[a-zA-Z0-9_]+$/", $usuario)) {
            $errores[] = "El usuario solo puede contener letras, números y guiones bajos";
        }
        
        // Validar contraseña
        if (strlen($password) < 8) {
            $errores[] = "La contraseña debe tener al menos 8 caracteres";
        }
        
        // Validar complejidad de contraseña
        if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
            $errores[] = "La contraseña debe contener al menos una minúscula, una mayúscula y un número";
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
        if (isset($_SESSION['rol'])) {
            switch ($_SESSION['rol']) {
                case 'admin':
                    $roles_permitidos = ['usuario', 'supervisor', 'admin'];
                    break;
                case 'supervisor':
                    $roles_permitidos = ['usuario'];
                    break;
                default:
                    $roles_permitidos = [];
            }
        }
        
        if (!in_array($rol, $roles_permitidos)) {
            $errores[] = "No tiene permisos para asignar el rol: " . ucfirst($rol);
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
                            title: 'USUARIO DUPLICADO',
                            text: 'El nombre de usuario "<?php echo $usuario; ?>" ya existe',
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
                            title: 'EMAIL DUPLICADO',
                            text: 'El email "<?php echo $email; ?>" ya está registrado',
                            type: 'error',
                            styling: 'bootstrap3'
                        })
                    })
                </script>
                <?php
            } else {
                // Encriptar la contraseña de forma más segura
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Preparar la consulta para insertar el nuevo usuario
                $stmt = $conexion->prepare("INSERT INTO usuario (nombre, apellido, usuario, password, email, telefono, rol, estado, fecha_creacion, fecha_actualizacion, intentos_fallidos, bloqueado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), 0, 0)");
                
                $stmt->bind_param("sssssssi", $nombre, $apellido, $usuario, $password_hash, $email, $telefono, $rol, $estado);
                
                if ($stmt->execute()) {
                    $nuevo_id = $conexion->insert_id;
                    
                    // Registro de auditoría (opcional)
                    $stmt_log = $conexion->prepare("INSERT INTO log_usuarios (accion, id_usuario_afectado, id_usuario_ejecutor, fecha, detalles) VALUES ('CREAR', ?, ?, NOW(), ?)");
                    $detalles = "Usuario creado: $usuario ($nombre $apellido) - Rol: $rol";
                    $id_ejecutor = $_SESSION['id_usuario'] ?? 0;
                    $stmt_log->bind_param("iis", $nuevo_id, $id_ejecutor, $detalles);
                    $stmt_log->execute();
                    $stmt_log->close();
                    
                    ?>
                    <script>
                        $(function notification() {
                            new PNotify({
                                title: '¡REGISTRO EXITOSO!',
                                text: 'Usuario "<?php echo $nombre . " " . $apellido; ?>" registrado correctamente',
                                type: 'success',
                                styling: 'bootstrap3'
                            })
                        })
                        
                        // Limpiar el formulario después del registro exitoso
                        setTimeout(() => {
                            document.querySelector("form").reset();
                            // Opcional: redirigir a la lista de usuarios
                            // window.location.href = 'usuario.php';
                        }, 2000);
                    </script>
                    <?php
                } else {
                    ?>
                    <script>
                        $(function notification() {
                            new PNotify({
                                title: 'ERROR EN REGISTRO',
                                text: 'Error al registrar el usuario. Intente nuevamente.',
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
    
    // Limpiar la URL para evitar reenvío de formulario
    ?>
    <script>
        setTimeout(() => {
            window.history.replaceState(null, null, window.location.pathname);
        }, 0);
    </script>
    <?php
}
?>