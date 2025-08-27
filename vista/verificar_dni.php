<?php
header('Content-Type: text/plain');

if (isset($_POST['dni'])) {
    require_once('../modelo/conexion.php');
    
    $dni = trim($_POST['dni']);
    
    // Validar formato básico
    if (!preg_match('/^\d{8}$/', $dni)) {
        echo 'formato_invalido';
        exit();
    }
    
    // Verificar si existe en la base de datos
    $stmt = $conexion->prepare("SELECT COUNT(*) as count FROM empleado WHERE dni = ?");
    $stmt->bind_param("s", $dni);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_object();
    $stmt->close();
    
    if ($result->count > 0) {
        echo 'existe';
    } else {
        echo 'disponible';
    }
} else {
    echo 'error';
}
?>