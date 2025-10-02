<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Google Material Icons -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

<!-- jQuery -->
<script src="../public/app/publico/js/lib/jquery/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="../public/app/publico/js/lib/bootstrap/bootstrap.min.js"></script>

<!-- DataTables -->
<script src="../public/app/publico/js/lib/datatables-net/datatables.min.js"></script>

<!-- Sweet Alert -->
<script src="../public/sweet/js/sweetalert2.js"></script>
<script src="../public/sweet/js/sweet.js"></script>

    <!-- Estilos personalizados RBL para componentes -->
    <style>
        :root {
            --yellow-accent: #FFC107;
            --green-success: #28a745;
            --orange-warning: #fd7e14;
            --red-danger: #dc3545;
            --gray-light: #f8f9fa;
            --gray-medium: #6c757d;
            --gray-dark: #343a40;
            --black: #000000;
            --white: #ffffff;
        }

        /* Sweet Alert personalizado */
        .swal2-popup {
            border: 2px solid #f1c40f !important;
        }

        .swal2-confirm {
            background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%) !important;
            color: #2c3e50 !important;
            font-weight: 600 !important;
        }

        .swal2-cancel {
            background: #2c3e50 !important;
            color: white !important;
        }


        /* MODELO DE TABLA MINIMALISTA GLOBAL */
        
        /* Título de página */
        .page-title {
            color: var(--gray-dark);
            font-weight: 400;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Tarjetas de estadísticas */
        .stats-card {
            background: var(--white);
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: left;
            margin-bottom: 1rem;
            box-shadow: none;
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 300;
            margin-bottom: 0.5rem;
            line-height: 1;
            margin-top: 0.5rem;
        }

        .stats-number.primary { color: var(--yellow-accent); }
        .stats-number.success { color: var(--green-success); }
        .stats-number.warning { color: var(--orange-warning); }
        .stats-number.danger { color: var(--red-danger); }

        .stats-label {
            color: #616161;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 0;
        }

        /* Botones pequeños minimalistas */
        .btn-sm {
            padding: 0.5rem !important;
            font-size: 0.8rem !important;
            border-radius: 6px !important;
            margin: 0 2px !important;
            border: none !important;
            background: var(--gray-light) !important;
            color: var(--gray-dark) !important;
            transition: none !important;
            width: 32px !important;
            height: 32px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .btn-sm:hover {
            background: #e9ecef !important;
            transform: none !important;
        }

        .btn-sm i {
            font-size: 0.75rem !important;
            color: #1F2322 !important;
        }

        /* Botones específicos minimalistas */
        .btn-primary { background: var(--black) !important; border: none !important; color: var(--white) !important; }
        .btn-warning { background: var(--gray-light) !important; border: none !important; color: var(--orange-warning) !important; }
        .btn-secondary { background: var(--gray-light) !important; border: none !important; color: var(--gray-dark) !important; }
        .btn-danger { background: var(--gray-light) !important; border: none !important; color: var(--red-danger) !important; }
        .btn-info { background: var(--gray-light) !important; border: none !important; color: var(--black) !important; }
        .btn-success { background: var(--gray-light) !important; border: none !important; color: var(--green-success) !important; }


        /* Badges minimalistas */
        .badge-rol, .badge-estado {
            font-size: 0.75em;
            padding: 0.35em 0.65em;
            border-radius: 12px;
            font-weight: 500;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25em;
        }

        /* Badges de rol */
        .badge-admin { background: #F8D7DA !important; color: #721C24 !important; }
        .badge-supervisor { background: #D1ECF1 !important; color: #0C5460 !important; }
        .badge-usuario { background: #FFF3CD !important; color: #856404 !important; }
        
        /* Badges de estado */
        .badge-activo { background: #D4EDDA !important; color: #155724 !important; }
        .badge-inactivo { background: #F8D7DA !important; color: #721C24 !important; }
        .badge-bloqueado { background: #FFF3CD !important; color: #856404 !important; }

        /* Scrollbars personalizados */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #ecf0f1;
        }

        ::-webkit-scrollbar-thumb {
            background:  #c9c9c9ff;
            border-radius: 4px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .btn-sm { padding: 0.3rem 0.5rem; font-size: 0.75rem; }
            .stats-number { font-size: 2rem; }
        }
    </style>


    <script>
        // Personalización de Sweet Alert con colores RBL
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#2c3e50',
            iconColor: '#f1c40f',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Función global para mostrar alertas con estilo RBL
        function showRBLAlert(type, title, message) {
            Swal.fire({
                icon: type,
                title: title,
                text: message,
                confirmButtonColor: '#f1c40f',
                cancelButtonColor: '#2c3e50',
                background: '#ffffff',
                color: '#2c3e50',
                iconColor: type === 'success' ? '#f1c40f' : (type === 'error' ? '#e67e22' : '#f1c40f')
            });
        }

        // Función para toast con colores RBL
        function showRBLToast(type, message) {
            Toast.fire({
                icon: type,
                title: message
            });
        }
    </script>