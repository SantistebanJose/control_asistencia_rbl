<?php
session_start();

// Verificar sesión
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    header('location:login/login.php');
    exit();
}

class ControladorEmpleado {
    private $conexion;
    
    public function __construct() {
        require_once('../modelo/conexion.php');
        $this->conexion = $conexion;
    }
    
    public function registrarEmpleado($datos) {
        $response = [
            'success' => false,
            'message' => '',
            'errors' => []
        ];
        
        try {
            // Sanitizar datos
            $nombre = trim($datos['nombre']);
            $apellido = trim($datos['apellido']);
            $dni = trim($datos['dni']);
            $cargo = intval($datos['cargo']);
            $correo = trim($datos['correo']);
            $telefono = trim($datos['telefono']);
            $direccion = trim($datos['direccion']);
            $genero = $datos['genero'] ?? '';
            $fecha_nacimiento = $datos['fecha_nacimiento'] ?? '';
            $id_horario = !empty($datos['id_horario']) ? intval($datos['id_horario']) : NULL;
            
            // Validar datos
            $errores = $this->validarDatos($nombre, $apellido, $dni, $cargo, $correo, $fecha_nacimiento);
            
            if (!empty($errores)) {
                $response['errors'] = $errores;
                $response['message'] = implode("<br>", $errores);
                return $response;
            }
            
            // Insertar empleado
            $stmt = $this->conexion->prepare("INSERT INTO empleado (nombre, apellido, dni, cargo, correo, telefono, direccion, genero, fecha_nacimiento, id_horario) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->bind_param(
                "sssississi",
                $nombre,
                $apellido,
                $dni,
                $cargo,
                $correo,
                $telefono,
                $direccion,
                $genero,
                $fecha_nacimiento,
                $id_horario
            );
            
            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = "Empleado registrado exitosamente";
                $response['empleado_id'] = $this->conexion->insert_id;
            } else {
                $response['message'] = "Error al registrar el empleado: " . $this->conexion->error;
            }
            
            $stmt->close();
            
        } catch (Exception $e) {
            $response['message'] = "Error inesperado: " . $e->getMessage();
        }
        
        return $response;
    }
    
    private function validarDatos($nombre, $apellido, $dni, $cargo, $correo, $fecha_nacimiento) {
        $errores = [];
        
        // Validaciones básicas
        if (empty($nombre)) $errores[] = "El nombre es obligatorio";
        if (empty($apellido)) $errores[] = "El apellido es obligatorio";
        if (empty($dni)) $errores[] = "El DNI es obligatorio";
        if (empty($cargo)) $errores[] = "El cargo es obligatorio";
        
        // Validar DNI formato
        if (!empty($dni) && !preg_match('/^\d{8}$/', $dni)) {
            $errores[] = "El DNI debe tener exactamente 8 dígitos";
        }
        
        // Validar que el DNI no exista
        if (!empty($dni) && $this->dniExiste($dni)) {
            $errores[] = "Ya existe un empleado con este DNI";
        }
        
        // Validar email si se proporciona
        if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El formato del correo electrónico no es válido";
        }
        
        // Validar fecha de nacimiento
        if (!empty($fecha_nacimiento)) {
            $fecha_actual = new DateTime();
            $fecha_nac = new DateTime($fecha_nacimiento);
            $edad = $fecha_actual->diff($fecha_nac)->y;
            
            if ($edad < 18) {
                $errores[] = "El empleado debe ser mayor de edad";
            }
            if ($edad > 65) {
                $errores[] = "La edad debe ser menor a 65 años";
            }
        }
        
        return $errores;
    }
    
    private function dniExiste($dni) {
        $check_dni = $this->conexion->prepare("SELECT COUNT(*) as count FROM empleado WHERE dni = ?");
        $check_dni->bind_param("s", $dni);
        $check_dni->execute();
        $result = $check_dni->get_result()->fetch_object();
        $check_dni->close();
        
        return $result->count > 0;
    }
    
    public function obtenerCargos() {
        $cargos = [];
        $result = $this->conexion->query("SELECT * FROM cargo ORDER BY nombre ASC");
        
        while ($cargo = $result->fetch_object()) {
            $cargos[] = $cargo;
        }
        
        return $cargos;
    }
    
    public function obtenerHorarios() {
        $horarios = [];
        $result = $this->conexion->query("SELECT * FROM horario ORDER BY descripcion ASC");
        
        while ($horario = $result->fetch_object()) {
            $horarios[] = $horario;
        }
        
        return $horarios;
    }
}

// Procesar la solicitud
$mensaje_success = '';
$mensaje_error = '';
$controlador = new ControladorEmpleado();

if ($_POST) {
    $resultado = $controlador->registrarEmpleado($_POST);
    
    if ($resultado['success']) {
        $mensaje_success = $resultado['message'];
        $_POST = array(); // Limpiar campos después del éxito
    } else {
        $mensaje_error = $resultado['message'];
    }
}

// Obtener datos para los selects
$cargos = $controlador->obtenerCargos();
$horarios = $controlador->obtenerHorarios();
?>