<?php
// Incluir el controlador
require_once('../controlador/controlador_registrar_empleado.php');
?>

<!-- Incluye este <link> fuera de cualquier bloque CSS, en la sección <head> de tu HTML -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
:root {
    --rbl-primary: #FFC107;
    --rbl-secondary: #424242;
    --rbl-accent: #FF9800;
    --rbl-success: #4CAF50;
    --rbl-danger: #F44336;
}

/* Comentarios en CSS se hacen así */
.animate-shake {
    animation: shake 0.5s ease-in-out;
}


    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .modal-content {
        animation: modalFadeIn 0.3s ease-out;
    }
    
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.8) translateY(-50px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    ul li:nth-child(3).activo {
        background: var(--rbl-primary) !important;
        color: var(--rbl-secondary) !important;
    }

    .btn-rbl-primary {
        background-color: var(--rbl-primary);
        border-color: var(--rbl-primary);
        color: var(--rbl-secondary);
        font-weight: 600;
    }

    .btn-rbl-primary:hover {
        background-color: var(--rbl-accent);
        border-color: var(--rbl-accent);
        color: white;
    }

    .card-rbl {
        border-left: 4px solid var(--rbl-primary);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .page-title {
        color: var(--rbl-secondary);
        border-bottom: 3px solid var(--rbl-primary);
        padding-bottom: 10px;
        margin-bottom: 30px;
    }

    .form-label {
        color: var(--rbl-secondary);
        font-weight: 600;
    }

    .required {
        color: var(--rbl-danger);
    }

    .form-control:focus {
        border-color: var(--rbl-primary);
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
    }

    .form-control.is-valid {
        border-color: var(--rbl-success);
    }
    
    .form-control.is-valid:focus {
        border-color: var(--rbl-success);
        box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
    }
    
    .valid-feedback {
        display: block;
        color: var(--rbl-success);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

    <h4 class="text-center page-title">
        <i class="fa-solid fa-user-plus me-2"></i>
        REGISTRAR NUEVO EMPLEADO - RBL CONSTRUCTORA
    </h4>

    <!-- Mensajes de alerta -->
    <?php if ($mensaje_success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i>
            <?= $mensaje_success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($mensaje_error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-exclamation-triangle me-2"></i>
            <?= $mensaje_error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card card-rbl">
                <div class="card-header" style="background-color: var(--rbl-secondary); color: white;">
                    <h6 class="mb-0">
                        <i class="fa-solid fa-clipboard-list me-2"></i>
                        Formulario de Registro
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="" id="formRegistroEmpleado">

                        <!-- Información Personal -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="mb-3" style="color: var(--rbl-secondary); border-bottom: 2px solid var(--rbl-primary); padding-bottom: 5px;">
                                    <i class="fa-solid fa-user me-2"></i>Información Personal
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombres <span class="required">*</span></label>
                                <input type="text" class="form-control" name="nombre"
                                    value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
                                    required maxlength="100" placeholder="Ingrese los nombres">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Apellidos <span class="required">*</span></label>
                                <input type="text" class="form-control" name="apellido"
                                    value="<?= htmlspecialchars($_POST['apellido'] ?? '') ?>"
                                    required maxlength="255" placeholder="Ingrese los apellidos">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">DNI <span class="required">*</span></label>
                                <input type="text" class="form-control" name="dni"
                                    value="<?= htmlspecialchars($_POST['dni'] ?? '') ?>"
                                    required maxlength="8" pattern="[0-9]{8}"
                                    placeholder="12345678" title="DNI debe tener 8 dígitos">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Género</label>
                                <select class="form-select" name="genero">
                                    <option value="">Seleccionar género</option>
                                    <option value="masculino" <?= (($_POST['genero'] ?? '') == 'masculino') ? 'selected' : '' ?>>Masculino</option>
                                    <option value="femenino" <?= (($_POST['genero'] ?? '') == 'femenino') ? 'selected' : '' ?>>Femenino</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" name="fecha_nacimiento"
                                    value="<?= htmlspecialchars($_POST['fecha_nacimiento'] ?? '') ?>"
                                    max="<?= date('Y-m-d', strtotime('-18 years')) ?>">
                            </div>
                        </div>

                        <!-- Información de Contacto -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="mb-3" style="color: var(--rbl-secondary); border-bottom: 2px solid var(--rbl-primary); padding-bottom: 5px;">
                                    <i class="fa-solid fa-address-book me-2"></i>Información de Contacto
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" name="correo"
                                    value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>"
                                    placeholder="ejemplo@correo.com">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" name="telefono"
                                    value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>"
                                    placeholder="987654321">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Dirección</label>
                                <textarea class="form-control" name="direccion" rows="2"
                                    placeholder="Ingrese la dirección completa"><?= htmlspecialchars($_POST['direccion'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <!-- Información Laboral -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="mb-3" style="color: var(--rbl-secondary); border-bottom: 2px solid var(--rbl-primary); padding-bottom: 5px;">
                                    <i class="fa-solid fa-briefcase me-2"></i>Información Laboral
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cargo <span class="required">*</span></label>
                                <select class="form-select" name="cargo" required>
                                    <option value="">Seleccionar cargo</option>
                                    <?php foreach ($cargos as $cargo): ?>
                                        <option value="<?= $cargo->id_cargo ?>" 
                                                <?= (($_POST['cargo'] ?? '') == $cargo->id_cargo) ? 'selected' : '' ?>>
                                            <?= ucwords($cargo->nombre) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Horario de Trabajo</label>
                                <select class="form-select" name="id_horario">
                                    <option value="">Sin horario asignado</option>
                                    <?php foreach ($horarios as $horario): ?>
                                        <option value="<?= $horario->id_horario ?>" 
                                                <?= (($_POST['id_horario'] ?? '') == $horario->id_horario) ? 'selected' : '' ?>>
                                            <?= $horario->descripcion ?> (<?= $horario->hora_entrada ?> - <?= $horario->hora_salida ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-rbl-primary btn-lg me-3">
                                    <i class="fa-solid fa-save me-2"></i>Registrar Empleado
                                </button>
                                <a href="empleado.php" class="btn btn-outline-secondary btn-lg">
                                    <i class="fa-solid fa-arrow-left me-2"></i>Volver al Listado
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- fin del contenido principal -->

<script>
$(document).ready(function() {
    // Validación en tiempo real del DNI
    $('input[name="dni"]').on('input', function() {
        let dni = $(this).val();
        $(this).removeClass('is-invalid animate-shake');
        $(this).siblings('.invalid-feedback').remove();
        
        if (dni.length === 8 && /^\d+$/.test(dni)) {
            // Verificar si el DNI ya existe
            $.ajax({
                url: 'verificar_dni.php',
                method: 'POST',
                data: { dni: dni },
                success: function(response) {
                    if (response === 'existe') {
                        $('input[name="dni"]').addClass('is-invalid animate-shake');
                        $('input[name="dni"]').after('<div class="invalid-feedback"><i class="fa-solid fa-exclamation-triangle me-1"></i>Este DNI ya está registrado en el sistema</div>');
                    } else {
                        $('input[name="dni"]').removeClass('is-invalid');
                        $('input[name="dni"]').siblings('.invalid-feedback').remove();
                        $('input[name="dni"]').addClass('is-valid');
                        $('input[name="dni"]').after('<div class="valid-feedback"><i class="fa-solid fa-check-circle me-1"></i>DNI disponible</div>');
                    }
                }
            });
        } else if (dni.length > 0) {
            $('input[name="dni"]').addClass('is-invalid');
            $('input[name="dni"]').after('<div class="invalid-feedback">El DNI debe tener exactamente 8 dígitos</div>');
        } else {
            $('input[name="dni"]').removeClass('is-valid');
            $('input[name="dni"]').siblings('.valid-feedback').remove();
        }
    });

    // Formatear nombres y apellidos
    $('input[name="nombre"], input[name="apellido"]').on('blur', function() {
        let valor = $(this).val();
        $(this).val(valor.toLowerCase().replace(/\b\w/g, l => l.toUpperCase()));
    });

    // Validar edad en tiempo real
    $('input[name="fecha_nacimiento"]').on('change', function() {
        let fechaNac = new Date($(this).val());
        let fechaActual = new Date();
        let edad = Math.floor((fechaActual - fechaNac) / (365.25 * 24 * 60 * 60 * 1000));

        if (edad < 18) {
            $(this).addClass('is-invalid');
            $(this).after('<div class="invalid-feedback">El empleado debe ser mayor de edad</div>');
        } else if (edad > 65) {
            $(this).addClass('is-invalid');
            $(this).after('<div class="invalid-feedback">La edad debe ser menor a 65 años</div>');
        } else {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        }
    });

    // Validación del formulario antes del envío
    $('#formRegistroEmpleado').on('submit', function(e) {
        e.preventDefault(); // Siempre prevenir el envío inicial
        
        let isValid = true;
        
        // Limpiar validaciones anteriores
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        // Validar campos requeridos
        $('input[required], select[required]').each(function() {
            if ($(this).val() === '') {
                $(this).addClass('is-invalid');
                $(this).after('<div class="invalid-feedback">Este campo es obligatorio</div>');
                isValid = false;
            }
        });
        
        if (!isValid) {
            $('html, body').animate({
                scrollTop: $('.is-invalid').first().offset().top - 100
            }, 500);
            return;
        }
        
        // Validación final del DNI antes del envío
        let dni = $('input[name="dni"]').val();
        if (dni && dni.length === 8) {
            $.ajax({
                url: 'verificar_dni.php',
                method: 'POST',
                data: { dni: dni },
                success: function(response) {
                    if (response === 'existe') {
                        // Mostrar modal de advertencia
                        mostrarModalDNIDuplicado(dni);
                    } else {
                        // DNI disponible, proceder con el envío
                        $('#formRegistroEmpleado')[0].submit();
                    }
                },
                error: function() {
                    // En caso de error de AJAX, permitir el envío (validación del servidor se encargará)
                    $('#formRegistroEmpleado')[0].submit();
                }
            });
        } else {
            // Si no hay DNI válido, proceder (las validaciones del servidor se encargarán)
            $('#formRegistroEmpleado')[0].submit();
        }
    });
    
    // Función para mostrar modal de DNI duplicado
    function mostrarModalDNIDuplicado(dni) {
        const modalHtml = `
            <div class="modal fade" id="modalDNIDuplicado" tabindex="-1" aria-labelledby="modalDNIDuplicadoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header" style="background: linear-gradient(135deg, var(--rbl-danger) 0%, #FF6B6B 100%); color: white; border: none;">
                            <h5 class="modal-title" id="modalDNIDuplicadoLabel">
                                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                DNI Ya Registrado
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fa-solid fa-user-slash" style="font-size: 4rem; color: var(--rbl-danger); opacity: 0.8;"></i>
                            </div>
                            <h6 class="mb-3" style="color: var(--rbl-secondary);">¡Ups! Parece que alguien ya se nos adelantó</h6>
                            <p class="mb-3" style="color: #666;">
                                El DNI <strong style="color: var(--rbl-danger);">${dni}</strong> ya está registrado en nuestro sistema.
                            </p>
                            <div class="alert alert-info" style="background-color: #E3F2FD; border: 1px solid #BBDEFB; color: #1976D2;">
                                <i class="fa-solid fa-info-circle me-2"></i>
                                <small>Cada persona puede tener solo un registro en el sistema. Por favor, verifica el número o contacta al administrador si crees que es un error.</small>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-center" style="border: none; padding: 1rem 2rem 2rem;">
                            <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                <i class="fa-solid fa-search me-2"></i>Buscar Empleado
                            </button>
                            <button type="button" class="btn" style="background-color: var(--rbl-primary); color: var(--rbl-secondary); font-weight: 600;" data-bs-dismiss="modal" onclick="enfocarDNI()">
                                <i class="fa-solid fa-edit me-2"></i>Corregir DNI
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remover modal existente si hay uno
        $('#modalDNIDuplicado').remove();
        
        // Agregar el modal al body y mostrarlo
        $('body').append(modalHtml);
        $('#modalDNIDuplicado').modal('show');
        
        // Agregar animaciones adicionales
        $('#modalDNIDuplicado').on('shown.bs.modal', function() {
            $('.fa-user-slash').addClass('animate__animated animate__bounceIn');
        });
        
        // Limpiar el modal cuando se cierre
        $('#modalDNIDuplicado').on('hidden.bs.modal', function() {
            $(this).remove();
        });
    }
    
    // Función para enfocar el campo DNI
    function enfocarDNI() {
        $('input[name="dni"]').focus().select();
        $('html, body').animate({
            scrollTop: $('input[name="dni"]').offset().top - 100
        }, 500);
    }
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>