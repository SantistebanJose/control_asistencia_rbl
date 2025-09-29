<?php
// Incluir el controlador
require_once('../controlador/controlador_registrar_empleado.php');
?>

<!-- Incluye este <link> fuera de cualquier bloque CSS, en la sección <head> de tu HTML -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
  .form-container {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
    margin-bottom: 30px;
  }

  .form-section {
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    padding: 10px 14px;
    margin: 0;
  }

  .form-section h5 {
    color:rgb(31, 35, 34);
    font-weight: 600;
    font-size: 15px;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .lbl-titulo {
    color: #1F2322;
    font-size: 20px;
    font-weight: 400;
    margin: 0;
    padding: 4px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .form-body {
    padding: 14px;
    font-size: 14px;
  }

  .form-group {
    margin-bottom: 10px;
  }

  .form-group label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
    display: block;
    font-size: 12px;
  }

  .form-control-modern {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    font-size: 13px;
    transition: all 0.3s ease;
    background: #ffffff;
  }

  .form-control-modern:focus {
    outline: none;
    border-color:rgb(194, 199, 204);
    box-shadow: 0 0 0 3px rgba(31, 121, 216, 0.1);
  }

  .form-control-modern:invalid {
    border-color:rgb(163, 163, 163);
  }

  .form-text {
    color: #6c757d;
    margin-top: 2px;
  }

  .btn-formulario {
    background: #1F2322 !important;
    border: 1px solid #1F2322 !important;
    border-radius: 4px;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    height: 36px !important;
    transition: all 0.2s ease !important;
  }
  .btn-formulario:hover {
    background: #333333 !important;
    border-color: #333333 !important;
    color: #ffffff !important;
  }

  .form-actions {
    background: #f8f9fa;
    padding: 20px 24px;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .form-actions .btn-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  @media (max-width: 768px) {
    .form-actions {
      flex-direction: column;
      align-items: stretch;
    }
    
    .form-actions .btn-group {
      justify-content: center;
    }
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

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

  <div class="form-container">
    <div class="form-section">
      <h4 class="lbl-titulo">
        Registro de Empleados
      </h4>
    </div>
    
    <form method="POST" action="" id="formRegistroEmpleado">
      
      <!-- Formulario en 2 columnas principales -->
      <div class="form-body">
        <div class="row">
          <!-- Columna Izquierda -->
          <div class="col-lg-6">
            <!-- Información Personal -->
            <div class="form-section">
              <h5><i class="fa-solid fa-user"></i> Información Personal</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="nombre">Nombres <span class="required-field">*</span></label>
                <input type="text" id="nombre" class="form-control-modern" name="nombre"
                       value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
                       required maxlength="100" placeholder="Ingrese los nombres">
              </div>
              
              <div class="form-group">
                <label for="apellido">Apellidos <span class="required-field">*</span></label>
                <input type="text" id="apellido" class="form-control-modern" name="apellido"
                       value="<?= htmlspecialchars($_POST['apellido'] ?? '') ?>"
                       required maxlength="255" placeholder="Ingrese los apellidos">
              </div>
              
              <div class="form-group">
                <label for="dni">DNI <span class="required-field">*</span></label>
                <input type="text" id="dni" class="form-control-modern" name="dni"
                       value="<?= htmlspecialchars($_POST['dni'] ?? '') ?>"
                       required maxlength="8" pattern="[0-9]{8}"
                       placeholder="12345678" title="DNI debe tener 8 dígitos">
              </div>
              
              <div class="form-group">
                <label for="genero">Género</label>
                <select id="genero" class="form-control-modern" name="genero">
                  <option value="">Seleccionar género</option>
                  <option value="masculino" <?= (($_POST['genero'] ?? '') == 'masculino') ? 'selected' : '' ?>>Masculino</option>
                  <option value="femenino" <?= (($_POST['genero'] ?? '') == 'femenino') ? 'selected' : '' ?>>Femenino</option>
                </select>
              </div>
              
              <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                <input type="date" id="fecha_nacimiento" class="form-control-modern" name="fecha_nacimiento"
                       value="<?= htmlspecialchars($_POST['fecha_nacimiento'] ?? '') ?>"
                       max="<?= date('Y-m-d', strtotime('-18 years')) ?>">
              </div>
            </div>

            <!-- Información de Contacto -->
            <div class="form-section">
              <h5><i class="fa-solid fa-address-book"></i> Información de Contacto</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="correo">Correo Electrónico</label>
                <input type="email" id="correo" class="form-control-modern" name="correo"
                       value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>"
                       placeholder="ejemplo@correo.com">
              </div>
              
              <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" class="form-control-modern" name="telefono"
                       value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>"
                       placeholder="987654321">
              </div>
              
              <div class="form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" class="form-control-modern" name="direccion" rows="2"
                          placeholder="Ingrese la dirección completa"><?= htmlspecialchars($_POST['direccion'] ?? '') ?></textarea>
              </div>
            </div>
          </div>

          <!-- Columna Derecha -->
          <div class="col-lg-6">
            <!-- Información Laboral -->
            <div class="form-section">
              <h5><i class="fa-solid fa-briefcase"></i> Información Laboral</h5>
            </div>
            
            <div class="form-body">
              <div class="form-group">
                <label for="cargo">Cargo <span class="required-field">*</span></label>
                <select id="cargo" class="form-control-modern" name="cargo" required>
                  <option value="">Seleccionar cargo</option>
                  <?php foreach ($cargos as $cargo): ?>
                    <option value="<?= $cargo->id_cargo ?>" 
                            <?= (($_POST['cargo'] ?? '') == $cargo->id_cargo) ? 'selected' : '' ?>>
                      <?= ucwords($cargo->nombre) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              
              <div class="form-group">
                <label for="id_horario">Horario de Trabajo</label>
                <select id="id_horario" class="form-control-modern" name="id_horario">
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
          </div>
        </div>
      </div>

      <!-- Acciones del Formulario -->
      <div class="form-actions">
        <div>
          <small class="text-muted"><span class="required-field">*</span> Campos obligatorios</small>
        </div>
        <div class="btn-group">
          <button type="submit" class="btn-formulario">
            <i class="fa-solid fa-save"></i> Registrar Empleado
          </button>
          <a href="empleado.php" class="btn-formulario">
            <i class="fa-solid fa-arrow-left"></i> Volver al Listado
          </a>
        </div>
      </div>

    </form>
  </div>

</div>
<!-- fin del contenido principal -->

<script>
$(document).ready(function() {

    // Validación en tiempo real del DNI
    $('#dni').on('input', function() {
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
                        $('#dni').addClass('is-invalid animate-shake');
                        $('#dni').after('<div class="invalid-feedback"><i class="fa-solid fa-exclamation-triangle me-1"></i>Este DNI ya está registrado en el sistema</div>');
                    } else {
                        $('#dni').removeClass('is-invalid');
                        $('#dni').siblings('.invalid-feedback').remove();
                        $('#dni').addClass('is-valid');
                        $('#dni').after('<div class="valid-feedback"><i class="fa-solid fa-check-circle me-1"></i>DNI disponible</div>');
                    }
                }
            });
        } else if (dni.length > 0) {
            $('#dni').addClass('is-invalid');
            $('#dni').after('<div class="invalid-feedback">El DNI debe tener exactamente 8 dígitos</div>');
        } else {
            $('#dni').removeClass('is-valid');
            $('#dni').siblings('.valid-feedback').remove();
        }
    });

    // Formatear nombres y apellidos
    $('#nombre, #apellido').on('blur', function() {
        let valor = $(this).val();
        $(this).val(valor.toLowerCase().replace(/\b\w/g, l => l.toUpperCase()));
    });

    // Validar edad en tiempo real
    $('#fecha_nacimiento').on('change', function() {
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
        let dni = $('#dni').val();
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
                        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #FF6B6B 100%); color: white; border: none;">
                            <h5 class="modal-title" id="modalDNIDuplicadoLabel">
                                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                DNI Ya Registrado
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fa-solid fa-user-slash" style="font-size: 4rem; color: #dc3545; opacity: 0.8;"></i>
                            </div>
                            <h6 class="mb-3" style="color: #495057;">¡Ups! Parece que alguien ya se nos adelantó</h6>
                            <p class="mb-3" style="color: #666;">
                                El DNI <strong style="color: #dc3545;">${dni}</strong> ya está registrado en nuestro sistema.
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
                            <button type="button" class="btn btn-formulario" data-bs-dismiss="modal" onclick="enfocarDNI()">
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
        $('#dni').focus().select();
        $('html, body').animate({
            scrollTop: $('#dni').offset().top - 100
        }, 500);
    }
});
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>