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

  // SVG route pulses and ambient particles.
  const nodes = [
    { key: 'web', cx: 360, cy: 56, path: 'conn-web' },
    { key: 'seo', cx: 94, cy: 260, path: 'conn-seo' },
    { key: 'mkt', cx: 626, cy: 260, path: 'conn-mkt' },
    { key: 'wa', cx: 360, cy: 464, path: 'conn-wa' }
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
      t: 1, duration: 3, repeat: -1, delay: index * 0.75, ease: 'none',
      onUpdate: () => {
        const point = path.getPointAtLength(progress.t * length);
        dot.setAttribute('cx', point.x);
        dot.setAttribute('cy', point.y);
      },
      onRepeat: () => gsap.fromTo('#hubIcon', { opacity: 0.2 }, { opacity: 1, duration: 0.2 })
    });
  });

  const particleLayer = $('#particleLayer');
  if (particleLayer) {
    const ns = 'http://www.w3.org/2000/svg';
    for (let i = 0; i < 12; i += 1) {
      const particle = document.createElementNS(ns, 'circle');
      particle.setAttribute('r', (1.5 + Math.random()).toFixed(1));
      particle.setAttribute('class', 'particle');
      particleLayer.appendChild(particle);
      const run = () => {
        const side = Math.floor(Math.random() * 4);
        const sx = side < 2 ? 40 + Math.random() * 640 : (side === 2 ? 10 : 710);
        const sy = side >= 2 ? 40 + Math.random() * 440 : (side === 0 ? 10 : 510);
        const target = nodes.reduce((best, node) => {
          const distance = (node.cx - sx) ** 2 + (node.cy - sy) ** 2;
          return distance < best.distance ? { node, distance } : best;
        }, { node: nodes[0], distance: Infinity }).node;
        const path = document.getElementById(target.path);
        if (!path || !path.getTotalLength) return;
        const length = path.getTotalLength();
        const route = { t: 0 };
        gsap.timeline({ onComplete: () => gsap.delayedCall(Math.random() * 1.5, run) })
          .set(particle, { attr: { cx: sx, cy: sy }, opacity: 0 })
          .to(particle, { opacity: 0.6, duration: 0.3 })
          .to(particle, { attr: { cx: target.cx, cy: target.cy }, duration: 1, ease: 'power1.inOut' })
          .to(route, {
            t: 1, duration: 1.4, ease: 'power1.in',
            onUpdate: () => {
              const point = path.getPointAtLength(route.t * length);
              particle.setAttribute('cx', point.x);
              particle.setAttribute('cy', point.y);
            }
          })
          .to(particle, { opacity: 0, duration: 0.2 });
      };
      gsap.delayedCall(Math.random() * 3, run);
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
          tip.style.left = `${Math.min(Math.max((found.cx / 720) * rect.width, 118), rect.width - 118)}px`;
          tip.style.top = `${Math.max((found.cy / 520) * rect.height - tip.offsetHeight - 16, 8)}px`;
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

  // Desktop pointer parallax on the diagram and side rails.
  if (finePointer && zone && diagram) {
    const quick = (target, property) => target ? gsap.quickTo(target, property, { duration: 0.6, ease: 'power3.out' }) : () => {};
    const diagramX = quick(diagram, 'rotationX');
    const diagramY = quick(diagram, 'rotationY');
    const backX = quick($('.layer-back'), 'x');
    const backY = quick($('.layer-back'), 'y');
    const midX = quick($('.layer-mid'), 'x');
    const midY = quick($('.layer-mid'), 'y');
    const particleX = quick($('.layer-particles'), 'x');
    const particleY = quick($('.layer-particles'), 'y');
    const railX = quick($('.rail'), 'x');
    const railY = quick($('.rail'), 'y');
    zone.addEventListener('mousemove', (event) => {
      const rect = zone.getBoundingClientRect();
      const x = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
      const y = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
      diagramY(x * 6); diagramX(-y * 6);
      backX(x * 4); backY(y * 4); midX(x * 10); midY(y * 10);
      particleX(x * 16); particleY(y * 16); railX(x * 6); railY(y * 6);
    });
    zone.addEventListener('mouseleave', () => [diagramX, diagramY, backX, backY, midX, midY, particleX, particleY, railX, railY].forEach((fn) => fn(0)));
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
