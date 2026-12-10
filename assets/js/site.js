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
      function apply() {
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
        syncToggleLabel();
      }
      if (!document.startViewTransition || reduceMotion) { apply(); return; }
      // Circular reveal that grows from the toggle button.
      var r = toggle.getBoundingClientRect();
      var x = r.left + r.width / 2, y = r.top + r.height / 2;
      var radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
      root.style.setProperty('--vt-x', x + 'px');
      root.style.setProperty('--vt-y', y + 'px');
      root.style.setProperty('--vt-r', radius + 'px');
      document.startViewTransition(apply);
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

    var pill = device.querySelector('.device-tabs__pill');
    function movePill() {
      if (!pill) return;
      var b = buttons[index];
      pill.style.setProperty('--pill-x', b.offsetLeft + 'px');
      pill.style.setProperty('--pill-w', b.offsetWidth + 'px');
    }
    function show(i) {
      index = (i + buttons.length) % buttons.length;
      var id = buttons[index].getAttribute('data-show');
      buttons.forEach(function (b, n) { b.setAttribute('aria-pressed', n === index ? 'true' : 'false'); });
      Array.prototype.forEach.call(screens, function (s) {
        var on = s.getAttribute('data-screen') === id;
        s.classList.toggle('is-active', on);
        var v = s.querySelector('video');
        if (v) { if (on && !reduceMotion) { var p = v.play(); if (p && p.catch) p.catch(function () {}); } else { v.pause(); } }
      });
      movePill();
    }
    window.addEventListener('resize', movePill);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(movePill);
    movePill();
    if (reduceMotion) Array.prototype.forEach.call(device.querySelectorAll('video'), function (v) { v.removeAttribute('autoplay'); v.pause(); });
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    buttons.forEach(function (b, n) {
      b.addEventListener('click', function () { stop(); show(n); });
    });
    if (!reduceMotion) {
      timer = setInterval(function () { show(index + 1); }, 6500);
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


  // ── Scroll progress bar (fallback when CSS scroll timelines are missing) ─
  var bar = document.querySelector('[data-progress]');
  if (bar && !(window.CSS && CSS.supports && CSS.supports('animation-timeline: scroll()'))) {
    var tick = false;
    window.addEventListener('scroll', function () {
      if (tick) return; tick = true;
      requestAnimationFrame(function () {
        var max = document.documentElement.scrollHeight - innerHeight;
        bar.style.setProperty('--p', max > 0 ? (scrollY / max).toFixed(4) : 0);
        tick = false;
      });
    }, { passive: true });
  }

  // ── Count-up numbers when the stats scroll in ─────────────────
  var counters = document.querySelectorAll('[data-count]');
  if (!reduceMotion && 'IntersectionObserver' in window && counters.length) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target, end = +el.getAttribute('data-count'), suffix = el.getAttribute('data-suffix') || '';
        var final = el.textContent, start = performance.now(), dur = 1400;
        co.unobserve(el);
        (function step(now) {
          var t = Math.min(1, (now - start) / dur), eased = 1 - Math.pow(1 - t, 4);
          el.textContent = Math.round(end * eased) + suffix;
          if (t < 1) requestAnimationFrame(step); else el.textContent = final;
        })(start);
      });
    }, { threshold: 0.6 });
    Array.prototype.forEach.call(counters, function (el) { co.observe(el); });
  }

  // ── Magnetic buttons and pointer spotlight (mouse only) ───────
  if (finePointer && !reduceMotion) {
    Array.prototype.forEach.call(document.querySelectorAll('[data-magnetic]'), function (btn) {
      btn.addEventListener('pointermove', function (ev) {
        var r = btn.getBoundingClientRect();
        btn.style.setProperty('--mx', ((ev.clientX - r.left - r.width / 2) * 0.25).toFixed(1) + 'px');
        btn.style.setProperty('--my', ((ev.clientY - r.top - r.height / 2) * 0.35).toFixed(1) + 'px');
      });
      btn.addEventListener('pointerleave', function () { btn.style.removeProperty('--mx'); btn.style.removeProperty('--my'); });
    });
    document.addEventListener('pointermove', function (ev) {
      var card = ev.target.closest && ev.target.closest('.tile, .principle');
      if (!card) return;
      var r = card.getBoundingClientRect();
      card.style.setProperty('--sx', (ev.clientX - r.left) + 'px');
      card.style.setProperty('--sy', (ev.clientY - r.top) + 'px');
    }, { passive: true });
  }

  // ── Gallery: drag to scroll with the mouse; videos play only on screen ─
  Array.prototype.forEach.call(document.querySelectorAll('[data-gallery]'), function (track) {
    var down = false, startX = 0, startLeft = 0, moved = false;
    track.addEventListener('pointerdown', function (ev) {
      if (ev.pointerType !== 'mouse') return;
      down = true; moved = false; startX = ev.clientX; startLeft = track.scrollLeft;
    });
    window.addEventListener('pointermove', function (ev) {
      if (!down) return;
      var dx = ev.clientX - startX;
      if (Math.abs(dx) > 4) { moved = true; track.classList.add('is-dragging'); }
      track.scrollLeft = startLeft - dx;
    });
    window.addEventListener('pointerup', function () { down = false; track.classList.remove('is-dragging'); });
    track.addEventListener('click', function (ev) { if (moved) { ev.preventDefault(); ev.stopPropagation(); moved = false; } }, true);
  });
  var autoVideos = document.querySelectorAll('video[data-autoplay]');
  if (!reduceMotion && 'IntersectionObserver' in window) {
    var vo = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var v = entry.target;
        if (entry.isIntersecting) { v.preload = 'auto'; var p = v.play(); if (p && p.catch) p.catch(function () {}); } else { v.pause(); }
      });
    }, { threshold: 0.4 });
    Array.prototype.forEach.call(autoVideos, function (v) { vo.observe(v); });
  } else {
    Array.prototype.forEach.call(autoVideos, function (v) { v.controls = true; });
  }

  // ── Lightbox for screenshots ─────────────────────────────────
  var dialog = document.querySelector('[data-lightbox-dialog]');
  if (dialog && typeof dialog.showModal === 'function') {
    var img = dialog.querySelector('[data-lightbox-img]');
    var cap = dialog.querySelector('[data-lightbox-caption]');
    var opener = null;
    Array.prototype.forEach.call(document.querySelectorAll('[data-lightbox]'), function (btn) {
      btn.addEventListener('click', function () {
        opener = btn;
        img.src = btn.getAttribute('data-lightbox');
        img.alt = btn.getAttribute('data-alt') || '';
        cap.textContent = btn.getAttribute('data-caption') || '';
        dialog.showModal();
      });
    });
    dialog.addEventListener('click', function (ev) { if (ev.target === dialog) dialog.close(); });
    dialog.addEventListener('close', function () { if (opener) opener.focus(); });
  }


  // ── Intro curtain: shown once per tab session ─────────────────
  if (root.classList.contains('intro')) {
    try { sessionStorage.setItem('intro', '1'); } catch (e) {}
    setTimeout(function () { root.classList.remove('intro'); }, 2200);
  }

  // ── Scroll-linked motion: statement words, growing reel, ghost text ─
  var statement = document.querySelector('[data-statement]');
  var reel = document.querySelector('[data-reel]');
  var ghost = document.querySelector('[data-ghost]');
  if (!reduceMotion && (statement || reel || ghost)) {
    var clamp = function (v) { return Math.max(0, Math.min(1, v)); };
    var pending = false;
    var update = function () {
      pending = false;
      var vh = innerHeight;
      if (statement) {
        var r = statement.getBoundingClientRect();
        // 0 when the section top enters the bottom of the screen, 1 when it reaches 25% from the top.
        statement.style.setProperty('--sp', clamp((vh - r.top) / (vh * 0.75)).toFixed(3));
      }
      if (reel) {
        var rr = reel.getBoundingClientRect();
        reel.style.setProperty('--rp', clamp((vh - rr.top) / (vh * 0.9)).toFixed(3));
      }
      if (ghost) {
        var g = ghost.parentElement.getBoundingClientRect();
        ghost.style.setProperty('--gx', (-(vh - g.top) * 0.35).toFixed(1) + 'px');
      }
    };
    var request = function () { if (!pending) { pending = true; requestAnimationFrame(update); } };
    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request);
    update();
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
