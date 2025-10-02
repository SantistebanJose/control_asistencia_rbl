<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Asistencia - RBL</title>
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Top Bar */
        .top-bar {
            position: fixed;
            top: 0;
            right: 0;
            left: 260px;
            height: 81px;
            background: #ffffff;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 30px;
            z-index: 1000;
            transition: left 0.3s ease;
        }

        .top-bar.sidebar-collapsed {
            left: 60px;
        }


        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0px;
            transition: all 0.3s ease;
            position: relative;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1F2322;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 12px;
            flex-shrink: 0;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            line-height: 1.1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .user-role {
            font-size: 12px;
            color: #6c757d;
            margin: 0;
            line-height: 1.1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .user-dropdown {
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            font-size: 12px;
            padding: 4px;
            transition: color 0.3s ease;
        }

        .user-dropdown:hover {
            color: #1F2322;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 200px;
            z-index: 1001;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #495057;
            text-decoration: none;
            transition: background-color 0.2s ease;
            border-bottom: 1px solid #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item .material-icons {
            margin-right: 12px;
            width: 16px;
            text-align: center;
            font-size: 18px;
        }

        .dropdown-item.logout {
            color: #dc3545;
        }

        .dropdown-item.logout:hover {
            background-color: #f8d7da;
        }

        .dropdown-item.logout .material-icons {
            color: #dc3545;
        }


         /* Responsive */
         @media (max-width: 768px) {
             .top-bar {
                 left: 60px;
                 right: 0;
                 height: 70px;
                 padding: 0 15px;
             }
             
             
             .user-profile {
                 padding: 6px 12px;
                 gap: 8px;
             }
             
             .user-avatar {
                 width: 35px;
                 height: 35px;
                 font-size: 11px;
             }
             
             .user-name {
                 font-size: 13px;
             }
             
             .user-role {
                 font-size: 11px;
             }
             
             .dropdown-menu {
                 min-width: 180px;
                 right: -10px;
             }
         }

         @media (max-width: 576px) {
             .top-bar {
                 height: 60px;
                 padding: 0 10px;
             }
             
             .user-profile {
                 gap: 6px;
                 padding: 4px 8px;
             }
             
             .user-avatar {
                 width: 30px;
                 height: 30px;
                 font-size: 10px;
             }
             
             .user-name {
                 font-size: 12px;
             }
             
             .user-role {
                 font-size: 10px;
             }
             
             .dropdown-menu {
                 min-width: 160px;
                 right: -15px;
             }
         }
        </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="user-profile">
            <div class="user-avatar">
                <?php 
                $nombre = $_SESSION['nombre'] ?? 'U';
                $apellido = $_SESSION['apellido'] ?? '';
                echo strtoupper(substr($nombre, 0, 1) . substr($apellido, 0, 1));
                ?>
            </div>
            <div class="user-info">
                <p class="user-name"><?php echo ($_SESSION['nombre'] ?? 'Usuario') . ' ' . ($_SESSION['apellido'] ?? ''); ?></p>
                <p class="user-role"><?php echo $_SESSION['rol'] ?? 'Usuario'; ?></p>
            </div>
            <button class="user-dropdown" id="userDropdown">
                <span class="material-icons">keyboard_arrow_down</span>
            </button>
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="perfil.php" class="dropdown-item">
                    <span class="material-icons">person</span>
                    Mi Cuenta
                </a>
                <a href="../controlador/controlador_cerrar_sesion.php" class="dropdown-item logout">
                    <span class="material-icons">logout</span>
                    Cerrar Sesión
                </a>
            </div>
        </div>
    </div>




    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Funcionalidad del dropdown del usuario
            const userDropdown = document.getElementById('userDropdown');
            const dropdownMenu = document.getElementById('dropdownMenu');
            
            if (userDropdown && dropdownMenu) {
                // Toggle dropdown
                userDropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdownMenu.classList.toggle('show');
                });
                
                // Cerrar dropdown al hacer clic fuera
                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target) && !dropdownMenu.contains(e.target)) {
                        dropdownMenu.classList.remove('show');
                    }
                });
                
                // Cerrar dropdown al hacer clic en un item
                const dropdownItems = dropdownMenu.querySelectorAll('.dropdown-item');
                dropdownItems.forEach(item => {
                    item.addEventListener('click', function() {
                        dropdownMenu.classList.remove('show');
                    });
                });
            }
        });
    </script>
</body>
</html>
