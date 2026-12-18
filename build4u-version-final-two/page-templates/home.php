<?php
/**
 * Template Name: Build4U Home
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'home' );
get_header();
?>
<main id="main" class="b4u-final-content">

<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs><symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M8 12l2-3 2 2 3-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 4v16h16M8 15l3-4 3 2 5-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h.5a5.5 5.5 0 0 1 5.5 5.5V20M16 5.2a3.2 3.2 0 0 1 0 6.1M17 13a5.5 5.5 0 0 1 3.5 5.1V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-cursor" viewBox="0 0 24 24"><path d="m5 3 14 10-7 1-3 7L5 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M7.2 3.5 4.8 5c-1.2.8-1.5 2.4-1 3.7 2.2 6.1 5.4 9.3 11.5 11.5 1.3.5 2.9.2 3.7-1l1.5-2.4c.3-.5.2-1.1-.3-1.4l-3.5-2c-.5-.3-1.1-.2-1.4.2l-1.2 1.5a12.2 12.2 0 0 1-5.4-5.4L9.2 8c.4-.4.5-.9.2-1.4l-2-3.5c-.3-.5-.9-.6-1.4-.3l1.2.7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="m8 5 11 7-11 7V5Z" fill="currentColor"/></symbol>
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM14 5h4v14h-4z" fill="currentColor"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></symbol>
  <symbol id="i-heart" viewBox="0 0 24 24"><path d="M20.8 5.8a5.2 5.2 0 0 0-7.4 0L12 7.2l-1.4-1.4a5.2 5.2 0 0 0-7.4 7.4L12 22l8.8-8.8a5.2 5.2 0 0 0 0-7.4Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 10h8M8 14h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-instagram" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></symbol>
  <symbol id="i-linkedin" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 10v7M7.5 7v.01M11.5 17v-7M11.5 13a3 3 0 0 1 6 0v4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.4-.1-1.7-.2-3-.2-3 0-5 1.8-5 5.2V9H7v4h3v8h4Z" fill="currentColor"/></symbol>
  <symbol id="i-arrow-r" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-d" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-orbit" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2.3" fill="currentColor"/><ellipse cx="12" cy="12" rx="9" ry="4.4" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(-32 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="4.4" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(32 12 12)"/><circle cx="19.1" cy="7.4" r="1.3" fill="currentColor"/></symbol>
  <symbol id="i-mega" viewBox="0 0 24 24"><path d="M3 10v4h3l10 4V6L6 10H3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m6 14 2 5h3l-2-4M19 9.5a4 4 0 0 1 0 5M21 7a7 7 0 0 1 0 10" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-chat" viewBox="0 0 24 24"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l1.9-5.3a8.5 8.5 0 1 1 15.6-4.2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 10h8M8 14h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-zap" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-user-check" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 20v-1a6 6 0 0 1 6-6h2M15 17l2 2 4-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol></defs></svg>
<section class="hero" id="top">
        <div class="hero-glow hero-glow--tl" aria-hidden="true"></div>
        <div class="hero-glow hero-glow--br" aria-hidden="true"></div>
        <div class="container">
          <div class="hero-head">
            <span class="chip" data-hero
              >Websites • SEO • Marketing • WhatsApp • CRM</span
            >
            <h1 data-hero>
              A website alone doesn’t grow a business. A
              <span class="grad-word">connected ecosystem</span> does.
            </h1>
            <p class="lead" data-hero>
              Build4U builds your website, ranks it, markets it, automates your
              WhatsApp, and captures every lead in one CRM — so nothing slips
              through the cracks.
            </p>
            <div class="hero-ctas" data-hero>
              <a href="#contact" class="btn btn-primary magnetic"
                >Get Your Free Growth Audit
                <svg aria-hidden="true"><use href="#i-arrow-r" /></svg
              ></a>
              <a href="#pillars-title" class="btn btn-ghost"
                >See How It Connects
                <svg aria-hidden="true"><use href="#i-arrow-d" /></svg
              ></a>
            </div>
          </div>

          <div class="command-zone" id="commandZone">
  <div class="diagram-col">
    <div class="diagram-wrap" id="diagramWrap">
      <div class="diagram" id="diagram">
        <svg viewBox="0 0 1100 420" role="img" aria-label="Website4U, SEO4U, Marketing4U, WhatsApp4U and SMO4U connected with the Build4U CRM">
          <defs>
            <linearGradient id="gLine" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0" stop-color="#0096C7"/><stop offset="1" stop-color="#00D2FF"/></linearGradient>
            <radialGradient id="gGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#00D2FF" stop-opacity=".3"/><stop offset="1" stop-color="#00D2FF" stop-opacity="0"/></radialGradient>
            <filter id="fGlow" x="-200%" y="-200%" width="400%" height="400%"><feGaussianBlur stdDeviation="4" result="blur"/><feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
          </defs>
          <g class="layer-back" aria-hidden="true">
            <path id="conn-seo" class="conn" d="M440 238 C390 238 340 230 290 230"/>
            <path id="conn-smo" class="conn" d="M440 278 C390 278 340 338 290 338"/>
            <path id="conn-mkt" class="conn" d="M660 238 C710 238 760 230 810 230"/>
            <path id="conn-wa" class="conn" d="M660 278 C710 278 760 338 810 338"/>
            <path id="conn-web" class="conn conn--vertical" d="M550 200 L550 154"/>
            <path id="conn-suite" class="conn conn--vertical" d="M550 310 L550 356"/>
            <circle class="pulse-dot" r="4" data-path="conn-seo"/><circle class="pulse-dot" r="4" data-path="conn-smo"/>
            <circle class="pulse-dot" r="4" data-path="conn-mkt"/><circle class="pulse-dot" r="4" data-path="conn-wa"/>
            <circle class="pulse-dot" r="4" data-path="conn-web"/><circle class="pulse-dot" r="4" data-path="conn-suite"/>
          </g>
          <g class="layer-particles" id="particleLayer" aria-hidden="true"></g>
          <circle class="hub-glow" cx="550" cy="255" r="132" fill="url(#gGlow)"/>
          <g class="node node--top" data-node="web" tabindex="0" role="button" aria-label="Website4U: high-converting digital presence" data-title="Website4U" data-detail="A fast, mobile-first website that makes your value clear and turns visits into enquiries." data-link="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" data-cta="Explore Website4U">
            <rect x="440" y="88" width="220" height="66" rx="18"/><rect class="node-icon-bg" x="454" y="96" width="48" height="48" rx="14"/><use href="#i-web" x="466" y="108" width="24" height="24" class="node-icon"/><text class="node-label" x="514" y="116">Website4U</text><text class="node-desc" x="514" y="136">high-converting website</text>
          </g>
          <g class="layer-hub">
            <rect class="hub-rect" x="440" y="200" width="220" height="110" rx="22"/>
            <g id="hubIcon"><rect x="527" y="224" width="11" height="20" rx="3" fill="#007BFF"/><rect x="543" y="216" width="11" height="28" rx="3" fill="#168BFA"/><rect x="559" y="207" width="11" height="37" rx="3" fill="#00A8E8"/></g>
            <text class="hub-title" x="550" y="269">YOUR BUSINESS</text>
            <text class="hub-sub" x="550" y="291">every lead, one brain</text>
          </g>
          <g class="node node--service" data-node="seo" tabindex="0" role="button" aria-label="SEO4U: organic search and rankings" data-title="SEO4U" data-detail="Grow sustainable organic visibility with technical SEO and useful content." data-link="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" data-cta="Explore SEO4U">
            <rect x="70" y="194" width="220" height="72" rx="17"/><rect class="node-icon-bg" x="86" y="204" width="52" height="52" rx="15"/><use href="#i-search" x="99" y="217" width="26" height="26" class="node-icon"/>
            <text class="node-title" x="154" y="217">SEO4U</text><text class="node-desc" x="154" y="237">organic search &amp;</text><text class="node-desc" x="154" y="251">rankings</text>
          </g>
          <g class="node node--service" data-node="smo" tabindex="0" role="button" aria-label="SMO4U: social media optimization" data-title="SMO4U" data-detail="Build a consistent social presence that keeps your brand visible and memorable." data-link="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" data-cta="Explore social growth">
            <rect x="70" y="302" width="220" height="72" rx="17"/><rect class="node-icon-bg" x="86" y="312" width="52" height="52" rx="15"/><use href="#i-social" x="99" y="325" width="26" height="26" class="node-icon"/>
            <text class="node-title" x="154" y="325">SMO4U</text><text class="node-desc" x="154" y="345">social media &amp;</text><text class="node-desc" x="154" y="360">brand visibility</text>
          </g>
          <g class="node node--service" data-node="mkt" tabindex="0" role="button" aria-label="Marketing4U: smarter campaigns and better results" data-title="Marketing4U" data-detail="Create smarter, consent-aware campaigns that nurture prospects and customers." data-link="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" data-cta="Explore Marketing4U">
            <rect x="810" y="194" width="220" height="72" rx="17"/><rect class="node-icon-bg node-icon-bg--green" x="826" y="204" width="52" height="52" rx="15"/><use href="#i-target" x="839" y="217" width="26" height="26" class="node-icon"/>
            <text class="node-title" x="894" y="217">MARKETING4U</text><text class="node-desc" x="894" y="237">smarter campaigns,</text><text class="node-desc" x="894" y="251">better results</text>
          </g>
          <g class="node node--service" data-node="wa" tabindex="0" role="button" aria-label="WhatsApp4U: automated chat and leads" data-title="WhatsApp4U" data-detail="Organize customer conversations and make lead follow-up faster on WhatsApp." data-link="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" data-cta="Explore WhatsApp4U">
            <rect x="810" y="302" width="220" height="72" rx="17"/><rect class="node-icon-bg" x="826" y="312" width="52" height="52" rx="15"/><use href="#i-chat" x="839" y="325" width="26" height="26" class="node-icon node-icon--whatsapp"/>
            <text class="node-title" x="894" y="325">WHATSAPP4U</text><text class="node-desc" x="894" y="345">automated chat &amp;</text><text class="node-desc" x="894" y="360">leads</text>
          </g>
          <g class="node node--bottom" data-node="suite" tabindex="0" role="button" aria-label="Five in one connected solution" data-title="One connected ecosystem" data-detail="Web, SEO, marketing, WhatsApp and CRM work together to keep every lead moving." data-link="#pillars-title" data-cta="See all five services">
            <rect x="435" y="356" width="230" height="64" rx="16"/><rect class="node-icon-bg" x="449" y="364" width="46" height="46" rx="13"/><use href="#i-web" x="460" y="375" width="24" height="24" class="node-icon"/>
            <text class="node-title node-title--small" x="505" y="375">5 IN 1 SOLUTION</text><text class="node-desc" x="505" y="392">all connected in one</text><text class="node-desc" x="505" y="406">unified ecosystem</text>
          </g>
        </svg>
      </div>
      <div class="diagram-mobile" aria-label="Five connected Build4U services">
        <svg class="mobile-flow-lines" viewBox="0 0 360 430" preserveAspectRatio="none" aria-hidden="true">
          <path id="mobile-smo-flow" d="M180 40V74"/><path id="mobile-seo-flow" d="M165 148C135 174 92 178 86 195"/><path id="mobile-mkt-flow" d="M195 148C225 174 268 178 274 195"/>
          <path id="mobile-web-flow" d="M165 148C130 218 92 265 86 286"/><path id="mobile-wa-flow" d="M195 148C230 218 268 265 274 286"/><path id="mobile-suite-flow" d="M180 148V365"/>
          <circle r="4"><animateMotion dur="2.8s" repeatCount="indefinite"><mpath href="#mobile-smo-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.3s" begin="-.8s" repeatCount="indefinite"><mpath href="#mobile-seo-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.5s" begin="-1.3s" repeatCount="indefinite"><mpath href="#mobile-mkt-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.7s" begin="-1.8s" repeatCount="indefinite"><mpath href="#mobile-web-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="4s" begin="-2.2s" repeatCount="indefinite"><mpath href="#mobile-wa-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.2s" begin="-.5s" repeatCount="indefinite"><mpath href="#mobile-suite-flow"/></animateMotion></circle>
        </svg>
        <a class="mobile-system-pill" href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" aria-label="Explore Website4U"><svg aria-hidden="true"><use href="#i-web"/></svg><span><strong>Website4U</strong><small>high-converting website</small></span></a>
        <a class="mobile-system-hub" href="#pillars-title" aria-label="Explore all Build4U services"><svg aria-hidden="true"><use href="#i-chart"/></svg><span><strong>Your Business</strong><small>every lead, one brain</small></span></a>
        <div class="mobile-system-services">
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" aria-label="Explore SEO4U"><span><svg aria-hidden="true"><use href="#i-search"/></svg></span><b>SEO4U</b><small>organic search &amp; rankings</small></a>
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" aria-label="Explore Marketing4U"><span><svg aria-hidden="true"><use href="#i-target"/></svg></span><b>Marketing4U</b><small>smarter campaigns, better results</small></a>
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" aria-label="Explore SMO4U social media optimization"><span><svg aria-hidden="true"><use href="#i-social"/></svg></span><b>SMO4U</b><small>social media &amp; brand visibility</small></a>
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" aria-label="Explore WhatsApp4U"><span><svg aria-hidden="true"><use href="#i-chat"/></svg></span><b>WhatsApp4U</b><small>automated chat &amp; leads</small></a>
        </div>
        <a class="mobile-system-suite" href="#pillars-title" aria-label="See all five connected services"><span class="mobile-suite-icons"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span><strong>5 IN 1 SOLUTION</strong><small>all connected in one unified ecosystem</small></span></a>
      </div>
      <div class="diagram-tip" id="diagramTip" role="status" aria-live="polite" aria-hidden="true">
        <span class="diagram-tip-kicker">BUILD4U SERVICE</span>
        <strong class="diagram-tip-title"></strong>
        <span class="diagram-tip-copy"></span>
        <a class="diagram-tip-link" href="#"><span></span><svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      </div>
    </div>
    <div class="card ticker" aria-live="polite"><span class="ticker-dot" aria-hidden="true"></span><span class="ticker-msg" id="tickerMsg"><svg aria-hidden="true"><use href="#i-zap" id="tickerIconUse"/></svg><span class="ticker-text" id="tickerText">New lead from Website4U → CRM</span></span></div>
  </div>
</div>
        </div>
      </section>
<section class="tech-pillars" aria-labelledby="pillars-title">
    <div class="container">
      <div class="section-head section-head--center reveal"><span class="eyebrow eyebrow--center">The Build4U technology pillars</span><h2 class="section-title" id="pillars-title">Practical technology, connected to business outcomes.</h2><p class="section-copy">We use maintainable tools and official platforms to create clearer customer journeys — then measure the signals that matter.</p></div>
      <div class="tech-pillar-grid">
        <a class="tech-pillar reveal" href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" aria-label="Explore WEBSITE4U service"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span class="tech-pillar-number">01</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>Website4U</h3><span class="tech-pillar-badge">Performance &amp; conversion</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 96 64" fill="none"><path d="M6 54L26 42L46 48L66 28L90 14" stroke="#2477ff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="26" cy="42" r="4" fill="#fff" stroke="#2477ff" stroke-width="3"/><circle cx="66" cy="28" r="4" fill="#fff" stroke="#2477ff" stroke-width="3"/><circle cx="90" cy="14" r="4.5" fill="#155eea"/></svg></span></div><p>A fast, mobile-first website that makes your value clear and customer enquiries easy.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: speed, visits, enquiry actions</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar tech-pillar--green reveal" href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" aria-label="Explore WHATSAPP4U service" style="--delay:60ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span><span class="tech-pillar-number">02</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>WhatsApp4U</h3><span class="tech-pillar-badge tech-pillar-badge--green">Communication &amp; follow-up</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 96 64" fill="none"><rect x="7" y="6" width="82" height="52" rx="10" fill="#f8fbff" stroke="#d9e7f6" stroke-width="2"/><path d="M17 6h62a10 10 0 0 1 10 10v3H7v-3a10 10 0 0 1 10-10z" fill="#20bf8b"/><circle cx="19" cy="14" r="4" fill="#eafff5"/><rect x="15" y="26" width="40" height="8" rx="4" fill="#cfe3f7"/><rect x="15" y="38" width="54" height="8" rx="4" fill="#e4eefb"/><rect x="45" y="50" width="33" height="6" rx="3" fill="#d3f5e5"/></svg></span></div><p>Organised customer conversations through the WhatsApp Business Platform.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: replies, response, resolution</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar reveal" href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" aria-label="Explore SEO4U service" style="--delay:120ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-seo"/></svg></span><span class="tech-pillar-number">03</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>SEO4U</h3><span class="tech-pillar-badge">Visibility &amp; demand</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 96 64" fill="none"><path d="M8 57h80" stroke="#e3edf9" stroke-width="3" stroke-linecap="round"/><rect x="12" y="34" width="13" height="20" rx="4" fill="#bfdaff"/><rect x="33" y="25" width="13" height="29" rx="4" fill="#8dbaff"/><rect x="54" y="15" width="13" height="39" rx="4" fill="#4b9aff"/><rect x="75" y="7" width="13" height="47" rx="4" fill="#155eea"/></svg></span></div><p>Sustainable organic visibility built on technical health and useful content.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: visibility, clicks, enquiries</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar reveal" href="<?php echo esc_url( home_url( '/services/smo4u/' ) ); ?>" aria-label="Explore SMO4U service" style="--delay:180ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-social"/></svg></span><span class="tech-pillar-number">04</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>SMO4U</h3><span class="tech-pillar-badge">Engagement &amp; trust</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 96 64" fill="none"><path d="M8 46L16 32L24 42L32 26L40 36L48 20L56 30L64 14L72 24L80 10L88 14" stroke="#2477ff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><circle cx="48" cy="20" r="4" fill="#fff" stroke="#2477ff" stroke-width="3"/><circle cx="80" cy="10" r="4" fill="#155eea"/></svg></span></div><p>A consistent social presence that keeps your brand visible and recognisable.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: reach, engagement, profile visits</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar tech-pillar--violet reveal" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" aria-label="Explore MARKETING4U service" style="--delay:240ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-email"/></svg></span><span class="tech-pillar-number">05</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>Marketing4U</h3><span class="tech-pillar-badge tech-pillar-badge--violet">Nurture &amp; retention</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 96 64" fill="none"><path d="M6 52L28 43L48 47L68 27L90 11" stroke="#806dff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="28" cy="43" r="4" fill="#fff" stroke="#806dff" stroke-width="3"/><circle cx="68" cy="27" r="4" fill="#fff" stroke="#806dff" stroke-width="3"/><circle cx="90" cy="11" r="4.5" fill="#6d4aff"/></svg></span></div><p>Relevant, consent-based email communication for prospects and existing customers.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: opens, clicks, conversions</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
      </div>
    </div>
  </section>
<section class="stack-section" aria-label="Our five services"><div class="stack-deck"><section class="service-section" id="website4u" aria-labelledby="website4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 01 / Digital foundation</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-web"/></svg></span><h2 id="website4u-title">Website4U</h2></div>
        <span class="service-tagline">Websites built for business growth.</span>
        <p class="service-description">Fast, mobile-first websites that explain what you do, earn trust quickly and make it easy for the right customers to contact you.</p>
        <h3 class="capability-title">What’s included</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Business &amp; corporate websites</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Landing pages</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>E-commerce websites</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website redesign</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Mobile-responsive development</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance optimisation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Analytics integration</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Lead-generation forms</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>WhatsApp integration</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>SEO-ready architecture</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website maintenance</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Domain &amp; hosting guidance</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-target"/></svg><span><strong>Business benefit:</strong> stronger credibility, a better mobile experience, faster enquiries and a stronger foundation for search visibility.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Build My Website <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request Website Quote</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="website-composition" aria-hidden="true">
          <div class="browser-card">
            <div class="browser-bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-address"></span></div>
            <div class="browser-body"><div class="browser-copy"><span></span><h4></h4><h4></h4><p></p><p></p><div class="browser-button"></div></div><div class="browser-art"></div></div>
          </div>
          <div class="floating-card website-speed"><strong>Mobile-first</strong><span>Fast, responsive experience</span></div>
          <div class="floating-card website-code"><svg><use href="#i-code"/></svg><span><strong>SEO-ready</strong><span>Clean, maintainable structure</span></span></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative website composition</div>
      </div>
    </div>
  </section>
<section class="service-section service-section--reverse" id="whatsapp4u" aria-labelledby="whatsapp4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 02 / Customer conversation</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span><h2 id="whatsapp4u-title">WhatsApp4U</h2></div>
        <span class="service-tagline">Turn conversations into business.</span>
        <p class="service-description">Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform — with organised follow-up instead of scattered chats.</p>
        <h3 class="capability-title">What we can set up</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>WhatsApp Business Platform setup</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Enquiry entry points</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Customer notifications</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Sales &amp; support conversations</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Multi-user workflows</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>CRM &amp; form integrations</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Consent-aware messaging</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Ongoing optimisation</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-message"/></svg><span><strong>Business benefit:</strong> faster responses, clearer ownership of enquiries and a more convenient channel for customers.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Explore WhatsApp4U <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request WhatsApp Consultation</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="whatsapp-composition" aria-hidden="true">
          <div class="chat-card">
            <div class="chat-head"><span class="chat-avatar"><svg><use href="#i-whatsapp"/></svg></span><span><strong>Build4U Conversations</strong><span>Typically replies promptly</span></span><span class="chat-status">Connected</span></div>
            <div class="chat-body"><div class="chat-bubble">Hi, I’d like to know more about your services.<small>10:24 AM</small></div><div class="chat-bubble chat-bubble--out">Hello! Happy to help. What would you like to achieve?<small>10:24 AM ✓✓</small></div><div class="chat-bubble">We need a new website and help with enquiries.<small>10:25 AM</small></div><div class="chat-bubble chat-bubble--out">Great — let’s arrange a quick discovery call.<small>10:25 AM ✓✓</small></div></div>
            <div class="chat-input"><span>Type a message…</span><span><svg><use href="#i-arrow-right"/></svg></span></div>
          </div>
          <div class="whatsapp-orb"><svg><use href="#i-whatsapp"/></svg></div>
          <div class="floating-card automation-card"><strong>Follow-up workflow</strong><div class="automation-row"><i></i>Enquiry received</div><div class="automation-row"><i></i>Assigned to team member</div><div class="automation-row"><i></i>Customer updated</div></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative conversation workflow</div>
      </div>
    </div>
  </section>
<section class="service-section" id="seo4u" aria-labelledby="seo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 03 / Organic discovery</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-seo"/></svg></span><h2 id="seo4u-title">SEO4U</h2></div>
        <span class="service-tagline">Get found when customers search.</span>
        <p class="service-description">Build sustainable organic visibility and attract qualified search traffic through technical improvements, useful content and a search-ready website.</p>
        <h3 class="capability-title">What we focus on</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website &amp; SEO audits</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Keyword &amp; intent research</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Technical SEO</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>On-page optimisation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content structure</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Local search visibility</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Internal linking</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance &amp; reporting</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-shield"/></svg><span><strong>Our promise:</strong> honest SEO work and clear reporting — never a guaranteed ranking or search result.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Get My SEO Audit <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Discuss SEO Goals</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="seo-composition" aria-hidden="true">
          <div class="search-card">
            <div class="search-field"><svg><use href="#i-search"/></svg><span>professional manufacturing company</span><span>Search</span></div>
            <div class="search-results"><div class="search-result"><span class="search-rank">1</span><span><strong>Your Business — Official Website</strong><span>Clear product capabilities · Enquiry form · WhatsApp</span></span></div><div class="search-result"><span class="search-rank">2</span><span><strong>Industry Directory Listing</strong><span>Company profile and product categories</span></span></div><div class="search-result"><span class="search-rank">3</span><span><strong>Helpful Industry Resource</strong><span>Buyer guide and supplier information</span></span></div></div>
          </div>
          <div class="seo-orbit"><svg><use href="#i-seo"/></svg></div>
          <div class="seo-bars"><div class="seo-bars-head"><span>Visibility trend</span><strong>Improving</strong></div><div class="seo-bar-chart"><span class="seo-bar" style="height:28%;--bar-delay:.1s"></span><span class="seo-bar" style="height:42%;--bar-delay:.2s"></span><span class="seo-bar" style="height:36%;--bar-delay:.3s"></span><span class="seo-bar" style="height:58%;--bar-delay:.4s"></span><span class="seo-bar" style="height:52%;--bar-delay:.5s"></span><span class="seo-bar" style="height:76%;--bar-delay:.6s"></span><span class="seo-bar" style="height:92%;--bar-delay:.7s"></span></div></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative search visibility interface</div>
      </div>
    </div>
  </section>
<section class="service-section service-section--reverse" id="smo4u" aria-labelledby="smo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 04 / Brand engagement</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-social"/></svg></span><h2 id="smo4u-title">SMO4U</h2></div>
        <span class="service-tagline">Strengthen your social presence.</span>
        <p class="service-description">Improve your brand presence, content consistency and engagement across social channels with a planned, business-led approach.</p>
        <h3 class="capability-title">What we can manage</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Social media strategy</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Profile optimisation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content planning</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content calendar</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Brand consistency</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Community engagement</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance reporting</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Ongoing optimisation</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-heart"/></svg><span><strong>Business benefit:</strong> a more recognisable brand, a consistent presence and more opportunities for meaningful engagement.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Improve My Social Presence <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request Social Media Review</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="social-composition" aria-hidden="true">
          <div class="social-dashboard">
            <div class="social-dashboard-head"><strong>Social workspace</strong><span>Content plan</span></div>
            <div class="social-post"><div class="social-post-art"></div><div class="social-post-copy"><strong>A clearer story for your brand.</strong><p></p><p></p><div class="social-post-actions"><span><svg><use href="#i-heart"/></svg>248</span><span><svg><use href="#i-message"/></svg>36</span><span><svg><use href="#i-arrow-up-right"/></svg>18</span></div></div></div>
            <div class="social-metrics"><div class="social-metric"><span>Reach</span><strong>8.6k</strong></div><div class="social-metric"><span>Engagement</span><strong>6.8%</strong></div><div class="social-metric"><span>Profile visits</span><strong>316</strong></div></div>
          </div>
          <div class="engagement-ring"><strong>74%</strong></div>
          <div class="content-calendar"><strong>Publishing schedule</strong><div class="calendar-grid"><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span><span>8</span><span>9</span><span>10</span><span>11</span><span>12</span><span>13</span><span>14</span><span>15</span><span>16</span><span>17</span><span>18</span><span>19</span><span>20</span><span>21</span></div></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative social media workspace</div>
      </div>
    </div>
  </section>
<section class="service-section" id="marketing4u" aria-labelledby="marketing4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 05 / Lead nurture</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-email"/></svg></span><h2 id="marketing4u-title">Marketing4U</h2></div>
        <span class="service-tagline">Nurture leads into customers.</span>
        <p class="service-description">Use targeted and automated email communication to engage prospects and existing customers — with consent, relevance and clear reporting.</p>
        <h3 class="capability-title">What we can deliver</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Email strategy</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Newsletter campaigns</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Lead nurture sequences</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Audience segmentation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Email template design</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Automation workflows</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Consent management</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Campaign reporting</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-users"/></svg><span><strong>Business benefit:</strong> stay top-of-mind, nurture interest and encourage repeat business without manual follow-up.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Start Email Marketing <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request Marketing Consultation</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="email-composition" aria-hidden="true">
          <div class="email-window">
            <div class="email-window-bar"><span></span><span></span><span></span><strong>Marketing4U Campaign Studio</strong></div>
            <div class="email-body"><div class="email-subject"><svg><use href="#i-email"/></svg>A useful update for your customers</div><div class="email-canvas"><div class="email-hero"><span></span><strong>Stay connected with what matters.</strong><p></p><p></p><div class="email-hero-button"></div></div><div class="email-side"><div class="email-side-card"><span>Audience</span><strong>Engaged leads</strong></div><div class="email-side-card"><span>Sequence</span><strong>Welcome flow</strong></div><div class="email-side-card"><span>Status</span><strong>Ready to send</strong></div></div></div></div>
          </div>
          <div class="email-flow"><span class="flow-node"><i><svg><use href="#i-users"/></svg></i>New lead</span><span class="flow-line"></span><span class="flow-node"><i><svg><use href="#i-mail"/></svg></i>Welcome email</span><span class="flow-line"></span><span class="flow-node"><i><svg><use href="#i-message"/></svg></i>Follow-up</span></div>
          <div class="floating-card email-float"><strong>Nurture</strong><span>Relevant, consent-based communication</span></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative email campaign interface</div>
      </div>
    </div>
  </section></div></section>
</main>
<?php get_footer(); ?>
