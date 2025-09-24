<?php
// controlador_asignar_personal_proyecto.php
session_start();
if (empty($_SESSION['nombre']) and empty($_SESSION['apellido'])) {
    header('location:login/login.php');
    exit;
}

include '../modelo/conexion.php';


?>