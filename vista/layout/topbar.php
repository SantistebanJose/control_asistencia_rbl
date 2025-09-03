<!doctype html>
<html lang="es">

<head>

    <head lang="es">
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1, user-scalable=no" name="viewport">
        <meta content="ie=edge" http-equiv="x-ua-compatible">
        <title></title>



        <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">
        <link href="../public/app/publico/css/lib/font-awesome/font-awesome.min.css" rel="stylesheet">
        <link href="../public/bootstrap5/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">

        <link rel="stylesheet" href="../public/app/publico/css/lib/lobipanel/lobipanel.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/separate/vendor/lobipanel.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/lib/jqueryui/jquery-ui.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/separate/pages/widgets.min.css">

        <!-- font awesome -->
        <link rel="stylesheet" href="../public/fontawesome/css/all.min.css">
        <link rel="stylesheet" href="../public/fontawesome/css/fontawesome.min.css">
        <script src="https://kit.fontawesome.com/2f65e57719.js" crossorigin="anonymous"></script>

        <!-- datatables -->
        <link rel="stylesheet" href="../public/app/publico/css/lib/datatables-net/datatables.min.css">
        <link rel="stylesheet" href="../public/app/publico/css/separate/vendor/datatables-net.min.css">

        <link href="../public/app/publico/css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
        <link href="../public/app/publico/css/main.css" rel="stylesheet">
        <link href="../public/app/publico/css/mis_estilos/estilos.css" rel="stylesheet">

        <!-- form -->
        <link rel="stylesheet" type="text/css" href="../public/app/publico/css/lib/jquery-flex-label/jquery.flex.label.css"> <!-- Original -->

        <!-- mis estilos -->
        <link href="../public/principal/css/estilos.css" rel="stylesheet">

        <!-- pNotify -->
        <link href="../public/pnotify/css/pnotify.css" rel="stylesheet" />
        <link href="../public/pnotify/css/pnotify.buttons.css" rel="stylesheet" />
        <link href="../public/pnotify/css/custom.min.css" rel="stylesheet" />

        <!-- google fonts -->
        <link href="https://fonts.gstatic.com" rel="preconnect">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

        <!-- pnotify -->
        <script src="../public/pnotify/js/jquery.min.js">
        </script>
        <script src="../public/pnotify/js/pnotify.js">
        </script>
        <script src="../public/pnotify/js/pnotify.buttons.js">
        </script>

        <!-- alpine js -->
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>

        <!-- chart js -->
        <script src="../public/chart/chart.js"></script>

        <style>
            /* Header personalizado con colores RBL */
            .site-header {
                background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%) !important;
                box-shadow: 0 2px 10px rgba(241, 196, 15, 0.3);
            }

            .site-header .site-logo {
                color: #2c3e50 !important;
                font-weight: bold;
            }

            .site-header-content h6 {
                color: #2c3e50 !important;
                font-weight: 600;
            }

            .dropdown-menu {
                border: 1px solid #f1c40f;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(241, 196, 15, 0.2);
            }

            .dropdown-menu .bg-primary {
                background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%) !important;
                color: #2c3e50 !important;
            }

            .dropdown-item {
                color: #2c3e50;
                transition: all 0.3s ease;
            }

            .dropdown-item:hover {
                background-color: #f1c40f;
                color: #2c3e50;
            }

            .show-hide-sidebar,
            .hamburger {
                color: #2c3e50 !important;
            }

            .show-hide-sidebar:hover,
            .hamburger:hover {
                background-color: rgba(44, 62, 80, 0.1);
            }

            .marca {
                width: 100%;
                background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
                position: fixed;
                bottom: 0;
                z-index: 999;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 10px;
                border-top: 3px solid #f1c40f;
            }

            .marca__parrafo {
                margin: 0 !important;
                color: white;
            }

            .marca__texto {
                color: #f1c40f;
                text-decoration: underline;
            }

            .marca__parrafo span {
                color: #e67e22;
            }

            .page-content {
                margin-top: 70px;
            }

            @media screen and (max-width:1056px) {
                .page-content {
                    padding: 15px !important;
                }
            }

            /* Botones personalizados */
            .btn-primary {
                background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%);
                border-color: #f1c40f;
                color: #2c3e50;
                font-weight: 600;
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, #e67e22 0%, #f1c40f 100%);
                border-color: #e67e22;
                color: #2c3e50;
            }

            /* Enlaces activos */
            .nav-link.active {
                background-color: #f1c40f !important;
                color: #2c3e50 !important;
            }
        </style>

    </head>
</head>

<body class="with-side-menu">
    <div id="app">

        <header class="site-header">
            <div class="container-fluid" style="padding-left: 40px;">

                <a href="#" class="site-logo">

                </a>

                <button id="show-hide-sidebar-toggle" class="show-hide-sidebar">
                    <span>toggle menu</span>
                </button>

                <button class="hamburger hamburger--htla">
                    <span>toggle menu</span>
                </button>
                <div class="site-header-content">
                    <div class="site-header-content-in">
                        <div class="site-header-shown">

                            <div class="dropdown dropdown-notification">
                                <h6 class="text-light mt-2">
                                    <?php echo $_SESSION['nombre'] . " " . $_SESSION['apellido'] ?>
                                </h6>
                            </div>

                            <div class="dropdown user-menu">
                                <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <img src="../public/app/publico/img/user.svg" alt="">
                                </button>
                                <div class="dropdown-menu dropdown-menu-right pt-0" aria-labelledby="dd-user-menu">

                                    <h5 class="p-2 text-center bg-primary">
                                        <?php $_SESSION['nombre'] . " " . $_SESSION['apellido']  ?>
                                    </h5> <a class="dropdown-item" href="perfil.php"><span class="font-icon glyphicon glyphicon-user"></span>Perfil</a>
                                    <a class="dropdown-item" href=""><span class="font-icon glyphicon glyphicon-lock"></span>Cambiar contraseña</a>

                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="../controlador/controlador_cerrar_sesion.php">
                                        <span class="font-icon glyphicon glyphicon-log-out"></span>salir
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!--.site-header-shown-->

                        <div class="mobile-menu-right-overlay"></div>
                        <div class="site-header-collapsed">

                        </div>
                        <!--.site-header-collapsed-->
                    </div>
                    <!--site-header-content-in-->
                </div>
                <!--.site-header-content-->
            </div>
            <!--.container-fluid-->
        </header>

        <div class="mobile-menu-left-overlay">
        </div>