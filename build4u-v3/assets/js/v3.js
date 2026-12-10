(function () {
  'use strict';
  document.documentElement.classList.add('b4v3-motion');
  var menu = document.querySelector('.b4v3-menu-toggle');
  var nav = document.querySelector('.b4v3-nav');
  if (menu && nav) {
    menu.addEventListener('click', function () {
      var open = menu.getAttribute('aria-expanded') === 'true';
      menu.setAttribute('aria-expanded', String(!open));
      menu.setAttribute('aria-label', open ? 'Open navigation' : 'Close navigation');
      nav.classList.toggle('is-open', !open);
    });
    nav.addEventListener('click', function (event) {
      if (event.target.closest('a')) {
        nav.classList.remove('is-open');
        menu.setAttribute('aria-expanded', 'false');
        menu.setAttribute('aria-label', 'Open navigation');
      }
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        menu.setAttribute('aria-expanded', 'false');
        menu.focus();
      }
    });
  }
  var reveals = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var observer = new IntersectionObserver(function (entries, io) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });
    reveals.forEach(function (element) { observer.observe(element); });
  } else {
    reveals.forEach(function (element) { element.classList.add('is-visible'); });
  }
  var checklist = document.querySelector('[data-checklist]');
  if (checklist) {
    var counter = document.querySelector('[data-checklist-count]');
    var boxes = checklist.querySelectorAll('input[type="checkbox"]');
    var updateCount = function () {
      var checked = checklist.querySelectorAll('input[type="checkbox"]:checked').length;
      if (counter) counter.textContent = String(checked);
      checklist.classList.toggle('has-checked', checked > 0);
    };
    boxes.forEach(function (box) { box.addEventListener('change', updateCount); });
  }
  var hero = document.querySelector('.b4v3-home-hero');
  if (hero && !window.matchMedia('(prefers-reduced-motion: reduce)').matches && window.matchMedia('(pointer: fine)').matches) {
    var visual = hero.querySelector('.b4v3-home-hero__image');
    hero.addEventListener('pointermove', function (event) {
      if (!visual) return;
      var rect = hero.getBoundingClientRect();
      var x = ((event.clientX - rect.left) / rect.width - 0.5) * 5;
      var y = ((event.clientY - rect.top) / rect.height - 0.5) * 4;
      visual.style.setProperty('--b4v3-x', x.toFixed(2) + 'px');
      visual.style.setProperty('--b4v3-y', y.toFixed(2) + 'px');
      visual.style.transform = 'scale(1.04) translate(' + x.toFixed(2) + 'px,' + y.toFixed(2) + 'px)';
    }, { passive: true });
    hero.addEventListener('pointerleave', function () { if (visual) visual.style.transform = ''; });
  }
}());
