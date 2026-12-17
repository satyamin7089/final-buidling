(() => {
  'use strict';

  const demo = document.querySelector('[data-wa-demo]');
  if (!demo) return;

  const messages = [...demo.querySelectorAll('[data-wa-step]')];
  const typing = demo.querySelector('[data-wa-typing]');
  const progress = demo.querySelector('[data-wa-progress]');
  const replay = demo.querySelector('[data-wa-replay]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const duration = 9000;
  const events = [
    { time: 0, message: 0 },
    { time: 900, typing: true },
    { time: 1550, typing: false, message: 1 },
    { time: 2900, typing: true },
    { time: 3550, typing: false, message: 2 },
    { time: 4900, typing: true },
    { time: 5550, typing: false, message: 3 },
  ];
  let timers = [];
  let cycle = 0;
  let frame = 0;
  let visible = false;
  let hasPlayed = false;
  let startTime = 0;

  const cancel = () => {
    timers.forEach(window.clearTimeout);
    timers = [];
    window.clearTimeout(cycle);
    window.cancelAnimationFrame(frame);
  };

  const reset = () => {
    cancel();
    messages.forEach((message) => message.classList.remove('is-visible'));
    typing?.classList.remove('is-visible');
    if (progress) progress.style.transform = 'scaleX(0)';
    demo.classList.remove('is-running');
  };

  const updateProgress = (now) => {
    if (!visible || !demo.classList.contains('is-running')) return;
    const elapsed = Math.min(now - startTime, duration);
    if (progress) progress.style.transform = `scaleX(${elapsed / duration})`;
    if (elapsed < duration) frame = window.requestAnimationFrame(updateProgress);
  };

  const play = (manual = false) => {
    reset();
    if (!visible && !manual) return;
    hasPlayed = true;
    demo.classList.add('is-enhanced', 'is-running');
    if (reducedMotion.matches) {
      messages.forEach((message) => message.classList.add('is-visible'));
      if (progress) progress.style.transform = 'scaleX(1)';
      return;
    }
    startTime = performance.now();
    events.forEach((event) => {
      timers.push(window.setTimeout(() => {
        if (typeof event.typing === 'boolean') typing?.classList.toggle('is-visible', event.typing);
        if (Number.isInteger(event.message)) messages[event.message]?.classList.add('is-visible');
      }, event.time));
    });
    frame = window.requestAnimationFrame(updateProgress);
    cycle = window.setTimeout(() => {
      if (visible) play();
      else reset();
    }, duration);
  };

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      visible = entries.some((entry) => entry.isIntersecting);
      if (visible && !hasPlayed) play();
      if (!visible && hasPlayed) {
        reset();
        hasPlayed = false;
      }
    }, { threshold: 0.18 });
    observer.observe(demo);
  } else {
    visible = true;
    play();
  }

  replay?.addEventListener('click', () => {
    if (!visible) {
      demo.scrollIntoView({ behavior: reducedMotion.matches ? 'auto' : 'smooth', block: 'center' });
      window.setTimeout(() => play(true), reducedMotion.matches ? 0 : 350);
      return;
    }
    play(true);
  });

  reducedMotion.addEventListener?.('change', () => {
    if (visible) play(true);
  });
})();
