
        (function () {
  'use strict';

  const prefersReduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $  = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  const root = document.documentElement;
  const themeBtn = $('#themeToggle');
  const themeColor = $('meta[name="theme-color"]');

  function applyThemeColor() {
    if (themeColor) {
      themeColor.setAttribute('content', root.dataset.theme === 'light' ? '#f6f7fc' : '#070a10');
    }
  }
  applyThemeColor();

  themeBtn.addEventListener('click', () => {
    const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
    root.dataset.theme = next;
    try { localStorage.setItem('theme', next); } catch (e) {}
    applyThemeColor();
  });

  const nav = $('#nav');
  const burger = $('#burger');
  const mobileMenu = $('#mobileMenu');
  const progress = $('#progress');
  const toTop = $('#toTop');

  function onScroll() {
    const y = window.scrollY;
    nav.classList.toggle('scrolled', y > 12);
    toTop.classList.toggle('show', y > 620);

    const doc = document.documentElement;
    const max = doc.scrollHeight - window.innerHeight;
    progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(y / max, 1) : 0) + ')';
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  function closeMenu() {
    mobileMenu.classList.remove('open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', 'Open menu');
  }

  burger.addEventListener('click', () => {
    const open = mobileMenu.classList.toggle('open');
    burger.setAttribute('aria-expanded', String(open));
    burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  });

  $$('#mobileMenu a').forEach(a => a.addEventListener('click', closeMenu));

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeMenu();
  });

  matchMedia('(min-width: 721px)').addEventListener('change', e => {
    if (e.matches) closeMenu();
  });

  toTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
  });

  const sections = $$('main section[id]');
  const navAnchors = $$('#navLinks a, #mobileMenu a');

  const navObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const id = entry.target.id;
      navAnchors.forEach(a => {
        a.classList.toggle('active', a.getAttribute('href') === '#' + id);
      });
    });
  }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });

  sections.forEach(s => navObserver.observe(s));

  const revealEls = $$('.reveal');

  if (prefersReduced || !('IntersectionObserver' in window)) {
    revealEls.forEach(el => el.classList.add('in'));
  } else {
    const revealObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('in');
        obs.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -12% 0px', threshold: 0.12 });

    revealEls.forEach(el => revealObserver.observe(el));
  }

  const typedEl = $('#typed');
  const roles = [
    'frontend  Developer',
    '3rd year CS student',
    'Computer Science Obsessive',
    'Application developer'
  ];

  if (typedEl) {
    if (prefersReduced) {
      typedEl.textContent = roles[0];
    } else {
      let roleIdx = 0, charIdx = 0, deleting = false;

      (function tick() {
        const current = roles[roleIdx];
        charIdx += deleting ? -1 : 1;
        typedEl.textContent = current.slice(0, charIdx);

        let delay = deleting ? 38 : 78;

        if (!deleting && charIdx === current.length) {
          delay = 1800;
          deleting = true;
        } else if (deleting && charIdx === 0) {
          deleting = false;
          roleIdx = (roleIdx + 1) % roles.length;
          delay = 380;
        }
        setTimeout(tick, delay);
      })();
    }
  }

  const counters = $$('[data-count]');

  function animateCount(el) {
    const target = parseFloat(el.dataset.count);
    const suffix = el.dataset.suffix || '';
    const duration = 1500;
    const start = performance.now();

    if (prefersReduced) {
      el.textContent = target + suffix;
      return;
    }

    function frame(now) {
      const p = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased) + suffix;
      if (p < 1) requestAnimationFrame(frame);
      else el.textContent = target + suffix;
    }
    requestAnimationFrame(frame);
  }

  if (counters.length) {
    const countObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        animateCount(entry.target);
        obs.unobserve(entry.target);
      });
    }, { threshold: 0.5 });
    counters.forEach(c => countObserver.observe(c));
  }

  const filterBtns = $$('.filter');
  const projects = $$('.project');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.dataset.filter;
      projects.forEach(card => {
        const tags = (card.dataset.tags || '').split(/\s+/);
        const show = filter === 'all' || tags.includes(filter);
        card.classList.toggle('hide', !show);
      });
    });
  });

  if (!prefersReduced && matchMedia('(hover: hover)').matches) {
    projects.forEach(card => {
      card.addEventListener('pointermove', e => {
        const r = card.getBoundingClientRect();
        card.style.setProperty('--mx', ((e.clientX - r.left) / r.width) * 100 + '%');
        card.style.setProperty('--my', ((e.clientY - r.top) / r.height) * 100 + '%');
      });
    });
  }

  const form = $('#contactForm');
  const toast = $('#toast');
  const toastMsg = $('#toastMsg');
  let toastTimer;

  function showToast(msg) {
    toastMsg.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 3600);
  }

  function setInvalid(field, invalid) {
    const wrap = field.closest('.field');
    wrap.classList.toggle('invalid', invalid);
    field.setAttribute('aria-invalid', String(invalid));
    return !invalid;
  }

  const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  if (form) {
    const nameEl = $('#name');
    const emailEl = $('#email');
    const msgEl = $('#message');

    [nameEl, emailEl, msgEl].forEach(el => {
      el.addEventListener('input', () => {
        if (el.closest('.field').classList.contains('invalid')) {
          setInvalid(el, false);
        }
      });
    });

    form.addEventListener('submit', e => {
      e.preventDefault();

      const okName  = setInvalid(nameEl, nameEl.value.trim().length < 2);
      const okEmail = setInvalid(emailEl, !emailRe.test(emailEl.value.trim()));
      const okMsg   = setInvalid(msgEl, msgEl.value.trim().length < 10);

      if (!(okName && okEmail && okMsg)) {
        const firstBad = form.querySelector('.field.invalid input, .field.invalid textarea');
        if (firstBad) firstBad.focus();
        return;
      }

      const payload = {
        name: nameEl.value.trim(),
        email: emailEl.value.trim(),
        subject: $('#subject').value.trim(),
        message: msgEl.value.trim()
      };
      console.log('Form payload:', payload);

      form.reset();
      showToast('Message sent — thank you!');
    });
  }

  const glow = $('#cursorGlow');

  if (glow && !prefersReduced && matchMedia('(hover: hover) and (pointer: fine)').matches) {
    let gx = window.innerWidth / 2, gy = window.innerHeight / 2;
    let cx = gx, cy = gy, rafId = null;

    window.addEventListener('pointermove', e => {
      gx = e.clientX; gy = e.clientY;
      glow.classList.add('on');
      if (rafId === null) rafId = requestAnimationFrame(loop);
    }, { passive: true });

    function loop() {
      cx += (gx - cx) * 0.12;
      cy += (gy - cy) * 0.12;
      glow.style.transform = `translate3d(${cx}px, ${cy}px, 0)`;
      if (Math.abs(gx - cx) > 0.5 || Math.abs(gy - cy) > 0.5) {
        rafId = requestAnimationFrame(loop);
      } else {
        rafId = null;
      }
    }
  }

  const canvas = $('#bgCanvas');

  if (canvas && !prefersReduced) {
    const ctx = canvas.getContext('2d', { alpha: true });
    let W = 0, H = 0, dpr = 1;
    let particles = [];
    let running = true;
    let animId = null;

    const LINK_DIST = 130;
    const MOUSE_RADIUS = 150;
    const mouse = { x: -9999, y: -9999 };

    function sizeCanvas() {
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      W = window.innerWidth;
      H = window.innerHeight;
      canvas.width = Math.floor(W * dpr);
      canvas.height = Math.floor(H * dpr);
      canvas.style.width = W + 'px';
      canvas.style.height = H + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      buildParticles();
    }

    function buildParticles() {
      const density = W < 720 ? 12000 : 16000;
      const count = Math.min(Math.round((W * H) / density), 110);
      particles = Array.from({ length: count }, () => ({
        x: Math.random() * W,
        y: Math.random() * H,
        vx: (Math.random() - 0.5) * 0.32,
        vy: (Math.random() - 0.5) * 0.32,
        r: Math.random() * 1.7 + 0.7
      }));
    }

    function draw() {
      if (!running) return;
      ctx.clearRect(0, 0, W, H);

      const isLight = document.documentElement.dataset.theme === 'light';
      const dotColor = isLight ? '12, 18, 32' : '160, 190, 255';
      const lineColor = isLight ? '12, 18, 32' : '124, 92, 255';

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < -20) p.x = W + 20;
        if (p.x > W + 20) p.x = -20;
        if (p.y < -20) p.y = H + 20;
        if (p.y > H + 20) p.y = -20;

        const dx = p.x - mouse.x;
        const dy = p.y - mouse.y;
        const d2 = dx * dx + dy * dy;
        if (d2 < MOUSE_RADIUS * MOUSE_RADIUS && d2 > 0.01) {
          const d = Math.sqrt(d2);
          const force = (1 - d / MOUSE_RADIUS) * 0.9;
          p.x += (dx / d) * force;
          p.y += (dy / d) * force;
        }

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(${dotColor}, ${isLight ? 0.28 : 0.42})`;
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const q = particles[j];
          const lx = p.x - q.x;
          const ly = p.y - q.y;
          const dist2 = lx * lx + ly * ly;
          if (dist2 < LINK_DIST * LINK_DIST) {
            const alpha = (1 - Math.sqrt(dist2) / LINK_DIST) * (isLight ? 0.14 : 0.20);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(q.x, q.y);
            ctx.strokeStyle = `rgba(${lineColor}, ${alpha})`;
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }
      }

      animId = requestAnimationFrame(draw);
    }

    function start() {
      if (animId === null && running) draw();
    }
    function stop() {
      running = false;
      if (animId !== null) cancelAnimationFrame(animId);
      animId = null;
    }

    sizeCanvas();
    start();

    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        sizeCanvas();
        if (!running) { running = true; start(); }
      }, 180);
    });

    window.addEventListener('pointermove', e => {
      mouse.x = e.clientX;
      mouse.y = e.clientY;
    }, { passive: true });

    window.addEventListener('pointerleave', () => {
      mouse.x = -9999; mouse.y = -9999;
    });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) stop();
      else { running = true; start(); }
    });
  }

  const yearEl = $('#year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

})();
