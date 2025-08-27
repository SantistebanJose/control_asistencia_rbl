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
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Campos obligatorios:</strong> ' . implode(", ", $campos_vacios) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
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
        if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u", $nombre)) {
            $errores[] = "El nombre solo debe contener letras";
        }
        
        if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u", $apellido)) {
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
        if (strlen($password) < 6) { // Cambiado de 8 a 6 para coincidir con tu validación JS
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
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Errores de validación:</strong><br>• ' . implode("<br>• ", $errores) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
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
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Usuario duplicado:</strong> El nombre de usuario "' . htmlspecialchars($usuario) . '" ya existe.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } else if ($count_email > 0) {
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Email duplicado:</strong> El email "' . htmlspecialchars($email) . '" ya está registrado.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } else {
                // Encriptar la contraseña de forma más segura
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Preparar la consulta para insertar el nuevo usuario
                $stmt = $conexion->prepare("INSERT INTO usuario (nombre, apellido, usuario, password, email, telefono, rol, estado, fecha_creacion, fecha_actualizacion, intentos_fallidos, bloqueado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), 0, 0)");
                
                $stmt->bind_param("sssssssi", $nombre, $apellido, $usuario, $password_hash, $email, $telefono, $rol, $estado);
                
                if ($stmt->execute()) {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>¡Registro exitoso!</strong> Usuario "' . htmlspecialchars($nombre . " " . $apellido) . '" registrado correctamente.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                    
                    // Limpiar el formulario después del registro exitoso
                    echo '<script>
                            setTimeout(() => {
                                document.querySelector("form").reset();
                            }, 2000);
                          </script>';
                } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error:</strong> No se pudo registrar el usuario. Intente nuevamente.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
                $stmt->close();
            }
        }
    }
    
    // Limpiar la URL para evitar reenvío de formulario
    echo '<script>
            setTimeout(() => {
                window.history.replaceState(null, null, window.location.pathname);
            }, 100);
          </script>';
}
?>