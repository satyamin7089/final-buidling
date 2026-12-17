(() => {
  'use strict';

  const demo = document.querySelector('[data-whatsapp-demo]');
  if (!demo) return;

  const messages = [...demo.querySelectorAll('[data-chat-step]')];
  const typing = demo.querySelector('[data-chat-typing]');
  const progress = demo.querySelector('[data-chat-progress]');
  const replay = demo.querySelector('[data-chat-replay]');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const totalDuration = 9000;
  const events = [
    { at: 0, show: 0 },
    { at: 1050, typing: true },
    { at: 2200, typing: false, show: 1 },
    { at: 3600, typing: true },
    { at: 4750, typing: false, show: 2 },
    { at: 5650, typing: true },
    { at: 6700, typing: false, show: 3 },
    { at: 7850, show: 4 },
  ];
  let timers = [];
  let cycleTimer = 0;
  let frame = 0;
  let started = false;
  let visible = false;
  let startedAt = 0;

  const clearTimers = () => {
    timers.forEach(window.clearTimeout);
    timers = [];
    window.clearTimeout(cycleTimer);
    window.cancelAnimationFrame(frame);
  };

  const reset = () => {
    clearTimers();
    messages.forEach((message) => message.classList.remove('is-visible'));
    typing?.classList.remove('is-visible');
    demo.classList.remove('is-running');
    if (progress) progress.style.transform = 'scaleX(0)';
  };

  const showEvent = (event) => {
    if (typeof event.typing === 'boolean') typing?.classList.toggle('is-visible', event.typing);
    if (Number.isInteger(event.show)) messages[event.show]?.classList.add('is-visible');
  };

  const animateProgress = (now) => {
    if (!visible || !demo.classList.contains('is-running')) return;
    const elapsed = Math.min(now - startedAt, totalDuration);
    if (progress) progress.style.transform = `scaleX(${elapsed / totalDuration})`;
    if (elapsed < totalDuration) frame = requestAnimationFrame(animateProgress);
  };

  const play = (manual = false) => {
    reset();
    if (!visible && !manual) return;
    started = true;
    demo.classList.add('is-running');
    if (reduceMotion.matches) {
      messages.forEach((message) => message.classList.add('is-visible'));
      if (progress) progress.style.transform = 'scaleX(1)';
      return;
    }
    startedAt = performance.now();
    events.forEach((event) => timers.push(window.setTimeout(() => showEvent(event), event.at)));
    frame = requestAnimationFrame(animateProgress);
    cycleTimer = window.setTimeout(() => {
      if (visible) play();
      else reset();
    }, totalDuration);
  };

  const observer = new IntersectionObserver((entries) => {
    visible = entries.some((entry) => entry.isIntersecting);
    if (visible && !started) play();
    if (!visible && started) {
      reset();
      started = false;
    }
  }, { threshold: 0.32 });
  observer.observe(demo);

  replay?.addEventListener('click', () => {
    if (!visible) {
      demo.scrollIntoView({ behavior: reduceMotion.matches ? 'auto' : 'smooth', block: 'center' });
      window.setTimeout(() => play(true), reduceMotion.matches ? 0 : 350);
      return;
    }
    play(true);
  });

  reduceMotion.addEventListener?.('change', () => {
    if (visible) play(true);
  });
})();
