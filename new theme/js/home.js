(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const crmButtons = Array.from(document.querySelectorAll('[data-crm-view]'));
  const crmTitle = document.querySelector('[data-crm-title]');
  const metricLabels = Array.from(document.querySelectorAll('[data-crm-metric-label]'));
  const metricValues = Array.from(document.querySelectorAll('[data-crm-metric]'));
  const chartTitle = document.querySelector('[data-crm-chart-title]');
  const feed = document.querySelector('[data-crm-feed]');

  const crmViews = {
    overview: { title: 'Growth overview', labels: ['New leads', 'Conversions', 'Engagement'], values: ['128', '42', '86%'], chart: 'Lead & conversion trend' },
    leads: { title: 'Lead management', labels: ['New enquiries', 'Qualified', 'Follow-ups'], values: ['36', '18', '12'], chart: 'Enquiry pipeline activity' },
    analytics: { title: 'Website analytics', labels: ['Sessions', 'Enquiries', 'Conversion'], values: ['2.4k', '64', '2.7%'], chart: 'Website traffic & enquiries' },
    seo: { title: 'SEO performance', labels: ['Keywords', 'Top 10', 'Clicks'], values: ['84', '21', '1.2k'], chart: 'Search visibility trend' },
    whatsapp: { title: 'WhatsApp activity', labels: ['Chats', 'Replies', 'Open'], values: ['58', '49', '91%'], chart: 'Conversation response activity' },
    social: { title: 'Social engagement', labels: ['Reach', 'Interactions', 'Profile visits'], values: ['8.6k', '742', '316'], chart: 'Social engagement trend' },
    email: { title: 'Email marketing', labels: ['Delivered', 'Opened', 'Clicked'], values: ['1.8k', '62%', '18%'], chart: 'Campaign engagement trend' }
  };

  function animateValue(element, nextValue) {
    if (reduceMotion.matches) {
      element.textContent = nextValue;
      return;
    }
    element.animate([
      { opacity: 0, transform: 'translateY(6px)' },
      { opacity: 1, transform: 'translateY(0)' }
    ], { duration: 320, easing: 'cubic-bezier(.22,1,.36,1)' });
    element.textContent = nextValue;
  }

  crmButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const view = crmViews[button.dataset.crmView];
      if (!view) return;
      crmButtons.forEach((item) => {
        const active = item === button;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-pressed', String(active));
      });
      if (crmTitle) animateValue(crmTitle, view.title);
      metricLabels.forEach((label, index) => animateValue(label, view.labels[index]));
      metricValues.forEach((value, index) => animateValue(value, view.values[index]));
      if (chartTitle) animateValue(chartTitle, view.chart);
      if (feed) {
        feed.animate([
          { opacity: 1, transform: 'translateY(0)' },
          { opacity: 0, transform: 'translateY(-5px)' },
          { opacity: 1, transform: 'translateY(0)' }
        ], { duration: 480, easing: 'ease-in-out' });
      }
    });
  });

  const activitySets = [
    [
      ['green', 'i-whatsapp', 'New WhatsApp enquiry', 'Product details requested', 'now'],
      ['', 'i-globe', 'Website form submitted', 'Consultation request received', '2m'],
      ['violet', 'i-email', 'Email campaign engaged', 'Newsletter link opened', '5m']
    ],
    [
      ['', 'i-users', 'Lead qualified', 'Ready for a discovery call', 'now'],
      ['green', 'i-message', 'Customer replied', 'Conversation moved forward', '3m'],
      ['', 'i-seo', 'Search visibility updated', 'New keyword opportunity found', '7m']
    ],
    [
      ['violet', 'i-social', 'Social post engaged', 'A prospect saved your update', 'now'],
      ['', 'i-web', 'Landing page visit', 'Service page viewed on mobile', '4m'],
      ['green', 'i-whatsapp', 'Follow-up scheduled', 'Customer requested a callback', '6m']
    ]
  ];
  let activityIndex = 0;

  function renderActivity(items) {
    if (!feed) return;
    feed.innerHTML = items.map(([color, icon, title, detail, time]) => `
      <div class="feed-item">
        <span class="feed-icon ${color}"><svg aria-hidden="true"><use href="#${icon}"/></svg></span>
        <span class="feed-text"><strong>${title}</strong>${detail}</span>
        <span class="feed-time">${time}</span>
      </div>`).join('');
  }

  if (feed && !reduceMotion.matches) {
    window.setInterval(() => {
      if (document.hidden) return;
      activityIndex = (activityIndex + 1) % activitySets.length;
      renderActivity(activitySets[activityIndex]);
      feed.animate([
        { opacity: 0, transform: 'translateY(5px)' },
        { opacity: 1, transform: 'translateY(0)' }
      ], { duration: 450, easing: 'cubic-bezier(.22,1,.36,1)' });
    }, 5200);
  }

  const checklist = document.querySelector('[data-checklist]');
  const ring = document.querySelector('#progress-ring');
  const count = document.querySelector('#progress-count');
  const subtitle = document.querySelector('#progress-subtitle');
  const progressTitle = document.querySelector('#progress-title');

  function updateChecklist() {
    if (!checklist) return;
    const boxes = Array.from(checklist.querySelectorAll('input[type="checkbox"]'));
    const complete = boxes.filter((box) => box.checked).length;
    const total = boxes.length;
    const percentage = Math.round((complete / total) * 100);
    if (ring) ring.style.setProperty('--progress', percentage);
    if (count) count.textContent = `${complete}/${total}`;
    if (subtitle) subtitle.textContent = `${complete} of ${total} essentials in place`;
    if (progressTitle) {
      progressTitle.textContent = complete === total ? 'Strong digital foundations' : complete >= 8 ? 'You’re building momentum' : complete >= 4 ? 'A solid start' : 'Let’s take a look';
    }
  }

  if (checklist) {
    checklist.addEventListener('change', updateChecklist);
    updateChecklist();
  }
})();
