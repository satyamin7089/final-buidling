(() => {
  const deck = document.querySelector('.stack-deck');
  if (!deck || matchMedia('(max-width: 900px), (prefers-reduced-motion: reduce)').matches) return;
  const cards = [...deck.querySelectorAll(':scope > .service-section')];
  cards.forEach((card, i) => { card.style.setProperty('--stack-i', i); card.style.zIndex = String(i + 1); });
  let raf = false;
  const update = () => {
    const vh = innerHeight;
    cards.forEach((card, i) => {
      if (!i) return;
      const rect = card.getBoundingClientRect();
      const p = Math.max(0, Math.min(1, (vh * .78 - rect.top) / (vh * .42)));
      card.style.transform = `rotateX(${(1-p)*-12}deg) translateY(${(1-p)*18}px)`;
      const prev = cards[i-1];
      if (prev) { const covered = Math.max(0, Math.min(1, (vh*.62-rect.top)/(vh*.35))); prev.style.filter = `brightness(${1-covered*.08})`; prev.style.transform = `scale(${1-covered*.035}) translateY(${-covered*10}px) rotate(${(i%2?-.35:.35)}deg)`; }
    });
    raf = false;
  };
  const onScroll = () => { if (!raf) { raf = true; requestAnimationFrame(update); } };
  addEventListener('scroll', onScroll, {passive:true}); addEventListener('resize', update); update();
})();
