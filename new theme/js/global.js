(function () {
  'use strict';

  const root = document.documentElement;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const header = document.querySelector('.site-header');
  const menuToggle = document.querySelector('.menu-toggle');
  const mobileNav = document.querySelector('.mobile-nav');
  const navLinks = Array.from(document.querySelectorAll('.nav-link'));

  root.classList.add('motion-ready');

  const setHeaderState = () => {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 18);
  };
  setHeaderState();
  window.addEventListener('scroll', setHeaderState, { passive: true });

  function closeMenu(returnFocus) {
    if (!menuToggle || !mobileNav) return;
    menuToggle.setAttribute('aria-expanded', 'false');
    mobileNav.classList.remove('is-open');
    document.body.classList.remove('nav-open');
    if (returnFocus) menuToggle.focus();
  }

  if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', () => {
      const open = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', String(!open));
      mobileNav.classList.toggle('is-open', !open);
      document.body.classList.toggle('nav-open', !open);
      if (!open) {
        const firstLink = mobileNav.querySelector('a');
        if (firstLink) window.setTimeout(() => firstLink.focus(), 80);
      }
    });

    mobileNav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => closeMenu(false)));
    document.addEventListener('click', (event) => {
      if (!mobileNav.contains(event.target) && !menuToggle.contains(event.target)) closeMenu(false);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') closeMenu(true);
      if (event.key === 'Tab' && menuToggle.getAttribute('aria-expanded') === 'true') {
        const focusable = [menuToggle, ...mobileNav.querySelectorAll('a, button')];
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 860) closeMenu(false);
    });
  }

  const revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion.matches) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px' });
    revealItems.forEach((item) => revealObserver.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  }

  const stickyPairs = Array.from(document.querySelectorAll('[data-sticky-pair]'));
  let stickyFrame = 0;

  function updateStickyPairs() {
    stickyFrame = 0;
    const desktop = window.innerWidth >= 961;
    stickyPairs.forEach((pair) => {
      pair.querySelectorAll(':scope > .is-sticky').forEach((item) => item.classList.remove('is-sticky'));
      if (!desktop) return;
      const columns = Array.from(pair.children).filter((item) => {
        const style = window.getComputedStyle(item);
        return style.display !== 'none' && style.visibility !== 'hidden';
      });
      if (columns.length !== 2) return;
      const firstRect = columns[0].getBoundingClientRect();
      const secondRect = columns[1].getBoundingClientRect();
      if (Math.abs(firstRect.top - secondRect.top) > 24) return;
      const firstHeight = columns[0].offsetHeight;
      const secondHeight = columns[1].offsetHeight;
      const difference = Math.abs(firstHeight - secondHeight);
      const tallest = Math.max(firstHeight, secondHeight);
      if (difference < 80 || tallest < window.innerHeight * 0.9) return;
      const shorter = firstHeight < secondHeight ? columns[0] : columns[1];
      const stickyTop = parseFloat(window.getComputedStyle(document.documentElement).getPropertyValue('--sticky-top')) || 118;
      const available = window.innerHeight - stickyTop - 8;
      if (shorter.offsetHeight > available) return;
      shorter.classList.add('is-sticky');
    });
  }

  function queueStickyUpdate() {
    if (stickyFrame) return;
    stickyFrame = window.requestAnimationFrame(updateStickyPairs);
  }

  if (stickyPairs.length) {
    updateStickyPairs();
    window.addEventListener('resize', queueStickyUpdate, { passive: true });
    window.addEventListener('load', queueStickyUpdate, { passive: true });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(queueStickyUpdate);
    if ('ResizeObserver' in window) {
      const resizeObserver = new ResizeObserver(queueStickyUpdate);
      stickyPairs.forEach((pair) => {
        Array.from(pair.children).forEach((child) => resizeObserver.observe(child));
      });
    }
  }

  const contactSection = document.querySelector('#contact');
  if (contactSection && 'IntersectionObserver' in window) {
    const contactObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        navLinks.forEach((link) => {
          const isContact = link.getAttribute('href') === '#contact';
          link.classList.toggle('is-active', isContact);
          if (isContact) link.setAttribute('aria-current', 'location');
          else link.removeAttribute('aria-current');
        });
      });
    }, { threshold: 0.18 });
    contactObserver.observe(contactSection);
  }

  document.querySelectorAll('[data-tilt]').forEach((card) => {
    if (reduceMotion.matches || !window.matchMedia('(pointer:fine)').matches) return;
    card.addEventListener('pointermove', (event) => {
      const rect = card.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width - 0.5;
      const y = (event.clientY - rect.top) / rect.height - 0.5;
      card.style.setProperty('--tilt-x', `${y * -4}deg`);
      card.style.setProperty('--tilt-y', `${x * 5}deg`);
      card.style.setProperty('--spot-x', `${(x + 0.5) * 100}%`);
      card.style.setProperty('--spot-y', `${(y + 0.5) * 100}%`);
    });
    card.addEventListener('pointerleave', () => {
      card.style.setProperty('--tilt-x', '0deg');
      card.style.setProperty('--tilt-y', '0deg');
    });
  });

  document.querySelectorAll('[data-count]').forEach((element) => {
    const target = Number(element.dataset.count);
    if (!Number.isFinite(target) || reduceMotion.matches) return;
    let started = false;
    const run = () => {
      if (started) return;
      started = true;
      const start = performance.now();
      const duration = 1400;
      const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = Math.round(target * eased).toLocaleString('en-IN');
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
          run();
          observer.disconnect();
        }
      }, { threshold: 0.6 });
      observer.observe(element);
    } else run();
  });

  document.querySelectorAll('[data-enquiry-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const data = new FormData(form);
      const name = String(data.get('name') || '').trim();
      const company = String(data.get('company') || '').trim();
      const email = String(data.get('email') || '').trim();
      const phone = String(data.get('phone') || '').trim();
      const website = String(data.get('website') || '').trim();
      const service = String(data.get('service') || '').trim();
      const requirement = String(data.get('requirement') || '').trim();
      const contactMethod = String(data.get('contactMethod') || '').trim();
      const subject = `Build4U enquiry — ${service || 'Consultation'}`;
      const body = [
        `Hello Build4U,`,
        '',
        `I would like to discuss: ${service || 'a consultation'}.`,
        '',
        `Name: ${name}`,
        company ? `Company: ${company}` : '',
        `Work email: ${email}`,
        phone ? `Phone: ${phone}` : '',
        website ? `Website: ${website}` : '',
        `Preferred contact: ${contactMethod}`,
        '',
        'Requirement:',
        requirement,
        '',
        'Sent from the Build4U website.'
      ].filter(Boolean).join('\n');
      const status = form.querySelector('.form-status');
      if (status) {
        status.textContent = 'Your email app is opening with your enquiry ready to send.';
        status.className = 'form-status is-success';
      }
      const mailto = `mailto:support@build4u.in?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
      window.setTimeout(() => { window.location.href = mailto; }, 250);
    });
  });

  const year = document.querySelector('[data-year]');
  if (year) year.textContent = String(new Date().getFullYear());

  document.querySelectorAll('.faq-list').forEach((list) => {
    list.querySelectorAll('details').forEach((detail) => {
      detail.addEventListener('toggle', () => {
        if (!detail.open) return;
        list.querySelectorAll('details').forEach((other) => {
          if (other !== detail) other.open = false;
        });
      });
    });
  });
})();
