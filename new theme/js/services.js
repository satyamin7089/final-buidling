(function () {
  'use strict';

  const sections = Array.from(document.querySelectorAll('.service-section[id]'));
  const jumpLinks = Array.from(document.querySelectorAll('.service-jump a'));

  function setActiveService(id) {
    jumpLinks.forEach((link) => {
      const active = link.getAttribute('href') === `#${id}`;
      link.classList.toggle('is-active', active);
      link.style.background = active ? '#e4f1ff' : '';
      link.style.color = active ? '#155eea' : '';
      if (active) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
  }

  if ('IntersectionObserver' in window && sections.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) setActiveService(entry.target.id);
      });
    }, { rootMargin: '-25% 0px -55% 0px', threshold: 0 });
    sections.forEach((section) => observer.observe(section));
  }

  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && window.matchMedia('(pointer:fine)').matches) {
    document.querySelectorAll('.service-visual').forEach((visual) => {
      const composition = visual.querySelector('.website-composition, .whatsapp-composition, .seo-composition, .social-composition, .email-composition');
      if (!composition) return;
      visual.addEventListener('pointermove', (event) => {
        const rect = visual.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - 0.5;
        const y = (event.clientY - rect.top) / rect.height - 0.5;
        composition.style.translate = `${x * 7}px ${y * 7}px`;
      });
      visual.addEventListener('pointerleave', () => {
        composition.style.translate = '0 0';
      });
    });
  }
})();
