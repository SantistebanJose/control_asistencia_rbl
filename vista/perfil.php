<?php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
  // Redirigir al usuario a la página de inicio de sesión si no está autenticado
  header('location:login/login.php');
}

// Incluir la conexión a la base de datos
include('../modelo/conexion.php');

$id_usuario = $_SESSION['id'];

// Obtener los datos del usuario y empleado
// Primero obtener datos del usuario
$query_usuario = "SELECT * FROM usuario WHERE id_usuario = $id_usuario";
$resultado_usuario = mysqli_query($conexion, $query_usuario);
$datos_usuario = mysqli_fetch_assoc($resultado_usuario);

// Si el usuario tiene empleado asociado, obtener datos del empleado
if ($datos_usuario && $datos_usuario['id_empleado']) {
    $id_empleado = $datos_usuario['id_empleado'];
    
    $query_empleado = "SELECT e.*, c.nombre as nombre_cargo, h.descripcion as descripcion_horario, h.hora_entrada, h.hora_salida
                       FROM empleado e 
                       LEFT JOIN cargo c ON e.cargo = c.id_cargo
                       LEFT JOIN horario h ON e.id_horario = h.id_horario
                       WHERE e.id_empleado = $id_empleado";
    
    $resultado_empleado = mysqli_query($conexion, $query_empleado);
    $datos_empleado = mysqli_fetch_assoc($resultado_empleado);
    
    // Combinar datos del usuario y empleado
    if ($datos_empleado) {
        $datos_usuario = array_merge($datos_usuario, $datos_empleado);
    }
}



// Procesar formulario de actualización de datos personales
if (isset($_POST['btn-actualizar-personal'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['txtnombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['txtapellido']);
    $email = mysqli_real_escape_string($conexion, $_POST['txtemail']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['txttelefono']);
    
    // Validar datos
    if (empty($nombre) || empty($apellido) || empty($email)) {
        $mensaje_error = "Los campos nombre, apellido y email son obligatorios";
        $tipo_mensaje = "error";
    } else {
        // Validar formato de email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mensaje_error = "El formato del email no es válido";
            $tipo_mensaje = "error";
        } else {
            // Actualizar datos del usuario
            $query_update_usuario = "UPDATE usuario SET 
                                    nombre = '$nombre', 
                                    apellido = '$apellido',
                                    email = '$email',
                                    telefono = '$telefono'
                                    WHERE id_usuario = $id_usuario";
            
            if (mysqli_query($conexion, $query_update_usuario)) {
                // Si el usuario tiene empleado asociado, actualizar también
                if ($datos_usuario['id_empleado']) {
                    $query_update_empleado = "UPDATE empleado SET 
                                             nombre = '$nombre', 
                                             apellido = '$apellido',
                                             telefono = '$telefono'
                                             WHERE id_empleado = {$datos_usuario['id_empleado']}";
                    mysqli_query($conexion, $query_update_empleado);
                }
                
                // Actualizar sesión
                $_SESSION['nombre'] = $nombre;
                $_SESSION['apellido'] = $apellido;
                $mensaje_exito = "Datos personales actualizados correctamente";
                $tipo_mensaje = "success";
                
                // Recargar los datos actualizados
                $resultado_usuario = mysqli_query($conexion, $query_usuario);
                $datos_usuario = mysqli_fetch_assoc($resultado_usuario);
            } else {
                $mensaje_error = "Error al actualizar los datos: " . mysqli_error($conexion);
                $tipo_mensaje = "error";
            }
        }
    }
}

// Procesar formulario de cambio de contraseña
if (isset($_POST['btn-cambiar-password'])) {
    $password_actual = md5($_POST['password_actual']);
    $password_nueva = md5($_POST['password_nueva']);
    $password_confirmar = md5($_POST['password_confirmar']);
    
    // Verificar contraseña actual
    $query_verificar = "SELECT password FROM usuario WHERE id_usuario = $id_usuario AND password = '$password_actual'";
    $resultado_verificar = mysqli_query($conexion, $query_verificar);
    
    if (mysqli_num_rows($resultado_verificar) > 0) {
        if ($_POST['password_nueva'] === $_POST['password_confirmar']) {
            $query_update_password = "UPDATE usuario SET password = '$password_nueva' WHERE id_usuario = $id_usuario";
            
            if (mysqli_query($conexion, $query_update_password)) {
                $mensaje_exito = "Contraseña actualizada correctamente";
                $tipo_mensaje = "success";
            } else {
                $mensaje_error = "Error al actualizar la contraseña";
                $tipo_mensaje = "error";
            }
        } else {
            $mensaje_error = "Las contraseñas nuevas no coinciden";
            $tipo_mensaje = "error";
        }
    } else {
        $mensaje_error = "La contraseña actual es incorrecta";
        $tipo_mensaje = "error";
    }
}
?>

<style>
  /* Layout específico para perfil.php */
  .page-content {
    margin-left: 260px;
    margin-top: 81px;
    padding: 25px 30px;
    background: rgb(248, 248, 248);
    min-height: calc(100vh - 81px);
    transition: margin-left 0.3s ease;
    position: relative;
    z-index: 1;
    width: calc(100% - 260px);
    box-sizing: border-box;
  }

  .page-content.sidebar-collapsed {
    margin-left: 60px;
    width: calc(100% - 60px);
  }

  /* Asegurar que el contenido se adapte al sidebar colapsado */
  @media (max-width: 768px) {
    .page-content {
      margin-left: 60px;
      width: calc(100% - 60px);
    }
  }

  @media (max-width: 576px) {
    .page-content {
      margin-left: 50px;
      width: calc(100% - 50px);
    }
  }

  /* Estilos para secciones del perfil */
  .toolbar-section {
    background: #ffffff;
    border-radius: 12px !important;
    border-radius: 12px;
    margin-bottom: 1.5rem;
  }

  /* Centrar el header del perfil */
  .profile-header-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 2rem;
  }


  /* Mejoras en la distribución */
  .page-header {
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e9ecef;
  }

  .page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
  }

  .page-subtitle {
    color: #6c757d;
    font-size: 0.95rem;
    margin-bottom: 0;
  }

  .content-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
    overflow: hidden;
  }

  .section-header {
    padding: 1.25rem 1.5rem;
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .section-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .section-content {
    padding: 1.5rem;
  }

  .page-content.sidebar-collapsed {
    margin-left: 60px;
    width: calc(100% - 60px);
  }

  /* Responsive - Coincide con sidebar.php */
  @media (max-width: 768px) {
    .page-content {
      margin-left: 60px;
      margin-top: 70px;
      padding: 15px 20px;
      width: calc(100% - 60px);
    }

    .page-header {
      margin-bottom: 1.5rem;
    }

    .page-title {
      font-size: 1.5rem;
    }

    .section-header {
      padding: 1rem 1.25rem;
    }

    .section-content {
      padding: 1.25rem;
    }
    
    .profile-card {
      padding: 1.5rem;
    }
    
    .info-card-grid {
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 0.75rem;
    }
    
    .profile-tabs {
      flex-direction: row;
      gap: 0.25rem;
    }
    
    .profile-tab {
      min-width: 100px;
      height: 44px;
      padding: 0.6rem 0.8rem;
      font-size: 0.85rem;
    }

  }

  @media (max-width: 576px) {
    .page-content {
      margin-left: 50px;
      margin-top: 60px;
      padding: 10px 15px;
      width: calc(100% - 50px);
    }


    .page-header {
      margin-bottom: 1rem;
    }

    .page-title {
      font-size: 1.25rem;
    }

    .section-header {
      padding: 0.875rem 1rem;
    }

    .section-content {
      padding: 1rem;
    }

    .info-card {
      padding: 0.6rem;
      min-height: 50px;
    }

    .info-card-icon {
      width: 32px;
      height: 32px;
      font-size: 0.9rem;
    }

    .info-card-value {
      font-size: 0.85rem;
    }

    .info-card-label {
      font-size: 0.7rem;
    }
  }

  .profile-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
  }
  
  /* Presentacion superior inicial */
  .profile-header {
    text-align: center;
    padding: 2rem 2rem 1rem 2rem;
    background: #ffffff;
    border-bottom: none;
  }

  .profile-avatar-large {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #1F2322;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 auto 0.75rem;
  }

  .profile-role-badge {
    display: inline-block;
    background: #1F2322;
    color: #ffffff;
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
  }

  .profile-date {
    color: #6c757d;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
  }

  /* Seccion horitonzal con los tabs */
  .profile-tabs {
    display: flex;
    flex-direction: row;
    background:rgb(255, 255, 255);
    border-radius: 12px;
    padding: 0.25rem;
    margin: 0;
    justify-content: center;
    align-items: center;
  }

  .profile-tab {
    flex: 1;
    min-width: 120px;
    height: 48px;
    padding: 0.75rem 1rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 0.9rem;
    border: none;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border-radius: 8px;
    margin: 0.25rem;
    color: #6c757d;
    white-space: nowrap;
    overflow: hidden;
  }

  .profile-tab.active {
    background: #343a40;
    color: #ffffff;
  }

  .profile-tab:hover {
    background: #e9ecef;
    color: #495057;
  }

  .profile-tab.active:hover {
    background: #2c3034;
    color: #ffffff;
  }

  .profile-tab:not(.active) {
    background: #e9ecef;
    color: #6c757d;
  }

  .profile-tab:hover:not(.active) {
    background: #dee2e6;
  }

  /* Seccion de contenido principal */
  .profile-content {
    padding: 2rem;
    background: #ffffff;
  }

  .tab-content {
    display: none;
  }

  .tab-content.active {
    display: block;
  }

  /* Secciones de información */
  .info-section {
    background: #ffffff;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: visible;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .info-section h5 {
    color: #343a40;
    margin-bottom: 0.5rem;
    font-weight: 700;
    font-size: 1.5rem;
  }

  .info-section .section-subtitle {
    color: #6c757d;
    font-size: 0.875rem;
    margin-bottom: 2rem;
    font-weight: 400;
  }

  /* Nuevo diseño de formulario para modo editar */
  .form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
    margin-top: 1.5rem;
  }

  .form-field {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .field-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
  }

  .field-label {
    font-size: 0.9rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
  }

  .field-input {
    position: relative;
  }

  .field-input input {
    width: 100%;
    padding: 0.75rem 2.5rem 0.75rem 1rem;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    font-size: 0.9rem;
    background: #ffffff;
    color: #2c3e50;
    transition: all 0.3s ease;
  }

  .field-input input:focus {
    outline: none;
    border-color: #1F2322;
    box-shadow: 0 0 0 3px rgba(31, 35, 34, 0.1);
  }

  .field-input input:readonly {
    background: #f8f9fa;
    color: #6c757d;
    cursor: not-allowed;
  }

  .field-icon {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.1rem;
    pointer-events: none;
  }

  .field-note {
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 0.25rem;
    font-style: italic;
  }

  .form-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
  }

  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding: 0;
    background: transparent;
    border: none;
    border-radius: 0;
    box-shadow: none;
  }

  .section-header h5 {
    margin: 0 0 0.5rem 0;
    color: #2c3e50;
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.2;
  }

  .section-header .section-subtitle {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 400;
    line-height: 1.4;
  }

  .section-header .btn-edit {
    background: #1F2322;
    color: #ffffff;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(31, 35, 34, 0.2);
  }

  .section-header .btn-edit:hover {
    background: #2c3e50;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(31, 35, 34, 0.3);
  }

  .section-header .btn-edit:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(31, 35, 34, 0.2);
  }

  .section-header .btn-edit .material-icons {
    font-size: 1.1rem;
  }

  /* Responsive para section-header */
  @media (max-width: 768px) {
    .section-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 1rem;
    }

    .section-header .btn-edit {
      align-self: flex-end;
      padding: 0.6rem 1.2rem;
      font-size: 0.85rem;
    }
  }

  @media (max-width: 576px) {
    .section-header h5 {
      font-size: 1.25rem;
    }

    .section-header .section-subtitle {
      font-size: 0.8rem;
    }

    .section-header .btn-edit {
      padding: 0.5rem 1rem;
      font-size: 0.8rem;
    }
  }

  /* Estilos para campos de entrada en tarjetas */
  .info-card-input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #e1e5e9;
    border-radius: 6px;
    font-size: 0.9rem;
    background: #ffffff;
    color: #2c3e50;
    transition: all 0.3s ease;
    margin-top: 0.25rem;
  }

  .info-card-input:focus {
    outline: none;
    border-color: #1F2322;
    box-shadow: 0 0 0 2px rgba(31, 35, 34, 0.1);
  }

  .info-card-input:readonly {
    background: #f8f9fa;
    color: #6c757d;
    cursor: not-allowed;
  }

  /* Estilos específicos para el campo de rol no editable */
  #rol-input {
    background: #f8f9fa !important;
    color: #6c757d !important;
    cursor: not-allowed !important;
    border: 1px solid #e9ecef !important;
    padding: 0.5rem !important;
    border-radius: 6px !important;
    font-size: 0.9rem !important;
    margin-top: 0.25rem !important;
  }

  #rol-input small {
    display: block;
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 0.25rem;
    font-style: italic;
  }

  /* Estilos para campos de contraseña en tarjetas */
  .password-input-wrapper {
    position: relative;
    width: 100%;
  }

  .password-input-wrapper .info-card-input {
    padding-right: 2.5rem;
  }

  .password-toggle {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    cursor: pointer;
    font-size: 1rem;
    transition: color 0.3s ease;
  }

  .password-toggle:hover {
    color: #1F2322;
  }

  /* Cajas de información */
  .info-card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
  }

  .info-card {
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border-left: 4px solid #1F2322;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .info-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    transform: translateY(-2px);
    border-left-color: #333333;
  }

  .info-card-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #343a40;
    font-size: 1.1rem;
    flex-shrink: 0;
    border: 1px solid #e9ecef;
  }

  .info-card-content {
    flex: 1;
  }

  .info-card-label {
    color: #6c757d;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
    display: block;
  }

  .info-card-value {
    color: #343a40;
    font-size: 1rem;
    font-weight: 500;
    margin: 0;
  }

  .info-icon {
    width: 40px;
    height: 40px;
    background: #f8f9fa;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1F2322;
    font-size: 1rem;
    flex-shrink: 0;
  }

  .info-content h6 {
    margin: 0 0 0.25rem 0;
    color: #6c757d;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
  }

  .info-content p {
    margin: 0;
    font-size: 1rem;
    font-weight: 500;
    color: #343a40;
  }

  .info-item {
    background: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    border-left: 4px solid #343a40;
  }

  /* Modos de vista y edición */
  .edit-mode {
    display: none;
    background: #ffffff;
    border-radius: 12px;
    padding: 2rem;
    margin-top: 1rem;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .edit-mode.active {
    display: block;
  }

  .view-mode.hidden {
    display: none;
  }
  /* Botone editar estilo principal */
  .btn-edit {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
    padding: 12px 20px !important;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    cursor: pointer;
  }

  .btn-edit:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  .btn-edit:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .btn-edit .material-icons {
    font-size: 1.1rem;
  }


  /* Botones del resto del formulario */
  .btn-form-cancel,
  .btn-form-save {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    color: #ffffff !important;
    padding: 12px 20px !important;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-left: 0.5rem;
    cursor: pointer;
  }

  .btn-form-cancel:hover,
  .btn-form-save:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  .btn-form-cancel:active,
  .btn-form-save:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .btn-form-cancel .material-icons,
  .btn-form-save .material-icons {
    font-size: 1.1rem;
  }

  /* Estilo específico para botón cancelar */
  .btn-form-cancel {
    background: #6c757d !important;
    border: 1px solid #6c757d !important;
    color: #ffffff !important;
  }

  .btn-form-cancel:hover {
    background: #5a6268 !important;
    border-color: #5a6268 !important;
    color: #ffffff !important;
  }

  /* Password - ver contraseña */
  .password-input-wrapper {
    position: relative;
  }

  .password-field {
    padding-right: 2.5rem;
  }

  .password-toggle {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #6c757d;
    font-size: 0.875rem;
    transition: color 0.2s ease;
  }

  .password-toggle:hover {
    color: #343a40;
  }

  /* Responsive design para las tarjetas de información */
  @media (max-width: 768px) {
    .info-card-grid {
      grid-template-columns: 1fr;
      gap: 0.75rem;
    }
    
    .info-card {
      padding: 0.75rem;
      min-height: 60px;
    }
    
    .info-card-icon {
      font-size: 1rem;
    }
    
    .info-card-value {
      font-size: 0.9rem;
    }
    
    .profile-tabs {
      flex-direction: row;
      gap: 0.25rem;
    }
    
    .profile-tab {
      min-width: 100px;
      height: 44px;
      padding: 0.6rem 0.8rem;
      font-size: 0.85rem;
    }
    
    .profile-header {
      padding: 1.5rem 1rem 1rem 1rem;
    }
    
    .profile-avatar-large {
      width: 50px;
      height: 50px;
      font-size: 1.25rem;
    }
    
    .profile-content {
      padding: 1.5rem;
    }
    
    .btn-edit {
      position: static;
      margin-bottom: 1rem;
      width: 100%;
      justify-content: center;
    }
  }

  @media (max-width: 576px) {
    .page-content {
      margin-left: 50px;
      margin-top: 60px;
      padding: 10px 15px;
      width: calc(100% - 50px);
    }
    
    .profile-card {
      padding: 1rem;
      margin-bottom: 1rem;
    }
    
    .profile-header {
      padding: 1rem 0.5rem;
    }
    
    .profile-avatar-large {
      width: 45px;
      height: 45px;
      font-size: 1.1rem;
    }
    
    .profile-role-badge {
      font-size: 0.7rem;
      padding: 0.2rem 0.6rem;
    }
    
    .profile-date {
      font-size: 0.8rem;
    }
    
    .profile-tabs {
      flex-direction: column;
      gap: 0.5rem;
      padding: 0.5rem;
      width: 100%;
      margin: 0;
    }
    
    .profile-tab {
      min-width: 0;
      flex: 1;
      height: 44px;
      padding: 0.75rem 1rem;
      font-size: 0.85rem;
      justify-content: center;
      margin: 0;
      width: 100%;
    }
    
    .profile-content {
      padding: 1rem;
    }
    
    .info-section h5 {
      font-size: 1.25rem;
    }
    
    .section-subtitle {
      font-size: 0.8rem;
    }
    
    .info-card {
      padding: 0.6rem;
      min-height: 50px;
      flex-direction: column;
      text-align: center;
      gap: 0.5rem;
    }
    
    .info-card-icon {
      width: 32px;
      height: 32px;
      font-size: 0.9rem;
    }
    
    .info-card-value {
      font-size: 0.85rem;
    }
    
    .info-card-label {
      font-size: 0.7rem;
    }
    
    .btn-edit {
      position: static;
      margin-bottom: 1rem;
      width: 100%;
      justify-content: center;
      padding: 0.6rem 1rem;
      font-size: 0.8rem;
    }
    
    .btn-form-cancel,
    .btn-form-save {
      width: 100%;
      margin: 0.25rem 0;
      padding: 0.6rem 1rem;
      font-size: 0.8rem;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-label {
      font-size: 0.9rem;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 0.5rem;
      display: block;
    }

    .form-control {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #e1e5e9;
      border-radius: 8px;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      background: #ffffff;
    }

    .form-control:focus {
      border-color: #1F2322;
      box-shadow: 0 0 0 3px rgba(31, 35, 34, 0.1);
      outline: none;
    }

    .form-control:disabled {
      background: #f8f9fa;
      color: #6c757d;
      cursor: not-allowed;
    }
      font-weight: 600;
    }
    
    .form-control {
      font-size: 0.85rem;
      padding: 0.6rem 0.75rem;
    }
    
  .form-text {
    font-size: 0.75rem;
  }
  
  .row {
    margin: 0;
  }
  
  .col-md-6,
  .col-md-4 {
    padding: 0.25rem;
    margin-bottom: 0.5rem;
  }
  
  .text-right {
    text-align: center !important;
  }
  
  .text-right .btn-form-cancel,
  .text-right .btn-form-save {
    margin-left: 0;
    margin-right: 0.25rem;
  }
}

/* Estilos adicionales para formularios responsivos */
@media (max-width: 768px) {
  .row {
    margin: 0;
  }
  
  .col-md-6,
  .col-md-4 {
    width: 100%;
    padding: 0.25rem;
    margin-bottom: 0.5rem;
  }
  
  .text-right {
    text-align: center !important;
  }
  
  .btn-form-cancel,
  .btn-form-save {
    width: 48%;
    margin: 0.25rem 1%;
    display: inline-block;
  }
}

/* Mejoras para el grid de información */
@media (max-width: 992px) {
  .info-card-grid {
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1rem;
  }
}

@media (max-width: 768px) {
  .info-card-grid {
    grid-template-columns: 1fr;
    gap: 0.75rem;
  }
}



</style>

<script>
  function toggleEditMode(section) {
    const viewMode = document.getElementById(section + '-view-mode');
    const editMode = document.getElementById(section + '-edit-mode');
    const btnEdit = document.getElementById(section + '-btn-edit');
    
    if (editMode.classList.contains('active')) {
      // Cancelar edición
      editMode.classList.remove('active');
      viewMode.classList.remove('hidden');
      btnEdit.innerHTML = '<i class="fas fa-edit"></i> Editar';
      btnEdit.className = 'btn-edit';
    } else {
      // Activar edición
      editMode.classList.add('active');
      viewMode.classList.add('hidden');
      btnEdit.innerHTML = '<i class="fas fa-times"></i> Cancelar';
      btnEdit.className = 'btn-edit';
    }
  }

  function switchTab(tabName) {
    // Ocultar todos los contenidos de tabs
    document.querySelectorAll('.tab-content').forEach(content => {
      content.classList.remove('active');
    });
    
    // Remover clase active de todos los profile-tabs
    document.querySelectorAll('.profile-tab').forEach(tab => {
      tab.classList.remove('active');
    });
    
    // Mostrar el contenido seleccionado y activar el tab
    document.getElementById(tabName + '-content').classList.add('active');
    document.querySelector(`[onclick="switchTab('${tabName}')"]`).classList.add('active');
  }

  function validarPassword() {
    const passwordNueva = document.getElementById('password_nueva').value;
    const passwordConfirmar = document.getElementById('password_confirmar').value;
    
    if (passwordNueva.length < 6) {
      alert('La contraseña debe tener al menos 6 caracteres');
      return false;
    }
    
    if (passwordNueva !== passwordConfirmar) {
      alert('Las contraseñas no coinciden');
      return false;
    }
    
    return true;
  }

  function validarTelefono(telefono) {
    const regex = /^[0-9]{9}$/;
    return regex.test(telefono);
  }

  function validarFormulario() {
    const telefono = document.getElementById('telefono').value;

    if (telefono && !validarTelefono(telefono)) {
      alert('El teléfono debe tener 9 dígitos');
      return false;
    }

    return true;
  }

  function togglePassword(icon) {
    const input = icon.parentElement.querySelector('.password-field');
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }

  function limpiarCamposPassword() {
    // Limpiar todos los campos de contraseña
    document.getElementById('password_actual').value = '';
    document.getElementById('password_nueva').value = '';
    document.getElementById('password_confirmar').value = '';
    
    // Asegurar que todos los campos estén en modo password
    const passwordFields = document.querySelectorAll('.password-field');
    passwordFields.forEach(field => {
      field.type = 'password';
    });
    
    // Asegurar que todos los iconos estén en modo ojo cerrado
    const passwordIcons = document.querySelectorAll('.password-toggle');
    passwordIcons.forEach(icon => {
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    });
  }

  // Mostrar notificaciones
  <?php if (isset($mensaje_exito) || isset($mensaje_error)): ?>
  window.addEventListener('load', function() {
    const notification = document.createElement('div');
    notification.className = 'notification <?php echo isset($tipo_mensaje) ? $tipo_mensaje : ""; ?>';
    notification.innerHTML = '<?php echo isset($mensaje_exito) ? $mensaje_exito : (isset($mensaje_error) ? $mensaje_error : ""); ?>';
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 100);
    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => document.body.removeChild(notification), 300);
    }, 4000);
  });
  <?php endif; ?>
</script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

  <!-- inicio del contenido principal -->
  <div class="page-content">
    <!-- Sección de Herramientas -->
    <div class="toolbar-section profile-header-section">
      <div class="profile-avatar-large">
        <?php 
        $nombre = $datos_usuario['nombre'] ?? '';
        $apellido = $datos_usuario['apellido'] ?? '';
        echo strtoupper(substr($nombre, 0, 1) . substr($apellido, 0, 1)); 
        ?>
      </div>
      <div class="profile-role-badge"><?php echo strtoupper($datos_usuario['rol']); ?></div>
        <div class="profile-date">
          <span class="material-icons">calendar_today</span>
          Miembro desde: <?php echo date('d/m/Y', strtotime($datos_usuario['fecha_creacion'])); ?>
        </div>
    </div>

    <div class="toolbar-section">
        <div class="profile-tabs">
          <button class="profile-tab active" onclick="switchTab('personal')">
            <span class="material-icons">person</span> Datos Personales
          </button>
          <button class="profile-tab" onclick="switchTab('laboral')">
            <span class="material-icons">work</span> Información Laboral
          </button>
          <button class="profile-tab" onclick="switchTab('seguridad')">
            <span class="material-icons">security</span> Seguridad
          </button>
        </div>
    </div>


    <!-- Sección de Contenido Principal -->
    <div class="toolbar-section">
      <!-- Contenido Tab: Información Personal -->
      <div id="personal-content" class="tab-content active">
        <div class="info-section">
          <div class="section-header">
            <div>
              <h5>Información Personal</h5>
              <p class="section-subtitle">Actualiza tu información personal y de contacto</p>
            </div>
            <button type="button" class="btn-edit" onclick="activarEdicion()">
              <span class="material-icons">edit</span>
              Editar
            </button>
          </div>

          <!-- MODO VISTA -->
          <div id="personal-view-mode" class="view-mode" style="display: block;">
            <div class="info-card-grid">
              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-user"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Nombre Completo</span>
                  <div class="info-card-value">
                    <span id="nombre-display"><?php 
                      $nombre = $datos_usuario['nombre'] ?? '';
                      $apellido = $datos_usuario['apellido'] ?? '';
                      echo htmlspecialchars(trim($nombre . ' ' . $apellido) ?: 'No registrado'); 
                    ?></span>
                    <input type="text" id="nombre-input" class="info-card-input" value="<?php echo htmlspecialchars(trim($nombre . ' ' . $apellido)); ?>" style="display: none;">
                  </div>
                </div>
              </div>


              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-envelope"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Correo Electrónico</span>
                  <div class="info-card-value">
                    <span id="email-display"><?php echo htmlspecialchars($datos_usuario['email'] ?: $datos_usuario['correo'] ?: 'No registrado'); ?></span>
                    <input type="email" id="email-input" class="info-card-input" value="<?php echo htmlspecialchars($datos_usuario['email'] ?: $datos_usuario['correo'] ?: ''); ?>" style="display: none;">
                  </div>
                </div>
              </div>



              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-phone"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Teléfono</span>
                  <div class="info-card-value">
                    <span id="telefono-display"><?php echo htmlspecialchars($datos_usuario['telefono'] ?: 'No registrado'); ?></span>
                    <input type="tel" id="telefono-input" class="info-card-input" value="<?php echo htmlspecialchars($datos_usuario['telefono'] ?: ''); ?>" style="display: none;">
                  </div>
                </div>
              </div>

              <div class="info-card">
                <div class="info-card-icon">
                  <i class="fas fa-user-shield"></i>
                </div>
                <div class="info-card-content">
                  <span class="info-card-label">Rol</span>
                  <div class="info-card-value">
                    <span id="rol-display"><?php 
                      $rol = $datos_usuario['rol'] ?? 'usuario';
                      $rol_espanol = [
                        'admin' => 'Administrador',
                        'supervisor' => 'Supervisor', 
                        'usuario' => 'Usuario'
                      ];
                      echo htmlspecialchars($rol_espanol[$rol] ?? ucfirst($rol)); 
                    ?></span>
                    <div id="rol-input" class="info-card-input" style="display: none; background: #f8f9fa; color: #6c757d; cursor: not-allowed;">
                      <?php 
                        $rol = $datos_usuario['rol'] ?? 'usuario';
                        $rol_espanol = [
                          'admin' => 'Administrador',
                          'supervisor' => 'Supervisor', 
                          'usuario' => 'Usuario'
                        ];
                        echo htmlspecialchars($rol_espanol[$rol] ?? ucfirst($rol)); 
                      ?>
                      <small style="display: block; font-size: 0.75rem; color: #6c757d; margin-top: 0.25rem; font-style: italic;">
                        El rol es asignado por el administrador
                      </small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Botones de acción (ocultos por defecto) -->
            <div id="action-buttons" class="form-actions" style="display: none;">
              <button type="button" class="btn-form-cancel" onclick="cancelarEdicion()">
                <span class="material-icons">close</span>
                Cancelar
              </button>
              <button type="button" class="btn-form-save" onclick="guardarCambios()">
                <span class="material-icons">save</span>
                Guardar Cambios
              </button>
            </div>
            
            <!-- Formulario oculto para enviar datos -->
            <form id="update-form" action="" method="POST" style="display: none;">
              <input type="hidden" name="txtnombre" id="form-nombre">
              <input type="hidden" name="txtapellido" id="form-apellido">
              <input type="hidden" name="txtemail" id="form-email">
              <input type="hidden" name="txttelefono" id="form-telefono">
              <input type="hidden" name="btn-actualizar-personal" value="1">
            </form>
          </div>
        </div>
      </div>

      <!-- Contenido Tab: Información Laboral -->
      <div id="laboral-content" class="tab-content">
        <div class="info-section">
          <h5></i> Información Laboral</h5>
          
          <div class="info-card-grid">
            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-user-tie"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Cargo</span>
                <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['nombre_cargo'] ?? 'Sin cargo asignado'); ?></p>
              </div>
            </div>

            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-clock"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Horario</span>
                <p class="info-card-value"><?php echo htmlspecialchars($datos_usuario['descripcion_horario'] ?? 'Sin horario asignado'); ?></p>
              </div>
            </div>

            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-calendar-plus"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Fecha de Ingreso</span>
                <p class="info-card-value"><?php echo $datos_usuario['fecha_ingreso'] ? date('d/m/Y', strtotime($datos_usuario['fecha_ingreso'])) : 'No registrada'; ?></p>
              </div>
            </div>

            <div class="info-card">
              <div class="info-card-icon">
                <i class="fas fa-file-contract"></i>
              </div>
              <div class="info-card-content">
                <span class="info-card-label">Tipo de Contrato</span>
                <p class="info-card-value"><?php echo htmlspecialchars(ucfirst($datos_usuario['tipo_contrato'] ?? 'No especificado')); ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contenido Tab: Seguridad -->
        <div id="seguridad-content" class="tab-content">
          <div class="info-section">
            <div class="section-header">
              <div>
                <h5>Seguridad</h5>
                <p class="section-subtitle">Cambia tu contraseña para mantener tu cuenta segura</p>
              </div>
            </div>
            
            <form action="" method="POST" onsubmit="return validarPassword()">
              <div class="info-card-grid">
                <div class="info-card">
                  <div class="info-card-icon">
                    <i class="fas fa-key"></i>
                  </div>
                  <div class="info-card-content">
                    <span class="info-card-label">Contraseña Actual</span>
                    <div class="info-card-value">
                      <div class="password-input-wrapper">
                        <input type="password" 
                              class="info-card-input password-field" 
                              name="password_actual" 
                              required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword(this)"></i>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="info-card">
                  <div class="info-card-icon">
                    <i class="fas fa-lock"></i>
                  </div>
                  <div class="info-card-content">
                    <span class="info-card-label">Nueva Contraseña</span>
                    <div class="info-card-value">
                      <div class="password-input-wrapper">
                        <input type="password" 
                              id="password_nueva"
                              class="info-card-input password-field" 
                              name="password_nueva" 
                              required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword(this)"></i>
                      </div>
                      <small class="field-note">Mínimo 8 caracteres</small>
                    </div>
                  </div>
                </div>

                <div class="info-card">
                  <div class="info-card-icon">
                    <i class="fas fa-shield-alt"></i>
                  </div>
                  <div class="info-card-content">
                    <span class="info-card-label">Confirmar Nueva Contraseña</span>
                    <div class="info-card-value">
                      <div class="password-input-wrapper">
                        <input type="password" 
                              id="password_confirmar"
                              class="info-card-input password-field" 
                              name="password_confirmar" 
                              required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword(this)"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-actions">
                <button type="button" class="btn-form-cancel" onclick="limpiarCamposPassword()">
                  <span class="material-icons">close</span>
                  Cancelar
                </button>
                <button type="submit" name="btn-cambiar-password" class="btn-form-save">
                  <span class="material-icons">key</span>
                  Cambiar Contraseña
                </button>
              </div>
            </form>
          </div>
        </div>
    </div>
  </div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>

<script>
  // Inicializar estado al cargar la página
  document.addEventListener('DOMContentLoaded', function() {
    // Asegurar que el modo vista esté visible y el modo edición oculto
    const viewMode = document.getElementById('personal-view-mode');
    const editMode = document.getElementById('personal-edit-mode');
    
    if (viewMode) {
      viewMode.style.display = 'block';
    }
    if (editMode) {
      editMode.style.display = 'none';
    }
  });

  // Función para activar modo edición
  function activarEdicion() {
    // Ocultar textos y mostrar campos de entrada
    document.getElementById('nombre-display').style.display = 'none';
    document.getElementById('nombre-input').style.display = 'block';
    
    document.getElementById('email-display').style.display = 'none';
    document.getElementById('email-input').style.display = 'block';
    
    document.getElementById('telefono-display').style.display = 'none';
    document.getElementById('telefono-input').style.display = 'block';
    
    // El rol se mantiene como solo lectura
    document.getElementById('rol-display').style.display = 'none';
    document.getElementById('rol-input').style.display = 'block';
    
    // Mostrar botones de acción
    document.getElementById('action-buttons').style.display = 'flex';
    
    // Cambiar texto del botón editar
    const editButton = document.querySelector('.btn-edit');
    editButton.innerHTML = '<span class="material-icons">close</span>Cancelar';
    editButton.onclick = cancelarEdicion;
  }

  // Función para cancelar edición
  function cancelarEdicion() {
    // Mostrar textos y ocultar campos de entrada
    document.getElementById('nombre-display').style.display = 'block';
    document.getElementById('nombre-input').style.display = 'none';
    
    document.getElementById('email-display').style.display = 'block';
    document.getElementById('email-input').style.display = 'none';
    
    document.getElementById('telefono-display').style.display = 'block';
    document.getElementById('telefono-input').style.display = 'none';
    
    // El rol vuelve a su estado de solo lectura
    document.getElementById('rol-display').style.display = 'block';
    document.getElementById('rol-input').style.display = 'none';
    
    // Ocultar botones de acción
    document.getElementById('action-buttons').style.display = 'none';
    
    // Restaurar botón editar
    const editButton = document.querySelector('.btn-edit');
    editButton.innerHTML = '<span class="material-icons">edit</span>Editar';
    editButton.onclick = activarEdicion;
  }

  // Función para guardar cambios
  function guardarCambios() {
    // Validar campos obligatorios
    const nombre = document.getElementById('nombre-input').value.trim();
    const email = document.getElementById('email-input').value.trim();
    const telefono = document.getElementById('telefono-input').value.trim();
    
    if (nombre === '') {
      alert('El nombre es obligatorio');
      return;
    }
    
    if (email === '') {
      alert('El email es obligatorio');
      return;
    }
    
    // Validar formato de email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      alert('Por favor, ingrese un email válido');
      return;
    }
    
    // Separar nombre y apellido
    const nombreCompleto = nombre.split(' ');
    const primerNombre = nombreCompleto[0];
    const apellido = nombreCompleto.slice(1).join(' ');
    
    // Llenar el formulario oculto
    document.getElementById('form-nombre').value = primerNombre;
    document.getElementById('form-apellido').value = apellido;
    document.getElementById('form-email').value = email;
    document.getElementById('form-telefono').value = telefono;
    
    // Actualizar los valores mostrados inmediatamente
    actualizarValoresMostrados();
    
    // Enviar formulario
    document.getElementById('update-form').submit();
  }

  // Función para actualizar los valores mostrados después de guardar
  function actualizarValoresMostrados() {
    const nombre = document.getElementById('nombre-input').value.trim();
    const email = document.getElementById('email-input').value.trim();
    const telefono = document.getElementById('telefono-input').value.trim();
    
    // Actualizar los valores mostrados
    document.getElementById('nombre-display').textContent = nombre || 'No registrado';
    document.getElementById('email-display').textContent = email || 'No registrado';
    document.getElementById('telefono-display').textContent = telefono || 'No registrado';
  }

  // Función para validar formulario
  function validarFormulario() {
    const nombre = document.querySelector('input[name="txtnombre"]').value.trim();
    const apellido = document.querySelector('input[name="txtapellido"]').value.trim();
    const email = document.querySelector('input[name="txtemail"]').value.trim();
    
    if (nombre === '' || apellido === '' || email === '') {
      alert('Por favor, complete todos los campos obligatorios.');
      return false;
    }
    
    // Validar formato de email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      alert('Por favor, ingrese un email válido.');
      return false;
    }
    
    return true;
  }
</script>