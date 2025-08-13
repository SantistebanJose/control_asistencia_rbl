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
    .side-menu a {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
        gap: 12px;
    }

    .side-menu a:hover {
        background-color: #f0f8ff;
    }

    /* Solo aplicar el estilo a elementos con clase activo */
    .side-menu a.activo {
        background: rgb(11, 150, 214) !important;
        color: white !important;
    }

    .side-menu a.activo .lbl {
        color: white;
    }

    .side-menu a.activo svg {
        /* Cambiar color de los SVG cuando está activo */
        filter: brightness(0) invert(1);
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
            <a href="subir_archivos.php" class="<?php echo isActive('subir_archivos.php', $current_page); ?>">
                <img src="../public/img-inicio/cuota.png" class="img-inicio" alt="">
                <span class="lbl">COMPARTIR ARCHIVOS</span>
            </a>
        </li>

        <li class="red">
            <a href="ver_trabajos.php" class="<?php echo isActive('ver_trabajos.php', $current_page); ?>">
                <img src="../public/img-inicio/archivo.png" class="img-inicio" alt="">
                <span class="lbl">VER TRABAJOS</span>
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