/**
 * Tracker liviano de tráfico mundial para SistemaCaliper (ahusa.cl / OpenFields SpA).
 * Registra visitas, origen (Google/LinkedIn/IA/UTM), idioma, pantalla y conversiones clave en MySQL.
 */
(function () {
  if (window.__caliperTrackerLoaded) return;
  window.__caliperTrackerLoaded = true;

  var ENDPOINT = '/analytics/track.php';
  var SESSION_KEY = 'caliper_analytics_sid_v1';
  var UTM_KEY = 'caliper_analytics_utm_v1';

  function getSessionId() {
    try {
      var sid = sessionStorage.getItem(SESSION_KEY);
      if (!sid) {
        sid = 's_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10);
        sessionStorage.setItem(SESSION_KEY, sid);
      }
      return sid;
    } catch (e) {
      return 's_' + Date.now().toString(36);
    }
  }

  function getUtmParams() {
    var params = new URLSearchParams(window.location.search || '');
    var fresh = {
      utm_source: params.get('utm_source') || '',
      utm_medium: params.get('utm_medium') || '',
      utm_campaign: params.get('utm_campaign') || '',
      utm_term: params.get('utm_term') || '',
    };
    try {
      if (fresh.utm_source || fresh.utm_campaign) {
        sessionStorage.setItem(UTM_KEY, JSON.stringify(fresh));
        return fresh;
      }
      var stored = sessionStorage.getItem(UTM_KEY);
      if (stored) return JSON.parse(stored);
    } catch (e) {
      // ignorar
    }
    return fresh;
  }

  function detectPageLang() {
    var bodyLang = document.body && document.body.getAttribute('data-caliper-lang');
    if (bodyLang) return bodyLang;
    var htmlLang = document.documentElement && document.documentElement.getAttribute('lang');
    return (htmlLang || 'es').slice(0, 5).toLowerCase();
  }

  function sendEvent(eventType, meta) {
    try {
      var utm = getUtmParams();
      var payload = {
        event_type: eventType || 'pageview',
        session_id: getSessionId(),
        page_path: window.location.pathname || '/',
        page_lang: detectPageLang(),
        browser_lang: navigator.language || navigator.userLanguage || '',
        referrer_url: document.referrer || '',
        utm_source: utm.utm_source || '',
        utm_medium: utm.utm_medium || '',
        utm_campaign: utm.utm_campaign || '',
        utm_term: utm.utm_term || '',
        screen_res: (window.screen ? window.screen.width + 'x' + window.screen.height : ''),
        meta: meta || null,
      };

      var body = JSON.stringify(payload);
      if (navigator.sendBeacon) {
        var blob = new Blob([body], { type: 'application/json' });
        navigator.sendBeacon(ENDPOINT, blob);
      } else {
        fetch(ENDPOINT, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: body,
          keepalive: true,
        }).catch(function () {});
      }
    } catch (e) {
      // nunca afectar la experiencia del usuario
    }
  }

  window.caliperTrack = sendEvent;

  function bindEvents() {
    // 1. Registrar pageview inicial
    sendEvent('pageview', { title: (document.title || '').slice(0, 120) });

    // 2. Elementos declarativos data-track-event (landings SEO y nuevos CTAs)
    document.addEventListener('click', function (ev) {
      var el = ev.target && ev.target.closest ? ev.target.closest('[data-track-event]') : null;
      if (el) {
        var evName = el.getAttribute('data-track-event');
        if (evName) {
          sendEvent(evName, { label: (el.textContent || '').trim().slice(0, 80) });
        }
      }
    });

    // 3. Botones principales existentes en SistemaCaliper (index.php)
    var buttonMap = {
      demoModeButton: 'click_demo',
      resultadosbutton: 'download_examples',
      modelobutton: 'download_templates',
      manualbutton: 'download_manual',
      Formabutton: 'download_forms',
      procesarBtn: 'process_inventory',
      validarModelo: 'calc_site_index',
      expertModeButton: 'cta_enter_app',
      downloadbutton: 'cta_enter_app',
      loginModeButton: 'login_click',
    };

    Object.keys(buttonMap).forEach(function (id) {
      var node = document.getElementById(id);
      if (node) {
        node.addEventListener('click', function () {
          sendEvent(buttonMap[id], { elementId: id });
        });
      }
    });

    // 4. Seguimiento de pestañas exploradas dentro de Calyper
    var tabLinks = document.querySelectorAll('[data-tab]');
    tabLinks.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var tabId = btn.getAttribute('data-tab');
        if (tabId) {
          sendEvent('tab_switch', { tab: tabId, label: (btn.textContent || '').trim().slice(0, 50) });
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindEvents);
  } else {
    bindEvents();
  }
})();
