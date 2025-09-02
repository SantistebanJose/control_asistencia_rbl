<?php
// components/menu.php
// Obtener el nombre del archivo actual
$current_page = basename($_SERVER['PHP_SELF']);

// Función para verificar si la página está activa
function isActive($page_name, $current_page)
{
    return $current_page === $page_name ? 'activo' : '';
}
?>

<style>
    .side-menu {
        background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
        box-shadow: 2px 0 10px rgba(241, 196, 15, 0.1);
    }

    .side-menu a {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        text-decoration: none;
        color: #ecf0f1;
        transition: all 0.3s ease;
        gap: 12px;
        border-left: 3px solid transparent;
        font-weight: 500;
    }

    .side-menu a:hover {
        background: linear-gradient(90deg, rgba(241, 196, 15, 0.1) 0%, rgba(230, 126, 34, 0.1) 100%);
        border-left: 3px solid #f1c40f;
        color: #f1c40f;
        transform: translateX(5px);
    }

    /* Solo aplicar el estilo a elementos con clase activo */
    .side-menu a.activo {
        background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%) !important;
        color: #2c3e50 !important;
        border-left: 3px solid #e67e22;
        font-weight: 600;
        box-shadow: 0 2px 10px rgba(241, 196, 15, 0.3);
    }

    .side-menu a.activo .lbl {
        color: #2c3e50;
        font-weight: 600;
    }

    .side-menu a.activo svg {
        /* Cambiar color de los SVG cuando está activo */
        filter: brightness(0) saturate(100%) invert(17%) sepia(15%) saturate(1649%) hue-rotate(173deg) brightness(95%) contrast(89%);
    }

    .side-menu a.activo .img-inicio {
        filter: brightness(0) saturate(100%) invert(17%) sepia(15%) saturate(1649%) hue-rotate(173deg) brightness(95%) contrast(89%);
    }

    /* Estilos para las imágenes del menú */
    .img-inicio {
        width: 24px;
        height: 24px;
        filter: brightness(0) invert(1);
        transition: all 0.3s ease;
    }

    .side-menu a:hover .img-inicio {
        filter: brightness(0) saturate(100%) invert(78%) sepia(75%) saturate(433%) hue-rotate(3deg) brightness(101%) contrast(92%);
    }

    /* Personalización de los SVG con colores RBL */
    .side-menu svg circle,
    .side-menu svg rect,
    .side-menu svg path {
        transition: all 0.3s ease;
    }

    .side-menu a:hover svg circle[fill="#4A90E2"],
    .side-menu a:hover svg rect[fill="#4A90E2"],
    .side-menu a:hover svg path[fill="#4A90E2"] {
        fill: #f1c40f;
    }

    .side-menu a:hover svg circle[fill="#2E5B9A"],
    .side-menu a:hover svg rect[fill="#2E5B9A"] {
        fill: #e67e22;
    }

    /* Separador visual entre elementos del menú */
    .side-menu-list li {
        border-bottom: 1px solid rgba(241, 196, 15, 0.1);
    }

    .side-menu-list li:last-child {
        border-bottom: none;
    }

    /* Efecto de resplandor para el elemento activo */
    .side-menu a.activo::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, #f1c40f 0%, #e67e22 100%);
        box-shadow: 0 0 10px rgba(241, 196, 15, 0.5);
    }

    /* Estilo para el texto del menú */
    .side-menu .lbl {
        font-family: 'Roboto', sans-serif;
        font-size: 13px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .side-menu a {
            padding: 12px 15px;
        }

        .side-menu .lbl {
            font-size: 12px;
        }
    }
</style>

<nav class="side-menu">
    <ul class="side-menu-list p-0">
        <li class="red">
            <a href="inicio.php" class="<?php echo isActive('inicio.php', $current_page); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" fill="#4A90E2" stroke="#2E5B9A" stroke-width="1" />
                    <rect x="3" y="4" width="18" height="4" rx="2" ry="2" fill="#2E5B9A" />
                    <rect x="6" y="2" width="2" height="4" rx="1" fill="#666" />
                    <rect x="16" y="2" width="2" height="4" rx="1" fill="#666" />
                    <line x1="3" y1="10" x2="21" y2="10" stroke="#2E5B9A" stroke-width="1" />
                    <circle cx="8" cy="13" r="1" fill="#fff" />
                    <circle cx="12" cy="13" r="1" fill="#fff" />
                    <circle cx="16" cy="13" r="1" fill="#fff" />
                    <circle cx="8" cy="16" r="1" fill="#fff" />
                    <circle cx="12" cy="16" r="1" fill="#fff" />
                    <circle cx="16" cy="16" r="1" fill="#fff" />
                    <circle cx="8" cy="19" r="1" fill="#fff" />
                    <circle cx="12" cy="19" r="1" fill="#fff" />
                    <circle cx="16" cy="16" r="2" fill="#FF6B6B" />
                    <text x="16" y="17" text-anchor="middle" fill="white" font-size="8" font-weight="bold">15</text>
                </svg>
                <span class="lbl">ASISTENCIA</span>
            </a>
        </li>

        <li class="red">
            <a href="usuario.php" class="<?php echo isActive('usuario.php', $current_page); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="3" fill="#4A90E2" />
                    <path d="M12 12c-4 0-7 2-7 5v2h14v-2c0-3-3-5-7-5z" fill="#4A90E2" />
                    <circle cx="18" cy="6" r="4" fill="#28A745" />
                    <path d="M16 6l1.5 1.5L20 5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="6" cy="18" r="3" fill="#FFC107" />
                    <path d="M6 16v2l1.5 1.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="lbl">USUARIOS</span>
            </a>
        </li>




        <li class="red">
            <a href="empleado.php" class="<?php echo isActive('empleado.php', $current_page); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Empleado principal -->
                    <circle cx="12" cy="7" r="2.5" fill="#4A90E2" />
                    <path d="M12 10.5c-3 0-5 1.5-5 3.5v1h10v-1c0-2-2-3.5-5-3.5z" fill="#4A90E2" />

                    <!-- Empleado izquierdo (más pequeño) -->
                    <circle cx="6" cy="8" r="1.8" fill="#6B7280" />
                    <path d="M6 10.8c-2 0-3.5 1-3.5 2.5v0.7h7c0-1.5-1.5-3.2-3.5-3.2z" fill="#6B7280" />

                    <!-- Empleado derecho (más pequeño) -->
                    <circle cx="18" cy="8" r="1.8" fill="#6B7280" />
                    <path d="M18 10.8c2 0 3.5 1 3.5 2.5v0.7h-7c0-1.5 1.5-3.2 3.5-3.2z" fill="#6B7280" />

                    <!-- Corbatas/identificadores profesionales -->
                    <rect x="11.5" y="9" width="1" height="3" fill="#E53E3E" rx="0.2" />
                    <rect x="5.7" y="9.5" width="0.6" height="2" fill="#E53E3E" rx="0.1" />
                    <rect x="17.7" y="9.5" width="0.6" height="2" fill="#E53E3E" rx="0.1" />
                </svg>
                <span class="lbl">EMPLEADOS</span>
            </a>
        </li>
        <li class="red">
            <a href="cargo.php" class="<?php echo isActive('cargo.php', $current_page); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#4A90E2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Nodo principal -->
                    <circle cx="12" cy="4" r="2" fill="#4A90E2"></circle>
                    <!-- Conexiones hacia abajo -->
                    <line x1="12" y1="6" x2="12" y2="10"></line>
                    <line x1="12" y1="10" x2="6" y2="14"></line>
                    <line x1="12" y1="10" x2="18" y2="14"></line>
                    <!-- Nodos inferiores -->
                    <circle cx="6" cy="16" r="2" fill="#28A745"></circle>
                    <circle cx="18" cy="16" r="2" fill="#FFC107"></circle>
                </svg>
                <span class="lbl">CARGOS</span>
            </a>
        </li>
        <li class="red">
            <a href="acerca.php" class="<?php echo isActive('acerca-de.php', $current_page); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#4A90E2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Nodo principal -->
                    <circle cx="12" cy="4" r="2" fill="#4A90E2"></circle>
                    <!-- Conexiones hacia abajo -->
                    <line x1="12" y1="6" x2="12" y2="10"></line>
                    <line x1="12" y1="10" x2="6" y2="14"></line>
                    <line x1="12" y1="10" x2="18" y2="14"></line>
                    <!-- Nodos inferiores -->
                    <circle cx="6" cy="16" r="2" fill="#28A745"></circle>
                    <circle cx="18" cy="16" r="2" fill="#FFC107"></circle>
                </svg>
                <span class="lbl">ACERCA DE</span>
            </a>
        </li>




        <li class="red">
            <a href="../controlador/controlador_cerrar_sesion.php" class="<?php echo isActive('controlador_cerrar_sesion.php', $current_page); ?>">
                <img src="../public/img-inicio/archivo.png" class="img-inicio" alt="">
                <span class="lbl">CERRAR SESIÓN</span>
            </a>
        </li>
    </ul>
</nav>

<?php
// OPCIÓN ALTERNATIVA: Si quieres más control, puedes usar un array de páginas
/*
$menu_items = [
    'inicio.php' => ['label' => 'ASISTENCIA', 'icon' => 'house.png'],
    'usuario.php' => ['label' => 'USUARIOS', 'icon' => 'user.png'],
    'subir_archivos.php' => ['label' => 'COMPARTIR ARCHIVOS', 'icon' => 'cuota.png'],
    'ver_trabajos.php' => ['label' => 'VER TRABAJOS', 'icon' => 'archivo.png'],
    'controlador_cerrar_sesion.php' => ['label' => 'CERRAR SESIÓN', 'icon' => 'archivo.png']
];

foreach ($menu_items as $page => $item) {
    $active_class = ($current_page === $page) ? 'activo' : '';
    echo "<li class='red'>";
    echo "<a href='{$page}' class='{$active_class}'>";
    echo "<img src='../public/img-inicio/{$item['icon']}' class='img-inicio' alt=''>";
    echo "<span class='lbl'>{$item['label']}</span>";
    echo "</a>";
    echo "</li>";
}
*/
?>

<!-- EJEMPLO DE CÓMO INCLUIR EL MENÚ EN TUS PÁGINAS -->
<?php
// En inicio.php, usuario.php, etc.
// include 'components/menu.php';
?>

<!-- OPCIÓN 3: Si necesitas más flexibilidad, puedes pasar el nombre de la página -->
<?php
/*
// components/menu.php
$active_page = isset($page_name) ? $page_name : basename($_SERVER['PHP_SELF']);

function isActiveCustom($page_name, $active_page) {
    return $active_page === $page_name ? 'activo' : '';
}

// Y en cada página definir:
// $page_name = 'inicio.php';
// include 'components/menu.php';
*/
?>