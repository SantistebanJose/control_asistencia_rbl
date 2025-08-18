<?php
// Iniciar sesión para poder acceder a las notificaciones
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Asistencia</title>
    <!-- PNotify -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.buttons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.brighttheme.css" rel="stylesheet">
    <link rel="stylesheet" href="public/estilos/estilos.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <!-- Header mejorado -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-clock"></i>
            </div>
            <h1>SISTEMA DE ASISTENCIA</h1>
            <p class="subtitle">Registra tu entrada y salida de manera fácil y rápida</p>
        </div>
    </header>

    <!-- Información de fecha y hora -->
    <div class="datetime-card">
        <div class="datetime-content">
            <div class="date-section">
                <i class="fas fa-calendar-alt"></i>
                <span id="fecha-texto"></span>
            </div>
            <div class="time-section">
                <i class="fas fa-clock"></i>
                <span id="hora-texto"></span>
            </div>
        </div>
    </div>

    <!-- Container principal -->
    <div class="container">
        <!-- Link de acceso al sistema -->
        <div class="admin-access">
            <a class="acceso" href="vista/login/login.php">
                <i class="fas fa-user-cog"></i>
                Acceso Administrativo
            </a>
        </div>

        <!-- Formulario de asistencia -->
        <div class="attendance-form">
            <div class="form-header">
                <i class="fas fa-id-card"></i>
                <h3>Registro de Asistencia</h3>
                <p>Ingresa tu número de DNI para registrar tu asistencia</p>
            </div>

            <form action="" method="POST" id="attendanceForm">
                <div class="input-group">
                    <div class="input-icon">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <input type="text" 
                           name="txtdni" 
                           id="txtdni"
                           placeholder="Ingrese su DNI (8 dígitos)" 
                           maxlength="8"
                           pattern="[0-9]{8}"
                           required>
                    <div class="input-validation">
                        <span id="dni-error" class="error-message"></span>
                    </div>
                </div>

                <div class="action-buttons">
                    <button type="submit" name="accion" value="entrada" class="btn btn-entrada">
                        <i class="fas fa-sign-in-alt"></i>
                        <span class="btn-text">ENTRADA</span>
                        <div class="btn-ripple"></div>
                    </button>
                    
                    <button type="submit" name="accion" value="salida" class="btn btn-salida">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="btn-text">SALIDA</span>
                        <div class="btn-ripple"></div>
                    </button>
                </div>
            </form>
        </div>

        <!-- Información adicional -->
        <div class="info-panel">
            <div class="info-item">
                <i class="fas fa-info-circle"></i>
                <p>Recuerda registrar tanto tu entrada como tu salida</p>
            </div>
            <div class="info-item">
                <i class="fas fa-shield-alt"></i>
                <p>Tu información está segura y protegida</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.buttons.js"></script>

    <script>
        // Función mejorada para mostrar fecha y hora
        function actualizarFechaHora() {
            const ahora = new Date();
            
            // Formatear fecha
            const opcionesFecha = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const fechaTexto = ahora.toLocaleDateString('es-ES', opcionesFecha);
            
            // Formatear hora
            const opcionesHora = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            };
            const horaTexto = ahora.toLocaleTimeString('es-ES', opcionesHora);
            
            document.getElementById('fecha-texto').textContent = fechaTexto;
            document.getElementById('hora-texto').textContent = horaTexto;
        }

        // Actualizar cada segundo
        setInterval(actualizarFechaHora, 1000);
        actualizarFechaHora(); // Llamar inmediatamente

        // Validación del DNI
        document.getElementById('txtdni').addEventListener('input', function(e) {
            const dni = e.target.value;
            const errorSpan = document.getElementById('dni-error');
            
            // Solo permitir números
            e.target.value = dni.replace(/[^0-9]/g, '');
            
            if (dni.length > 0 && dni.length < 8) {
                errorSpan.textContent = 'El DNI debe tener 8 dígitos';
                errorSpan.style.display = 'block';
            } else {
                errorSpan.style.display = 'none';
            }
        });

        // Efectos de botones
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = this.querySelector('.btn-ripple');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('animate');
                
                setTimeout(() => {
                    ripple.classList.remove('animate');
                }, 600);
            });
        });

        // PNotify mejorado
        $(document).ready(function() {
            <?php if (isset($_SESSION['success'])): ?>
                new PNotify({
                    title: 'Éxito',
                    text: '<?php echo $_SESSION["success"]; ?>',
                    type: 'success',
                    styling: 'brighttheme',
                    delay: 3000,
                    animate: {
                        animate: true,
                        in_class: 'fadeInDown',
                        out_class: 'fadeOutUp'
                    }
                });
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                new PNotify({
                    title: 'Error',
                    text: '<?php echo $_SESSION["error"]; ?>',
                    type: 'error',
                    styling: 'brighttheme',
                    delay: 4000,
                    animate: {
                        animate: true,
                        in_class: 'fadeInDown',
                        out_class: 'fadeOutUp'
                    }
                });
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
        });
    </script>
</body>

</html>