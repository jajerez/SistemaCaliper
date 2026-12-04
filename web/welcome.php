    <!-- Pop-up Inicial ********************************************************************************* -->
    <div id="modeSelectionPopup"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 25, 0, 1); display: flex; justify-content: center; align-items: center; z-index: 1000;">
        <div style="text-align: Left; color: white;">
            <span style="position: absolute; top: 10px; right: 20px; color: white; font-size: 30px; cursor: pointer;"
                onclick="document.getElementById('modeSelectionPopup').style.display='none'">&times;</span>

                <h2>Calyper:</h2>
                <h3>Procesador de Inventarios Forestales para plantaciones y bosques multi-especie.</h3>
                <img src="imagenes/Bosque con logo Openfields.PNG" alt="Sistema Calyper para procesamiento de inventarios forestales - Desarrollado por Openfields" style="max-width: 100%; height: auto;">
                <br>
                <br>
                <div style="position: relative; width: 100%; max-width: 1200px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                            <h4>Bienvenido al sistema Calyper...</h4>
                            <button id="demoModeButton" class="btn btn-warning btn-lg mx-2 hover-effect"><b>¿Que es Calyper?</b></button>
                            <a href="https://ahusa.cl/archivos_bajar/Calyper Ejemplo de Reportes Reales.zip" download>
                                <button id="resultadosbutton" class="btn btn-success hover-effect btn-lg">Bajar ejemplo de Reportes Reales (zip)</button>
                            </a>
                            <button id="expertModeButton" class="btn btn-success btn-lg mx-2 hover-effect">Ingreso a Calyper</button>
                            <button id="loginModeButton" class="btn btn-success btn-lg mx-2 hover-effect">Estoy Registrado</button>
                        </div>
                        <div class="logo-container" style="margin-left: 20px;">
                            <img src="imagenes/logo-transparente_2.png" alt="Logo Openfields - Desarrolladores de Calyper" 
                                style="max-width: 150px; height: auto;" 
                                class="logo-hover">
                            <div class="logo-tooltip">¿Quiénes somos?</div>
                        </div> 
                    </div>
                </div>
        </div>
    </div> <!-- FIN Pop-up inicial -->

<!-- Pop-up Demo -->
<div id="demoDownloadPopup" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 35, 0, 1); display: none; justify-content: center; align-items: center; z-index: 1000;">
    <div style="text-align: left; color: white;">
        <span style="position: absolute; top: 10px; right: 20px; color: white; font-size: 30px; cursor: pointer;" onclick="document.getElementById('demoDownloadPopup').style.display='none'">&times;</span>
        <h2>Que es Calyper.</h2>
        <p style="color:#fcf3cf;">- Calyper es un procesador de Inventarios Forestales para Plantaciones (considera monte bajo) y Bosques Nativos.</p>
        <p style="color:#fcf3cf;">- Creado el 2018, a la fecha ha procesado inventarios forestales sobre más de 2.000.000 de hectáreas de plantaciones, en Chile, Uruguay y otros países.</p>
        <p style="color:#fcf3cf;">- Esta nueva versión incorpora el procesamiento de Inventarios de Bosques Multi-Especie, con el cálculo de volúmenes mediante "funciones de Volumen".</p>
        <p style="color:#fcf3cf;">- Los resultados se entregan en planillas Excel y gráficos de muy fácil interpretación.</p>
        <p style="color:#fcf3cf;">- Es amistoso y de fácil uso.</p>
        <p style="color:#fcf3cf;">- Tiene un poderoso sistema de validación que permite detectar los errores comunes que habitualmente se producen en la toma de un inventario.</p>
        <p style="color:#fcf3cf;">- Tiene tres modalidades de pago: Libre, Profesional y Empresas. Además prepara los datos para un avanzado módulo de simulación de trozado (de pago).</p>
        <br>

        <h2>Requerimientos Procesador de Inventarios Forestales "Calyper".</h2>

        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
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
                        <p><b>El sistema funciona con dos archivos Excel, los que son requeridos por el sistema Calyper:</b>
                        <p>1- <b>Planilla del Inventario</b>: Donde deben estar correctamente digitados los datos del inventario forestal a procesar (puede tener cualquier nombre, respetando el formato).</p>
                        <p>2- <b>Planilla "Modelos-Volumen.xlsx"</b>:, La que debe contener las funciones de volumen para cada especie presente en el Inventario. Debe respetarse el nombre y el formato.</p>
                        
                        <p><b>Las planillas anteriores están contenidas en el archivo .ZIP de descarga, junto a los siguientes archivos:</b>
                        <p>a) <b>Planilla BASE del Inventario, vacía</b>, con el formato listo para digitar los datos del Inventario Forestal.</p>
                        <p>b) <b>Planilla "Modelos-Volumen.xlsx"</b>, con funciones de volumen válidadas para Chile, y a la cual puede agregar sus propias funciones (o reemplazarlas si no es de Chile).</p>
                        <p>c) <b>Planillas DEMO con inventarios reales</b>, de Bosque Nativo, Pino y Eucalipto. Puede usarlas en lugar de la Planilla BASE borrando los datos.</p>
                        <p>d) <b>Planillas con recopilaciones de Modelos de Volumen</b>, para pino radiata, eucalipto y bosque nativo de Chile. Tambien, ejemplos de funciones del Uruguay.</p>
                        <p>e) <b>Formulario de Terreno para Bosque Nativo</b>, para toma de datos de inventarios de Bosques nativos o Mixtos.</p>
                        <p>e) <b>Formulario de Terreno para Plantaciones</b>, para toma de datos de inventarios de plantaciones con funciones de volumen y/o de ahusamiento.</p>
                       
                        <p><b>Estos archivos los podrá usar:</b></p>
                        <p>- Como plantillas de ejemplo de los formatos base, para digitar y procesar sus propios Inventarios.</p>
                        <p>- Como datos de prueba obtenidos en inventarios reales, para demostrar las capacidades, velocidad y resultados del sistema.</p>
                    </div>
                </div>
            </div>
            <br><br>
            <h2>Obtener Archivos de trabajo.</h2>
        </div>

        <p style="color:yellow;">*** Certificamos que los archivos EXCEL están libre de macros y son absolutamente seguros para ser bajados a su equipo. ***</p>
        <a href="https://ahusa.cl/archivos_bajar/Calyper Manual v20.pdf" download>
            <button id="manualbutton" class="btn btn-success btn-lg hover-effect">Manual de uso (PDF)</button>
        </a>
        <a href="https://ahusa.cl/archivos_bajar/Calyper Bases Excel y Ejemplos.zip" download>
            <button id="modelobutton" class="btn btn-success btn-lg hover-effect">ZIP con Planillas de Trabajo y Ejemplos</button>
        </a>
        <a href="https://ahusa.cl/archivos_bajar/Formularios_Terreno.zip" download>
            <button id="Formabutton" class="btn btn-success btn-lg hover-effect">Formularios de terreno</button>
        </a>
        <button id="downloadbutton" class="btn btn-warning btn-lg hover-effect">Ingresar al sistema</button>

        <!-- Separador--><hr style="border: 1px solid #ccc; margin: 10px 0;">
        <div><img src="imagenes/logo-transparente_2.png" class="float-start" alt="kkkkkk - Desarrolladores de Calyper"></div>
            <br>
            <p style="color:white; font-size: 10pt;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Este sistema fue desarrollado por Openfields SpA, 
            empresa chilena que entre otras actividades, desarrolla aplicaciones de TI para el sector forestal.
            <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Consultas al correo: <a href="mailto:contacto@ahusa.cl" style="color:lightgreen; text-decoration: none;"
             onclick="event.preventDefault(); handleEmail('contacto@Ahusa.cl');">contacto@ahusa.cl</a> o al telefono 56 2 2969 4228. 
             <a href="https://www.linkedin.com/company/openfields" target="_blank" style="color:lightgreen; text-decoration: none;">
                <i class="fab fa-linkedin"></i> LinkedIn
             </a>. 
             Santiago de Chile febrero 2025</p>
    </div>
</div>

<!-- Contador de visitas ----------------------------------------------------------------------------------------------->
<script src="contador_visitas.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script>
    // Agregar handler para el botón de ingreso a la aplicación que parte en TAB1
    document.addEventListener('DOMContentLoaded', function() {
        // Función común para mostrar el tab1
        function showTab1() {
            // Ocultar los popups
            document.getElementById('modeSelectionPopup').style.display = 'none';
            document.getElementById('demoDownloadPopup').style.display = 'none';
            // Mostrar el contenido principal
            document.querySelector('.main-content').style.display = 'block';
            // Activar el tab1
            document.querySelector('[href="#tab1"]').click();
        }
        // Handler para el botón de modo experto
        document.getElementById('expertModeButton').onclick = showTab1;
        
        // Handler para el botón de ingreso al sistema...
        document.getElementById('downloadbutton').onclick = showTab1;

        // Handler para el botón de modo experto
        document.getElementById('demoModeButton').onclick = function() {
            document.getElementById('demoDownloadPopup').style.display = 'flex';
        };
        // Handler para el botón de ingreso al Login...
        document.getElementById('loginModeButton').onclick = function() {
            window.location.href = 'https://ahusa.cl/auth/login.php';
        };
    });

        // Funcionalidad para todos los logos de Openfields
        const logosOpenfields = document.querySelectorAll('img[src*="logo-transparente_2.png"]');
        logosOpenfields.forEach(logo => {
            logo.style.cursor = 'pointer';
            logo.classList.add('logo-hover');
            //logo.title = '¿Quiénes somos?';
            
            logo.addEventListener('click', function() {
                swal({
                    title: "¿Desea más información sobre Openfields?",
                    text: "Será redirigido a openfields.cl en una nueva ventana" + "\n" + "También puede contactarnos al correo: contacto@ahusa.cl",
                    icon: "info",
                    closeOnClickOutside: false,  // Evita cerrar al hacer clic fuera
                    dangerMode: false,           // Para que no se vea como alerta de peligro
                    buttons: {
                        cancel: {
                            text: "No, gracias",
                            value: null,
                            visible: true,
                            className: "",
                            closeModal: true,
                        },
                        confirm: {
                            text: "Sí, visitar",
                            value: true,
                            visible: true,
                            className: "",
                            closeModal: true
                        }
                    }
                }).then((willNavigate) => {
                    if (willNavigate) {
                        window.open('https://openfields.cl', '_blank');
                    }
                });
            });
        });
    });
</script>

<!-- Script para copiar el correo de contacto al portapapeles -->
<script>
    function handleEmail(email) {
        swal({
            title: "¿Qué deseas hacer?",
            text: "Selecciona una opción",
            icon: "info",
            buttons: {
                copy: {
                    text: "Copiar al portapapeles",
                    value: "copy",
                },
                cancel: "Cancelar"
            },
        })
        .then((value) => {
            switch (value) {
                case "mail":
                    window.location.href = "mailto:" + email;
                    break;
                case "copy":
                    navigator.clipboard.writeText(email).then(() => {
                        swal("¡Copiado!", "El correo ha sido copiado al portapapeles", "success");
                    });
                    break;
            }
        });
    }
</script>

<!-- Bootstrap JS y otros scripts necesarios -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
