<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1, user-scalable=no" name="viewport">
        <meta content="ie=edge" http-equiv="x-ua-compatible">
        <title></title>

        <!-- Favicon -->
        <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">

        <!-- Bootstrap -->
        <link href="../public/bootstrap5/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl"
            crossorigin="anonymous">

        <!-- Estilos principales -->
        <link rel="stylesheet" href="../public/app/publico/css/lib/lobipanel/lobipanel.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/separate/vendor/lobipanel.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/lib/jqueryui/jquery-ui.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/separate/pages/widgets.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/lib/datatables-net/datatables.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/separate/vendor/datatables-net.min.css">
        <link href="../public/app/publico/css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
        <link href="../public/app/publico/css/main.css" rel="stylesheet">
        <link href="../public/app/publico/css/mis_estilos/estilos.css" rel="stylesheet">
        <link href="../public/principal/css/estilos.css" rel="stylesheet">

        <!-- Font Awesome -->
        <link href="../public/app/publico/css/lib/font-awesome/font-awesome.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../public/fontawesome/css/all.min.css">
        <link rel="stylesheet" href="../public/fontawesome/css/fontawesome.min.css">
        <script src="https://kit.fontawesome.com/2f65e57719.js" crossorigin="anonymous"></script>

        <!-- Formularios -->
        <link rel="stylesheet" type="text/css" href="../public/app/publico/css/lib/jquery-flex-label/jquery.flex.label.css">

        <!-- Google Fonts -->
        <link href="https://fonts.gstatic.com" rel="preconnect">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

        <!-- Google Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

        <!-- JS externos -->
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
        <script src="../public/chart/chart.js"></script>

        <style>
            .site-header {
                background: #ffffff;
            }

            .site-header .site-logo {
                color: #2c3e50;
                font-weight: bold;
            }

            .site-header-content h6 {
                color: #2c3e50;
                font-weight: 600;
            }

            .dropdown-menu {
                border-radius: 8px;
            }

            .dropdown-item {
                color: #2c3e50;
                transition: all 0.3s ease;
            }

            .dropdown-item:hover {
                background-color: #ffffff;
                color: #2c3e50;
            }

            .dropdown-menu .dropdown-item:hover .font-icon {
                color: #f1c40f;
            }
            .dropdown-menu .dropdown-item:hover {
                color: #f1c40f;
            }

            .marca {
                width: 100%;
                position: fixed;
                bottom: 0;
                z-index: 999;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 10px;
            }
     
            body {
                background: #F8F9FA;
                padding-top: 80px;
            }

            .with-side-menu .container-fluid,
            .with-side-menu .main-content {
                margin-left: 250px;
            }
            
            .hamburger-inner,
            .hamburger-inner::before,
            .hamburger-inner::after{
                width: 32px;
                height: 3px;            
                background-color: #2c3e50 !important;
            }

            .hamburger:hover .hamburger-inner,
            .hamburger:hover .hamburger-inner::before,
            .hamburger:hover .hamburger-inner::after{
                background-color: #f1c40f !important;
            }
            
            .site-header .hamburger{
                position: absolute;
                left: 8px;                          
                top: 50%;
                transform: translateY(-50%);
                z-index: 2;
                background: transparent;
                border: 0;
                padding: 8px;
            }

               
        </style>
    </head>

    <body class="with-side-menu">
        <div id="app">
            <header class="site-header">
                <div class="container-fluid" style="padding-left: 40px;">

                    <!-- Desplegar menú -->
                    <button class="hamburger hamburger--htla" type="button" aria-label="Abrir menú" aria-expanded="false">
                        <span class="hamburger-inner"></span>
                    </button>

                    <div class="site-header-content">
                        <div class="site-header-content-in">
                            <div class="site-header-shown">
                                <div class="dropdown dropdown-notification">
                                    <h6 class="text-light mt-2">
                                        <?php echo "Hola, " . ucfirst($_SESSION['nombre']); ?>
                                    </h6>
                                </div>
                                <div class="dropdown user-menu">
                                    <button data-toggle="dropdown">
                                        <span class="material-icons">account_circle</span>
                                    </button>

                                    <div class="dropdown-menu dropdown-menu-right pt-0" aria-labelledby="dd-user-menu">
                                        <a class="dropdown-item" href="">
                                            <span class="font-icon glyphicon glyphicon-user"></span> Perfil
                                        </a>
                                        <a class="dropdown-item" href="">
                                            <span class="font-icon glyphicon glyphicon-lock"></span> Cambiar contraseña
                                        </a>

                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="../controlador/controlador_cerrar_sesion.php">
                                            <span class="font-icon glyphicon glyphicon-log-out"></span> Salir
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- .site-header-shown -->

                            <div class="mobile-menu-right-overlay"></div>
                            <div class="site-header-collapsed"></div>
                            <!-- .site-header-collapsed -->
                        </div>
                        <!-- .site-header-content-in -->
                    </div>
                    <!-- .site-header-content -->
                </div>
                <!-- .container-fluid -->
            </header>

            <div class="mobile-menu-left-overlay"></div>
        </div>
    </body>
</html>
