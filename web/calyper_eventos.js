/**
 * Manejador de eventos UI comunes
 */

// Inicializa todos los eventos cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    initLogoOpenfields();
    // Aquí puedes agregar más inicializadores de eventos
});

// Manejador del logo de Openfields
function initLogoOpenfields() {
    const logoOpenfields = document.querySelector('.logo-hover');
    if (logoOpenfields) {  // Verifica que el elemento existe
        logoOpenfields.addEventListener('click', function() {
            swal({
                title: "¿Desea más información sobre Openfields?",
                text: "Será redirigido a openfields.cl en una nueva ventana\nTambién puede contactarnos al correo: contacto@ahusa.cl",
                icon: "info",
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
    }
}

// Puedes agregar más funciones de eventos aquí