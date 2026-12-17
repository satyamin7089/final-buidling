(() => {
  const deck = document.querySelector('.stack-deck');
  if (!deck) return;

  const cards = [...deck.querySelectorAll(':scope > .service-section')];
  if (!cards.length) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const desktop = window.matchMedia('(min-width: 641px)');
  let frame = 0;

  cards.forEach((card, index) => {
    card.style.setProperty('--stack-i', index);
    card.style.zIndex = String(index + 1);
    card.style.transformOrigin = '50% 0%';
    card.style.transformStyle = 'preserve-3d';
    card.style.willChange = 'transform, filter';
  });

  const clamp = (value, min = 0, max = 1) => Math.max(min, Math.min(max, value));

  const update = () => {
    frame = 0;
    const height = window.innerHeight;
    const active = desktop.matches && !reducedMotion.matches;

    if (!active) {
      cards.forEach((card) => {
        card.style.position = 'relative';
        card.style.top = 'auto';
        card.style.transform = '';
        card.style.filter = '';
      });
      return;
    }

    cards.forEach((card, index) => {
      const stickTop = 104 + index * 16;
      card.style.position = 'sticky';
      card.style.top = `${stickTop}px`;
      card.style.zIndex = String(index + 1);

      if (index === 0) {
        card.style.transform = '';
        card.style.filter = '';
        return;
      }

      const top = card.getBoundingClientRect().top;
      const progress = clamp((height * 0.88 - top) / (height * 0.88 - stickTop));
      const unsettled = 1 - progress;
      const direction = index % 2 ? 1 : -1;
      const rotateY = direction * unsettled * 20;
      const rotateX = -unsettled * 24;
      const rotateZ = direction * unsettled * 3.2;
      const lift = unsettled * 86;
      const scale = 0.92 + progress * 0.08;

      card.style.transform = `perspective(1400px) translate3d(0, ${lift}px, 0) rotateX(${rotateX}deg) rotateY(${rotateY}deg) rotateZ(${rotateZ}deg) scale(${scale})`;
      card.style.filter = `brightness(${0.88 + progress * 0.12})`;

      const previous = cards[index - 1];
      if (previous) {
        const shuffle = (index % 2 ? -1 : 1) * progress * 2.4;
        previous.style.transform = `perspective(1400px) translate3d(0, ${-progress * 18}px, -${progress * 48}px) rotateZ(${shuffle}deg) scale(${1 - progress * 0.035})`;
        previous.style.filter = `brightness(${1 - progress * 0.09})`;
      }
    });
  };

  const requestUpdate = () => {
    if (!frame) frame = window.requestAnimationFrame(update);
  };

  window.addEventListener('scroll', requestUpdate, { passive: true });
  window.addEventListener('resize', requestUpdate, { passive: true });
  desktop.addEventListener?.('change', requestUpdate);
  reducedMotion.addEventListener?.('change', requestUpdate);
  update();
})();
