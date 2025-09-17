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

<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
    .logo {
        display: flex;
        min-width: 50px;
    }

    .logo img {
        max-width: 200px;
        height: auto;
    }

    .side-menu {
        background: #1F2322 !important;
        position: fixed;
        z-index: 1001;
        flex-direction: column;
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
    }

    .side-menu-list {
        display: flex;
        flex-direction: column;
        list-style: none;
    }

    .side-menu a {
        display: flex;
        flex-direction: row;
        align-items: center;
        background-color: transparent;
        color: #ffffff !important;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .side-menu a .material-icons {
        min-width: 70px;
        text-align: center;
        transition: color 0.3s ease;
        
    }

    .side-menu a .lbl {
        font-size: 15px;
        font-weight: bold;
        transition: color 0.3s ease;
    }

    .side-menu a:hover {
        background-color: transparent !important;
    }

    .side-menu a:hover .material-icons,
    .side-menu a:hover .lbl {
        background-color: transparent !important;
        color: #f1c40f !important;
    }

    .side-menu a.activo .material-icons,
    .side-menu a.activo .lbl {
        color: #f1c40f !important;
    }
</style>

<nav class="side-menu">

    <div class="logo">
        <img src="../public/img-inicio/logo1.png" alt="RBL">
    </div>

    <ul class="side-menu-list p-0">
        <li class="asistencia">
            <a href="inicio.php" class="<?php echo isActive('inicio.php', $current_page); ?>">
                <span class="material-icons">schedule</span>
                <span class="lbl">Asistencia</span>
            </a>
        </li>

        <li class="usuario">
            <a href="usuario.php" class="<?php echo isActive('usuario.php', $current_page); ?>">
                <span class="material-icons">person</span>
                <span class="lbl">Usuarios</span>
            </a>
        </li>

        <li class="empleado">
            <a href="empleado.php" class="<?php echo isActive('empleado.php', $current_page); ?>">
                <span class="material-icons">group</span>
                <span class="lbl">Empleados</span>
            </a>
        </li>

        <li class="cargo">
            <a href="cargo.php" class="<?php echo isActive('cargo.php', $current_page); ?>">
                <span class="material-icons">work</span>
                <span class="lbl">Cargos</span>
            </a>
        </li>

        <li class="acerca">
            <a href="proyectos.php" class="<?php echo isActive('proyectos.php', $current_page); ?>">
                <span class="material-icons">info</span>
                <span class="lbl">Proyectos</span>
            </a>
        </li>
         <li class="acerca">
            <a href="acerca.php" class="<?php echo isActive('acerca.php', $current_page); ?>">
                <span class="material-icons">info</span>
                <span class="lbl">Acerca de</span>
            </a>
        </li>

        <li class="cerrar_sesion">
            <a href="../controlador/controlador_cerrar_sesion.php" class="<?php echo isActive('controlador_cerrar_sesion.php', $current_page); ?>">
                <span class="material-icons">logout</span>
                <span class="lbl">Cerrar sesión</span>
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