(function () {
  'use strict';

  var CARD_SELECTOR = [
    '[data-elev-animate="card"]',
    '.service-card',
    '.compact-card',
    '.large-card',
    '.stats-card',
    '.logo-card',
    '.consult-card',
    '.volpg-feature-card',
    '.crmnp-feature-card',
    '.brdnp-service-card',
    '.grantnp-service-card',
    '.spk-feature-card',
    '.en-feature-card',
    '.cl-feature-card',
    '.elev-np-feature-card',
    '.enp-value-item',
    '.enp-stats-card',
    '.help-item',
    '.why-item'
  ].join(',');

  var FLOW_SELECTOR = [
    '[data-elev-animate="flow-item"]',
    '.consult-step',
    '.volpg-flow-item',
    '.dnrpg-donor-step',
    '.spk-process-item',
    '.crmnp-flow-item',
    '.grantnp-flow-item',
    '.brdnp-flow-item'
  ].join(',');

  var CTA_SELECTOR = [
    '[data-elev-animate="cta"]',
    '.final-cta',
    '.consult-cta',
    '.enp-cta-section',
    '.volpg-cta-section',
    '.crmnp-cta-section',
    '.brdnp-cta-section',
    '.grantnp-bottom-cta',
    '.dnrpg-donor-cta-section',
    '.spk-cta-section',
    '.en-cta-section',
    '.cl-cta-section',
    '.elev-np-cta-section',
    '.cl-bottom-cta',
    '.en-bottom-cta',
    '.consult-cta-section',
    '.crmnp-bottom-cta-section'
  ].join(',');

  var HEADING_SELECTOR = [
    '[data-elev-animate="heading"]',
    '.section-heading',
    '.consult-section-title',
    '.enp-section-heading',
    '.volpg-section-heading',
    '.crmnp-section-heading',
    '.brdnp-section-heading',
    '.grantnp-section-heading',
    '.spk-section-heading',
    '.en-section-heading',
    '.cl-section-heading',
    '.elev-np-section-heading',
    '.dnrpg-donor-section-heading'
  ].join(',');

  function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function refreshScrollTriggers() {
    if (window.ScrollTrigger) {
      window.ScrollTrigger.refresh();
    }
  }

  function initElevAnimations() {
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
      document.documentElement.classList.add('js-elev-ready');
      return;
    }

    gsap.registerPlugin(ScrollTrigger);

    if (prefersReducedMotion()) {
      document.documentElement.classList.add('js-elev-reduced-motion', 'js-elev-ready');
      gsap.set('[data-elev-animate]', { clearProps: 'all', opacity: 1 });
      return;
    }

    gsap.defaults({
      ease: 'power2.out',
      duration: 0.55
    });

    var mm = gsap.matchMedia();

    mm.add('(min-width: 1025px)', function () {
      return runAnimations(28, 0.55);
    });

    mm.add('(max-width: 1024px)', function () {
      return runAnimations(18, 0.45);
    });

    document.documentElement.classList.add('js-elev-ready');
    window.addEventListener('load', refreshScrollTriggers);
    window.ElevAnimations = { refresh: refreshScrollTriggers };
  }

  function runAnimations(distance, duration) {
    var triggers = [];

    triggers.push(gsap.from('main', {
      opacity: 0,
      duration: 0.35,
      ease: 'power1.out'
    }));

    var heroContent = document.querySelectorAll(
      '.elev-rsp-hero .hero-content > *:not(.elev-rsp-home-hero-btns), .elev-rsp-hero .enp-hero-title, .elev-rsp-hero .enp-eyebrow, .elev-rsp-hero .enp-title-line, .elev-rsp-hero .consult-hero-content > h1, .elev-rsp-hero .consult-hero-content > .consult-line, .elev-rsp-hero .consult-hero-content > p, .elev-rsp-hero .volpg-hero-content > *, .elev-rsp-hero .crmnp-hero-content > h1, .elev-rsp-hero .crmnp-hero-content > p, .elev-rsp-hero .spk-hero-content > *, .elev-rsp-hero .en-hero-content > *, .elev-rsp-hero .cl-hero-content > *, .elev-rsp-hero .brdnp-hero-content > *, .elev-rsp-hero .grantnp-hero-content > *, .elev-rsp-hero .elev-np-hero-copy > *, .elev-rsp-hero .dnrpg-donor-hero-content > *'
    );

    if (heroContent.length) {
      triggers.push(gsap.from(heroContent, {
        opacity: 0,
        y: distance,
        duration: duration,
        stagger: 0.08,
        ease: 'power2.out'
      }));
    }

    gsap.utils.toArray(HEADING_SELECTOR).forEach(function (el) {
      triggers.push(gsap.from(el, {
        opacity: 0,
        y: distance * 0.7,
        duration: duration,
        scrollTrigger: {
          trigger: el,
          start: 'top 85%',
          toggleActions: 'play none none none',
          once: true
        }
      }));
    });

    triggers.push(ScrollTrigger.batch(CARD_SELECTOR, {
      start: 'top 88%',
      once: true,
      onEnter: function (batch) {
        gsap.from(batch, {
          opacity: 0,
          y: distance,
          scale: 0.98,
          duration: duration,
          stagger: 0.06,
          ease: 'power2.out'
        });
      }
    }));

    triggers.push(ScrollTrigger.batch(FLOW_SELECTOR, {
      start: 'top 90%',
      once: true,
      onEnter: function (batch) {
        gsap.from(batch, {
          opacity: 0,
          y: distance * 0.8,
          duration: duration * 0.9,
          stagger: 0.05,
          ease: 'power2.out'
        });
      }
    }));

    gsap.utils.toArray(CTA_SELECTOR).forEach(function (el) {
      triggers.push(gsap.from(el, {
        opacity: 0,
        y: distance * 0.6,
        scale: 0.98,
        duration: duration,
        scrollTrigger: {
          trigger: el,
          start: 'top 88%',
          toggleActions: 'play none none none',
          once: true
        }
      }));
    });

    if (window.matchMedia('(min-width: 1025px)').matches) {
      gsap.utils.toArray('[data-elev-animate="split"], .elev-rsp-split-row').forEach(function (row) {
        // Direct children only — nested cols (e.g. .why-item.col-lg-3) are
        // animated separately via CARD_SELECTOR; double gsap.from() races
        // can leave them stuck at opacity: 0.
        var cols = row.querySelectorAll(':scope > [class*="col-"]');

        if (!cols.length) {
          return;
        }

        triggers.push(gsap.from(cols, {
          opacity: 0,
          y: distance * 0.8,
          duration: duration,
          stagger: 0.1,
          scrollTrigger: {
            trigger: row,
            start: 'top 85%',
            toggleActions: 'play none none none',
            once: true
          }
        }));
      });
    }

    return function () {
      triggers.forEach(function (t) {
        if (t && t.kill) {
          t.kill();
        }
      });
      ScrollTrigger.getAll().forEach(function (st) {
        st.kill();
      });
    };
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initElevAnimations);
  } else {
    initElevAnimations();
  }
})();
