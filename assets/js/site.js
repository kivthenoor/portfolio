// Small progressive enhancements. Everything on the page works without this file.
(function () {
  'use strict';

  var root = document.documentElement;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  // ── Theme toggle ─────────────────────────────────────────────
  var toggle = document.querySelector('[data-theme-toggle]');
  function syncToggleLabel() {
    if (!toggle) return;
    var dark = root.getAttribute('data-theme') === 'dark';
    toggle.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');
  }
  syncToggleLabel();
  if (toggle) {
    toggle.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('theme', next); } catch (e) {}
      syncToggleLabel();
    });
  }

  // ── Top bar border and current section in the nav ────────────
  var topbar = document.querySelector('[data-topbar]');
  function onScroll() { if (topbar) topbar.classList.toggle('is-scrolled', window.scrollY > 8); }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  var navLinks = Array.prototype.slice.call(document.querySelectorAll('[data-nav]'));
  if ('IntersectionObserver' in window && navLinks.length) {
    var current = null;
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        current = entry.target.id;
        navLinks.forEach(function (a) {
          var on = a.getAttribute('data-nav') === current;
          a.classList.toggle('is-current', on);
          if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    navLinks.forEach(function (a) {
      var section = document.getElementById(a.getAttribute('data-nav'));
      if (section) spy.observe(section);
    });
  }

  // ── Phone preview: buttons switch the app; it also cycles until touched ─
  var device = document.querySelector('[data-device]');
  if (device) {
    var screens = device.querySelectorAll('[data-screen]');
    var buttons = Array.prototype.slice.call(device.querySelectorAll('[data-show]'));
    var phone = device.querySelector('.phone');
    var index = 0;
    var timer = null;

    function show(i) {
      index = (i + buttons.length) % buttons.length;
      var id = buttons[index].getAttribute('data-show');
      buttons.forEach(function (b, n) { b.setAttribute('aria-pressed', n === index ? 'true' : 'false'); });
      Array.prototype.forEach.call(screens, function (s) { s.classList.toggle('is-active', s.getAttribute('data-screen') === id); });
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    buttons.forEach(function (b, n) {
      b.addEventListener('click', function () { stop(); show(n); });
    });
    if (!reduceMotion) {
      timer = setInterval(function () { show(index + 1); }, 4200);
      device.addEventListener('pointerenter', stop);
      device.addEventListener('focusin', stop);
    }
    if (finePointer && !reduceMotion && phone) {
      device.addEventListener('pointermove', function (ev) {
        var r = device.getBoundingClientRect();
        var x = (ev.clientX - r.left) / r.width - 0.5;
        var y = (ev.clientY - r.top) / r.height - 0.5;
        phone.style.setProperty('--ry', (x * 18).toFixed(2) + 'deg');
        phone.style.setProperty('--rx', (-y * 12).toFixed(2) + 'deg');
      });
      device.addEventListener('pointerleave', function () {
        phone.style.removeProperty('--ry');
        phone.style.removeProperty('--rx');
      });
    }
  }

  // ── Case study tabs (ARIA tabs pattern, arrow keys move between them) ─
  Array.prototype.forEach.call(document.querySelectorAll('[data-tabs]'), function (box) {
    var list = box.querySelector('[role="tablist"]');
    var tabs = Array.prototype.slice.call(box.querySelectorAll('[role="tab"]'));
    var panels = tabs.map(function (t) { return document.getElementById(t.getAttribute('aria-controls')); });
    var bar = box.querySelector('.case__progress');
    var foot = box.querySelector('.case__foot');
    var next = box.querySelector('[data-next]');
    var nextLabel = box.querySelector('[data-next-label]');
    var currentIndex = 0;
    if (!list || !tabs.length) return;
    list.hidden = false;
    if (foot) foot.hidden = false;
    function tabName(t) { return t.textContent.replace(/^\s*\d+/, '').trim(); }

    function select(i, focus) {
      tabs.forEach(function (t, n) {
        var on = n === i;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
        panels[n].classList.toggle('is-active', on);
        panels[n].hidden = !on;
      });
      currentIndex = i;
      if (bar) bar.style.setProperty('--step', ((i + 1) / tabs.length * 100) + '%');
      if (nextLabel) nextLabel.textContent = i === tabs.length - 1 ? tabName(tabs[0]) : tabName(tabs[i + 1]);
      if (next) next.firstChild.nodeValue = i === tabs.length - 1 ? 'Start again: ' : 'Next: ';
      if (focus) tabs[i].focus();
    }
    if (next) next.addEventListener('click', function () { select((currentIndex + 1) % tabs.length, false); });
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { select(i, false); });
      t.addEventListener('keydown', function (ev) {
        var k = ev.key, n = null;
        if (k === 'ArrowRight') n = (i + 1) % tabs.length;
        else if (k === 'ArrowLeft') n = (i - 1 + tabs.length) % tabs.length;
        else if (k === 'Home') n = 0;
        else if (k === 'End') n = tabs.length - 1;
        if (n !== null) { ev.preventDefault(); select(n, true); }
      });
    });
    select(0, false);
  });

  // ── Project filter ───────────────────────────────────────────
  var filters = document.querySelector('[data-filters]');
  var grid = document.querySelector('[data-grid]');
  var status = document.querySelector('[data-filter-status]');
  if (filters && grid) {
    filters.hidden = false;
    var chips = Array.prototype.slice.call(filters.querySelectorAll('[data-filter]'));
    var tiles = Array.prototype.slice.call(grid.children);
    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        var f = chip.getAttribute('data-filter');
        chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
        var shown = 0;
        tiles.forEach(function (tile) {
          var match = f === 'all' || (' ' + tile.getAttribute('data-tags') + ' ').indexOf(' ' + f + ' ') !== -1;
          tile.classList.toggle('is-hidden', !match);
          tile.classList.remove('is-in');
          if (match) { shown++; void tile.offsetWidth; tile.classList.add('is-in'); }
        });
        if (status) status.textContent = shown + (shown === 1 ? ' project' : ' projects') + ' shown';
      });
    });
  }

  // ── Gentle tilt on project tiles (mouse only) ────────────────
  if (finePointer && !reduceMotion) {
    Array.prototype.forEach.call(document.querySelectorAll('[data-tilt]'), function (tile) {
      tile.addEventListener('pointermove', function (ev) {
        var r = tile.getBoundingClientRect();
        tile.style.setProperty('--ty', (((ev.clientX - r.left) / r.width - 0.5) * 6).toFixed(2) + 'deg');
        tile.style.setProperty('--tx', (-((ev.clientY - r.top) / r.height - 0.5) * 6).toFixed(2) + 'deg');
      });
      tile.addEventListener('pointerleave', function () {
        tile.style.removeProperty('--tx');
        tile.style.removeProperty('--ty');
      });
    });
  }

  // ── Reveal sections as they scroll in ────────────────────────
  var reveal = document.querySelectorAll('[data-reveal]');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    Array.prototype.forEach.call(reveal, function (el) { el.classList.add('is-visible'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    Array.prototype.forEach.call(reveal, function (el) { io.observe(el); });
  }
})();
