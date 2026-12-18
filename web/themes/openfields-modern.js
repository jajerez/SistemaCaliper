/**
 * openfields-modern.js
 * Look & Feel estilo SGUR-PMOC (sidebar emerald-950 + topbar blanco + cards slate-50)
 * exclusivo para usuarios autenticados en SistemaCaliper (ahusa.cl).
 *
 * - Por defecto mantiene la vista clásica 100% intacta.
 * - Solo al presionar el botón "Vista Moderna" activa `body.of-modern`.
 * - Encapsula textos explicativos largos en etiquetas interactivas (ⓘ) al pasar
 *   el mouse o tocar en móvil.
 * - Al volver a "Vista Clásica" oculta todo el shell moderno y restaura el diseño original.
 */
(function () {
  'use strict';

  var STORAGE_KEY = 'openfields_caliper_ui_mode';
  var PALETTE_KEY = 'openfields_caliper_palette';
  var initializedShell = false;

  var PALETTES = [
    { id: 'classic', label: 'Clásico', dot: 'darkgreen', title: 'Paleta original Calyper (darkgreen + dorado)' },
    { id: 'pmoc', label: 'PMOC', dot: '#047857', title: 'Paleta SGUR-PMOC (Esmeralda + Slate)' },
    { id: 'openfields', label: 'OpenFields', dot: '#1b5e20', title: 'Paleta institucional OpenFields (Verde Bosque + Ámbar)' },
    { id: 'grafito', label: 'Grafito', dot: '#0f172a', title: 'Paleta Grafito Ejecutivo (Slate 900 + Bosque)' },
    { id: 'claro', label: 'Claro', dot: '#f8fafc', title: 'Paleta Clara Minimalista (Sidebar blanco + darkgreen)' },
    { id: 'rojo', label: 'Rojo', dot: '#b91c1c', title: 'Paleta Rojo Carmesí (tonalidades rojas completas)' },
  ];

  var NAV_TABS = [
    {
      id: 'tab1',
      label: 'Procesa Inventario',
      subtitle: 'Configuración de parámetros, rangos de validación y carga de planillas Excel',
      icon: 'fa-tree',
    },
    {
      id: 'tab9',
      label: 'Entrega de Resultados',
      subtitle: 'Seguimiento en vivo de procesos ejecutados y descarga de reportes',
      icon: 'fa-file-alt',
    },
    {
      id: 'tab2',
      label: 'Modelos de Altura',
      subtitle: 'Selección y referencia técnica de ecuaciones de estimación DAP–Altura',
      icon: 'fa-ruler-vertical',
    },
    {
      id: 'tab3',
      label: 'Modelo de Sitio',
      subtitle: 'Calculadora, validación y graficación de curvas de Índice de Sitio',
      icon: 'fa-chart-line',
    },
    {
      id: 'tab5',
      label: 'Esquema Trozado',
      subtitle: 'Módulo de simulación de trozado (Suite Caliper WEB)',
      icon: 'fa-cut',
    },
    {
      id: 'tab6',
      label: 'Modelos de Ahusamiento',
      subtitle: 'Funciones de ahusamiento Bruce y Kozak para cálculo de volumen',
      icon: 'fa-wave-square',
    },
    {
      id: 'tab7',
      label: 'Acerca de Calyper',
      subtitle: 'Documentación, planillas base Excel y mapa de funciones de volumen',
      icon: 'fa-info-circle',
    },
  ];

  function getUsername() {
    if (typeof window.usuario === 'string' && window.usuario.trim()) {
      return window.usuario.trim();
    }
    var disp = document.getElementById('numero_proceso_display');
    return disp && disp.value ? disp.value.trim() : 'Usuario';
  }

  function createInfoChip(labelText, htmlBody) {
    var wrap = document.createElement('span');
    wrap.className = 'of-info-wrap of-only-modern';

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'of-info-badge';
    btn.setAttribute('aria-expanded', 'false');
    btn.innerHTML =
      '<i class="fas fa-info-circle" aria-hidden="true"></i><span>' + labelText + '</span>';

    var pop = document.createElement('div');
    pop.className = 'of-info-popover';
    pop.setAttribute('role', 'tooltip');
    pop.innerHTML = htmlBody;

    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var wasOpen = wrap.classList.contains('of-open');
      closeAllPopovers();
      if (!wasOpen) {
        wrap.classList.add('of-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });

    wrap.appendChild(btn);
    wrap.appendChild(pop);
    return wrap;
  }

  function closeAllPopovers() {
    document.querySelectorAll('.of-info-wrap.of-open').forEach(function (el) {
      el.classList.remove('of-open');
      var b = el.querySelector('.of-info-badge');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
  }

  function syncActiveTabUI(tabId) {
    var current = tabId;
    if (!current) {
      var activeContent = document.querySelector('.content.active');
      current = activeContent ? activeContent.id : 'tab1';
    }

    var meta = NAV_TABS[0];
    NAV_TABS.forEach(function (t) {
      if (t.id === current) meta = t;
    });

    document.querySelectorAll('#ofPmocSidebar .of-sb-item').forEach(function (btn) {
      var isAct = btn.getAttribute('data-of-tab') === current;
      btn.classList.toggle('of-active', isAct);
      btn.setAttribute('aria-current', isAct ? 'page' : 'false');
    });

    var titleEl = document.getElementById('ofTbTitle');
    var subEl = document.getElementById('ofTbSub');
    if (titleEl) titleEl.textContent = meta.label;
    if (subEl) subEl.textContent = meta.subtitle;
  }

  function buildPmocShellOnce() {
    if (initializedShell) return;
    initializedShell = true;

    var user = getUsername();

    // Backdrop móvil
    var backdrop = document.createElement('div');
    backdrop.id = 'ofPmocBackdrop';
    backdrop.addEventListener('click', function () {
      document.body.classList.remove('of-sidebar-open');
    });

    // Sidebar izquierdo estilo SGUR-PMOC (emerald-950)
    var sidebar = document.createElement('aside');
    sidebar.id = 'ofPmocSidebar';
    sidebar.setAttribute('aria-label', 'Navegación moderna Calyper OpenFields');

    var navHtml = NAV_TABS.map(function (t) {
      return (
        '<button type="button" class="of-sb-item" data-of-tab="' +
        t.id +
        '"><i class="fas ' +
        t.icon +
        '" aria-hidden="true"></i><span>' +
        t.label +
        '</span></button>'
      );
    }).join('');

    var paletteButtonsHtml = PALETTES.map(function (p) {
      return (
        '<button type="button" class="of-palette-btn" data-of-palette-btn="' +
        p.id +
        '" title="' +
        p.title +
        '"><span class="of-pal-dot" style="background:' +
        p.dot +
        ';"></span><span>' +
        p.label +
        '</span></button>'
      );
    }).join('');

    var isAnalyticsAdmin = Boolean(
      window.caliperIsAnalyticsAdmin || document.querySelector('a[href="analytics/dashboard.php"]')
    );
    var adminNavLinkHtml = isAnalyticsAdmin
      ? '<a href="analytics/dashboard.php" class="of-sb-item" style="text-decoration:none;"><i class="fas fa-globe" aria-hidden="true"></i><span>Analítica Tráfico</span></a>'
      : '';
    var adminTopBtnHtml = isAnalyticsAdmin
      ? '  <a href="analytics/dashboard.php" class="of-tb-classic-btn" style="text-decoration:none;" title="Dashboard privado de tráfico mundial y SEO"><i class="fas fa-globe" aria-hidden="true"></i><span>Analítica</span></a>'
      : '';

    sidebar.innerHTML =
      '<div class="of-sb-brand">' +
      '  <div class="of-sb-brand-stack">' +
      '    <div class="of-sb-brand-top">' +
      '      <div class="of-sb-logo-pill">' +
      '        <img src="imagenes/LogoOpenfields.png" alt="OpenFields" class="of-sb-logo-img" />' +
      '      </div>' +
      '      <button type="button" id="ofSbClose" class="of-sb-close" aria-label="Cerrar menú">&times;</button>' +
      '    </div>' +
      '    <div class="of-sb-brand-texts">' +
      '      <div class="of-sb-title">Calyper</div>' +
      '      <div class="of-sb-subtitle">OpenFields SpA &middot; Forestal</div>' +
      '    </div>' +
      '  </div>' +
      '</div>' +
      '<div class="of-sb-palettes" aria-label="Selector de paleta de colores">' +
      paletteButtonsHtml +
      '</div>' +
      '<nav class="of-sb-nav">' +
      navHtml +
      adminNavLinkHtml +
      '</nav>' +
      '<div class="of-sb-footer">' +
      '  <div class="of-sb-user-card">' +
      '    <div class="of-sb-user-name">' +
      user.replace(/</g, '&lt;') +
      '</div>' +
      '    <span class="of-sb-user-tag">USUARIO AUTENTICADO</span>' +
      '  </div>' +
      '  <button type="button" class="of-sb-btn of-sb-btn-classic" data-of-theme-toggle>' +
      '    <i class="fas fa-undo-alt" aria-hidden="true"></i><span>Vista Clásica</span>' +
      '  </button>' +
      '  <a href="auth/logout.php" class="of-sb-btn of-sb-btn-logout">' +
      '    <i class="fas fa-sign-out-alt" aria-hidden="true"></i><span>Cerrar Sesión</span>' +
      '  </a>' +
      '</div>';

    // Topbar blanco estilo SGUR-PMOC + 6 botones de paleta de colores
    var topbar = document.createElement('header');
    topbar.id = 'ofPmocTopbar';
    topbar.innerHTML =
      '<div class="of-tb-left">' +
      '  <button type="button" id="ofTbBurger" class="of-tb-burger" aria-label="Abrir menú"><i class="fas fa-bars" aria-hidden="true"></i></button>' +
      '  <div>' +
      '    <h2 id="ofTbTitle" class="of-tb-title">Procesa Inventario</h2>' +
      '    <p id="ofTbSub" class="of-tb-sub">Sistema de Validación y Procesamiento de Inventarios Forestales</p>' +
      '  </div>' +
      '</div>' +
      '<div class="of-tb-right">' +
      '  <div class="of-palette-bar" role="group" aria-label="Cambiar paleta de colores">' +
      paletteButtonsHtml +
      '  </div>' +
      '  <div class="of-tb-user-pill">' +
      '    <i class="fas fa-user-check" aria-hidden="true"></i>' +
      '    <span>' +
      user.replace(/</g, '&lt;') +
      '</span>' +
      '    <button type="button" id="ofTbCopyBtn" class="of-tb-copy-btn" title="Copiar identificador de usuario"><i class="fas fa-copy" aria-hidden="true"></i></button>' +
      '  </div>' +
      adminTopBtnHtml +
      '  <button type="button" class="of-tb-classic-btn" data-of-theme-toggle title="Volver al diseño clásico original">' +
      '    <i class="fas fa-undo-alt" aria-hidden="true"></i><span>Vista Clásica</span>' +
      '  </button>' +
      '</div>';

    document.body.insertBefore(backdrop, document.body.firstChild);
    document.body.insertBefore(topbar, document.body.firstChild);
    document.body.insertBefore(sidebar, document.body.firstChild);

    // Eventos del sidebar y topbar
    sidebar.querySelectorAll('.of-sb-item').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var tabId = btn.getAttribute('data-of-tab');
        if (typeof window.openTab === 'function') {
          window.openTab(tabId);
        }
        syncActiveTabUI(tabId);
        document.body.classList.remove('of-sidebar-open');
      });
    });

    var closeBtn = document.getElementById('ofSbClose');
    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        document.body.classList.remove('of-sidebar-open');
      });
    }

    var burgerBtn = document.getElementById('ofTbBurger');
    if (burgerBtn) {
      burgerBtn.addEventListener('click', function () {
        document.body.classList.toggle('of-sidebar-open');
      });
    }

    var copyBtn = document.getElementById('ofTbCopyBtn');
    if (copyBtn) {
      copyBtn.addEventListener('click', function () {
        if (typeof window.copyToClipboard === 'function') {
          window.copyToClipboard(getUsername());
        } else if (navigator.clipboard) {
          navigator.clipboard.writeText(getUsername());
        }
      });
    }

    // Bind toggles y botones de paleta recién creados dentro del shell moderno
    sidebar.querySelectorAll('[data-of-theme-toggle]').forEach(bindToggle);
    topbar.querySelectorAll('[data-of-theme-toggle]').forEach(bindToggle);
    document.querySelectorAll('[data-of-palette-btn]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        applyPalette(btn.getAttribute('data-of-palette-btn'), true);
      });
    });

    var savedPal = 'classic';
    try {
      savedPal = localStorage.getItem(PALETTE_KEY) || 'classic';
    } catch (_e) {}
    applyPalette(savedPal, false);

    // Envolver openTab global para sincronizar sidebar y título automáticamente
    if (typeof window.openTab === 'function' && !window.openTab.__ofWrapped) {
      var origOpenTab = window.openTab;
      var wrapped = function (tabId) {
        var res = origOpenTab.apply(this, arguments);
        syncActiveTabUI(tabId);
        return res;
      };
      wrapped.__ofWrapped = true;
      window.openTab = wrapped;
    }

    enhanceTooltipsOnce();
  }

  function enhanceTooltipsOnce() {
    // 1. Tab 1: Nota de Modelo de estimación de alturas -> ⓘ Info modelos
    var notaBox = document.querySelector('#tab1 .caliper-nota-box');
    if (notaBox) {
      notaBox.classList.add('of-verbose-hidden');
      var headingAltura = notaBox.previousElementSibling;
      if (headingAltura) {
        var h5 = headingAltura.querySelector('h5');
        if (h5) {
          h5.appendChild(
            createInfoChip(
              'Info modelos',
              '<strong>Estimación de alturas (H):</strong> Selecciona cómo Calyper ajustará las alturas no medidas según el DAP (Lineal, Exponencial, Logarítmico o mejor correlación automática).<br><br><a href="#" onclick="openTab(\'tab2\'); return false;">Ver detalle en Modelos de Altura &rarr;</a>'
            )
          );
        }
      }
    }

    // 2. Tab 1: Rangos de Validación -> ⓘ Ayuda
    var rangoHeader = document.querySelector('#tab1 .caliper-rango-header h5');
    if (rangoHeader) {
      rangoHeader.appendChild(
        createInfoChip(
          'Ayuda',
          '<strong>Rangos de validación automática:</strong> Define límites mínimo y máximo aceptados para DAP, Altura, Altura de Poda y Coeficiente de Esbeltez (H/DAP). Los datos fuera de rango se resaltarán en el reporte.'
        )
      );
    }

    // 3. Tab 1: Gráficos a generar -> ⓘ Ayuda
    var grafHeader = document.querySelector('#tab1 .caliper-graficos-header h5');
    if (grafHeader) {
      grafHeader.appendChild(
        createInfoChip(
          'Ayuda',
          '<strong>Gráficos automáticos:</strong> Elige si deseas incluir regresiones DAP–Altura por rodal, estadígrafos y gráficos por parcela en tu archivo de resultados.'
        )
      );
    }

    // 4. Tab 1: Planillas Excel -> ⓘ Formato
    var parcelLabel = document.querySelector('label[for="archivoparcelas"]');
    if (parcelLabel && parcelLabel.parentElement && parcelLabel.parentElement.previousElementSibling) {
      var h5Inv = parcelLabel.parentElement.previousElementSibling.querySelector('h5');
      if (h5Inv) {
        h5Inv.appendChild(
          createInfoChip(
            'Formato Excel',
            '<strong>Planilla de Inventario (.xlsx):</strong> Debe respetar el diseño Suite Calyper. Puedes descargar las plantillas base y ejemplos reales en <a href="#" onclick="openTab(\'tab7\'); return false;">Acerca de Calyper</a>.'
          )
        );
      }
    }

    var volLabel = document.querySelector('label[for="archivovolumen"]');
    if (volLabel && volLabel.parentElement && volLabel.parentElement.previousElementSibling) {
      var h5Vol = volLabel.parentElement.previousElementSibling.querySelector('h5');
      if (h5Vol) {
        h5Vol.appendChild(
          createInfoChip(
            'Nombre obligatorio',
            '<strong>Funciones de Volumen:</strong> El archivo debe llamarse exactamente <code>Modelos-Volumen.xlsx</code> y contener las ecuaciones de volumen por especie.'
          )
        );
      }
    }

    // 5. Tab 9 (Entrega de Resultados): 2 párrafos largos -> ⓘ Cómo funciona
    var tab9Header = document.querySelector('#tab9 > .row:first-child .col-md-12');
    if (tab9Header) {
      var tab9H4 = tab9Header.querySelector('h4');
      var tab9Ps = Array.prototype.slice.call(tab9Header.querySelectorAll('p'));
      if (tab9H4 && tab9Ps.length > 0) {
        var combinedHtml = tab9Ps
          .map(function (p) {
            p.classList.add('of-verbose-hidden');
            return '<div style="margin-bottom:6px;">' + p.innerHTML + '</div>';
          })
          .join('');
        tab9H4.appendChild(createInfoChip('Cómo funciona', combinedHtml));
      }
    }

    // 6. Tab 3 (Modelo de Sitio): párrafos introductorios -> ⓘ Cómo funciona
    var tab3 = document.getElementById('tab3');
    if (tab3) {
      var tab3H4 = tab3.querySelector('h4');
      var introPs = [];
      var sib = tab3H4 ? tab3H4.nextElementSibling : null;
      while (sib && sib.tagName === 'P') {
        introPs.push(sib);
        sib = sib.nextElementSibling;
      }
      if (tab3H4 && introPs.length > 0) {
        var htmlSitio = introPs
          .map(function (p) {
            p.classList.add('of-verbose-hidden');
            return '<div style="margin-bottom:6px;">' + p.innerHTML + '</div>';
          })
          .join('');
        htmlSitio +=
          '<div style="margin-top:6px;padding-top:6px;border-top:1px solid #e2e8f0;"><strong>Variables:</strong> <code>H</code> = Altura dominante (m), <code>Edad</code> = Edad (años), <code>Ec</code> = Edad clave.</div>';
        tab3H4.appendChild(createInfoChip('Cómo funciona', htmlSitio));
      }
    }

    // 7. Tab 5 y Tab 6: párrafos descriptivos -> ⓘ Info
    ['tab5', 'tab6'].forEach(function (tabId) {
      var tabEl = document.getElementById(tabId);
      if (!tabEl) return;
      var h4 = tabEl.querySelector('h4');
      var ps = Array.prototype.slice.call(tabEl.querySelectorAll('.col-md-12 > p'));
      if (h4 && ps.length >= 2) {
        var infoLines = ps.slice(0, ps.length - 1).map(function (p) {
          p.classList.add('of-verbose-hidden');
          return '<div style="margin-bottom:6px;">' + p.innerHTML + '</div>';
        });
        h4.appendChild(createInfoChip('Información', infoLines.join('')));
      }
    });

    document.addEventListener('click', closeAllPopovers);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeAllPopovers();
        document.body.classList.remove('of-sidebar-open');
      }
    });
  }

  function applyPalette(paletteId, persist) {
    var valid = PALETTES.some(function (p) { return p.id === paletteId; });
    var chosen = valid ? paletteId : 'classic';
    document.body.setAttribute('data-of-palette', chosen);

    document.querySelectorAll('[data-of-palette-btn]').forEach(function (btn) {
      var isAct = btn.getAttribute('data-of-palette-btn') === chosen;
      btn.classList.toggle('of-pal-active', isAct);
      btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
    });

    if (persist) {
      try {
        localStorage.setItem(PALETTE_KEY, chosen);
      } catch (_e) {}
    }
  }

  function updateToggleButtons(isModern) {
    document.querySelectorAll('.caliper-header-row [data-of-theme-toggle]').forEach(function (btn) {
      if (isModern) {
        btn.innerHTML = '<i class="fas fa-undo-alt" aria-hidden="true"></i><span>Vista Clásica</span>';
        btn.setAttribute('aria-pressed', 'true');
      } else {
        btn.innerHTML = '<i class="fas fa-magic" aria-hidden="true"></i><span>Vista Moderna</span>';
        btn.setAttribute('aria-pressed', 'false');
      }
    });
  }

  function adjustDataTables() {
    try {
      if (window.jQuery && window.jQuery.fn && window.jQuery.fn.dataTable) {
        window.jQuery.fn.dataTable
          .tables({ visible: true, api: true })
          .columns.adjust()
          .responsive.recalc();
      }
    } catch (_e) {}
  }

  function setModernMode(enabled, persist) {
    if (enabled) {
      buildPmocShellOnce();
      document.body.classList.add('of-modern');
      syncActiveTabUI();
    } else {
      document.body.classList.remove('of-modern');
      document.body.classList.remove('of-sidebar-open');
      closeAllPopovers();
    }

    updateToggleButtons(enabled);
    if (persist) {
      try {
        localStorage.setItem(STORAGE_KEY, enabled ? 'modern' : 'classic');
      } catch (_e) {}
    }

    setTimeout(adjustDataTables, 120);
  }

  function toggleModernMode() {
    setModernMode(!document.body.classList.contains('of-modern'), true);
  }

  function bindToggle(btn) {
    if (btn.__ofBound) return;
    btn.__ofBound = true;
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      toggleModernMode();
    });
  }

  window.openfieldsToggleTheme = toggleModernMode;

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-of-theme-toggle]').forEach(bindToggle);

    var saved = null;
    try {
      saved = localStorage.getItem(STORAGE_KEY);
    } catch (_e) {}

    if (saved === 'modern') {
      setModernMode(true, false);
    } else {
      updateToggleButtons(false);
    }
  });
})();
