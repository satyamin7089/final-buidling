(() => {
  'use strict';
  const gsap = window.gsap;
  if (!gsap) return;
  if (window.ScrollTrigger) gsap.registerPlugin(window.ScrollTrigger);

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer: fine)').matches;
  const lenis = !reduced && window.Lenis ? new window.Lenis({ duration: 1.1, smoothWheel: true }) : null;
  if (lenis) {
    lenis.on('scroll', () => window.ScrollTrigger?.update());
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    new MutationObserver(() => {
      if (document.body.classList.contains('drawer-open') || document.body.classList.contains('modal-open')) lenis.stop();
      else lenis.start();
    }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    $$('a[href^="#"]').forEach((link) => link.addEventListener('click', (event) => {
      const href = link.getAttribute('href');
      const target = href && href.length > 1 ? $(href) : null;
      if (target && href !== '#contact') { event.preventDefault(); lenis.scrollTo(target, { offset: -72, duration: 1.2 }); }
    }));
  }
  const zone = $('#commandZone');
  const diagram = $('#diagram');

  if (reduced) {
    $$('[data-count]').forEach((el) => {
      el.textContent = el.dataset.final || `${el.dataset.prefix || ''}${el.dataset.count}${el.dataset.suffix || ''}`;
    });
    return;
  }

  // Hero copy and connected-system diagram entrance, matching 3.html.
  gsap.from('[data-hero]', { y: 32, opacity: 0, duration: 0.6, ease: 'power3.out', stagger: 0.1, delay: 0.1 });
  if (zone) gsap.from(zone, { y: 48, opacity: 0, duration: 0.6, ease: 'power3.out', delay: 0.4 });

  // Count-up stats.
  $$('[data-count]').forEach((el) => {
    const end = Number.parseFloat(el.dataset.count) || 0;
    const value = { n: 0 };
    gsap.to(value, {
      n: end, duration: 1.2, ease: 'power2.out',
      onUpdate: () => { el.textContent = `${el.dataset.prefix || ''}${Math.round(value.n)}${el.dataset.suffix || ''}`; },
      onComplete: () => { if (el.dataset.final) el.textContent = el.dataset.final; }
    });
  });

  // Flow pulses move along every connection into the shared business hub.
  const nodes = [
    { key: 'seo', cx: 170, cy: 154, path: 'conn-seo' },
    { key: 'web', cx: 170, cy: 277, path: 'conn-web' },
    { key: 'mkt', cx: 830, cy: 154, path: 'conn-mkt' },
    { key: 'wa', cx: 830, cy: 277, path: 'conn-wa' },
    { key: 'smo', cx: 500, cy: 42, path: 'conn-smo' },
    { key: 'suite', cx: 500, cy: 374, path: 'conn-suite' }
  ];
  $$('.pulse-dot').forEach((dot, index) => {
    const path = document.getElementById(dot.dataset.path);
    if (!path || !path.getTotalLength) return;
    const length = path.getTotalLength();
    const start = path.getPointAtLength(0);
    dot.setAttribute('cx', start.x);
    dot.setAttribute('cy', start.y);
    const progress = { t: 0 };
    gsap.to(progress, {
      t: 1, duration: 2.6 + (index % 3) * 0.35, repeat: -1, delay: index * 0.42, ease: 'none',
      onUpdate: () => {
        const point = path.getPointAtLength(progress.t * length);
        dot.setAttribute('cx', point.x);
        dot.setAttribute('cy', point.y);
      },
      onRepeat: () => gsap.fromTo('#hubIcon', { opacity: 0.55 }, { opacity: 1, duration: 0.3 })
    });
  });

  // Small data particles follow real SVG routes, instead of drifting off the canvas.
  const particleLayer = $('#particleLayer');
  if (particleLayer) {
    const ns = 'http://www.w3.org/2000/svg';
    const routes = nodes.map((node) => document.getElementById(node.path)).filter((path) => path?.getTotalLength);
    for (let i = 0; i < 8; i += 1) {
      const particle = document.createElementNS(ns, 'circle');
      particle.setAttribute('r', (1.3 + Math.random() * .8).toFixed(1));
      particle.setAttribute('class', 'particle');
      particleLayer.appendChild(particle);
      const travel = () => {
        const path = routes[Math.floor(Math.random() * routes.length)];
        if (!path) return;
        const length = path.getTotalLength();
        const progress = { t: 0 };
        const point = path.getPointAtLength(0);
        particle.setAttribute('cx', point.x);
        particle.setAttribute('cy', point.y);
        gsap.to(particle, { opacity: .7, duration: .2 });
        gsap.to(progress, {
          t: 1, duration: 1.8 + Math.random() * 1.3, ease: 'power1.inOut',
          onUpdate: () => {
            const current = path.getPointAtLength(progress.t * length);
            particle.setAttribute('cx', current.x);
            particle.setAttribute('cy', current.y);
          },
          onComplete: () => {
            gsap.to(particle, { opacity: 0, duration: .25 });
            gsap.delayedCall(.35 + Math.random() * 1.8, travel);
          }
        });
      };
      gsap.delayedCall(Math.random() * 2.2, travel);
    }
  }

  // Interactive diagram nodes: highlight paths and show their source-provided tooltip.
  const tip = $('#diagramTip');
  const wrap = $('#diagramWrap');
  const hideTip = () => tip?.classList.remove('show');
  $$('.node').forEach((node) => {
    const path = document.getElementById(`conn-${node.dataset.node}`);
    const enter = () => {
      if (path) {
        gsap.to(node, { scale: 1.06, duration: 0.3, ease: 'power3.out' });
        gsap.to(path, { opacity: 1, duration: 0.3, strokeDashoffset: -14, repeat: -1, ease: 'none' });
      }
      $$('.node').forEach((other) => { if (other !== node) gsap.to(other, { opacity: 0.5, duration: 0.3 }); });
      if (tip && wrap) {
        const found = nodes.find((item) => item.key === node.dataset.node);
        if (found) {
          const rect = wrap.getBoundingClientRect();
          tip.textContent = node.dataset.tip || '';
          tip.style.left = `${Math.min(Math.max((found.cx / 1000) * rect.width, 118), rect.width - 118)}px`;
          tip.style.top = `${Math.max((found.cy / 420) * rect.height - tip.offsetHeight - 16, 8)}px`;
          tip.classList.add('show');
        }
      }
    };
    const leave = () => {
      if (path) { gsap.killTweensOf(path, 'strokeDashoffset'); gsap.set(path, { strokeDashoffset: 0 }); gsap.to(path, { opacity: 0.35, duration: 0.3 }); }
      gsap.to(node, { scale: 1, duration: 0.3, ease: 'power3.out' });
      $$('.node').forEach((other) => gsap.to(other, { opacity: 1, duration: 0.3 }));
      hideTip();
    };
    node.addEventListener('mouseenter', enter);
    node.addEventListener('mouseleave', leave);
    node.addEventListener('focus', enter);
    node.addEventListener('blur', leave);
  });

  // Restrained desktop parallax gives the connected system a little depth without shifting its cards.
  if (finePointer && zone && diagram) {
    const moveX = gsap.quickTo(diagram, 'rotationY', { duration: .5, ease: 'power3.out' });
    const moveY = gsap.quickTo(diagram, 'rotationX', { duration: .5, ease: 'power3.out' });
    zone.addEventListener('pointermove', (event) => {
      const rect = diagram.getBoundingClientRect();
      const x = ((event.clientX - rect.left) / rect.width - .5) * 2;
      const y = ((event.clientY - rect.top) / rect.height - .5) * 2;
      moveX(x * 1.1); moveY(-y * 1.1);
    });
    zone.addEventListener('pointerleave', () => { moveX(0); moveY(0); });
  }

  // Live ticker rotation from 3.html.
  const messages = [
    ['#i-zap', 'New lead from Website4U → CRM'],
    ['#i-user-check', 'Auto-assigned to Riya (Sales)'],
    ['#i-chat', 'Follow-up sent on WhatsApp • 42s'],
    ['#i-star', 'Deal won • ₹85,000']
  ];
  const ticker = $('#tickerMsg');
  const tickerIcon = $('#tickerIconUse');
  const tickerText = $('#tickerText');
  if (ticker && tickerIcon && tickerText) {
    let index = 0;
    window.setInterval(() => {
      index = (index + 1) % messages.length;
      gsap.to(ticker, {
        y: -8, opacity: 0, duration: 0.3, ease: 'power2.in',
        onComplete: () => {
          tickerIcon.setAttribute('href', messages[index][0]);
          tickerText.textContent = messages[index][1];
          gsap.fromTo(ticker, { y: 8, opacity: 0 }, { y: 0, opacity: 1, duration: 0.3, ease: 'power2.out' });
        }
      });
    }, 2500);
  }
})();
