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
    /* Logo */
    .logo {
        display: flex;
        min-width: 50px;
    }

    .logo img {
        max-width: 200px;
        height: auto;
    }

    /* Menú lateral */
    .side-menu {
        background: #1F2322;
        position: fixed;
        z-index: 1001;
        flex-direction: column;
        border-top-right-radius: 0px;
        border-bottom-right-radius: 0px;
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
        color: #ffffff;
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

    /* Hover */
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
        color: #f1c40f;
    }

    .menu-close { 
        position:absolute; 
        top:8px; 
        right:8px; 
        width:32px; 
        height:32px; 
        display:none; 
        align-items:center; 
        justify-content:center; 
        border:0; 
        background:transparent !important; 
        color:#9aa5a6; 
        cursor:pointer; 
    }

    @media (max-width: 991.98px) {
        .menu-close { 
            display: flex;
        }
    }

    /* Estado cerrado (se aplica al hacer clic en la X en mobile) */
    .side-menu.closed{ 
        transform:translateX(-100%); 
    }

</style>

<nav class="side-menu">

    <button class="menu-close" id="btnSideClose" aria-label="Cerrar menú">
        <span class="material-icons">close</span>
    </button>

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

        <li class="empleados">
            <a href="empleado.php" class="<?php echo isActive('empleado.php', $current_page); ?>">
                <span class="material-icons">badge</span>
                <span class="lbl">Empleados</span>
            </a>
        </li>
        <li class="salir">
            <a href="../controlador/controlador_cerrar_sesion.php" class="<?php echo isActive('controlador_cerrar_sesion.php', $current_page); ?>">
                <span class="material-icons">logout</span>
                <span class="lbl">Salir</span>
            </a>
        </li>
    </ul>
</nav>

