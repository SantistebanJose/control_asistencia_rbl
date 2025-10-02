<?php
// Controlador para editar usuario
if (isset($_POST['btn-actualizar-usuario'])) {
    
    // Verificar rol del usuario actual
    $rol_actual = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'usuario';
    
    // Obtener y limpiar datos del formulario
    $id_usuario = intval($_POST['id_usuario']);
    $nombre = trim($_POST['txtnombre']);
    $apellido = trim($_POST['txtapellido']);
    $email = trim($_POST['txtemail']);
    $telefono = trim($_POST['txttelefono']);
    $usuario = trim($_POST['txtusuario']);
    $rol = trim($_POST['txtrol']);
    $estado = intval($_POST['txtestado']);
    
    // Validaciones básicas
    $errores = array();
    
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if (empty($apellido)) {
        $errores[] = "El apellido es obligatorio";
    }
    
    if (empty($usuario)) {
        $errores[] = "El usuario es obligatorio";
    } elseif (strlen($usuario) < 3) {
        $errores[] = "El usuario debe tener al menos 3 caracteres";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $usuario)) {
        $errores[] = "El usuario solo puede contener letras, números y guiones bajos";
    }
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El formato del email no es válido";
    }
    
    if (!empty($telefono) && !preg_match('/^[0-9]{9}$/', $telefono)) {
        $errores[] = "El teléfono debe tener exactamente 9 dígitos";
    }
    
    if (empty($rol)) {
        $errores[] = "El rol es obligatorio";
    }
    
    
    // Validar permisos para cambiar roles
    if (!empty($rol)) {
        if ($rol_actual == 'supervisor' && $rol != 'usuario') {
            $errores[] = "Los supervisores solo pueden asignar el rol de usuario";
        }
        if ($rol_actual == 'usuario') {
            $errores[] = "No tienes permisos para cambiar roles";
        }
    }
    
    // Verificar que el usuario no exista (excepto el actual)
    if (empty($errores)) {
        $stmt_check = $conexion->prepare("SELECT id_usuario FROM usuario WHERE usuario = ? AND id_usuario != ?");
        $stmt_check->bind_param("si", $usuario, $id_usuario);
        $stmt_check->execute();
        $resultado_check = $stmt_check->get_result();
        
        if ($resultado_check->num_rows > 0) {
            $errores[] = "Ya existe otro usuario con ese nombre de usuario";
        }
        $stmt_check->close();
    }
    
    // Si no hay errores, proceder con la actualización
    if (empty($errores)) {
        try {
            // Preparar la consulta de actualización
            $sql = "UPDATE usuario SET 
                    nombre = ?, 
                    apellido = ?, 
                    email = ?, 
                    telefono = ?, 
                    usuario = ?, 
                    rol = ?, 
                    estado = ?,
                    fecha_actualizacion = NOW()
                    WHERE id_usuario = ?";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ssssssii", $nombre, $apellido, $email, $telefono, $usuario, $rol, $estado, $id_usuario);
            
            if ($stmt->execute()) {
                // Actualización exitosa
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>¡Éxito!</strong> Usuario actualizado correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
                
                // Actualizar los datos locales para mostrar en el formulario
                $usuario_data->nombre = $nombre;
                $usuario_data->apellido = $apellido;
                $usuario_data->email = $email;
                $usuario_data->telefono = $telefono;
                $usuario_data->usuario = $usuario;
                $usuario_data->rol = $rol;
                $usuario_data->estado = $estado;
                
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error:</strong> Error al actualizar el usuario.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            
            $stmt->close();
            
        } catch (Exception $e) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> Error en la base de datos: ' . htmlspecialchars($e->getMessage()) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        
    } else {
        // Mostrar errores de validación
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Errores de validación:</strong><br>• ' . implode("<br>• ", $errores) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

// Manejar acción de desbloqueo (si viene desde el botón de desbloquear)
if (isset($_GET['action']) && $_GET['action'] == 'unlock' && isset($_GET['id'])) {
    $id_desbloquear = intval($_GET['id']);
    
    try {
        $stmt_unlock = $conexion->prepare("UPDATE usuario SET bloqueado = 0, intentos_fallidos = 0 WHERE id_usuario = ?");
        $stmt_unlock->bind_param("i", $id_desbloquear);
        
        if ($stmt_unlock->execute()) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>¡Éxito!</strong> Usuario desbloqueado correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
            
            // Recargar datos del usuario
            $stmt_reload = $conexion->prepare("SELECT * FROM usuario WHERE id_usuario = ?");
            $stmt_reload->bind_param("i", $id_desbloquear);
            $stmt_reload->execute();
            $resultado_reload = $stmt_reload->get_result();
            
            if ($resultado_reload->num_rows > 0) {
                $usuario_data = $resultado_reload->fetch_object();
            }
            $stmt_reload->close();
            
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> Error al desbloquear el usuario.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        
        $stmt_unlock->close();
        
    } catch (Exception $e) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> Error en la base de datos: ' . htmlspecialchars($e->getMessage()) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}
?>