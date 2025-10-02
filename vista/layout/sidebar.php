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

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!-- Sidebar -->
<style>
     .sidebar {
         position: fixed;
         top: 0;
         left: 0;
         width: 260px;
         height: 100vh;
         background: #1F2322;
         z-index: 999;
         overflow-y: auto;
         transition: width 0.3s ease;
     }

    .sidebar-header {
        padding: 10px 15px;
        text-align: left;
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
    }

    .logo-image {
        height: 70px;
        width: auto;
        max-width: 200px;
        object-fit: contain;
    }

    .sidebar-toggle {
        background: none;
        border: none;
        color: #6c757d;
        font-size: 16px;
        cursor: pointer;
        padding: 5px;
        border-radius: 3px;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .sidebar-toggle:hover {
        color:rgba(243, 215, 124, 0.67);
    }

    /* Sidebar collapsed state */
    .sidebar.collapsed {
        width: 60px;
    }

    .sidebar.collapsed .sidebar-logo {
        justify-content: center;
        transition: all 0.3s ease;
    }

    .sidebar.collapsed .logo-image {
        display: none;
    }

    .sidebar.collapsed .nav-text {
        display: none;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 12px;
        transition: all 0.3s ease;
    }

    .sidebar.collapsed .nav-link i {
        margin-right: 0;
    }

    .sidebar-nav {
        padding: 10px 0;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 30px;
        color:rgb(255, 255, 255);
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        position: relative;
    }

    .nav-link:hover {
        background:transparent;
        color: #F6BD00;
    }

    .nav-link.active {
        background: transparent;
        color:  #F6BD00;;
    }

    .active-indicator {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #F6BD00;
    }

    .nav-link .material-icons {
        width: 20px;
        margin-right: 12px;
        text-align: center;
        font-size: 18px;
    }

    .nav-text {
        flex: 1;
        font-size: 14px;
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            width: 60px;
            left: 0;
            transition: width 0.3s ease;
        }
        
        .sidebar .logo-image {
            display: none;
        }
        
        .sidebar .nav-text {
            display: none;
        }
        
        .sidebar .nav-link {
            justify-content: center;
            padding: 12px;
        }
        
        .sidebar .nav-link i {
            margin-right: 0;
        }
        
        .sidebar .sidebar-logo {
            justify-content: center;
        }
        
        .sidebar-toggle {
            display: none;
        }
    }

    @media (max-width: 576px) {
        .sidebar {
            width: 50px;
        }
        
        .sidebar .nav-link {
            padding: 10px;
        }
        
        .sidebar .nav-link i {
            font-size: 14px;
        }
        
        .sidebar-header {
            padding: 8px 10px;
        }
    }
</style>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="../public/img-inicio/Logotipo 05_1.svg" alt="RBL Logo" class="logo-image">
            <button class="sidebar-toggle" id="sidebarToggle">
                <span class="material-icons">chevron_left</span>
            </button>
        </div>
    </div>

    <div class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="inicio.php" class="nav-link <?php echo isActive('inicio.php', $current_page) ? 'active' : ''; ?>">
                    <span class="material-icons">schedule</span>
                    <span class="nav-text">Asistencia</span>
                    <?php if(isActive('inicio.php', $current_page)): ?>
                        <div class="active-indicator"></div>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a href="usuario.php" class="nav-link <?php echo isActive('usuario.php', $current_page) ? 'active' : ''; ?>">
                    <span class="material-icons">people</span>
                    <span class="nav-text">Usuarios</span>
                    <?php if(isActive('usuario.php', $current_page)): ?>
                        <div class="active-indicator"></div>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a href="empleado.php" class="nav-link">
                    <span class="material-icons">group</span>
                    <span class="nav-text">Empleados</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="cargo.php" class="nav-link">
                    <span class="material-icons">work</span>
                    <span class="nav-text">Cargos</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="proyectos.php" class="nav-link">
                    <span class="material-icons">folder</span>
                    <span class="nav-text">Proyectos</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="acerca.php" class="nav-link">
                    <span class="material-icons">info</span>
                    <span class="nav-text">Acerca de</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const toggleIcon = toggleBtn.querySelector('i');
    const topBar = document.querySelector('.top-bar');
    const mainContent = document.querySelector('.main-content');
    const pageContent = document.querySelector('.page-content');
    
    // Check if mobile
    function isMobile() {
        return window.innerWidth <= 768;
    }
    
    // Toggle sidebar collapse with synchronized transitions
    toggleBtn.addEventListener('click', function() {
        if (isMobile()) {
            // Mobile: sidebar is always visible, no toggle needed
            return;
        } else {
            // Desktop behavior: collapse/expand
            // Add transition to all elements for smooth animation
            sidebar.style.transition = 'width 0.3s ease';
            if (topBar) topBar.style.transition = 'left 0.3s ease';
            if (mainContent) mainContent.style.transition = 'margin-left 0.3s ease';
            if (pageContent) pageContent.style.transition = 'margin-left 0.3s ease';
            
            // Toggle classes
            sidebar.classList.toggle('collapsed');
            if (topBar) topBar.classList.toggle('sidebar-collapsed');
            if (mainContent) mainContent.classList.toggle('sidebar-collapsed');
            if (pageContent) pageContent.classList.toggle('sidebar-collapsed');
            
            // Change icon direction with slight delay to match animation
            setTimeout(() => {
                if (sidebar.classList.contains('collapsed')) {
                    toggleIcon.textContent = 'chevron_right';
                } else {
                    toggleIcon.textContent = 'chevron_left';
                }
            }, 150);
        }
    });
});
</script>