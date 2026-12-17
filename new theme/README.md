# Build4U — four-page digital experience

A responsive, framework-free website built with HTML5, CSS3 and Vanilla JavaScript.

## Pages

- `index.html` — futuristic CRM homepage
- `ecosystem.html` — interactive five-service ecosystem
- `services.html` — editorial, neumorphic service experiences
- `technology.html` — dark analytics and technology environment

## Run locally

From this directory:

```bash
python -m http.server 4173
```

Then open `http://localhost:4173`.

## Structure

```text
build4u/
├── index.html
├── ecosystem.html
├── services.html
├── technology.html
├── css/
│   ├── global.css
│   ├── home.css
│   ├── ecosystem.css
│   ├── services.css
│   └── technology.css
├── js/
│   ├── global.js
│   ├── home.js
│   ├── ecosystem.js
│   ├── services.js
│   └── technology.js
└── assets/
    ├── fonts/
    ├── images/
    ├── icons/
    └── logo/
```

## Notes

- All dashboard figures and activity are clearly labelled illustrative sample data.
- The ecosystem diagram explains how services can contribute to growth; it does not claim that every engagement includes a single integrated software product.
- Enquiry forms validate input and prepare an email to `support@build4u.in`. No form data is stored by the static site.
- Privacy Policy and Terms & Conditions link to the live Build4U pages.
- Animations respect `prefers-reduced-motion`; the technology dashboard also includes a pause control.
- SVG icons use an inlined sprite, so they render reliably without external SVG requests.
- Split layouts measure both columns and keep the shorter side sticky while the longer side scrolls on desktop.
