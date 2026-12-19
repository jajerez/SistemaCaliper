<?php
    require_once __DIR__ . '/auth/security.php';
    require_once __DIR__ . '/seo/seo_helpers.php';
    require_once __DIR__ . '/analytics/schema.php';
    require_once __DIR__ . '/analytics/auth_analytics.php';
    iniciarSesionSegura();

    // Registra rastreos de Googlebot, Bingbot y bots IA (GPTBot, PerplexityBot) aunque no ejecuten JS
    registrarBotSiAplica((string) ($_SERVER['REQUEST_URI'] ?? '/'), 'es');

    $usuario = isset($_SESSION['username']) ? (string) $_SESSION['username'] : '';
    $esAdminAnalitica = false;
    if ($usuario !== '' && is_readable(__DIR__ . '/auth/db.php')) {
        require __DIR__ . '/auth/db.php';
        if (isset($conn) && $conn && empty($conn->connect_error)) {
            $esAdminAnalitica = esAdminAnalitica($conn);
            $conn->close();
        }
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#004600">
    <title>Calyper — Software de Inventarios Forestales de Bosques Nativos y Plantaciones | OpenFields</title>
    <meta name="description" content="Sistema Calyper de OpenFields SpA: valida y procesa inventarios forestales de plantaciones y bosques nativos multi-especie. Modelos DAP-Altura, Índice de Sitio, funciones de volumen y reportes Excel/PDF.">
    <meta name="keywords" content="software inventario forestal, forest inventory software, inventario florestal, modelos DAP altura, indice de sitio, ecuaciones de volumen, bosque nativo, plantaciones pino eucalipto, OpenFields Calyper">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="https://ahusa.cl/">
    <link rel="alternate" hreflang="es" href="https://ahusa.cl/software-inventario-forestal/">
    <link rel="alternate" hreflang="en" href="https://ahusa.cl/forest-inventory-software/">
    <link rel="alternate" hreflang="pt" href="https://ahusa.cl/software-inventario-florestal/">
    <link rel="alternate" hreflang="x-default" href="https://ahusa.cl/">

    <!-- Open Graph / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Sistema Calyper · OpenFields SpA">
    <meta property="og:locale" content="es_CL">
    <meta property="og:title" content="Sistema Calyper — Procesador de Inventarios Forestales | OpenFields">
    <meta property="og:description" content="Plataforma web de biometría e inventarios forestales (+2.000.000 ha procesadas). Validación Excel, modelos DAP-Altura, Índice de Sitio y reportes automáticos.">
    <meta property="og:url" content="https://ahusa.cl/">
    <meta property="og:image" content="https://ahusa.cl/imagenes/Bosque%20con%20logo%20Openfields.PNG">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Sistema Calyper — Forest Inventory Software | OpenFields">
    <meta name="twitter:description" content="Validate and process forest inventories for timber plantations and multi-species native forests online.">
    <meta name="twitter:image" content="https://ahusa.cl/imagenes/Bosque%20con%20logo%20Openfields.PNG">

<?php echo caliperRenderAnalyticsHeadTags(); ?>
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"SoftwareApplication","name":"Sistema Calyper — OpenFields","applicationCategory":"BusinessApplication","operatingSystem":"Web Browser","inLanguage":["es","en","pt"],"url":"https://ahusa.cl/","image":"https://ahusa.cl/imagenes/Bosque%20con%20logo%20Openfields.PNG","description":"Web platform for forest inventory validation, DBH-Height modeling, Site Index curves, timber volume calculation, and PDF/Excel forestry reports.","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"publisher":{"@type":"Organization","name":"OpenFields SpA","url":"https://ahusa.cl/","email":"contacto@ahusa.cl","sameAs":["https://www.linkedin.com/company/openfields"]}}</script>

    <!-- Favicon -->
    <link rel="icon" href="iconos/Caliper_valida.ico" type="image/x-icon">

    <!-- CSS Core -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    
    <!-- CSS Plugins -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.css"> 

    <!-- JavaScript Core -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles_caliper.css?v=<?php echo filemtime(__DIR__ . '/styles_caliper.css'); ?>">
    <?php if (isset($_SESSION['username'])) : ?>
    <!-- Tema Modular OpenFields Moderno (cargado solo para usuarios autenticados) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="themes/openfields-modern.css?v=<?php echo filemtime(__DIR__ . '/themes/openfields-modern.css'); ?>">
    <?php endif; ?>

   <!-- JavaScript Plugins -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.6.0/dist/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjs/9.4.4/math.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.1.2/es5/tex-mml-chtml.js" async></script>
    <!--publicidad google addsense -->

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1437992867879137"
     crossorigin="anonymous"></script>

    <!-- Custom Events -->
    <script src="calyper_eventos.js?v=<?php echo filemtime(__DIR__ . '/calyper_eventos.js'); ?>"></script>
</head>

<body>
    <!-- *************** Barra de navegación superior del sistema navbar-dark bg-success ****************************** -->
    <div class="row caliper-header-row"> <!-- En cabezado del Sistema Caliper 2.0 -->
        <div class="col-md-1 caliper-header-spacer">
        </div>
        <div class="col-md-12">
            <nav class="navbar navbar-expand-md navbar-dark caliper-navbar" aria-label="Menú principal">
                <!-- Barra de Navegación superior del MENU Calyper -->
                <img src="imagenes/logo-transparente_2.png" class="float-start caliper-navbar-logo" alt="Logo Calyper"> <!-- Logo del encabezado -->
                <span id="mobileActiveSectionLabel" class="mobile-section-label">Procesa Inventario</span>
                <button id="mobileMenuToggle" class="navbar-toggler" type="button"
                    aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Abrir menú de navegación">
                    <span class="mobile-hamburger-icon" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                    <span class="mobile-menu-btn-label">Menú</span>
                </button>
                <div id="mobileNavBackdrop" class="mobile-nav-backdrop" aria-hidden="true"></div>
                <div class="collapse navbar-collapse" id="navbarNavDropdown" role="dialog" aria-modal="true" aria-label="Menú de navegación Calyper">
                    <div class="mobile-drawer-header">
                        <div class="mobile-drawer-brand">
                            <span class="mobile-drawer-title">Menú Calyper</span>
                            <?php if (isset($_SESSION['username'])) : ?>
                                <span class="mobile-drawer-user"><i class="fas fa-user-circle" aria-hidden="true"></i> <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php else : ?>
                                <span class="mobile-drawer-user mobile-drawer-guest"><i class="fas fa-compass" aria-hidden="true"></i> Modo invitado</span>
                            <?php endif; ?>
                        </div>
                        <button type="button" id="mobileMenuClose" class="mobile-drawer-close" aria-label="Cerrar menú">&times;</button>
                    </div>
                    <!--Opciones del menú-->
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link mobile-tab-active" href="#" data-tab="tab1" aria-current="page" onclick="openTab('tab1'); return false;"><i class="fas fa-tree mobile-nav-icon" aria-hidden="true"></i>Procesa Inventario</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-tab="tab9" onclick="openTab('tab9'); return false;"><i class="fas fa-file-alt mobile-nav-icon" aria-hidden="true"></i>Entrega de Resultados</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-tab="tab2" onclick="openTab('tab2'); return false;"><i class="fas fa-ruler-vertical mobile-nav-icon" aria-hidden="true"></i>Modelos de Altura</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-tab="tab3" onclick="openTab('tab3'); return false;"><i class="fas fa-chart-line mobile-nav-icon" aria-hidden="true"></i>Modelo de sitio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-tab="tab5" onclick="openTab('tab5'); return false;"><i class="fas fa-cut mobile-nav-icon" aria-hidden="true"></i>Esquema Trozado</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-tab="tab6" onclick="openTab('tab6'); return false;"><i class="fas fa-wave-square mobile-nav-icon" aria-hidden="true"></i>Modelos de Ahusamiento</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-tab="tab7" onclick="openTab('tab7'); return false;"><i class="fas fa-info-circle mobile-nav-icon" aria-hidden="true"></i>Acerca de Calyper</a>
                        </li>
                        <?php if ($esAdminAnalitica) : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-tab="tab10" onclick="openTab('tab10'); return false;"><i class="fas fa-chart-bar mobile-nav-icon" aria-hidden="true"></i>Analítica Tráfico</a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown caliper-auth-item">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-lock mobile-nav-icon" aria-hidden="true"></i>Autenticación
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <?php
								if (!isset($_SESSION['username'])) {
									echo "<li><a class='dropdown-item' href='auth/register.php'><i class='fas fa-user-plus mobile-nav-icon' aria-hidden='true'></i>Registrarse</a></li>";
									echo "<li><a class='dropdown-item' href='auth/login.php'><i class='fas fa-sign-in-alt mobile-nav-icon' aria-hidden='true'></i>Log In</a></li>";
								} else {
									echo "<li><a class='dropdown-item' href='#' data-of-theme-toggle><i class='fas fa-magic mobile-nav-icon' aria-hidden='true'></i><span>Vista Moderna</span></a></li>";
									echo "<li><hr class='dropdown-divider'></li>";
									echo "<li><a class='dropdown-item' href='auth/logout.php'><i class='fas fa-sign-out-alt mobile-nav-icon' aria-hidden='true'></i>Salir</a></li>";
								}
								?>

                            </ul>
                        </li>
                        <?php if (isset($_SESSION['username'])) : ?>
                        <li class="nav-item d-flex align-items-center">
                            <button type="button" id="ofThemeToggleBtn" class="of-theme-toggle-btn" data-of-theme-toggle aria-pressed="false" title="Activar diseño moderno OpenFields">
                                <i class="fas fa-magic" aria-hidden="true"></i>
                                <span>Vista Moderna</span>
                            </button>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <!--FIN Opciones del menú-->
            </nav> <!-- FIN Barra de Navegación superior del MENU Calyper -->
            <!-- Barra superior de acceso rápido deslizable exclusiva para celular (oculta en escritorio) -->
            <div id="mobileTopTabsWrap" class="mobile-top-tabs-wrap">
                <nav id="mobileTopTabs" class="mobile-top-tabs" aria-label="Acceso rápido a secciones">
                    <button type="button" class="mobile-top-tab mobile-tab-active" data-tab="tab1" aria-current="page" onclick="openTab('tab1')">
                        <i class="fas fa-tree" aria-hidden="true"></i>
                        <span>Inventario</span>
                    </button>
                    <button type="button" class="mobile-top-tab" data-tab="tab9" onclick="openTab('tab9')">
                        <i class="fas fa-file-alt" aria-hidden="true"></i>
                        <span>Resultados</span>
                    </button>
                    <button type="button" class="mobile-top-tab" data-tab="tab2" onclick="openTab('tab2')">
                        <i class="fas fa-ruler-vertical" aria-hidden="true"></i>
                        <span>Altura</span>
                    </button>
                    <button type="button" class="mobile-top-tab" data-tab="tab3" onclick="openTab('tab3')">
                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                        <span>Sitio</span>
                    </button>
                    <button type="button" class="mobile-top-tab" data-tab="tab5" onclick="openTab('tab5')">
                        <i class="fas fa-cut" aria-hidden="true"></i>
                        <span>Trozado</span>
                    </button>
                    <button type="button" class="mobile-top-tab" data-tab="tab6" onclick="openTab('tab6')">
                        <i class="fas fa-wave-square" aria-hidden="true"></i>
                        <span>Ahusamiento</span>
                    </button>
                    <button type="button" class="mobile-top-tab" data-tab="tab7" onclick="openTab('tab7')">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <span>Acerca de</span>
                    </button>
                    <?php if ($esAdminAnalitica) : ?>
                    <button type="button" class="mobile-top-tab" data-tab="tab10" onclick="openTab('tab10')">
                        <i class="fas fa-chart-bar" aria-hidden="true"></i>
                        <span>Analítica</span>
                    </button>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </div> <!-- FIN En cabezado del Sistema Caliper 2.0 -->

    <!-- *************** Caja contenedora de la gestión del número del proceso **************************************** -->
    <div class="container mt-2 mb-1 custom-container caliper-process-bar"> <!-- Sección de gestión del número del proceso -->
        <div class="row caliper-process-row">
            <?php
                if (isset($_SESSION['username'])) {
                    $username = $_SESSION['username'];
                    echo "<div class='col-md-8 caliper-process-title'><label for='Encabezado'><h5>Sistema de Validación y Procesamiento de Inventarios Forestales:</h5></label></div> ";
                } else {
                    echo "<div class='col-md-8 caliper-process-title'><label for='Encabezado'><h5>Sistema de Validación y Procesamiento de Inventarios Forestales:</h5></label></div> ";
                    $numero_proceso = date('YmdHis'); // Genera el número de proceso basado en fecha y hora actual
                }
			?>

            <?php
                if (isset($_SESSION['username'])) {
                    echo "<div class='col-md-1 caliper-process-label'><h5>Usuario : </h5></div>";
                    echo "<div class='col-md-2 caliper-process-input'><input type='text' id='numero_proceso_display' class='form-control' value='$username' readonly></div>";
                } else {
                    echo "<div class='col-md-1 caliper-process-label'><h5>Proceso</h5></div>";
                    echo "<div class='col-md-2 caliper-process-input'><input type='text' id='numero_proceso_display' class='form-control' value='$numero_proceso' readonly></div>";
                }
			?>

            <div class="col-md-1 caliper-process-copy" style="text-align: center;">
                <?php
                    if (isset($_SESSION['username'])) {
                        echo "<span onclick=\"copyToClipboard('$username')\" class='input-group-addon'><i class='fas fa-clipboard-check'></i></span>";
                    } else {
                        echo "<span onclick=\"copyToClipboard('$numero_proceso')\" class='input-group-addon'><i class='fas fa-clipboard-check' style= 'cursor: pointer; font-size: 35px; color: #d4ac0d;'></i></span>";
                    }
				?>
            </div>
        </div>
    </div> <!-- FIN Sección de gestión del número del proceso -->

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            alert("¡Texto copiado al portapapeles!");
        }
    </script>

    <form id="miFormulario">
        <!-- 1111111111111111111111111111111111111111111111111111111111111111111111111111111111111111111111111111111111 -->
        <div class="container">
            <!-- tab1.- Contenedor Pestaña de Parámetros de Ejecución -->
            <div id="tab1" class="content"> <!-- Contenido de la sección de parámetros ****************-->
                <div class="row"> <!-- Sección 1.- Parámetros del proceso a todo el ancho -->
                    <div class="col-md-12">
                        <?php if (isset($_SESSION['username'])) : ?>
                            <label for="nombre_inventario">
                                <h5>1.- Parámetros que identificarán este proceso. </h5>
                            </label>
                        <?php else : ?>
                            <label for="nombre_inventario">
                                <h5>- Identificación de este proceso N° </h5>
                            </label>
                            <label>
                                <h5><?php echo $numero_proceso; ?></h5>
                            </label>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label for="nombre_inventario"><b>Nombre del Inventario:</b></label>
                    </div>
                    <div class="col-md-7">
                        <input type="text" id="nombre_inventario" name="nombre_inventario" class="form-control"
                            maxlength="90" placeholder="(*)Obligatorio" required>
                    </div>
                    <div class="col-md-1" style="overflow: hidden; text-align: right;">
                        <label for="fecha"><b>Fecha:&nbsp&nbsp</b></label>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group date" id="datetimepicker1">
                            <input id="fechainventario" type="text" class="form-control" readonly>
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar">
                                </span>
                            </span>
                        </div>
                    </div>
                    <!-- Separador--> <hr style="border: 1px solid white; margin: 10px 0;"> 

                    <div class="col-md-2" >
                        <label for="especie"><b>Especie(s):</b></label>
                    </div>
                    <div class="col-md-3">
                        <input type="text" id="especie" name="especie" class="form-control" maxlength="40"
                            placeholder=" ">
                    </div>
                    <div class="col-md-2" style="overflow: hidden; text-align: right;">
                        <label for="observaciónes"><b>Observaciones:&nbsp&nbsp</b></label>
                    </div>
                    <div class="col-md-5">
                        <input type="text" id="observaciones" name="observaciones" class="form-control" maxlength="90"
                            placeholder="(90 caracteres max. )">
                    </div>
                    <!-- Separador--><hr style="border: 1px solid #ccc; margin: 10px 0;">

                    <div class="col-md-6">
                        <h5> - Modelo de estimación de alturas</h5>
                    </div>
                    <div class="col-md-6 d-flex flex-column caliper-nota-box" style="height: 27px;" >
                        <p class="mt-auto mb-0" style="font-size: 12px;"> Nota: Para mayor detalle, consulte la opción <a href="#" id="linkTab2" style="text-decoration: underline; color: blue;">Modelos de Altura</a> del menu. </p>
                        <script>
                            document.getElementById("linkTab2").addEventListener("click", function (e) {
                                e.preventDefault(); // Evita el comportamiento predeterminado del enlace
                                openTab("tab2"); // Reemplaza con tu función para cambiar a la tab
                            });
                        </script>
                    </div>

                    <div class="col-md-6">
                        <label for="modallab">
                            <b>&nbsp&nbsp Seleccione el tipo de modelo con el cual se estimarán las alturas no medidas:</b>
                        </label>
                    </div>
                    <div class="col-md-6"style="overflow: hidden; text-align: right;">
                        <label id="modeloalturasel2" style="display: none;"></label>
                        <select id="modeloalturaseleciona" name="modeloalturaseleciona" class="form-control"
                            onchange="sincronizarModeloAltura()">
                            <option value="1">1 - Modelo Lineal: H=a+b*DAP (Calcula todas las alturas incluyendo las
                                medidas)</option>
                            <option value="2">2 - Modelo Exponencial: H = a*EXP(-0.05*DAP) (Calcula todas las alturas
                                incluyendo las medidas)</option>
                            <option value="3">3 - Modelo Logarítmico: H=a + b*In(DAP) (Calcula todas las alturas
                                incluyendo las medidas)</option>
                            <option value="4">4 - Elije la mejor correlación entre los modelos (1), (2) y (3)</option>
                            <option value="5">5 - Modelo Lineal: H=a+b*DAP (Calcula solo las alturas no medidas)
                            </option>
                            <option value="6">6 - Modelo Exponencial: H =a + b*EXP(-0.05*DAP) (Calcula solo las alturas
                                no medidas)</option>
                            <option value="7">7 - Modelo Logarítmico: H=a + b*In(DAP) (Calcula solo las alturas no
                                medidas)</option>
                            <option value="8" selected>8 - Elije la mejor correlación entre los modelos (5), (6) y (7)
                            </option>
                            <option value="9">9 - Parcelas Permamentes: No hay calculo de alturas. (Asume el 100% de las
                                alturas medidas) </option>
                            <!-- Agrega más opciónes según sea necesario -->
                        </select>
                    </div>
                </div> <!-- FIN Sección 1.- -->
                <!-- Separador--><hr style="border: 1px solid #ccc; margin: 10px 0;">


                <!-- Sección -Rangos y opciónes de validación  ************** -->
                <div class="row">
                    <!-- Sección 2,. Seleccion de rangos de validación. Es separada en dos columnas -->
                    <div class="col-md-6 caliper-rangos-section">
                        <!-- Columna izquierda - Rangos de Validación (DAP, H, Esbeltez) -->
                        <div class="row caliper-rango-header" style="display: flex; align-items: flex-end">
                            <div class="col-md-5">
                                <h5> - Rangos Validación</h5>
                            </div>
                            <div class="col-md-1 caliper-rango-spacer"></div>
                            <div class="col-md-2"><b>
                                    <center>Min&gt;</center>
                                </b></div>
                            <div class="col-md-2"><b>
                                    <center>Max&lt;</center>
                                </b></div>
                        </div>

                        <div class="row caliper-rango-row">
                            <!--Fila Rangos DAP-->
                            <div class="col-md-4">
                                <label>DAP (cm)</label>
                            </div>
                            <div class="col-md-2 caliper-rango-spacer"></div>
                            <div class="col-md-2">
                                <input type="number" id="dapmin" name="dapmin" class="form-control" value="10">
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="dapmax" name="dapmax" class="form-control" value="60">
                            </div>
                        </div>

                        <div class="row caliper-rango-row">
                            <!--Fila Rangos Aturas-->
                            <div class="col-md-4">
                                <label>Altura (m)</label>
                            </div>
                            <div class="col-md-2 caliper-rango-spacer"></div>
                            <div class="col-md-2">
                                <input type="number" id="altmin" name="altmin" class="form-control" value="0">
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="altmax" name="altmax" class="form-control" value="30">
                            </div>
                        </div>

                        <div class="row caliper-rango-row">
                            <!--Fila Rangos Altura de Poda-->
                            <div class="col-md-4">
                                <label>Altura poda (m)</label>
                            </div>

                            <div class="col-md-2 caliper-rango-spacer"></div>
                            <div class="col-md-2">
                                <input type="number" id="altpodmi" name="altpodmi" class="form-control" value="0">
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="altpodmax" name="altpodmax" class="form-control" value="6">
                            </div>
                        </div>

                        <div class="row caliper-rango-row">
                            <!--Fila Rangos Porcentajes de Altura de Poda-->
                            <div class="col-md-4">
                                <label>% Altura de poda</label>
                            </div>
                            <div class="col-md-2 caliper-rango-spacer"></div>
                            <div class="col-md-2">
                                <input type="number" id="porpodamin" name="porpodamin" class="form-control" value="0">
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="porpodmax" name="porpodmax" class="form-control" value="50">
                            </div>
                        </div>

                        <div class="row caliper-rango-row">
                            <!--Fila Rangos coeficiente de esbeltez-->
                            <div class="col-md-4">
                                <label>Coef. Esbeltez (H/DAP)</label>
                            </div>
                            <div class="col-md-2 caliper-rango-spacer"></div>
                            <div class="col-md-2">
                                <input type="number" id="coefmin" name="coefmin" class="form-control" value="0.70">
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="coefmax" name="coefmax" class="form-control" value="1.4">
                            </div>
                        </div>
                    </div> <!-- FIN Columna izquierda -->

                    <!-- *************** Sección 3 y 4, Gráficos y guardado de parámetros  ************** -->
                    <div class="col-md-6 caliper-graficos-section">
                        <!-- Columna derecha - Seleccion Gráficos y modelo de Sitio-->
                        <div class="row caliper-graficos-header" style="display: flex; align-items: flex-end">
                            <!--Fila título de función de Sitio-->
                            <div class="col-md-8">
                                <h5>- Gráficos a generar.</h5>
                            </div>
                            <div class="col-md-4 caliper-graficos-dibujar">
                                <h5>Dibujar</h5>
                            </div>
                        </div>
                        <div class="row caliper-grafico-row">
                            <!--Fila Graficos Dap/H por rodal-->
                            <div class="col-md-8">
                                <p>(1) Modelos Regresiones DAP-Altura por Rodal</p>
                            </div>
                            <div class="col-md-4 caliper-radio-group">
                                <label for="si1">Sí</label>
                                <input type="radio" id="si1" name="opcion1" value="1" checked>
                                <label for="no1">No</label>
                                <input type="radio" id="no1" name="opcion1" value="0">
                            </div>
                        </div>
                        <div class="row caliper-grafico-row">
                            <!--Fila Graficos de Estadigrafos-->
                            <div class="col-md-8">
                                <p>(2) Estadigrafos</p>
                            </div>
                            <div class="col-md-4 caliper-radio-group">
                                <label for="si2">Sí</label>
                                <input type="radio" id="si2" name="opcion2" value="1" checked>
                                <label for="no2">No</label>
                                <input type="radio" id="no2" name="opcion2" value="0">
                            </div>
                        </div>

                        <div class="row caliper-grafico-row">
                            <!--Fila Graficos Dap/H por Parcela-->
                            <div class="col-md-8">
                                <p>(3) Relación DAP-Altura por parcela</p>
                            </div>
                            <div class="col-md-4 caliper-radio-group">
                                <label for="si3">Sí</label>
                                <input type="radio" id="si3" name="opcion3" value="1">
                                <label for="no3">No</label>
                                <input type="radio" id="no3" name="opcion3" value="0" checked>
                            </div>
                        </div>

                        <!-- Acordeón de guardado y rescate de parametros del proceso ******************** -->
                        <div class="row" style="display: flex; align-items: flex-end">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                            aria-expanded="false" aria-controls="collapseOne">
                                            <b>- Guardar parámetros ítems 1, 2 y 3 (Opcional):</b>
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="col-md-12">
                                                <label for="nombre_inventario">- Graba parámetros al PC para una próxima
                                                    sesión (opciónal): </label>
                                            </div>
                                            <div class="col-md-12">
                                                <button id="grabaConfig" class="btn btn-success">Graba
                                                    configuración</button>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="nombre_inventario">- Recupera configuración parámetros
                                                    guardados en mi equipo (*.calconfig): </label>
                                            </div>
                                            <div class="col-md-12">
                                                <input type="file" class="form-control" id="fileInputconfig"
                                                    aria-describedby="inputGroupFileAddon04" aria-label="Upload"
                                                    accept=".calconfig">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- FIN guardado de parámetros -->
                    </div> <!-- FIN Columna Derecha -->
                </div> <!-- FIN Sección Rangos y opciónes de validación -->
                <!-- Separador--><hr style="border: 1px solid #ccc; margin: 10px 0;">

                <!-- Sección - Selección de archivos del inventario y funciones de volumen ******************** -->
                <div class="row mt-4">
                    <div class="container">
                        <div class="row">
                                <style>
                                    /* Ocultar el input original */
                                    .hidden-file-input {
                                        display: none;
                                    }

                                    /* Contenedor Flexbox */
                                    .file-input-container {
                                        display: flex; /* Usa Flexbox */
                                        align-items: center; /* Alinea verticalmente al centro */
                                        gap: 10px; /* Espacio entre el botón y la caja del nombre */
                                    }

                                    /* Botón personalizado */
                                    .custom-file-label {
                                        background-color: darkgreen;
                                        color: white;
                                        border: 1px solid darkgreen;
                                        padding: 8px 12px;
                                        border-radius: 4px;
                                        cursor: pointer;
                                        text-align: center;
                                        font-size: 14px;
                                        white-space: nowrap;
                                    }

                                    .custom-file-label:hover {
                                        background-color: #065f00;
                                    }

                                    /* Caja del nombre del archivo */
                                    .file-name-display {
                                        border: 1px solid #ced4da;
                                        padding: 8px 12px;
                                        border-radius: 4px;
                                        background-color: #f8f9fa;
                                        color: #495057;
                                        font-size: 14px;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis; /* Trunca el texto si es muy largo */
                                        flex: 1; /* Ocupará el espacio disponible si es necesario */
                                    }
                                </style>

                            <div class="col-md-6">  <!-- Ärea de la ventana para el seleccionador del archivo de Inventario-->
                                <label>
                                    <h5>- Seleccionar el archivo Excel que contiene el inventario</h5>
                                </label>

                                <!-- Contenedor Flexbox para el archivo de Inventario-->
                                <div class="file-input-container">
                                    <!-- Input oculto -->
                                    <input type="file" class="hidden-file-input" name="archivoparcelas" id="archivoparcelas" accept=".xlsx">

                                    <!-- Botón personalizado -->
                                    <label for="archivoparcelas" class="custom-file-label">
                                        Seleccionar Inventario
                                    </label>

                                    <!-- Área para mostrar el nombre del archivo -->
                                    <span id="file-name-parcelas" class="file-name-display">Buscar y seleccionar Planilla del Inventario desde su disco</span>
                                </div>

                                <script> // Captura el input y el área donde se mostrará el nombre del archivo de inventario
                                    const fileInputParcelas = document.getElementById("archivoparcelas");
                                    const fileNameDisplayParcelas = document.getElementById("file-name-parcelas");
                                    // Event listener para mostrar el nombre del archivo seleccionado
                                    fileInputParcelas.addEventListener("change", function () {
                                        if (fileInputParcelas.files.length > 0) {
                                            fileNameDisplayParcelas.textContent = fileInputParcelas.files[0].name;
                                        } else {
                                            fileNameDisplayParcelas.textContent = "No se ha seleccionado ningún archivo";
                                        }
                                    });
                                </script>
                            </div>

                            <div class="col-md-6"> <!-- Ärea de la ventana para el seleccionador del archivo de volumen-->
                                <label>
                                    <h5>- Seleccionar el archivo Excel, "Modelos-Volumen.xlsx"</h5>
                                </label>

                                <!-- Contenedor Flexbox para el archivo de volumen-->
                                <div class="file-input-container">
                                    <!-- Input oculto -->
                                    <input type="file" class="hidden-file-input" name="archivovolumen" id="archivovolumen" accept=".xlsx">
                                    <!-- Botón personalizado -->
                                    <label for="archivovolumen" class="custom-file-label">
                                        Seleccionar Funciones
                                    </label>
                                    <!-- Área para mostrar el nombre del archivo -->
                                    <span id="file-name-volumen" class="file-name-display">Buscar y seleccionar planilla Modelos-Volumen.xlsx</span>
                                </div>

                                <script> // Captura el input y el área donde se mostrará el nombre del archivo de volumen
                                    const fileInputVolumen = document.getElementById("archivovolumen");
                                    const fileNameDisplayVolumen = document.getElementById("file-name-volumen");

                                    // Event listener para mostrar el nombre del archivo seleccionado
                                    fileInputVolumen.addEventListener("change", function () {
                                        if (fileInputVolumen.files.length > 0) {
                                            const selectedFile = fileInputVolumen.files[0];
                                            const allowedFileName = "Modelos-Volumen.xlsx";
                                            // Validar el nombre del archivo
                                            if (selectedFile.name === allowedFileName) {
                                                fileNameDisplayVolumen.textContent = selectedFile.name; // Mostrar nombre del archivo
                                            } else {
                                                // Mostrar mensaje de error y limpiar el input
                                                alert("Error: Solo se permite seleccionar el archivo 'Modelos-Volumen.xlsx'.");
                                                fileInputVolumen.value = ""; // Limpiar input file
                                                fileNameDisplayVolumen.textContent = "Archivo equivocado... Buscar Modelos-Volumen.xls nuevamente";
                                            }
                                        } else {
                                            fileNameDisplayVolumen.textContent = "No se ha seleccionado ningún archivo... Intentar nuevamente";
                                        }    
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                    <script>
                    function validarArchivo(input) {
                        const archivo = input.files[0];
                        if (archivo.name !== 'Modelos-Volumen.xlsx') {
                            alert(
                                'Atención, Solo puede seleccionar el archivo "Modelos-Volumen.xlsx", que contiene las Funciones de Volumen asociadas a cada una de las especies de este inventario. ');
                            input.value = ''; // Limpia la selección
                        }
                    }
                    </script>
                </div> <!-- FIN Sección Sube Archivos -->

                <!-- Calcula el numero del proceso, salvo que un usuario esté logeado, en cuyo caso guarda el nombre de este.-->
                <div class="col-md-6">
                    <?php if (isset($_SESSION['username'])) : ?>
                        <input type="hidden" id="numero_proceso" name="numero_proceso"
                            value="<?php echo $_SESSION['username']; ?>">
                    <?php else : ?>
                        <input type="hidden" id="numero_proceso" name="numero_proceso"
                            value="<?php echo $numero_proceso; ?>">
                    <?php endif; ?>
                </div> <!-- FIN Cálculo del Número Proceso/Usuario -->
                <!-- Separador--><hr style="border: 1px solid #ccc; margin: 10px 0;">

                <!-- Contenido de la sección -Botones de lanzamiento y resultados del proceso  ****************-->
                <div class="row caliper-actions-row">
                    <div class="col-md-6" style="overflow: hidden;">
                        <label class="caliper-dash-label">
                            <h5>- </h5>
                        </label>
                        <button id="procesarBtn" class="btn custom-btn"
                            onclick="enviarFormulario(); return false;" disabled>
                            Subir Inventario, Funciones de Volumen y Ejecutar el Procesador
                        </button>
                    </div>   
                    <div class="col-md-4" style="overflow: hidden;">
                        <button id="resultaBtn" class="btn custom-btn" >Entrega Resultados
                        </button>
                    </div>  
                    <div class="col-md-2 caliper-actions-logo" style="overflow: hidden; text-align: right;">
                        <img src="imagenes/logo-transparente_2.png" alt="Descripción de la imagen0"
                            style="max-width: 50%; height: auto;">
                    </div>
                </div> <!-- FIN Sección Botones -->
            </div> <!-- Fin del tab1-->    
        </div> <!-- Fin del contenedor de parametros de ejecución-->

        <!-- 2222222222222222222222222222222222222222222222222222222222222222222222222222222222222222222222222222222222 -->
        <div class="container">
            <!-- tab2.- CONTENEDOR DE MODELOS DE ALTURA -->
            <div id="tab2" class="content">
                <!-- Contenido de la pestaña tab2 -->
                <h3><b>Modelos de estimación de Altura (H).</b></h3>


                <div class="row">
                    <!-- Primer Bloque para sleccionar el modelo de altura -->
                    <div class="col-md-4">
                        <label for="Modeloaltura">
                            <h6><b>- Selección del Modelo de Estimación de Altura ==> </b></h6>
                        </label>
                    </div>
                    <div class="col-md-8">
                        <select id="Modeloaltura" name="Modeloaltura" class="form-control"
                            onchange="sincronizarModeloAltura2()">
                            <option value="1">1 - Modelo Lineal: H= a + b * DAP - (Estima todas las alturas incluyendo
                                las medidas) </option>
                            <option value="2">2 - Modelo Exponencial: H = a * EXP(-0.05 * DAP) - (Estima todas las
                                alturas incluyendo las medidas) </option>
                            <option value="3">3 - Modelo Logarítmico: H= a + b * In(DAP) - (Estima todas las alturas
                                incluyendo las medidas)</option>
                            <option value="4">4 - Elije la mejor correlación entre los modelos (1), (2) y (3) - (Estima
                                todas las alturas)</option>
                            <option value="5">5 - Modelo Lineal: H= a + b * DAP - (Estima solo alturas no medidas)
                            </option>
                            <option value="6">6 - Modelo Exponencial: H = a + b * EXP(-0.05 * DAP) - (Estima solo
                                alturas no medidas)</option>
                            <option value="7">7 - Modelo Logarítmico: H = a + b * In(DAP) - (Estima solo alturas no
                                medidas)</option>
                            <option value="8" selected>8 - Elije la mejor correlación entre los modelos (5), (6) y (7) -
                                (Solo alturas no medidas) </option>
                            <option value="9">9 - Parcelas Permamentes: No hay estimación de alturas. (Asume el 100% de
                                las alturas medidas)</option>
                            <!-- Agrega más opciónes según sea necesario -->
                        </select>
                    </div>
                </div>
                <div class="row">
                <div class="col-md-6 d-flex flex-column caliper-nota-box" style="height: 27px;" >
                        <p class="mt-auto mb-0" style="font-size: 12px;"> Volver a la página <a href="#" id="linkTab1" style="text-decoration: underline; color: blue;">Procesa Inventario</a>. </p>
                        <script>
                            document.getElementById("linkTab1").addEventListener("click", function (e) {
                                e.preventDefault(); // Evita el comportamiento predeterminado del enlace
                                openTab("tab1"); // Reemplaza con tu función para cambiar a la tab
                            });
                        </script>
                    </div>
                </div>

                <!-- ~~~~~~~~~~~ Acordeon ~~~~~~~~~~~ -->
                <div class="row">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    Modelos Implementados para ajustar los Modelos de Altura
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="col-md-6" style="overflow: hidden;">
                                        <img src="imagenes/H_Modelo.png" alt="Descripción de la imagen"
                                            style="max-width: 100%; height: auto;">
                                        <!--<label for="modallab"> - Modelo de Altura selecciónado:</label>
										<label id="modeloalturasel"></label>-->
                                    </div>

                                    <!-- 									<div class="row">
											<div class="col-md-3">
												<label for="modallab"> -  Modelo de Altura selecciónado:</label>
											</div>
											<div class="col-md-3">
												<label id="modeloalturasel" ></label>
											</div>
										</div>
									-->
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Tipos de Gráficos Según el Modelo de Altura.
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="col-md-12">
                                        <label for="Linea en blanco"> </label>
                                    </div>
                                    <div class="col-md-12" style="overflow: hidden;">
                                        <img src="imagenes/Graficos Segun Modelo.png" alt="Descripción de la imagen1"
                                            style="max-width: 100%; height: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Explicación de los modelos de estimación de altura implementados en este sistema
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="col-md-12">
                                        <label for="Linea_en_Blanco"> </label>
                                    </div>
                                    <div class="col-md-1">
                                        <label for="Margen1"> </label>
                                    </div>
                                    <div class="col-md-10" style="overflow: hidden;">
                                        <img src="imagenes/Texto Modelos DAP-H.png" alt="Descripción de la imagen2"
                                            style="max-width: 100%; height: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Gráficos de ejemplos de correlaciones <b>&nbsp;DAP/Altura por Rodal&nbsp;</b>
                                    generados por este Sistema.
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="col-md-12">
                                        <label for="Linea_en_Blanco"> </label>
                                    </div>
                                    <div class="col-md-1">
                                        <label for="Margen2"> </label>
                                    </div>
                                    <div class="col-md-10" style="overflow: hidden;">
                                        <img src="imagenes/DAP ALTURA por Rodal.png" alt="Descripción de la imagen2"
                                            style="max-width: 100%; height: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- Fin del contenedor de modelos de altura-->

        <!-- 3333333333333333333333333333333333333333333333333333333333333333333333333333333333333333333333333333333333 -->
        <div class="container">
            <!-- tab3.- Contenido de la Pestaña tab3 Modelos de Sitio -->
            <div id="tab3" class="content">
                <!-- Contenido de la pestaña tab3 -->
                <h4><b>Calculadora de funciones de Índice de Sitio</b></h4>
                <p>- Permite escribir la fórmula de una función de Sitio para una especie y localidad determinada, para
                    luego calcularla, validarla y graficarla.</p>
                <p>- Si el resultado es correcto, esta función podrá ser usada en el cálculo del sitio para cada rodal.
                </p>

                <div class="row">
                    <!-- Encabezado de modelo de sitio -->
                    <div class="col-md-12">
                        <h5>Escribir Modelo de Sitio a evaluar</h5>
                    </div>
                </div>

                <div class="row">
                    <!-- Textos de Identificación del Modelo de Sitio -->
                    <div class="col-md-4">
                        <label for="Especie">Especie aplicable a esta función de Sitio:</label>
                    </div>
                    <div class="col-md-8">
                        <input type="text" id="Txt_Especie" name="especieIS" class="form-control" maxlength="90"
                            placeholder="Escribir especie de este modelo (Obligatorio)" required>
                    </div>
                    <div class="col-md-4">
                        <label for="Especie">Localidad aplicable a esta función de Sitio:</label>
                    </div>
                    <div class="col-md-8">
                        <input type="text" id="Txt_Localidad" name="localidadIS" class="form-control" maxlength="90"
                            placeholder="Escribir localidad donde esta función e aplica" required>
                    </div>
                    <div class="col-md-4">
                        <label for="Especie">Fuente de origen y/o Autores de esta función (*):</label>
                    </div>
                    <div class="col-md-8">
                        <input type="text" id="Txt_fuente" name="fuenteIS" class="form-control" maxlength="90"
                            placeholder="Declarar la fuente de origen de esta función (Obligatorio)" required>
                    </div>
                </div>

                <div class="row caliper-formula-row">
                    <!-- Area de escritura de Calculadora del Modelo de Sitio -->
                    <div class="col-md-6">
                        <label for="Escribe_Formula">
                            <b>Escriba la función de Sitio acá:</b>
                        </label>
                    </div>
                    <div class="col-md-4">
                        <label for="Escribe_Formula">
                            <b>Función de Altura correspondiente:</b>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <textarea id="modeloEditable" rows="4" class="form-control"
                            placeholder="Ingrese el modelo de sitio aquí...">34.28*(1-(1-(H/34.28)^(1/1.74))^(Ec/Edad))^1.74</textarea>
                    </div>
                    <div class="col-md-6">
                        <textarea id="modeloaltura" rows="4" class="form-control"
                            placeholder="Ingrese el modelo de sitio aquí..."
                            disabled>34.28*(1-(1-(S/34.28)^(1/1.74))^(Edad/Ec))^1.74</textarea>
                    </div>
                </div>

                <div class="row calculator-buttons">
                    <!-- Botones de Calculadora del Modelo de Sitio -->
                    <p>- Donde:
                        <b> Edad:</b> Edad (años).
                        <b>H:</b> Altura (metros).
                        <b>Ec:</b> Edad Clave.
                    </p>
                    <div class="col-md-12">
                        <button class="btn btn-secondary" onclick="insertarOperacion('+')">+</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('-')">-</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('*')">*</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('/')">/</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('^')">^</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('(')">(</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion(')')">)</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('exp(')">exp(</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('ln(')">ln(</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('H')">H</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('Edad')">Edad</button>
                        <button class="btn btn-secondary" onclick="insertarOperacion('Ec')">Ec</button>
                    </div>
                </div>

                <div class="row mt-3">
                    <!-- Ingreso de valores para calcular el IS con el modelo de sitio escrito arriba-->
                    <div class="col-md-3">
                        <label for="altura">Ingresar Altura Dominante en metros (H):</label>
                        <input type="number" id="altura" class="form-control" value="25">
                    </div>
                    <div class="col-md-3">
                        <label for="edad">Ingresar Edad en años:</label>
                        <input type="number" id="edad" class="form-control" value="20">
                    </div>
                    <div class="col-md-3">
                        <label for="edad">Modificar Edad Clave (si se requiere):</label>
                        <input type="number" id="eclave" class="form-control" value="20">
                    </div>
                    <div class="col-md-3">
                        <label for="indiceSitio">Índice de Sitio Resultante (IS):</label>
                        <input type="text" id="indiceSitio" class="form-control" readonly>
                    </div>
                </div>

                <div class="row mt-2">
                    <!-- Botón de ejecución del cálculo del Modelo de Sitio y traspaso a la página de parámetros-->
                    <div class="col-md-3">
                        <button id="validarModelo" class="btn btn-success" onclick="validarYFormatearModelo()">Valida,
                            Calcula y Grafica familia de Curvas de Sitio</button>
                    </div>
                    <div class="col-md-3">
                        <!--<label for="indiceSitio">Índice de Sitio Resultante (IS):</label>
							<input type="text" id="indiceSitio" class="form-control" readonly>-->
                        <div id="resultadoValidacion"></div>
                    </div>
                    <div class="col-md-3">
                        <label for="opcionSi" class="form-label">¿Desea copiar la función para usarla en el
                            procesamiento del inventario?</label>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="opcion" value="si" id="opcionSi">
                            <label class="form-check-label" for="opcionSi">Sí</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="opcion" value="no" id="opcionNo" checked>
                            <label class="form-check-label" for="opcionNo">No</label>
                        </div>
                    </div>
                </div>



                <div class="row">
                    <!--Presenta los resultados en botones acordeon ###########################################################-->
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <!--Acordeon uno: Presenta los gráficos y formulas escritas en formato Paper -->
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    Visualiza fórmulas y gráficos de sitio.
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row mt-2">
                                                <div class="col-md-12">
                                                    <div id="formattedFunction"></div>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-12">
                                                    <div id="formattedFunctionAltura"></div>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-12">
                                                    <canvas id="chartContainer"></canvas>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-12">
                                                    <canvas id="chartContainerAltura"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <!--Acordeon dos: Guarda o recupera modelos de sitio (pendiente)= -->
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Guarda/recupera modelos de sitio.
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <button type="button" id="grabamodelos" class="btn btn-success">Guarda
                                                Modelo en Disco Local</button>
                                            <!--!	<button type="button" id="cargaejemplos" class="btn btn-success" disabled>Recupera Modelo Guardado</button>-->
                                            <input type="file" class="form-control" id="cargaejemplos"
                                                aria-describedby="cargaejemplos" aria-label="Upload" accept=".modsit">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <!--Acordeon tres: Instrucciones-->
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Instrucciones para escribir el modelo de sitio que será usado por el sistema.
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="col-md-12" style="overflow: hidden;">
                                        <!-- <textarea id="modeloVISUAL" rows="1" cols="50" class="form-control" disabled>34.28 * (1 - (1 - (H/34.28)**(1/1.74))**(20/Edad))**1.74</textarea> -->
                                    </div>
                                    <div class="col-md-12">
                                        <div class="col-md-12" id="instrucciónes"
                                            style="overflow-y: auto; height: 300px;">
                                            <h5>INSTRUCCIONES</h5>
                                            <p>- Esta calculadora puede implementar cualquier Función de Sitio,
                                                independiente de su complejidad matemática (*).</p>
                                            <p>- Los números corresponden a los coeficientes del modelo a implementar.
                                            </p>
                                            <p>- Las variables; "H" corresponde a la Altura Dominante y, "Edad" a la
                                                edad, ambas del rodal en medición.</p>
                                            <p>- La variable "Ec" corresponde a la Edad Clave con la cual se calculará
                                                la Función de Índice de Sitio para una especie dada. En Pino Radiata es
                                                generalmente de 20 años.</p>
                                            <p>- Una vez escrita en el casillero, la Función de Sitio se calculará con
                                                el botón <FONT COLOR="green">"Valida, calcula y grafica familia de
                                                    curvas de Sitio"</FONT>. </p>
                                            <p>- Luego de ejecutado el cálculo, podrá:</p>
                                            <p>&nbsp;&nbsp;&nbsp;&nbsp;- Ver la función escrita en formato compatible
                                                con documento científico (tesis, paper, etc.).</p>
                                            <p>&nbsp;&nbsp;&nbsp;&nbsp;- Ver un par de gráficos con las familias de
                                                Curvas de Sitio resultante.</p>
                                            <p>- Si la fórmula resulta correcta, esta función podrá ser usada (si lo
                                                desea) en el procesamiento del inventario para cálcular el Sitio de cada
                                                rodal.</p>
                                            <p>- Para no tener que ingresar la función nuevamente, se sugiere guardarla
                                                usando para ello el botón "Graba Modelo de Sitio".</p>
                                            <h5>Notas (*):</h5>
                                            <p>- Escribir el modelo de Índice de Sitio según ejemplo base del casillero
                                                de arriba.</p>
                                            <p>- Esta calculadora desactiva el teclado alfabético, por lo que las
                                                variables y funciones aceptadas solo podrá elegirlas desde la botonera
                                                del sistema.</p>
                                            <p>- Un modelo de Sitio mal ingresado indicará 'Error' o si está fuera de
                                                rango el valor será "0".</p>
                                            <p>- Para minimizar errores de escritura de la fórmula, se sugiere probarla
                                                previamente en Excel, y luego de validada, transcribirla acá.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- Fin de acordeon de esta página-->
            </div>
        </div> <!-- FIN Contenido de la Pestaña Modelos de Sitio -->

        <!-- 5555555555555555555555555555555555555555555555555555555555555555555555555555555555555555555555555555555555 -->
        <div class="container">
            <!-- tab5 Contenido de la pestaña tab5 Esquema DE TROZADO -->
            <div class="content" id="tab5">

                <div class="row">
                    <!-- Encabezado de entrega de resultados -->
                    <div class="col-md-12">
                        <h4><b>** Definición de Esquemas de Trozado **</b></h4>
                        <p>- Permite definir un Esquema de Trozado. el cual se usará en el Módulo del Simulador de
                            trozado.</p>
                        <p>- Por el momento, esta opción se encuentra disponible para usuarios registrados en el
                            <b>Sistema Caliper WEB</b>, al cual puede acceder mediante el Siguiente link</p>
                        <p><b>&nbsp;&nbsp;&nbsp;&nbsp;==> <a href="https://webapp.avlchile.cl/caliper/caliper.dll"
                                    target="_blank" rel="noopener noreferrer">Caliper WEB</a> de la Suite Caliper</b> -
                            Inventarios Forestales desarrolado por Openfields.cl.</p>
                        <br><br>
                        <h5>
                            <p>
                                <center>***** Proximamente esta opción podrá ser ejecutada directamente desde este
                                    sistema, solo para sucripción de pago *****</center>
                            </p>
                        </h5>
                    </div>
                </div>
            </div>
        </div> <!-- FIN Contenido de la pestaña Esquema DE TROZADO -->

        <!-- 6666666666666666666666666666666666666666666666666666666666666666666666666666666666666666666666666666666666 -->
        <div class="container">
            <!-- tab6 Contenido de la pestaña Funciones de ahuzamiento -->
            <div class="content" id="tab6">

                <div class="row">
                    <!-- Encabezado Fucioned de ahuzmiento -->
                    <div class="col-md-12">
                        <h4><b>** Definición de funciones de ahusamiento **</b></h4>
                        <p>- Permite ingresar los coeficientes de las funciones de ahusamiento desarrolladas por
                            <b>Bruce o por Kozak</b>.</p>
                        <p>- Estas funciones son usadas para el cálculo del volúmen por árbol en el <b>Módulo del
                                Simulador de trozado</b>.</p>
                        <p>- Por el momento, esta opción se encuentra disponible para usuarios registrados en el
                            <b>Sistema Caliper WEB</b>, al cual puede acceder mediante el Siguiente link</p>
                        <p><b>&nbsp;&nbsp;&nbsp;&nbsp;==> <a href="https://webapp.avlchile.cl/caliper/caliper.dll"
                                    target="_blank" rel="noopener noreferrer">Caliper WEB</a> de la Suite Caliper</b> -
                            Inventarios Forestales desarrolado por Openfields.cl.</p>
                        <br><br>
                        <h5>
                            <p>
                                <center>***** Proximamente esta opción podrá ser ejecutada directamente desde este
                                    sistema, solo para sucripción de pago *****</center>
                            </p>
                            <h5>
                    </div>
                </div>
            </div>
        </div> <!-- FIN Contenido de la pestaña Funciones de ahuzamiento -->

        <!-- 7777777777777777777777777777777777777777777777777777777777777777777777777777777777777777777777777777777777 -->
        <div class="container">
            <!-- tab7.- Contenido de la Pestaña tab7 Acerca de -->
            <div id="tab7" class="content">
                <h4><b>Descripción del Sistema</b></h4>

                <!-- ~~~~~~~~~~~ Acordeon ~~~~~~~~~~~ -->
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Que es lo que hace el procesador de inventarios Caliper .
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-md-1">
                                        <label for="Margen2"> </label>
                                    </div>
                                    <div class="col-md-12" style="overflow: hidden; margin: 0 auto;">
                                        <img src="imagenes/Que es Caliper Valida.png" alt="Descripción de la imagen3"
                                            style="max-width: 80%; height: auto;">
                                        <p> Más antecedentes puedes consultarlos en el sigiente link ==>
                                            <a href="https://openfields.cl/caliper-valida.html" target="_blank"
                                                rel="noopener noreferrer"> Caliper_Valida</a> de la Suite Caliper -
                                            Inventarios Forestales en Openfields.cl.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Objetivos del módulo Caliper.
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-md-12" style="overflow: hidden;">
                                        <img src="imagenes/Objetivos Caliper Valida.png" alt="Descripción de la imagen3"
                                            style="max-width: 100%; height: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Obtener Planillas de trabajo y Ejemplos de inventarios para usar el sistema (Excel):
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-md-12" style="overflow: hidden;">
                                        <p> <br>
                                        <h5>Importante: </h5><br>
                                        Para que Calyper procese correctamente el inventario a procesar, deben estar correctamente digitadas
                                        las planillas Excel a) del Inventario y b) Modelos de Volumen, <b>con los formatos específicos</b> 
                                        requerido por el <FONT COLOR="green">Sistema Suite Caliper.</FONT>
                                        <br>
                                        Esto significa que, <b>el sistema rechazará o considerará erróneos cualquier
                                        archivo o planilla que no cumpla con estos diseños</b>. Por esto es importante
                                        que Ud. se asegure de usar los archivos con el formato correcto.
                                        <br><br>
                                        Para estar seguro de lo anterior, puede obtener una copia de las planillas base a través de los siguientes métodos:
                                        <br><br>
                                        1.- Bajar Bases de trabajo y Ejemplos de inventarios en formato EXCEL desde el siguiente link ==>
                                        <a download="Base_Registro_Inventario"
                                            href="archivos_bajar/Calyper Bases Excel y Ejemplos.zip"> Bases de trabajo y Ejemplos 
                                            de inventarios de bosque nativo, pino y eucalipto.</a>
                                        <br>
                                        2.- Tomar los datos de terreno mediante la aplicación Android "CALIPER CATURADOR".
                                            Esta aplicación generará la planilla lista con los datos y sin errores de digitación.<br>
                                            Esta app la puede bajar desde el siguiente link ==> (en implementación)<br>
                                        <!--3.- Buscar y bajar la planilla (y/o la aplicación android) desde el enlace existente en el sitio WEB 
													<a href="https://openfields.cl/caliper-valida.html" target="_blank" rel="noopener noreferrer"> www.Openfields.cl\CALIPER-VALIDA </a> <br>-->
                                        <br>
                                        <FONT COLOR="brown"> Garantía de Certificación:<br>
                                            Certificamos que los archivos arriba presentados se encuentran libre de
                                            virus y/o programas maliciosos que puedan afectar su computador,
                                            por lo que puede bajarlos con total seguridad a su equipo.</FONT>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                Mapa de funciones de volumen, CONAF-U. de Concepción
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="headingFour"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="col-md-12">
                                    <!-- <iframe src="https://maps.amigocloud.com/api/v1/maps/dcad9020-8303-4f0b-a821-bd461857edbd/view" width="1050" height="600"></iframe> -->
                                    <!--<iframe src="http://84.16.229.75/SistemaCaliper/MapaInventarios/#14/-40.4841/-73.3303" width="1060" height="520"></iframe>-->
                                    <iframe src="https://ahusa.cl/compendiobn/"
                                        width="1060" height="520"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- FIN Contenido de la Pestaña Acerca de -->

        <!-- 9999999999999999999999999999999999999999999999999999999999999999999999999999999999999999999999999999999999 -->
        <div class="container">
            <!-- tab9 Contenido de la pestaña resultados ****************-->
            <div class="content" id="tab9">

                <div class="row">
                    <!-- Encabezado de entrega de resultados -->
                    <div class="col-md-12">
                        <h4><b>** Entrega de resultados **</b></h4>
                        <p>• Dependiendo del tamaño del inventario, el resultado puede demorar algunos minutos y su Estado será "En Proceso"... Espere un tiempo prudente y actualice con el botón "Actualizar Resultados".</p>
                        <p>• Recuerde que si sale del sistema y Usted no está registrado, deberá guardar el número del proceso para acceder nuevamente al resultado, el que estará disponible solo por 24 horas.</p>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2"> <!-- Título de procesos realizados -->
                    <h3 class="panel-title mb-0">Procesos Realizados</h3>
                    <button id="ActualizaBtn" type="button" class="btn custom-btn caliper-refresh-btn">Actualizar Resultados</button>
                </div>
                <hr style="border: 1px solid #ccc; margin: 10px 0;">

                <div class="row">
                    <!-- Línea de encabezados de procesos realizados -->
                    <div class="col-12">
                        <div class="panel-body">
                            <div class="table-responsive caliper-results-table">
                                <table id="table_id" class="display responsive table table-striped table-hover" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th data-priority="4" style="width:7%;">ID</th>
                                            <th data-priority="1" style="width:41%;">Nombre del Archivo</th>
                                            <th data-priority="3" style="width:18%;">Fecha de carga</th>
                                            <th data-priority="2" style="width:22%;">Estado</th>
                                            <th data-priority="1" style="width:12%;">Descargar</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tab9-content">
                                        <!-- El contenido se cargará aquí dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Bottom de entrega de resultados -->
                    <div class="col-md-12">
                        <img src="imagenes/logo-transparente_2.png" class="float-start" alt="...">
                    </div>
                </div>
            </div>
        </div> <!-- FIN Contenido de la pestaña resultados -->

        <?php if ($esAdminAnalitica) : ?>
        <!-- tab10.- Pestaña exclusiva de Analítica Mundial & SEO (solo admins OpenFields) -->
        <div class="container">
            <div class="content" id="tab10">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 caliper-analytics-header">
                    <h4 class="mb-0"><b>Analítica Mundial y SEO — OpenFields Calyper</b></h4>
                    <a href="analytics/dashboard.php" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success caliper-analytics-fullscreen-btn">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> Pantalla completa
                    </a>
                </div>
                <iframe
                    id="caliperAnalyticsFrame"
                    data-src="analytics/dashboard.php?embed=1"
                    src="about:blank"
                    title="Dashboard de Analítica Mundial y SEO"
                    style="width:100%; min-height:920px; border:0; border-radius:12px; background:transparent; display:block;"
                ></iframe>
            </div>
        </div>
        <script>
            (function () {
                function requestAnalyticsHeight() {
                    var frame = document.getElementById('caliperAnalyticsFrame');
                    if (frame && frame.contentWindow && frame.getAttribute('src') !== 'about:blank') {
                        try {
                            frame.contentWindow.postMessage({ type: 'caliperAnalyticsRequestHeight' }, window.location.origin);
                        } catch (_e) {}
                    }
                }
                function ensureAnalyticsFrameLoaded() {
                    var frame = document.getElementById('caliperAnalyticsFrame');
                    if (!frame) return;
                    if (frame.getAttribute('src') === 'about:blank') {
                        frame.setAttribute('src', frame.getAttribute('data-src'));
                    } else {
                        setTimeout(requestAnalyticsHeight, 80);
                    }
                }
                document.addEventListener('click', function (ev) {
                    var trigger = ev.target && ev.target.closest ? ev.target.closest('[data-tab="tab10"], [data-of-tab="tab10"]') : null;
                    if (trigger) {
                        setTimeout(ensureAnalyticsFrameLoaded, 20);
                    }
                    var themeToggle = ev.target && ev.target.closest ? ev.target.closest('[data-of-theme-toggle]') : null;
                    if (themeToggle) {
                        setTimeout(requestAnalyticsHeight, 180);
                    }
                });
                var tab10El = document.getElementById('tab10');
                if (tab10El && typeof MutationObserver !== 'undefined') {
                    var tab10Observer = new MutationObserver(function () {
                        if (tab10El.classList.contains('active')) {
                            ensureAnalyticsFrameLoaded();
                        }
                    });
                    tab10Observer.observe(tab10El, { attributes: true, attributeFilter: ['class', 'style'] });
                }
                window.addEventListener('resize', function () {
                    setTimeout(requestAnalyticsHeight, 120);
                });
                window.addEventListener('orientationchange', function () {
                    setTimeout(requestAnalyticsHeight, 220);
                });
                window.addEventListener('message', function (ev) {
                    if (ev.origin !== window.location.origin) return;
                    if (ev.data && ev.data.type === 'caliperAnalyticsHeight' && ev.data.height) {
                        var frame = document.getElementById('caliperAnalyticsFrame');
                        if (frame) {
                            var isMobileView = window.innerWidth < 768;
                            var minH = isMobileView ? 480 : 760;
                            var pad = isMobileView ? 20 : 28;
                            frame.style.height = Math.max(minH, Number(ev.data.height) + pad) + 'px';
                        }
                    }
                });
            })();
        </script>
        <?php endif; ?>
    </form>

    <!-- Scripts java -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <!-- Scripts Sitio propios -->
    <script src="scripts.js"></script>
    <script src="funciones_caliper_aut_2.js?v=<?php echo filemtime(__DIR__ . '/funciones_caliper_aut_2.js'); ?>"></script>
    <script src="indice_sitio.js"></script>
    <?php if (isset($_SESSION['username'])) : ?>
    <script src="themes/openfields-modern.js?v=<?php echo filemtime(__DIR__ . '/themes/openfields-modern.js'); ?>"></script>
    <?php endif; ?>

    <!-- Scripts java -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

    <!-- Scripts PHP -->
    <?php if (!isset($_SESSION['username'])) : ?>


    <!-- Pop-up Inicial ********************************************************************************* -->
    <div id="modeSelectionPopup"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 25, 0, 1); display: flex; justify-content: center; align-items: center; z-index: 1000;">
        <div style="text-align: Left; color: white;">
            <span style="position: absolute; top: 10px; right: 20px; color: white; font-size: 30px; cursor: pointer;"
                onclick="document.getElementById('modeSelectionPopup').style.display='none'">&times;</span>
            <h2>(Calyper) : Procesador de Inventarios Forestales para plantaciones y bosques multi-especie.</h2>
            <img src="imagenes/Bosque con logo Openfields.PNG" alt="Descripción de la imagen3"
                style="max-width: 100%; height: auto;">
            <br>
            <br>
            <h3>Seleccione una Opción...</h3>
            <button id="demoModeButton" class="btn btn-warning btn-lg mx-2 hover-effect"><b>¿Que es Calyper?</b></button>
            <a href="https://ahusa.cl/archivos_bajar/Calyper Reportes11112024_095912_Parcelas Don-Gregorio-La Montania.zip"
                download>
                <button id="resultadosbutton" class="btn btn-secondary btn-lg mx-2 hover-effect">Bajar Ejemplo de 
Reportes Reales (zip)</button>
            </a>
            <button id="expertModeButton" class="btn btn-success btn-lg mx-2 hover-effect">Ingresar a Calyper</button>
            <button id="loginModeButton" class="btn btn-success btn-lg mx-2 hover-effect">Estoy Registrado</button>
            
            <!-- Logo caliper para lanzarla página de Openfields -->
            <div class="logo-container" style="margin-left: 20px;">
                    <img src="imagenes/logo-transparente_2.png" alt="Logo Openfields - Desarrolladores de Calyper" 
                        style="max-width: 150px; height: auto;" 
                        class="logo-hover">
                    <div class="logo-tooltip">¿Quiénes somos?</div>
            </div> 

        </div>
    </div> <!-- FIN Pop-up inicial -->

    <!-- Segundo Pop-up para el Modo Aprendiz *************************************************************** -->
    <div id="demoDownloadPopup"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 35, 0, 1); display: none; justify-content: center; align-items: center; z-index: 1000;">
        <div style="text-align: left; color: white;">
            <span style="position: absolute; top: 10px; right: 20px; color: white; font-size: 30px; cursor: pointer;"
                onclick="document.getElementById('demoDownloadPopup').style.display='none'">&times;</span>
            <h2>Que es Calyper.</h2>
            <p style="color:#fcf3cf;">- Calyper es un procesador de Inventarios Forestales para Plantaciones (considera monte bajo) y Bosques Nativos.</p>
            <p style="color:#fcf3cf;">- Creado el 2018, a la fecha ha procesado inventarios forestales sobre más de 2.000.000 de hectáreas de plantaciones, en Chile, Uruguay y otros países.</p>
            <p style="color:#fcf3cf;">- Esta nueva versión incorpora el procesamiento de Inventarios de Bosques Multi-Especie, con el cálculo de volúmenes mediante "funciones de Volumen".</p>
            <p style="color:#fcf3cf;">- Los resultados se entregan en planillas Excel y gráficos de muy fácil interpretación.</p>
            <p style="color:#fcf3cf;">- Es amistoso y de fácil uso.</p>
            <p style="color:#fcf3cf;">- Tiene un poderoso sistema de validación que permite detectar los errores comunes que habitualmente se producen en la toma de un inventario.</p>
            <p style="color:#fcf3cf;">- Para pequeños inventarios es de uso libre, para inventarios de más de 10 hectáreas, puede usar la versión Profesional y para empresas, la versión Empresas.</p>
            <p style="color:#fcf3cf;">- Además prepara los datos para un avanzado módulo de simulación de trozado (de pago).</p>
            <br>

            <h2>Requerimientos Procesador de Inventarios Forestales "Calyper".</h2>

            <style>
            /* Estilo de acordeon de requisitos */
            /* Estilo de color para el botón del acordeón encogido*/
            .accordion-button {
                background-color: #198754 !important;
                /* Color verde de Bootstrap */
                color: white !important;
            }

            /* Estilo de color para el botón del acordeón expandido*/
            .accordion-button:not(.collapsed) {
                background-color: #004600 !important;
                /* Un verde más oscuro cuando está expandido */
                color: yellow !important;
            }

            /* Cambiar el color del ícono del acordeón */
            .accordion-button::after {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") !important;
            }

            /* Color del fondo del contenido del acordeón */
            .accordion-body {
                background-color: #e8f5e9;
                /* Un verde muy claro */
            }
            </style> <!-- FIN Estilo de acordeon de requisitos -->

            <div class="accordion" id="accordionExample">
                <!-- Area de acordeon de requisitos -->
                <div class="accordion-item">
                    <!--Acordeon uno: -->
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <b> Descripción de los archivos de trabajo y datos de ejemplo. </b>
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-1">
                                    <label for="Margen2"> </label>
                                </div>
                                <div class="col-md-12" style="overflow: hidden; margin: 1 auto;">
                                </div>
                            </div>
                            <p><b>El sistema funciona con dos archivos Excel que deben ser subidos al sistema WEB:</b>
                            <p>1- Planilla del Inventario: Con los datos del inventario forestal a procesar (puede tener
                                cualquier nombre, respetando el formato).</p>
                            <p>2- Planilla <b>"Modelos-Volumen.xlsx"</b> la que debe contener las funciones de volumen
                                para cada especie. Debe respetarse el nombre y el formato.</p>
                            <br>
                            <p><b>Las planillas anteriores están contenidas en el archivo .ZIP de descarga, el cual
                                    contiene lo siguiente:</b>
                            <p>a) Planilla EXCEL con el formato base para un Inventario Forestal. Esta contiene datos de
                                ejemplo y solo debe limpiarla para digitar los suyos.</p>
                            <p>b) Planilla EXCEL "Modelos-Volumen.xlsx", con ejemplos de funciones de volumen y a la
                                cual puede incorporar o reemplazar sus propias funciones.</p>
                            <p>c) Planillas EXCEL con ejemplos reales de inventarios de Bosque Nativo, Pino y Eucalipto.
                            </p>
                            <p>d) Planillas EXCEL con recopilaciones de modelos de volumen para pino radiata, eucalipto,
                                bosque nativo de Chile y tambien funciones del Uruguay.</p>
                            <br>
                            <p><b>Estos archivos los podrá usar:</b></p>
                            <p>- Como plantillas con los formatos base, para digitar y procesar sus propios Inventarios.
                            </p>
                            <p>- Como datos prueba obtenidos en inventarios reales, los que permiten demostrar las
                                capacidades y resultados del sistema.</p>
                        </div>
                    </div>
                </div>
                <br><br>
                <h2>Obtener Archivos de trabajo.</h2>
            </div> <!-- FIN Area de acordeon de requisitos -->

            <p style="color:yellow;">*** Certificamos que los archivos EXCEL están libre de macros y son absolutamente seguros para ser bajados a su equipo. ***</p>

            <a href="https://ahusa.cl/archivos_bajar/Calyper Manual v20.pdf" download>
                <button id="manualbutton" class="btn btn-secondary btn-sm mx-2 hover-effect">Manual de uso (PDF)</button>
            </a>

            <a href="https://ahusa.cl/archivos_bajar/Calyper Bases Excel y Ejemplos.zip" download>
                <button id="modelobutton" class="btn btn-secondary btn-sm mx-2 hover-effect">ZIP con Planillas de Trabajo y Ejemplos</button>
            </a>

            <a href="https://ahusa.cl/archivos_bajar/Formularios_Terreno.zip" download>
                <button id="Formabutton" class="btn btn-secondary btn-sm mx-2 hover-effect">Formularios de terreno</button>
            </a>    

            <a>
                <button id="downloadbutton" class="btn btn-warning btn-sm mx-2 hover-effect">Ingresar al Sistema</button>
            </a>

            <div><img src="imagenes/logo-transparente_2.png" class="float-start" alt="..."></div>
        </div>
    </div> <!-- FIN Segundo Pop-up Modo Aprendiz -->
    <?php endif; ?>

    <!-- Tracker mundial de tráfico y conversiones (MySQL) -->
    <script src="analytics/traffic_tracker.js?v=<?php echo filemtime(__DIR__ . '/analytics/traffic_tracker.js'); ?>" defer></script>
</body>

<script type="text/javascript">
var usuario = "<?php echo $usuario; ?>";
window.caliperIsAnalyticsAdmin = <?php echo $esAdminAnalitica ? 'true' : 'false'; ?>;
</script>
<div class="overlay" id="overlay"></div>
<div class="loading-spinner" id="loadingSpinner">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<!-- Footer *********************************************************-->
<footer class="footer-custom text-white text-center py-3">
    <div class="container">
        <p class="mb-1">&copy; <?php echo date('Y'); ?> OpenFields SpA. Todos los derechos reservados.</p>
        <p class="mb-0" style="font-size: 0.8rem; opacity: 0.9;">
            <a href="/software-inventario-forestal/" style="color:#d9f9e6; text-decoration:none; margin:0 8px;">ES · Inventario Forestal</a> |
            <a href="/forest-inventory-software/" style="color:#d9f9e6; text-decoration:none; margin:0 8px;">EN · Forest Inventory Software</a> |
            <a href="/software-inventario-florestal/" style="color:#d9f9e6; text-decoration:none; margin:0 8px;">PT · Inventário Florestal</a>
        </p>
    </div>
</footer>

</html>
