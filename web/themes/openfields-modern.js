/**
 * openfields-modern.js
 * Controlador exclusivo para usuarios autenticados en SistemaCaliper (ahusa.cl).
 * - Por defecto mantiene la vista clásica 100% intacta.
 * - Solo al hacer clic en el botón "Vista Moderna" activa `body.of-modern`.
 * - Encapsula textos explicativos largos en etiquetas interactivas de información (ⓘ)
 *   visibles al pasar el mouse (hover) o tocar en móvil, manteniendo el contenido intacto.
 */
(function () {
  'use strict';

  var STORAGE_KEY = 'openfields_caliper_ui_mode';
  var enhancedOnce = false;

  function createInfoChip(labelText, htmlBody) {
    var wrap = document.createElement('span');
    wrap.className = 'of-info-wrap of-only-modern';

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'of-info-badge';
    btn.setAttribute('aria-expanded', 'false');
    btn.innerHTML = '<i class="fas fa-info-circle" aria-hidden="true"></i><span>' + labelText + '</span>';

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

  function enhanceTooltipsOnce() {
    if (enhancedOnce) return;
    enhancedOnce = true;

    // 1. Tab 1: Nota de Modelo de estimación de alturas -> tooltip ⓘ
    var notaBox = document.querySelector('#tab1 .caliper-nota-box');
    if (notaBox) {
      notaBox.classList.add('of-verbose-hidden');
      var headingAltura = notaBox.previousElementSibling;
      if (headingAltura) {
        var h5 = headingAltura.querySelector('h5');
        if (h5) {
          var chipAltura = createInfoChip(
            'Info modelos',
            '<strong>Estimación de alturas (H):</strong> Selecciona cómo Calyper ajustará las alturas no medidas según el DAP (Lineal, Exponencial, Logarítmico o mejor correlación automática). <br><br><a href="#" onclick="openTab(\'tab2\'); return false;">Ir a detalle en Modelos de Altura &rarr;</a>'
          );
          h5.appendChild(chipAltura);
        }
      }
    }

    // 2. Tab 1: Rangos de Validación -> tooltip ⓘ explicativo
    var rangoHeader = document.querySelector('#tab1 .caliper-rango-header h5');
    if (rangoHeader) {
      rangoHeader.appendChild(
        createInfoChip(
          'Ayuda',
          '<strong>Rangos de validación automática:</strong> Define los límites mínimo y máximo aceptados para DAP, Altura, Altura de Poda y Coeficiente de Esbeltez (H/DAP). Los registros fuera de rango se marcarán en el reporte de validación.'
        )
      );
    }

    // 3. Tab 1: Gráficos a generar -> tooltip ⓘ explicativo
    var grafHeader = document.querySelector('#tab1 .caliper-graficos-header h5');
    if (grafHeader) {
      grafHeader.appendChild(
        createInfoChip(
          'Ayuda',
          '<strong>Gráficos automáticos:</strong> Elige si deseas incluir regresiones DAP–Altura por rodal, estadígrafos y dispersión por parcela en tu paquete de resultados.'
        )
      );
    }

    // 4. Tab 1: Planillas Excel -> tooltip ⓘ con requisitos del archivo
    var parcelLabel = document.querySelector('label[for="archivoparcelas"]');
    if (parcelLabel && parcelLabel.parentElement && parcelLabel.parentElement.previousElementSibling) {
      var h5Inv = parcelLabel.parentElement.previousElementSibling.querySelector('h5');
      if (h5Inv) {
        h5Inv.appendChild(
          createInfoChip(
            'Formato Excel',
            '<strong>Planilla de Inventario (.xlsx):</strong> Sube tu planilla en formato Suite Calyper. Si necesitas las plantillas base y ejemplos reales, puedes descargarlas en <a href="#" onclick="openTab(\'tab7\'); return false;">Acerca de Calyper</a>.'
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
            '<strong>Funciones de Volumen:</strong> El archivo debe llamarse exactamente <code>Modelos-Volumen.xlsx</code> y contener las ecuaciones de volumen asociadas a cada especie del inventario.'
          )
        );
      }
    }

    // 5. Tab 9 (Entrega de Resultados): encapsular los 2 párrafos explicativos en chip ⓘ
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

    // 6. Tab 3 (Modelo de Sitio): encapsular párrafos introductorios en chip ⓘ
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
          '<div style="margin-top:6px;padding-top:6px;border-top:1px solid #dfe7e0;"><strong>Variables:</strong> <code>H</code> = Altura dominante (m), <code>Edad</code> = Edad (años), <code>Ec</code> = Edad clave.</div>';
        tab3H4.appendChild(createInfoChip('Cómo funciona', htmlSitio));
      }
    }

    // 7. Tab 5 y Tab 6: encapsular párrafos descriptivos extensos en chip ⓘ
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
        h4.appendChild(createInfoChip('Información del módulo', infoLines.join('')));
      }
    });

    document.addEventListener('click', closeAllPopovers);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeAllPopovers();
    });
  }

  function updateToggleButtons(isModern) {
    document.querySelectorAll('[data-of-theme-toggle]').forEach(function (btn) {
      if (isModern) {
        btn.innerHTML = '<i class="fas fa-undo-alt" aria-hidden="true"></i><span>Vista Clásica</span>';
        btn.setAttribute('aria-pressed', 'true');
        btn.title = 'Volver al diseño clásico original de Calyper';
      } else {
        btn.innerHTML = '<i class="fas fa-sparkles fa-magic" aria-hidden="true"></i><span>Vista Moderna</span>';
        btn.setAttribute('aria-pressed', 'false');
        btn.title = 'Activar diseño moderno y minimalista OpenFields';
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
    } catch (_e) {
      // ignorar si DataTables aún no está inicializado
    }
  }

  function setModernMode(enabled, persist) {
    if (enabled) {
      enhanceTooltipsOnce();
      document.body.classList.add('of-modern');
    } else {
      document.body.classList.remove('of-modern');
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
    var active = document.body.classList.contains('of-modern');
    setModernMode(!active, true);
  }

  window.openfieldsToggleTheme = toggleModernMode;

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-of-theme-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        toggleModernMode();
      });
    });

    // Solo restaurar modo moderno si el usuario autenticado lo activó previamente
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
