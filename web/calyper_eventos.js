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

// Navegación superior responsiva exclusiva para celular (<= 767.98px)
function initMobileNavigation() {
    const mobileQuery = window.matchMedia('(max-width: 767.98px)');
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const headerRow = document.querySelector('.caliper-header-row');
    const toggleBtn = document.getElementById('mobileMenuToggle');
    const closeBtn = document.getElementById('mobileMenuClose');
    const drawer = document.getElementById('navbarNavDropdown');
    const backdrop = document.getElementById('mobileNavBackdrop');
    const activeLabel = document.getElementById('mobileActiveSectionLabel');
    const topTabsWrap = document.getElementById('mobileTopTabsWrap');
    const topTabs = document.getElementById('mobileTopTabs');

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
        tab7: 'Acerca de Calyper',
        tab10: 'Analítica Tráfico'
    };

    // Ajusta dinámicamente el espaciado superior del body al alto real del encabezado fijo móvil
    function syncMobileHeaderOffset() {
        if (mobileQuery.matches && headerRow) {
            const height = Math.ceil(headerRow.getBoundingClientRect().height);
            if (height > 0) {
                document.documentElement.style.setProperty('--mobile-header-height', height + 'px');
            }
        } else {
            document.documentElement.style.removeProperty('--mobile-header-height');
        }
    }

    // Actualiza indicadores visuales de desplazamiento horizontal en la barra superior de pestañas
    function updateTopTabsScrollCues() {
        if (!topTabs || !topTabsWrap || !mobileQuery.matches) {
            return;
        }
        const maxScroll = topTabs.scrollWidth - topTabs.clientWidth;
        topTabsWrap.classList.toggle('has-scroll-left', topTabs.scrollLeft > 4);
        topTabsWrap.classList.toggle('has-scroll-right', maxScroll > 4 && topTabs.scrollLeft < maxScroll - 4);
    }

    // Centra suavemente la pestaña activa en la barra superior sin desplazar verticalmente la página
    function centerActiveTopTab(activeTabEl) {
        if (!topTabs || !activeTabEl || !mobileQuery.matches) {
            return;
        }
        const targetLeft = activeTabEl.offsetLeft - (topTabs.clientWidth - activeTabEl.offsetWidth) / 2;
        const maxScroll = Math.max(0, topTabs.scrollWidth - topTabs.clientWidth);
        const clampedLeft = Math.max(0, Math.min(targetLeft, maxScroll));
        topTabs.scrollTo({
            left: clampedLeft,
            behavior: reducedMotionQuery.matches ? 'auto' : 'smooth'
        });
        window.setTimeout(updateTopTabsScrollCues, 260);
    }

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
            toggleBtn.classList.add('is-open');
            toggleBtn.setAttribute('aria-expanded', 'true');
            toggleBtn.setAttribute('aria-label', 'Cerrar menú de navegación');
        }
        if (closeBtn) {
            closeBtn.focus({ preventScroll: true });
        }
    }

    function closeDrawer(restoreFocus) {
        const wasOpen = drawer.classList.contains('mobile-drawer-open');
        drawer.classList.remove('mobile-drawer-open');
        if (backdrop) {
            backdrop.classList.remove('is-visible');
            backdrop.setAttribute('aria-hidden', 'true');
        }
        document.body.classList.remove('mobile-menu-open');
        if (toggleBtn) {
            toggleBtn.classList.remove('is-open');
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleBtn.setAttribute('aria-label', 'Abrir menú de navegación');
            if (wasOpen && restoreFocus) {
                toggleBtn.focus({ preventScroll: true });
            }
        }
    }

    function toggleDrawer() {
        if (drawer.classList.contains('mobile-drawer-open')) {
            closeDrawer(true);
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

    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeDrawer(true);
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function() {
            closeDrawer(false);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && drawer.classList.contains('mobile-drawer-open')) {
            closeDrawer(true);
        }
    });

    // Gesto táctil: deslizar hacia la derecha para cerrar el cajón de navegación
    let touchStartX = 0;
    let touchStartY = 0;
    drawer.addEventListener('touchstart', function(e) {
        if (!drawer.classList.contains('mobile-drawer-open') || !e.touches.length) {
            return;
        }
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
    }, { passive: true });

    drawer.addEventListener('touchend', function(e) {
        if (!drawer.classList.contains('mobile-drawer-open') || !e.changedTouches.length) {
            return;
        }
        const deltaX = e.changedTouches[0].clientX - touchStartX;
        const deltaY = e.changedTouches[0].clientY - touchStartY;
        if (deltaX > 65 && Math.abs(deltaX) > Math.abs(deltaY) * 1.4) {
            closeDrawer(false);
        }
    }, { passive: true });

    if (topTabs) {
        topTabs.addEventListener('scroll', updateTopTabsScrollCues, { passive: true });
    }

    // Recalcular altura del encabezado fijo e indicadores de scroll al cambiar tamaño u orientación
    window.addEventListener('resize', function() {
        syncMobileHeaderOffset();
        updateTopTabsScrollCues();
    });
    window.addEventListener('load', function() {
        syncMobileHeaderOffset();
        updateTopTabsScrollCues();
    });

    // Si el usuario rota o agranda la pantalla a escritorio, limpiar estado del cajón
    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', function(e) {
            if (!e.matches) {
                closeDrawer(false);
            }
            syncMobileHeaderOffset();
            updateTopTabsScrollCues();
        });
    }

    syncMobileHeaderOffset();
    updateTopTabsScrollCues();

    // Sincroniza pestaña activa en barra superior, pestañas deslizables y cajón lateral
    window.syncMobileNavForTab = function(tabId) {
        if (activeLabel && tabTitles[tabId]) {
            activeLabel.textContent = tabTitles[tabId];
        }

        const drawerLinks = drawer.querySelectorAll('.nav-link[data-tab]');
        drawerLinks.forEach(function(link) {
            const isMatch = link.getAttribute('data-tab') === tabId;
            link.classList.toggle('mobile-tab-active', isMatch);
            if (isMatch) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });

        let activeTopTabEl = null;
        if (topTabs) {
            const topTabButtons = topTabs.querySelectorAll('.mobile-top-tab[data-tab]');
            topTabButtons.forEach(function(btn) {
                const isMatch = btn.getAttribute('data-tab') === tabId;
                btn.classList.toggle('mobile-tab-active', isMatch);
                if (isMatch) {
                    btn.setAttribute('aria-current', 'page');
                    activeTopTabEl = btn;
                } else {
                    btn.removeAttribute('aria-current');
                }
            });
        }

        if (mobileQuery.matches) {
            closeDrawer(false);
            if (activeTopTabEl) {
                centerActiveTopTab(activeTopTabEl);
            }
            window.scrollTo({
                top: 0,
                behavior: reducedMotionQuery.matches ? 'auto' : 'smooth'
            });
        }
    };
}

// Puedes agregar más funciones de eventos aquí