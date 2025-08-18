<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">
    <title>Sistema de Asistencia - Iniciar Sesión</title>
</head>

<body>
    <img class="wave" src="img/wave2.png">
    <div class="container">
        <div class="img">
            <img src="img/Logotipo 01.png" alt="Logo de la empresa">
        </div>
        <div class="login-content">
            <form method="POST" action="" autocomplete="on">
                <img src="img/avatar2.svg" alt="Avatar usuario">
                <h2 class="title">BIENVENIDO</h2>
                <h5 class="subtitle text-center mb-3">Sistema de Asistencia Personal</h5>
                
                <?php
                include "../../modelo/conexion.php";
                include "../../controlador/login.php";
                ?>
                
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <h5>Usuario</h5>
                        <input id="usuario" type="text"
                            class="input" name="usuario"
                            title="Ingrese su nombre de usuario" 
                            placeholder="Nombre de usuario"
                            value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>"
                            autocomplete="username"
                            required>
                    </div>
                </div>
                
                <div class="input-div pass">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Contraseña</h5>
                        <input type="password" id="input" class="input"
                            name="password" title="Ingrese su contraseña" 
                            placeholder="Contraseña"
                            autocomplete="current-password"
                            required>
                    </div>
                </div>
                
                <div class="view">
                    <div class="fas fa-eye verPassword" onclick="vista()" id="verPassword" title="Mostrar/Ocultar contraseña"></div>
                </div>

                <div class="text-center">
                    <a class="font-italic isai5" href="#" title="Recuperar contraseña">¿Olvidé mi contraseña?</a>
                </div>
                
                <input name="btningresar" class="btn" title="Click para ingresar" type="submit"
                    value="INICIAR SESIÓN">
                    
                <!-- Información de usuarios de prueba 
                <div class="mt-3">
                    <small class="text-muted">
                        <strong>Usuarios de prueba:</strong><br>
                        Admin: admin / admin123<br>
                        Supervisor: jperez / 123456<br>
                        Empleado: crodriguez / 123456
                    </small>
                </div> -->
            </form>
        </div>
    </div>
    
    <script src="js/fontawesome.js"></script>
    <script src="js/main.js"></script>
    <script src="js/main2.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>

</body>

</html>