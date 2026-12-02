(function () {
  'use strict';

  var consultationModal = document.getElementById('consultationModal');
  var consultationIframeWrap = document.querySelector('.elev-consultation-iframe-wrap');
  var consultationIframe = document.getElementById('inline-AZjsLNdVAtI6nDyB9cuE');
  var navbarCollapse = document.getElementById('mainNavbar');

  function getConsultationIframeMaxHeight() {
    var isMobile = window.matchMedia('(max-width: 575.98px)').matches;

    if (isMobile) {
      return Math.max(280, window.innerHeight - 88);
    }

    return Math.min(window.innerHeight * 0.72, 760);
  }

  function getConsultationIframeHeight() {
    if (!consultationIframe) {
      return 0;
    }

    var inlineHeight = parseInt(consultationIframe.style.height, 10);

    if (inlineHeight > 0) {
      return inlineHeight;
    }

    return consultationIframe.getBoundingClientRect().height;
  }

  function syncConsultationIframeWrap() {
    if (!consultationIframeWrap || !consultationIframe) {
      return;
    }

    var iframeHeight = getConsultationIframeHeight();

    if (!iframeHeight) {
      return;
    }

    var maxHeight = getConsultationIframeMaxHeight();
    var nextHeight = Math.min(iframeHeight, maxHeight);

    consultationIframeWrap.style.height = nextHeight + 'px';
    consultationIframeWrap.style.overflowY = iframeHeight > maxHeight ? 'auto' : 'hidden';
  }

  function refreshElevAnimations() {
    if (window.ElevAnimations && typeof window.ElevAnimations.refresh === 'function') {
      window.ElevAnimations.refresh();
    } else if (window.ScrollTrigger) {
      window.ScrollTrigger.refresh();
    }
  }

  function requestConsultationIframeResize() {
    if (consultationIframe && consultationIframe.contentWindow) {
      consultationIframe.contentWindow.postMessage('[iFrameSizer]resize', '*');
    }

    syncConsultationIframeWrap();
    refreshElevAnimations();
  }

  function initConsultationIframeAutoResize() {
    if (!consultationModal || !consultationIframeWrap || !consultationIframe) {
      return;
    }

    var resizeObserver = new MutationObserver(syncConsultationIframeWrap);
    resizeObserver.observe(consultationIframe, {
      attributes: true,
      attributeFilter: ['style']
    });

    window.addEventListener('message', function (event) {
      if (typeof event.data === 'string' && event.data.indexOf('[iFrameSizer]') === 0) {
        syncConsultationIframeWrap();
      }
    });

    window.addEventListener('resize', function () {
      if (consultationModal.classList.contains('show')) {
        syncConsultationIframeWrap();
      }
    });

    consultationModal.addEventListener('shown.bs.modal', function () {
      requestConsultationIframeResize();
      window.setTimeout(requestConsultationIframeResize, 150);
      window.setTimeout(requestConsultationIframeResize, 500);
      refreshElevAnimations();
    });
  }

  initConsultationIframeAutoResize();

  // Booking triggers: explicit .js-book-consultation plus any dead-end CTA
  // link (href="#") so no call-to-action is a broken link. Excludes Bootstrap
  // toggles (dropdowns, modals, carousels) and real in-page anchors.
  var bookingTriggers = document.querySelectorAll(
    '.js-book-consultation, a[href="#"]:not(.dropdown-toggle):not([data-bs-toggle]):not([data-bs-slide])'
  );

  bookingTriggers.forEach(function (trigger) {
    trigger.addEventListener('click', function (event) {
      event.preventDefault();

      if (navbarCollapse && navbarCollapse.classList.contains('show')) {
        var collapseInstance = bootstrap.Collapse.getInstance(navbarCollapse);
        if (collapseInstance) {
          collapseInstance.hide();
        }
      }

      if (window.ElevPerf && typeof window.ElevPerf.ensureConsultationAssets === 'function') {
        window.ElevPerf.ensureConsultationAssets(function () {
          if (consultationModal) {
            bootstrap.Modal.getOrCreateInstance(consultationModal).show();
          }
        });
      } else if (consultationModal) {
        bootstrap.Modal.getOrCreateInstance(consultationModal).show();
      }
    });
  });

  function initServicesDropdownHover() {
    var servicesDropdown = document.querySelector('.elev-rsp-nav-dropdown');
    var servicesToggle = servicesDropdown ? servicesDropdown.querySelector('.dropdown-toggle') : null;
    var servicesMenu = servicesDropdown ? servicesDropdown.querySelector('.dropdown-menu') : null;
    var desktopQuery = window.matchMedia('(min-width: 1025px)');
    var dropdownInstance = null;
    var hideTimer = null;

    if (!servicesDropdown || !servicesToggle || !servicesMenu) {
      return;
    }

    function isDesktop() {
      return desktopQuery.matches;
    }

    function clearHideTimer() {
      if (hideTimer) {
        window.clearTimeout(hideTimer);
        hideTimer = null;
      }
    }

    function openServicesMenu() {
      servicesDropdown.classList.add('is-open');
      servicesToggle.setAttribute('aria-expanded', 'true');
      servicesToggle.classList.add('show');
      servicesMenu.classList.add('show');
    }

    function closeServicesMenu() {
      servicesDropdown.classList.remove('is-open');
      servicesToggle.setAttribute('aria-expanded', 'false');
      servicesToggle.classList.remove('show');
      servicesMenu.classList.remove('show');
    }

    function enableDesktopMode() {
      if (dropdownInstance) {
        dropdownInstance.dispose();
        dropdownInstance = null;
      }

      servicesToggle.removeAttribute('data-bs-toggle');
      servicesToggle.removeAttribute('data-bs-auto-close');
      closeServicesMenu();
    }

    function enableMobileMode() {
      clearHideTimer();
      closeServicesMenu();
      servicesToggle.setAttribute('data-bs-toggle', 'dropdown');
      servicesToggle.setAttribute('data-bs-auto-close', 'outside');
      dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(servicesToggle, { autoClose: 'outside' });
    }

    function applyServicesDropdownMode() {
      if (isDesktop()) {
        enableDesktopMode();
      } else {
        enableMobileMode();
      }
    }

    servicesDropdown.addEventListener('mouseenter', function () {
      if (!isDesktop()) {
        return;
      }

      clearHideTimer();
      openServicesMenu();
    });

    servicesDropdown.addEventListener('mouseleave', function () {
      if (!isDesktop()) {
        return;
      }

      hideTimer = window.setTimeout(closeServicesMenu, 120);
    });

    servicesToggle.addEventListener('click', function (event) {
      if (isDesktop()) {
        event.preventDefault();
      }
    });

    desktopQuery.addEventListener('change', applyServicesDropdownMode);
    applyServicesDropdownMode();
  }

  initServicesDropdownHover();

  if (navbarCollapse) {
    navbarCollapse.addEventListener('hidden.bs.collapse', function () {
      navbarCollapse.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {
        menu.classList.remove('show');
      });

      navbarCollapse.querySelectorAll('.dropdown-toggle[aria-expanded="true"]').forEach(function (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
      });

      refreshElevAnimations();
    });

    navbarCollapse.addEventListener('shown.bs.collapse', refreshElevAnimations);
  }
})();
