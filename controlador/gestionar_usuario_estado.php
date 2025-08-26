<?php
// Archivo: controlador/gestionar_usuario_estado.php

// Activar/Desactivar usuario
if (isset($_GET['action']) && $_GET['action'] == 'toggle' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $nuevo_estado = intval($_GET['estado']);
    
    try {
        // Verificar que no sea el último admin activo si se va a desactivar
        if ($nuevo_estado == 0) {
            $stmt = $conexion->prepare("SELECT rol FROM usuario WHERE id_usuario = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario_actual = $resultado->fetch_assoc();
            
            if ($usuario_actual['rol'] == 'admin') {
                $stmt_admin = $conexion->prepare("SELECT COUNT(*) as total FROM usuario WHERE rol = 'admin' AND estado = 1 AND id_usuario != ?");
                $stmt_admin->bind_param("i", $id);
                $stmt_admin->execute();
                $resultado_admin = $stmt_admin->get_result();
                $admin_count = $resultado_admin->fetch_assoc()['total'];
                
                if ($admin_count == 0) {
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>Advertencia:</strong> No se puede desactivar el único administrador activo del sistema.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                    exit();
                }
                $stmt_admin->close();
            }
            $stmt->close();
        }
        
        // Actualizar estado
        $stmt_update = $conexion->prepare("UPDATE usuario SET estado = ?, fecha_actualizacion = NOW() WHERE id_usuario = ?");
        $stmt_update->bind_param("ii", $nuevo_estado, $id);
        
        if ($stmt_update->execute()) {
            $accion = $nuevo_estado == 1 ? 'activado' : 'desactivado';
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>¡Éxito!</strong> Usuario ' . $accion . ' correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> No se pudo cambiar el estado del usuario.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        $stmt_update->close();
        
    } catch (Exception $e) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> ' . $e->getMessage() . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

// Desbloquear usuario
if (isset($_GET['action']) && $_GET['action'] == 'unlock' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        $stmt = $conexion->prepare("UPDATE usuario SET bloqueado = 0, intentos_fallidos = 0, fecha_actualizacion = NOW() WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>¡Éxito!</strong> Usuario desbloqueado correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> No se pudo desbloquear el usuario.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        $stmt->close();
        
    } catch (Exception $e) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> ' . $e->getMessage() . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

// Eliminar usuario
if (isset($_GET['action']) && $_GET['action'] == 'delete' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        // Verificar si el usuario existe
        $stmt = $conexion->prepare("SELECT id_usuario, nombre, apellido, rol FROM usuario WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            
            // Verificar si es el último administrador
            if ($usuario['rol'] == 'admin') {
                $stmt_admin = $conexion->prepare("SELECT COUNT(*) as total FROM usuario WHERE rol = 'admin' AND id_usuario != ?");
                $stmt_admin->bind_param("i", $id);
                $stmt_admin->execute();
                $resultado_admin = $stmt_admin->get_result();
                $admin_count = $resultado_admin->fetch_assoc()['total'];
                
                if ($admin_count == 0) {
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>Advertencia:</strong> No se puede eliminar el único administrador del sistema.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                    exit();
                }
                $stmt_admin->close();
            }
            
            // Eliminar el usuario
            $stmt_delete = $conexion->prepare("DELETE FROM usuario WHERE id_usuario = ?");
            $stmt_delete->bind_param("i", $id);
            
            if ($stmt_delete->execute()) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>¡Éxito!</strong> Usuario "' . htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) . '" eliminado correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error:</strong> No se pudo eliminar el usuario.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            $stmt_delete->close();
        } else {
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Advertencia:</strong> El usuario no existe o ya fue eliminado.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        $stmt->close();
        
    } catch (Exception $e) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> ' . $e->getMessage() . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

// Limpiar parámetros de URL para evitar acciones duplicadas
if (isset($_GET['action'])) {
    echo '<script>
            setTimeout(() => {
                window.history.replaceState(null, null, "usuario.php");
            }, 2000);
          </script>';
}
?>