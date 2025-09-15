<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Asistencia</title>
    <link rel="stylesheet" href="public/estilos/estilos.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Estilos para los modales */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease-out;
            overflow: hidden;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 20px 25px;
            text-align: center;
            color: white;
            font-weight: 600;
        }

        .modal-header.success {
            background: linear-gradient(135deg, #4CAF50, #45a049);
        }

        .modal-header.error {
            background: linear-gradient(135deg, #f44336, #d32f2f);
        }

        .modal-header.warning {
            background: linear-gradient(135deg, #ff9800, #f57c00);
        }

        .modal-header i {
            font-size: 48px;
            margin-bottom: 10px;
            display: block;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 24px;
        }

        .modal-body {
            padding: 25px;
            text-align: center;
            line-height: 1.6;
        }

        .employee-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
            border-left: 4px solid #007bff;
        }

        .employee-info h3 {
            margin: 0 0 10px 0;
            color: #333;
            font-size: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-badge.success {
            background-color: #d4edda;
            color: #155724;
        }

        .status-badge.warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .modal-footer {
            padding: 20px 25px;
            text-align: center;
            background: #f8f9fa;
        }

        .btn-modal {
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-modal:hover {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }

        /* Spinner de carga */
        .loading-spinner {
            display: none;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Deshabilitar botones durante carga */
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>

<body>
    <!-- Header -->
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

            <form id="attendanceForm">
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
                    <button type="button" id="btn-entrada" class="btn btn-entrada">
                        <i class="fas fa-sign-in-alt"></i>
                        <span class="btn-text">ENTRADA</span>
                        <div class="btn-ripple"></div>
                    </button>
                    
                    <button type="button" id="btn-salida" class="btn btn-salida">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="btn-text">SALIDA</span>
                        <div class="btn-ripple"></div>
                    </button>
                </div>

                <!-- Spinner de carga -->
                <div class="loading-spinner" id="loading-spinner"></div>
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
            <div class="info-item">
                <i class="fas fa-clock"></i>
                <p>Puedes llegar hasta 30 minutos antes de tu horario</p>
            </div>
            <div class="info-item">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Después de 2 horas de retraso no podrás registrar entrada</p>
            </div>
        </div>
    </div>

    <!-- Modal de Respuesta -->
    <div id="responseModal" class="modal">
        <div class="modal-content">
            <div id="modal-header" class="modal-header">
                <i id="modal-icon"></i>
                <h2 id="modal-title"></h2>
            </div>
            <div class="modal-body">
                <div id="modal-message"></div>
                <div id="employee-info" class="employee-info" style="display: none;">
                    <!-- Información del empleado se llenará dinámicamente -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal" onclick="cerrarModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Variables globales
        let procesandoSolicitud = false;

        // Función para mostrar fecha y hora
        function actualizarFechaHora() {
            const ahora = new Date();
            
            const opcionesFecha = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const fechaTexto = ahora.toLocaleDateString('es-ES', opcionesFecha);
            
            const opcionesHora = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            };
            const horaTexto = ahora.toLocaleTimeString('es-ES', opcionesHora);
            
            document.getElementById('fecha-texto').textContent = fechaTexto;
            document.getElementById('hora-texto').textContent = horaTexto;
        }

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

        // Función para registrar asistencia
        async function registrarAsistencia(accion) {
            if (procesandoSolicitud) return;

            const dni = document.getElementById('txtdni').value.trim();
            
            // Validar DNI
            if (!dni || dni.length !== 8) {
                mostrarModal('error', 'DNI Inválido', 'Por favor, ingrese un DNI válido de 8 dígitos numéricos.');
                return;
            }

            // Mostrar spinner y deshabilitar botones
            mostrarCarga(true);
            procesandoSolicitud = true;

            try {
                const response = await fetch('controlador/controlador_registrar_asistencia.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        dni: dni,
                        accion: accion
                    })
                });

                const resultado = await response.json();
                
                if (resultado.success) {
                    if (resultado.message === 'entrada_exitosa') {
                        mostrarModalExitoso('entrada', resultado.data);
                    } else if (resultado.message === 'salida_exitosa') {
                        mostrarModalExitoso('salida', resultado.data);
                    }
                    // Limpiar formulario después del éxito
                    document.getElementById('txtdni').value = '';
                } else {
                    mostrarModal('error', 'Error en el Registro', resultado.message);
                }

            } catch (error) {
                console.error('Error:', error);
                mostrarModal('error', 'Error de Conexión', 'No se pudo conectar con el servidor. Verifique su conexión a internet.');
            } finally {
                mostrarCarga(false);
                procesandoSolicitud = false;
            }
        }

        // Función para mostrar modal exitoso con información del empleado
        function mostrarModalExitoso(tipo, data) {
            const modal = document.getElementById('responseModal');
            const header = document.getElementById('modal-header');
            const icon = document.getElementById('modal-icon');
            const title = document.getElementById('modal-title');
            const message = document.getElementById('modal-message');
            const employeeInfo = document.getElementById('employee-info');

            if (tipo === 'entrada') {
                header.className = 'modal-header success';
                icon.className = 'fas fa-check-circle';
                title.textContent = '¡Entrada Registrada!';
                message.textContent = 'Bienvenido/a, su entrada ha sido registrada exitosamente.';
                
                employeeInfo.innerHTML = `
                    <h3>${data.empleado}</h3>
                    <div class="info-row">
                        <span class="info-label">Cargo:</span>
                        <span class="info-value">${data.cargo}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Horario:</span>
                        <span class="info-value">${data.horario}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Hora de entrada:</span>
                        <span class="info-value">${data.hora}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Estado:</span>
                        <span class="info-value">
                            <span class="status-badge ${data.clase_estado}">${data.estado}</span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Fecha:</span>
                        <span class="info-value">${data.fecha}</span>
                    </div>
                `;
            } else {
                header.className = 'modal-header success';
                icon.className = 'fas fa-sign-out-alt';
                title.textContent = '¡Salida Registrada!';
                message.textContent = '¡Que tenga buen día! Su salida ha sido registrada exitosamente.';
                
                employeeInfo.innerHTML = `
                    <h3>${data.empleado}</h3>
                    <div class="info-row">
                        <span class="info-label">Hora entrada:</span>
                        <span class="info-value">${data.hora_entrada}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Hora salida:</span>
                        <span class="info-value">${data.hora_salida}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tiempo trabajado:</span>
                        <span class="info-value">${data.tiempo_trabajado} horas</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Estado:</span>
                        <span class="info-value">
                            <span class="status-badge ${data.clase_estado}">${data.estado}</span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Fecha:</span>
                        <span class="info-value">${data.fecha}</span>
                    </div>
                `;
            }

            employeeInfo.style.display = 'block';
            modal.style.display = 'block';
        }

        // Función para mostrar modal de error
        function mostrarModal(tipo, titulo, mensaje) {
            const modal = document.getElementById('responseModal');
            const header = document.getElementById('modal-header');
            const icon = document.getElementById('modal-icon');
            const title = document.getElementById('modal-title');
            const message = document.getElementById('modal-message');
            const employeeInfo = document.getElementById('employee-info');

            // Ocultar información del empleado
            employeeInfo.style.display = 'none';

            if (tipo === 'error') {
                header.className = 'modal-header error';
                icon.className = 'fas fa-exclamation-triangle';
            } else if (tipo === 'warning') {
                header.className = 'modal-header warning';
                icon.className = 'fas fa-exclamation-circle';
            }

            title.textContent = titulo;
            message.textContent = mensaje;
            modal.style.display = 'block';
        }

        // Función para cerrar modal
        function cerrarModal() {
            document.getElementById('responseModal').style.display = 'none';
        }

        // Función para mostrar/ocultar carga
        function mostrarCarga(mostrar) {
            const spinner = document.getElementById('loading-spinner');
            const botones = document.querySelectorAll('.btn');
            
            if (mostrar) {
                spinner.style.display = 'block';
                botones.forEach(btn => btn.disabled = true);
            } else {
                spinner.style.display = 'none';
                botones.forEach(btn => btn.disabled = false);
            }
        }

        // Event listeners para botones
        document.getElementById('btn-entrada').addEventListener('click', () => {
            registrarAsistencia('entrada');
        });

        document.getElementById('btn-salida').addEventListener('click', () => {
            registrarAsistencia('salida');
        });

        // Cerrar modal al hacer clic fuera de él
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('responseModal');
            if (event.target === modal) {
                cerrarModal();
            }
        });

        // Permitir registro con Enter
        document.getElementById('txtdni').addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                // Por defecto, registrar entrada con Enter
                registrarAsistencia('entrada');
            }
        });

        // Inicializar
        setInterval(actualizarFechaHora, 1000);
        actualizarFechaHora();
    </script>
</body>

</html>