(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const particles = document.querySelector('#eco-particles');
  if (particles && !reduceMotion.matches) {
    const fragment = document.createDocumentFragment();
    for (let index = 0; index < 28; index += 1) {
      const particle = document.createElement('span');
      particle.className = 'eco-particle';
      particle.style.setProperty('--x', `${(index * 37 + 11) % 96 + 2}%`);
      particle.style.setProperty('--y', `${(index * 53 + 7) % 92 + 4}%`);
      particle.style.setProperty('--size', `${index % 3 === 0 ? 4 : 2}px`);
      particle.style.setProperty('--duration', `${6 + (index % 5)}s`);
      particle.style.setProperty('--delay', `${-(index % 7)}s`);
      fragment.appendChild(particle);
    }
    particles.appendChild(fragment);
  }

  const serviceData = {
    website: { icon: 'i-web', title: 'Website4U creates the foundation.', copy: 'A fast, credible website turns interest into enquiries and gives every other channel a strong destination.', href: 'services.html#website4u' },
    whatsapp: { icon: 'i-whatsapp', title: 'WhatsApp4U keeps conversations moving.', copy: 'Timely, organised WhatsApp communication helps enquiries become sales, support and follow-up.', href: 'services.html#whatsapp4u' },
    seo: { icon: 'i-seo', title: 'SEO4U creates qualified discovery.', copy: 'Sustainable search visibility connects your website with customers actively looking for your products or services.', href: 'services.html#seo4u' },
    smo: { icon: 'i-social', title: 'SMO4U builds social trust.', copy: 'A consistent social presence keeps your brand visible, recognisable and part of the conversation.', href: 'services.html#smo4u' },
    marketing: { icon: 'i-email', title: 'Marketing4U nurtures the relationship.', copy: 'Targeted email communication keeps prospects engaged and existing customers informed after the first interaction.', href: 'services.html#marketing4u' }
  };

  const nodes = Array.from(document.querySelectorAll('[data-eco-service]'));
  const title = document.querySelector('#eco-detail-title');
  const copy = document.querySelector('#eco-detail-copy');
  const link = document.querySelector('#eco-detail-link');
  const iconUse = document.querySelector('#eco-detail-use');

  function selectService(key) {
    const data = serviceData[key];
    if (!data) return;
    nodes.forEach((node) => {
      const active = node.dataset.ecoService === key;
      node.classList.toggle('is-active', active);
      node.setAttribute('aria-pressed', String(active));
    });
    if (title) {
      title.textContent = data.title;
      if (!reduceMotion.matches) title.animate([{ opacity: 0, transform: 'translateY(5px)' }, { opacity: 1, transform: 'translateY(0)' }], { duration: 300, easing: 'ease-out' });
    }
    if (copy) copy.textContent = data.copy;
    if (link) link.href = data.href;
    if (iconUse) iconUse.setAttribute('href', `#${data.icon}`);
  }

  nodes.forEach((node) => {
    node.addEventListener('click', () => selectService(node.dataset.ecoService));
    node.addEventListener('mouseenter', () => {
      if (window.matchMedia('(pointer:fine)').matches) selectService(node.dataset.ecoService);
    });
  });
})();
