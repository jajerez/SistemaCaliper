/**
 * Manejador de eventos UI comunes
 */

// Inicializa todos los eventos cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    initLogoOpenfields();
    initMobileNavigation();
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

// Navegación responsiva exclusiva para celular (<= 767.98px)
function initMobileNavigation() {
    const mobileQuery = window.matchMedia('(max-width: 767.98px)');
    const toggleBtn = document.getElementById('mobileMenuToggle');
    const bottomMenuBtn = document.getElementById('mobileBottomMenuBtn');
    const closeBtn = document.getElementById('mobileMenuClose');
    const drawer = document.getElementById('navbarNavDropdown');
    const backdrop = document.getElementById('mobileNavBackdrop');
    const activeLabel = document.getElementById('mobileActiveSectionLabel');

    if (!drawer) {
        return;
    }

    const tabTitles = {
        tab1: 'Procesa Inventario',
        tab9: 'Entrega de Resultados',
        tab2: 'Modelos de Altura',
        tab3: 'Modelo de Sitio',
        tab5: 'Esquema Trozado',
        tab6: 'Modelos de Ahusamiento',
        tab7: 'Acerca de Calyper'
    };

    function openDrawer() {
        if (!mobileQuery.matches) {
            return;
        }
        drawer.classList.add('mobile-drawer-open');
        if (backdrop) {
            backdrop.classList.add('is-visible');
            backdrop.setAttribute('aria-hidden', 'false');
        }
        document.body.classList.add('mobile-menu-open');
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', 'true');
        }
    }

    function closeDrawer() {
        drawer.classList.remove('mobile-drawer-open');
        if (backdrop) {
            backdrop.classList.remove('is-visible');
            backdrop.setAttribute('aria-hidden', 'true');
        }
        document.body.classList.remove('mobile-menu-open');
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    }

    function toggleDrawer() {
        if (drawer.classList.contains('mobile-drawer-open')) {
            closeDrawer();
        } else {
            openDrawer();
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function(e) {
            if (!mobileQuery.matches) {
                return;
            }
            e.preventDefault();
            toggleDrawer();
        });
    }

    if (bottomMenuBtn) {
        bottomMenuBtn.addEventListener('click', function(e) {
            e.preventDefault();
            toggleDrawer();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeDrawer();
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeDrawer);
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && drawer.classList.contains('mobile-drawer-open')) {
            closeDrawer();
        }
    });

    // Si el usuario rota o agranda la pantalla a escritorio, limpiar estado del cajón
    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', function(e) {
            if (!e.matches) {
                closeDrawer();
            }
        });
    }

    // Sincroniza pestaña activa en barra superior, cajón lateral y barra inferior
    window.syncMobileNavForTab = function(tabId) {
        if (activeLabel && tabTitles[tabId]) {
            activeLabel.textContent = tabTitles[tabId];
        }

        const drawerLinks = drawer.querySelectorAll('.nav-link[data-tab]');
        drawerLinks.forEach(function(link) {
            link.classList.toggle('mobile-tab-active', link.getAttribute('data-tab') === tabId);
        });

        const bottomItems = document.querySelectorAll('.mobile-bottom-nav-item[data-tab]');
        let matchedBottom = false;
        bottomItems.forEach(function(item) {
            const isMatch = item.getAttribute('data-tab') === tabId;
            item.classList.toggle('mobile-tab-active', isMatch);
            if (isMatch) {
                matchedBottom = true;
            }
        });

        if (bottomMenuBtn) {
            bottomMenuBtn.classList.toggle('mobile-tab-active', !matchedBottom);
        }

        if (mobileQuery.matches) {
            closeDrawer();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };
}

// Puedes agregar más funciones de eventos aquí