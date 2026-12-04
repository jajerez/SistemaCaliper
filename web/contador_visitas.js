// Contador de clics por IP para sistema ahusa y rutaalpredio =============================================
let iconClickCount = 0;

document.addEventListener('DOMContentLoaded', function() {
    // Obtener la fecha actual en formato YYYY-MM-DD
    const fecha = new Date().toISOString().split('T')[0];
    const baseUrl = '../dao/ahusa_dao.php';

    // Función helper para hacer las peticiones fetch
    function registrarContador(action) {
        return fetch(baseUrl, {
            method: 'POST',
            body: new URLSearchParams({
                action: action,
                fecha: fecha
            })
        }).catch(error => {
            console.error('Error en la petición:', error);
        });
    }

    // 1. Contador de visitas de la página (contador original)
    registrarContador('increment_visits_ahusa');

    // 2. Contador único por sesión
    if (!sessionStorage.getItem('visitaContada')) {
        registrarContador('increment_home_unic')
            .then(() => {
                sessionStorage.setItem('visitaContada', 'true');
            });
    }

    // Función helper para agregar event listeners
    function agregarContadorClick(elementId, action) {
        const elemento = document.getElementById(elementId);
        if (elemento) {
            elemento.addEventListener('click', function(e) {
                if (e) e.stopPropagation();
                registrarContador(action);
            });
        }
    }

    // Contadores Sistema Calyper
    agregarContadorClick('resultadosbutton', 'increment_Ej_Reportes');
    agregarContadorClick('modelobutton', 'increment_arch_trabajo');
    agregarContadorClick('manualbutton', 'increment_manual_uso');
    agregarContadorClick('procesarBtn', 'increment_proc_ejec');
    agregarContadorClick('validarModelo', 'increment_calc_sitio');
    agregarContadorClick('downloadbutton', 'increment_download_button');

    // Caso especial para Demo Mode que requiere mostrar popup
    const demoModeBtn = document.getElementById('demoModeButton');
    if (demoModeBtn) {
        demoModeBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            registrarContador('increment_demo_mode')
                .then(() => {
                    const popup = document.getElementById('demoDownloadPopup');
                    if (popup) popup.style.display = 'flex';
                });
        });
    }

    // Contadores RutaalPredio
    agregarContadorClick('toggle-route', 'increment_ruta_calcular');
    agregarContadorClick('clear-route', 'increment_ruta_limpiar');
    agregarContadorClick('export-route', 'increment_ruta_excel');
    agregarContadorClick('btnExportarKML', 'increment_ruta_kml');
    agregarContadorClick('export-route_kml_camino', 'increment_ruta_camino_kml');
});