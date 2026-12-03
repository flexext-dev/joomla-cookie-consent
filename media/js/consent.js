/**
 * FlexExt Cookie Consent — Vanilla JS GDPR & Google Consent Mode Engine
 * @license GNU General Public License version 2 or later
 */
(function () {
  'use strict';

  if (window.__FLX_CC_INIT__) {
    return;
  }
  window.__FLX_CC_INIT__ = true;

  var cfg = window.FLX_CC_CONFIG || {};
  var COOKIE_NAME = cfg.cookieName || 'flx_cc_consent';
  var COOKIE_DAYS = parseInt(cfg.cookieDays, 10) || 180;
  var ENABLE_GCM = cfg.gcm !== false;

  function readConsent() {
    var prefix = COOKIE_NAME + '=';
    var parts = document.cookie.split(';');
    for (var i = 0; i < parts.length; i++) {
      var c = parts[i].trim();
      if (c.indexOf(prefix) === 0) {
        try {
          var parsed = JSON.parse(decodeURIComponent(c.substring(prefix.length)));
          if (parsed && typeof parsed === 'object') {
            return parsed;
          }
        } catch (e) {
          return null;
        }
      }
    }
    return null;
  }

  function writeConsent(state) {
    var d = new Date();
    d.setTime(d.getTime() + COOKIE_DAYS * 86400000);
    var secure = window.location.protocol === 'https:' ? ';Secure' : '';
    document.cookie = COOKIE_NAME + '=' + encodeURIComponent(JSON.stringify(state))
      + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax' + secure;
  }

  function unlockScripts(state) {
    var allowed = { necessary: true, analytics: !!state.analytics, marketing: !!state.marketing };
    var nodes = document.querySelectorAll('script[type="text/plain"][data-flx-consent]');
    for (var i = 0; i < nodes.length; i++) {
      var el = nodes[i];
      var cat = (el.getAttribute('data-flx-consent') || '').toLowerCase();
      if (allowed[cat] && !el.hasAttribute('data-flx-executed')) {
        el.setAttribute('data-flx-executed', '1');
        var s = document.createElement('script');
        for (var j = 0; j < el.attributes.length; j++) {
          var a = el.attributes[j];
          if (a.name !== 'type' && a.name !== 'data-flx-consent' && a.name !== 'data-flx-executed') {
            s.setAttribute(a.name, a.value);
          }
        }
        s.type = 'text/javascript';
        if (el.textContent) {
          s.textContent = el.textContent;
        }
        el.parentNode.insertBefore(s, el.nextSibling);
        el.parentNode.removeChild(el);
      }
    }
  }

  function applyConsent(state) {
    var signals = {
      analytics_storage: state.analytics ? 'granted' : 'denied',
      ad_storage: state.marketing ? 'granted' : 'denied',
      ad_user_data: state.marketing ? 'granted' : 'denied',
      ad_personalization: state.marketing ? 'granted' : 'denied',
      functionality_storage: 'granted',
      security_storage: 'granted'
    };

    if (ENABLE_GCM) {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push(['consent', 'update', signals]);
      window.dataLayer.push({
        event: 'flx_consent_update',
        consent_signals: signals,
        consent_timestamp: new Date().toISOString()
      });
    }

    try {
      document.dispatchEvent(new CustomEvent('flexext:consent', {
        detail: {
          necessary: true,
          analytics: !!state.analytics,
          marketing: !!state.marketing,
          signals: signals
        }
      }));
    } catch (e) {
      // Ignore environments without CustomEvent
    }

    unlockScripts(state);
  }

  function init() {
    var root = document.getElementById('flx-cc-root');
    if (!root) {
      return;
    }
    var banner = document.getElementById('flx-cc-banner');
    var modal = document.getElementById('flx-cc-modal');
    var reopen = document.getElementById('flx-cc-reopen');
    var cbAnalytics = document.getElementById('flx-cc-opt-analytics');
    var cbMarketing = document.getElementById('flx-cc-opt-marketing');

    function syncCheckboxes(state) {
      if (cbAnalytics) cbAnalytics.checked = !!(state && state.analytics);
      if (cbMarketing) cbMarketing.checked = !!(state && state.marketing);
    }

    function showBanner() {
      if (banner) banner.hidden = false;
      if (reopen) reopen.hidden = true;
    }

    function hideAll() {
      if (banner) banner.hidden = true;
      if (modal) modal.hidden = true;
      if (reopen) reopen.hidden = false;
    }

    function openModal() {
      syncCheckboxes(readConsent() || { analytics: false, marketing: false });
      if (modal) {
        modal.hidden = false;
        var closeBtn = modal.querySelector('[data-flx-cc-action="close"]');
        if (closeBtn) closeBtn.focus();
      }
    }

    function saveChoice(analytics, marketing) {
      var state = { necessary: true, analytics: !!analytics, marketing: !!marketing, ts: Date.now() };
      writeConsent(state);
      applyConsent(state);
      hideAll();
    }

    var existing = readConsent();
    if (existing) {
      applyConsent(existing);
      hideAll();
    } else {
      showBanner();
    }

    root.addEventListener('click', function (ev) {
      var btn = ev.target && ev.target.closest ? ev.target.closest('[data-flx-cc-action]') : null;
      if (!btn) {
        if (ev.target === modal) {
          modal.hidden = true;
        }
        return;
      }
      var act = btn.getAttribute('data-flx-cc-action');
      if (act === 'accept') {
        saveChoice(true, true);
      } else if (act === 'reject') {
        saveChoice(false, false);
      } else if (act === 'prefs') {
        openModal();
      } else if (act === 'save') {
        saveChoice(cbAnalytics ? cbAnalytics.checked : false, cbMarketing ? cbMarketing.checked : false);
      } else if (act === 'close') {
        if (modal) modal.hidden = true;
        if (!readConsent()) {
          showBanner();
        } else if (reopen) {
          reopen.hidden = false;
        }
      }
    });

    if (reopen) {
      reopen.addEventListener('click', openModal);
    }

    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' && modal && !modal.hidden) {
        modal.hidden = true;
      }
    });

    window.FlexExtCookieConsent = {
      openPreferences: openModal,
      getConsent: readConsent
    };
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
