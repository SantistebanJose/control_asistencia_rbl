<?php
// Archivo: controlador/eliminar_usuario.php

if (!empty($_GET["id"])) {
    $id = intval($_GET["id"]); // Sanitizar el ID
    
    try {
        // Verificar si el usuario existe
        $stmt = $conexion->prepare("SELECT id_usuario, nombre, apellido FROM usuario WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            
            // Verificar si es el último administrador (opcional)
            $stmt_admin = $conexion->prepare("SELECT COUNT(*) as total FROM usuario WHERE rol = 'admin' AND id_usuario != ?");
            $stmt_admin->bind_param("i", $id);
            $stmt_admin->execute();
            $resultado_admin = $stmt_admin->get_result();
            $admin_count = $resultado_admin->fetch_assoc()['total'];
            
            // Si es el último admin, no permitir eliminar (opcional)
            if ($admin_count == 0) {
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Advertencia:</strong> No se puede eliminar el único administrador del sistema.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } else {
                // Eliminar el usuario usando prepared statement
                $stmt_delete = $conexion->prepare("DELETE FROM usuario WHERE id_usuario = ?");
                $stmt_delete->bind_param("i", $id);
                
                if ($stmt_delete->execute()) {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>¡Éxito!</strong> Usuario "' . htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) . '" eliminado correctamente.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error:</strong> No se pudo eliminar el usuario. ' . $conexion->error . '
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
                $stmt_delete->close();
            }
            $stmt_admin->close();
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
?>