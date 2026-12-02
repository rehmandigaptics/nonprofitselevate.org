(function () {
  'use strict';

  var FORM_EMBED_SRC = 'https://links.360growthlab.com/js/form_embed.js';
  var iframeLoaded = false;
  var embedScriptLoaded = false;
  var embedScriptLoading = false;

  function loadScript(src, callback) {
    var script = document.createElement('script');
    script.src = src;
    script.defer = true;
    script.onload = function () {
      if (typeof callback === 'function') {
        callback();
      }
    };
    document.body.appendChild(script);
  }

  function loadConsultationEmbed(callback) {
    if (embedScriptLoaded) {
      if (typeof callback === 'function') {
        callback();
      }
      return;
    }

    if (embedScriptLoading) {
      document.addEventListener('elev:form-embed-ready', function onReady() {
        document.removeEventListener('elev:form-embed-ready', onReady);
        if (typeof callback === 'function') {
          callback();
        }
      });
      return;
    }

    embedScriptLoading = true;
    loadScript(FORM_EMBED_SRC, function () {
      embedScriptLoaded = true;
      embedScriptLoading = false;
      document.dispatchEvent(new CustomEvent('elev:form-embed-ready'));
      if (typeof callback === 'function') {
        callback();
      }
    });
  }

  function loadConsultationIframe() {
    var iframe = document.getElementById('inline-AZjsLNdVAtI6nDyB9cuE');

    if (!iframe || iframeLoaded) {
      return;
    }

    var src = iframe.getAttribute('data-src');

    if (!src) {
      return;
    }

    iframe.setAttribute('src', src);
    iframe.removeAttribute('data-src');
    iframeLoaded = true;
  }

  function ensureConsultationAssets(callback) {
    loadConsultationIframe();
    loadConsultationEmbed(callback);
  }

  function initLazyConsultation() {
    document.querySelectorAll('.js-book-consultation').forEach(function (trigger) {
      trigger.addEventListener('mouseenter', function preloadOnHover() {
        ensureConsultationAssets();
        trigger.removeEventListener('mouseenter', preloadOnHover);
      }, { once: true });

      trigger.addEventListener('focus', function preloadOnFocus() {
        ensureConsultationAssets();
        trigger.removeEventListener('focus', preloadOnFocus);
      }, { once: true });

      trigger.addEventListener('click', function () {
        ensureConsultationAssets();
      });
    });
  }

  function initLazyImages() {
    document.querySelectorAll('img:not([loading])').forEach(function (img, index) {
      if (index === 0 && img.closest('.elev-rsp-hero, .hero-section')) {
        img.setAttribute('fetchpriority', 'high');
        img.setAttribute('decoding', 'async');
        return;
      }

      if (!img.closest('header, .elev-rsp-header')) {
        img.setAttribute('loading', 'lazy');
        img.setAttribute('decoding', 'async');
      }
    });
  }

  window.ElevPerf = {
    ensureConsultationAssets: ensureConsultationAssets,
    loadConsultationIframe: loadConsultationIframe,
    loadConsultationEmbed: loadConsultationEmbed
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initLazyConsultation();
      initLazyImages();
    });
  } else {
    initLazyConsultation();
    initLazyImages();
  }
})();
