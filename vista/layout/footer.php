<script src="../public/bootstrap5/js/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous">
    </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


    <script src="../public/app/publico/js/lib/jquery/jquery.min.js">
    </script>
    <script src="../public/app/publico/js/lib/tether/tether.min.js">
    </script>
    <script src="../public/app/publico/js/lib/bootstrap/bootstrap.min.js">
    </script>
    <script src="../public/app/publico/js/plugins.js">
    </script>

    <!-- datatables -->
    <script src="../public/app/publico/js/lib/datatables-net/datatables.min.js"></script>

    <!-- sweet alert -->
    <script src="../public/sweet/js/sweetalert2.js"></script>
    <script src="../public/sweet/js/sweet.js"></script>

    <!-- Estilos personalizados RBL para componentes -->
    <style>
        /* DataTables con colores RBL */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #f1c40f !important;
            border-radius: 5px !important;
            color: #2c3e50 !important;
            background-color: white !important;
        }

        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #e67e22 !important;
            box-shadow: 0 0 0 0.2rem rgba(241, 196, 15, 0.25) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%) !important;
            border: 1px solid #f1c40f !important;
            color: #2c3e50 !important;
            font-weight: 600 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(135deg, #e67e22 0%, #f1c40f 100%) !important;
            border: 1px solid #e67e22 !important;
            color: #2c3e50 !important;
        }

        .dataTables_wrapper .dataTables_info {
            color: #2c3e50 !important;
            font-weight: 500 !important;
        }

        /* Tabla con bordes RBL */
        #example thead th {
            background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%) !important;
            color: #2c3e50 !important;
            font-weight: 600 !important;
            border-bottom: 2px solid #e67e22 !important;
        }

        #example tbody tr:hover {
            background-color: rgba(241, 196, 15, 0.1) !important;
        }

        #example tbody tr.selected {
            background: linear-gradient(135deg, rgba(241, 196, 15, 0.2) 0%, rgba(230, 126, 34, 0.2) 100%) !important;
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

        /* Paneles lobipanel */
        .panel {
            border: 1px solid #f1c40f !important;
            border-radius: 8px !important;
        }

        .panel-heading {
            background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%) !important;
            color: #2c3e50 !important;
            font-weight: 600 !important;
        }

        /* Scrollbars personalizados */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #ecf0f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #e67e22 0%, #f1c40f 100%);
        }
    </style>

    <script>
        $(function() {
            $('#example').DataTable({
                select: {
                    //style: 'multi'
                },
                responsive: true,
                "language": {
                    "sProcessing": "Procesando...",
                    "sLengthMenu": "Mostrar _MENU_ registros",
                    "sZeroRecords": "No se encontraron resultados",
                    "sEmptyTable": "Ningún dato disponible en esta tabla =(",
                    "sInfo": "Registros del _START_ al _END_ de _TOTAL_ registros",
                    "sInfoEmpty": "Registros del 0 al 0 de 0 registros",
                    "sInfoFiltered": "-",
                    "sInfoPostFix": "",
                    "sSearch": "Buscar:",
                    "sUrl": "",
                    "sInfoThousands": ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst": "Primero",
                        "sLast": "Último",
                        "sNext": "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                    "buttons": {
                        "copy": "Copiar",
                        "colvis": "Visibilidad"
                    }
                }
            });
        });
    </script>

    <script type="text/javascript" src="../public/app/publico/js/lib/jqueryui/jquery-ui.min.js"></script>
    <script type="text/javascript" src="../public/app/publico/js/lib/lobipanel/lobipanel.min.js"></script>
    <script type="text/javascript" src="../public/app/publico/js/lib/match-height/jquery.matchHeight.min.js">
    </script>
    <script type="text/javascript" src="../public/loader/loader.js"></script>

    <script>
        $(document).ready(function() {

            $('.panel').lobiPanel({
                sortable: true
            });
            $('.panel').on('dragged.lobiPanel', function(ev, lobiPanel) {
                $('.dahsboard-column').matchHeight();
            });

            google.charts.load('current', {
                'packages': ['corechart']
            });
            google.charts.setOnLoadCallback(drawChart);

            function drawChart() {
                var dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', 'Day');
                dataTable.addColumn('number', 'Values');
                // A column for custom tooltip content
                dataTable.addColumn({
                    type: 'string',
                    role: 'tooltip',
                    'p': {
                        'html': true
                    }
                });
                dataTable.addRows([
                    ['LUN', 130, ' '],
                    ['MAR', 130, '130'],
                    ['MIE', 180, '180'],
                    ['JUE', 175, '175'],
                    ['VIE', 200, '200'],
                    ['SAB', 170, '170'],
                    ['DOM', 250, '250'],
                    ['LUN', 220, '220'],
                    ['MAR', 220, ' ']
                ]);

                var options = {
                    height: 314,
                    legend: 'none',
                    areaOpacity: 0.18,
                    axisTitlesPosition: 'out',
                    hAxis: {
                        title: '',
                        textStyle: {
                            color: '#2c3e50',
                            fontName: 'Roboto',
                            fontSize: 11,
                            bold: true,
                            italic: false
                        },
                        textPosition: 'out'
                    },
                    vAxis: {
                        minValue: 0,
                        textPosition: 'out',
                        textStyle: {
                            color: '#2c3e50',
                            fontName: 'Roboto',
                            fontSize: 11,
                            bold: true,
                            italic: false
                        },
                        baselineColor: '#f1c40f',
                        ticks: [0, 25, 50, 75, 100, 125, 150, 175, 200, 225, 250, 275, 300, 325, 350],
                        gridlines: {
                            color: '#e67e22',
                            count: 15
                        }
                    },
                    lineWidth: 3,
                    colors: ['#f1c40f'],
                    curveType: 'function',
                    pointSize: 6,
                    pointShapeType: 'circle',
                    pointFillColor: '#e67e22',
                    backgroundColor: {
                        fill: 'linear-gradient(135deg, rgba(241, 196, 15, 0.1) 0%, rgba(230, 126, 34, 0.1) 100%)',
                        strokeWidth: 0,
                    },
                    chartArea: {
                        left: 40,
                        top: 20,
                        width: '85%',
                        height: '80%'
                    },
                    fontSize: 11,
                    fontName: 'Roboto',
                    tooltip: {
                        trigger: 'selection',
                        isHtml: true,
                        textStyle: {
                            color: '#2c3e50',
                            fontSize: 12,
                            fontName: 'Roboto'
                        }
                    }
                };

                var chart = new google.visualization.AreaChart(document.getElementById('chart_div'));
                chart.draw(dataTable, options);
            }
            $(window).resize(function() {
                drawChart();
                setTimeout(function() {}, 1000);
            });
        });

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
    <script src="../public/app/publico/js/app.js">
    </script>

    <script src="../public/app/publico/js/lib/jquery-flex-label/jquery.flex.label.js"></script>

    <script type="application/javascript">
        (function($) {
            $(document).ready(function() {
                $('.fl-flex-label').flexLabel();
                
                // Aplicar colores RBL a elementos flex-label
                $('.fl-flex-label input, .fl-flex-label select, .fl-flex-label textarea').on('focus', function() {
                    $(this).css({
                        'border-color': '#f1c40f',
                        'box-shadow': '0 0 0 0.2rem rgba(241, 196, 15, 0.25)'
                    });
                }).on('blur', function() {
                    $(this).css({
                        'border-color': '',
                        'box-shadow': ''
                    });
                });
            });
        })(jQuery);
    </script>

    </body>

    </html>