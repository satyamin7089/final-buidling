<?php
/**
 * Template Name: Build4U: Home
 * Template Post Type: page
 *
 * Build4U page template for /. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/home.css and css/pages/home-services-stack.css.
 * Home interactions: js/home-growth.js and js/home-stack.js; shared script: js/theme.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'home' );
wp_enqueue_style( 'build4u-home-growth', build4u_theme_asset_url( 'css/pages/home-growth.css' ), array(), null );
wp_enqueue_style( 'build4u-home-services-stack', build4u_theme_asset_url( 'css/pages/home-services-stack.css' ), array( 'build4u-home-growth' ), null );
wp_enqueue_script( 'build4u-home-growth', build4u_theme_asset_url( 'js/home-growth.js' ), array(), null, true );
wp_enqueue_script( 'build4u-home-stack', build4u_theme_asset_url( 'js/home-stack.js' ), array( 'build4u-home-growth' ), null, true );
get_header();
ob_start();
?>
<main id="main">
  <div class="home-growth">
  <svg width="0" height="0" class="hg-sprite" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
<symbol id="hg-i-globe" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="12" cy="12" r="9" />
            <ellipse cx="12" cy="12" rx="4.5" ry="9" />
            <path d="M3 12h18" />
          </g>
        </symbol>
<symbol id="hg-i-chart" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 17.5 8 11l4 3 9-9" />
            <path d="M15 5h6v6" />
          </g>
        </symbol>
<symbol id="hg-i-mega" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 10v4h3l6 4V6l-6 4H3z" />
            <path d="M15.5 9.5a4 4 0 010 5" />
            <path d="M7 14.5V18a1.5 1.5 0 003 0v-2" />
          </g>
        </symbol>
<symbol id="hg-i-chat" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path
              d="M21 11.5a8.5 8.5 0 01-8.5 8.5c-1.5 0-3-.4-4.2-1.1L3 20l1.1-5.3A8.5 8.5 0 1121 11.5z"
            />
          </g>
        </symbol>
<symbol id="hg-i-orbit" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="12" cy="12" r="3.2" />
            <ellipse
              cx="12"
              cy="12"
              rx="10"
              ry="4"
              transform="rotate(-25 12 12)"
            />
            <circle
              cx="20.6"
              cy="8.2"
              r="1.5"
              fill="currentColor"
              stroke="none"
            />
          </g>
        </symbol>
<symbol id="hg-i-arrow-r" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M4 12h16" />
            <path d="M14 6l6 6-6 6" />
          </g>
        </symbol>
<symbol id="hg-i-arrow-d" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M12 4v16" />
            <path d="M6 14l6 6 6-6" />
          </g>
        </symbol>
<symbol id="hg-i-star" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path
              d="M12 3l2.7 5.6 6.1.8-4.5 4.2 1.1 6L12 16.7 6.6 19.6l1.1-6L3.2 9.4l6.1-.8z"
              fill="currentColor"
              stroke="none"
            />
          </g>
        </symbol>
<symbol id="hg-i-zap" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path
              d="M13 2 4.5 13.5H11L9.5 22 19 10h-6.5z"
              fill="currentColor"
              stroke="none"
            />
          </g>
        </symbol>
<symbol id="hg-i-user-check" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="10" cy="8" r="3.5" />
            <path d="M4 20a6 6 0 0112 0" />
            <path d="M15 11.5l2 2 4-4" />
          </g>
        </symbol>
<symbol id="hg-i-home" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 11l9-8 9 8" />
            <path d="M5.5 9.5V20h13V9.5" />
          </g>
        </symbol>
<symbol id="hg-i-inbox" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 9l3-5h12l3 5v10H3z" />
            <path d="M3 13h5l2 2.5h4L16 13h5" />
          </g>
        </symbol>
<symbol id="hg-i-route" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="6" cy="18" r="2.5" />
            <circle cx="18" cy="6" r="2.5" />
            <path d="M8.5 18H14a4 4 0 004-4V8.5" />
          </g>
        </symbol>
<symbol id="hg-i-refresh" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M21 4v5h-5" />
            <path d="M3 15v5h5" />
            <path d="M4.5 9.5a8 8 0 0113.4-3L21 9.5" />
            <path d="M3 14.5l3.1 3a8 8 0 0013.4-3" />
          </g>
        </symbol>
<symbol id="hg-i-trophy" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M7 4h10v5a5 5 0 01-10 0z" />
            <path d="M7 5H4.5a2.5 2.5 0 002.5 4M17 5h2.5a2.5 2.5 0 01-2.5 4" />
            <path d="M12 14v3" />
            <path d="M8.5 20.5h7M10 17h4v3.5h-4z" />
          </g>
        </symbol>
  </svg>
      <section class="hg-hero" id="hg-ecosystem" aria-labelledby="hg-ecosystem-title">
        <div class="hg-hero-glow hg-hero-glow--tl" aria-hidden="true"></div>
        <div class="hg-hero-glow hg-hero-glow--br" aria-hidden="true"></div>
        <div class="container">
          <div class="hg-hero-head">
            <span class="hg-chip">Websites • SEO • Marketing • WhatsApp • CRM</span
            >
            <h2 id="hg-ecosystem-title">
              A website alone doesn’t grow a business. A
              <span class="hg-grad-word">connected ecosystem</span> does.
            </h2>
            <p class="hg-lead">
              Build4U builds your website, ranks it, markets it, automates your
              WhatsApp, and captures every lead in one CRM — so nothing slips
              through the cracks.
            </p>
            <div class="hg-hero-ctas">
              <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary hg-magnetic"
                >Get Your Free Growth Audit
                <svg aria-hidden="true"><use href="#hg-i-arrow-r" /></svg
              ></a>
              <a href="#crm-connection" class="btn btn-ghost"
                >See How It Connects
                <svg aria-hidden="true"><use href="#hg-i-arrow-d" /></svg
              ></a>
            </div>
          </div>

          <div class="hg-command-zone" id="hg-commandZone">
            <!-- LEFT RAIL (mirror of right rail) -->
            <div class="hg-rail rail--left">
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num">
                    <span data-count="500" data-suffix="+">500+</span>
                  </div>
                  <div class="hg-stat-label">
                    leads captured daily across client systems
                  </div>
                </div>
              </div>
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num">
                    <span data-count="60" data-prefix="&lt;" data-suffix="s"
                      >&lt;60s</span
                    >
                  </div>
                  <div class="hg-stat-label">
                    average auto follow-up response time
                  </div>
                </div>
              </div>
            </div>

            <!-- CENTER: living system diagram + ticker -->
            <div class="hg-diagram-col">
              <div class="hg-diagram-wrap" id="hg-diagramWrap">
                <div class="hg-diagram" id="hg-diagram">
                  <svg
                    viewBox="0 0 720 520"
                    role="group"
                    aria-label="Build4U CRM at the center, connected to Website4U, SEO4U, Marketing4U and WhatsApp4U"
                  >
                    <defs>
                      <linearGradient id="hg-gLine" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#0096C7" />
                        <stop offset="1" stop-color="#00D2FF" />
                      </linearGradient>
                      <radialGradient id="hg-gGlow" cx=".5" cy=".5" r=".5">
                        <stop
                          offset="0"
                          stop-color="#00D2FF"
                          stop-opacity=".35"
                        />
                        <stop
                          offset="1"
                          stop-color="#00D2FF"
                          stop-opacity="0"
                        />
                      </radialGradient>
                      <filter
                        id="hg-fGlow"
                        x="-60%"
                        y="-60%"
                        width="220%"
                        height="220%"
                      >
                        <feGaussianBlur stdDeviation="6" result="b" />
                        <feMerge>
                          <feMergeNode in="b" />
                          <feMergeNode in="SourceGraphic" />
                        </feMerge>
                      </filter>
                    </defs>

                    <!-- BACK LAYER: connection paths (node → hub) -->
                    <g class="hg-layer-back">
                      <path
                        id="hg-conn-web"
                        class="hg-conn"
                        d="M360 56 Q390 158 360 260"
                      />
                      <path
                        id="hg-conn-seo"
                        class="hg-conn"
                        d="M94 260 Q196 230 360 260"
                      />
                      <path
                        id="hg-conn-mkt"
                        class="hg-conn"
                        d="M626 260 Q524 230 360 260"
                      />
                      <path
                        id="hg-conn-wa"
                        class="hg-conn"
                        d="M360 464 Q390 362 360 260"
                      />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-web" />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-seo" />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-mkt" />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-wa" />
                    </g>

                    <!-- PARTICLES -->
                    <g class="hg-layer-particles" id="hg-particleLayer"></g>

                    <!-- MID LAYER: hub + service nodes -->
                    <g class="hg-layer-mid">
                      <circle
                        class="hg-hub-glow"
                        cx="360"
                        cy="260"
                        r="110"
                        fill="url(#hg-gGlow)"
                      />
                      <g class="hg-layer-hub">
                        <rect
                          class="hg-hub-rect"
                          x="252"
                          y="196"
                          width="216"
                          height="128"
                          rx="20"
                        />
                        <g id="hg-hubIcon">
                          <use
                            href="#hg-i-orbit"
                            x="348"
                            y="220"
                            width="24"
                            height="24"
                            class="hg-hub-icon"
                          />
                        </g>
                        <text class="hg-hub-title" x="360" y="270">
                          BUILD4U CRM
                        </text>
                        <text class="hg-hub-sub" x="360" y="292">
                          every lead, one brain
                        </text>
                      </g>
                      <g class="hg-layer-nodes">
                        <g
                          class="hg-node"
                          data-node="web"
                          tabindex="0"
                          role="button"
                          aria-label="Website4U"
                          data-tip="Custom-coded sites. No templates, no market plugins."
                        >
                          <rect
                            x="286"
                            y="24"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-globe"
                            x="302"
                            y="46"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="330" y="56">
                            Website4U
                          </text>
                        </g>
                        <g
                          class="hg-node"
                          data-node="seo"
                          tabindex="0"
                          role="button"
                          aria-label="SEO4U"
                          data-tip="Rank on Google where buyers are already searching."
                        >
                          <rect
                            x="20"
                            y="228"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-chart"
                            x="36"
                            y="250"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="64" y="260">SEO4U</text>
                        </g>
                        <g
                          class="hg-node"
                          data-node="mkt"
                          tabindex="0"
                          role="button"
                          aria-label="Marketing4U"
                          data-tip="Social + email that keeps your brand unforgettable."
                        >
                          <rect
                            x="552"
                            y="228"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-mega"
                            x="568"
                            y="250"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="596" y="260">
                            Marketing4U
                          </text>
                        </g>
                        <g
                          class="hg-node"
                          data-node="wa"
                          tabindex="0"
                          role="button"
                          aria-label="WhatsApp4U"
                          data-tip="Auto-replies, campaigns &amp; catalogs on WhatsApp."
                        >
                          <rect
                            x="286"
                            y="432"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-chat"
                            x="302"
                            y="454"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="330" y="464">
                            WhatsApp4U
                          </text>
                        </g>
                      </g>
                    </g>
                  </svg>
                </div>
                <div class="hg-diagram-tip" id="hg-diagramTip" role="tooltip"></div>
              </div>

              <div class="hg-card hg-ticker">
                <span class="hg-ticker-dot" aria-hidden="true"></span>
                <span class="hg-ticker-msg" id="hg-tickerMsg">
                  <svg aria-hidden="true">
                    <use href="#hg-i-zap" id="hg-tickerIconUse" />
                  </svg>
                  <span class="hg-ticker-text" id="hg-tickerText"
                    >New lead from Website4U → CRM</span
                  >
                </span>
              </div>
            </div>

            <!-- RIGHT RAIL (exact mirror of left rail) -->
            <div class="hg-rail rail--right">
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num"><span data-count="0">0</span></div>
                  <div class="hg-stat-label">
                    missed leads. Ever. That’s the promise.
                  </div>
                </div>
              </div>
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num">
                    <span data-count="5" data-final="5→1">5→1</span>
                  </div>
                  <div class="hg-stat-label">
                    five services, one partner, one invoice
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
<section class="growth-chat" aria-labelledby="hg-growth-chat-title">
        <div class="container">
          <div class="hg-service-row is-reversed">
            <div class="hg-service-copy">
              <span class="hg-service-chip">04 — WhatsApp4U</span>
              <h2 class="hg-service-title" id="hg-growth-chat-title">
                Instant WhatsApp automation, campaigns &amp; chatbots.
              </h2>
              <p class="hg-service-desc">
                Powered by our dedicated automation engine
                (<strong>whatsapp.asrsbot.in</strong>), your business replies to
                inquiries in under 2 seconds—sharing interactive catalogs,
                qualifying budget, and pushing verified leads straight into your
                CRM.
              </p>
              <div class="hg-glossary-list">
                <div class="hg-glossary-item">
                  <span class="hg-glossary-term">24/7 Smart Chatbots</span>
                  <span class="hg-glossary-def"
                    >— Qualifies leads, answers FAQs, and books demos while your
                    team sleeps.</span
                  >
                </div>
                <div class="hg-glossary-item">
                  <span class="hg-glossary-term">Broadcast Campaigns</span>
                  <span class="hg-glossary-def"
                    >— High-open-rate promotional drops with one-tap interactive
                    reply buttons.</span
                  >
                </div>
                <div class="hg-glossary-item">
                  <span class="hg-glossary-term">Direct CRM Sync</span>
                  <span class="hg-glossary-def"
                    >— Every WhatsApp conversation logs automatically under the
                    contact’s CRM timeline.</span
                  >
                </div>
              </div>
              <a href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" class="hg-explore-link">
                <span>Explore WhatsApp4U Automation</span>
                <svg
                  width="18"
                  height="18"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                >
                  <path d="M5 12h14" />
                  <path d="m12 5 7 7-7 7" />
                </svg>
              </a>
            </div>

            <div class="hg-service-visual">
              <div class="hg-visual-card" id="hg-whatsappDiagram">
                <div class="hg-wa-phone">
                  <div class="hg-wa-screen">
                    <div class="hg-wa-header">
                      <div class="hg-wa-bot-info">
                        <div class="hg-wa-avatar">4U</div>
                        <div>
                          <div
                            style="
                              font-family: var(--font-head);
                              font-size: 0.82rem;
                              font-weight: 700;
                            "
                          >
                            Build4U Assistant
                          </div>
                          <div style="font-size: 0.68rem; opacity: 0.85">
                            whatsapp.asrsbot.in • Online
                          </div>
                        </div>
                      </div>
                      <span
                        style="
                          font-size: 0.68rem;
                          background: rgba(255, 255, 255, 0.18);
                          padding: 3px 8px;
                          border-radius: 99px;
                        "
                        >Auto-Bot</span
                      >
                    </div>

                    <div
                      class="hg-wa-chat-body"
                      id="hg-waChatBody"
                      aria-label="Example automated conversation"
                    >
                      <div class="hg-wa-msg hg-wa-msg-user" id="hg-waMsg1">
                        Hi! Need a custom website + automated lead tracking for
                        our sales team.
                      </div>
                      <div class="hg-wa-msg hg-wa-msg-bot" id="hg-waMsg2">
                        Hey Vikram! 👋 Instant reply from Build4U. Would you
                        like to view our interactive ecosystem package?
                      </div>
                      <div
                        class="hg-wa-msg hg-wa-msg-bot"
                        id="hg-waMsg3"
                        style="background: #fff"
                      >
                        <strong
                          style="
                            color: var(--navy);
                            display: block;
                            margin-bottom: 2px;
                          "
                          >📦 Full Growth Ecosystem</strong
                        >
                        <span style="font-size: 0.72rem; color: var(--muted)"
                          >Website + SEO + WhatsApp Bot + Built-in CRM</span
                        >
                      </div>
                      <div class="hg-wa-msg hg-wa-msg-crm" id="hg-waMsg4">
                        ⚡ Lead captured to CRM &amp; assigned to Riya
                      </div>
                      <div class="hg-wa-typing is-hidden" aria-hidden="true" id="hg-waTyping">
                        <span class="hg-wa-dot"></span><span class="hg-wa-dot"></span
                        ><span class="hg-wa-dot"></span>
                        <span style="margin-left: 4px">Bot typing…</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="growth-workflow" aria-labelledby="hg-growth-workflow-title">
        <div class="container">
          <div class="hg-sec-head hg-center">
            <span class="hg-chip">How It Works</span>
            <h2 id="hg-growth-workflow-title">From stranger to customer — on autopilot.</h2>
            <p class="hg-lead">
              A visitor lands on your website and becomes a customer while you
              focus on running your business.
            </p>
          </div>

          <div class="hg-flow" id="hg-flow">
            <svg
              class="flow-track hg-flow-track--h"
              viewBox="0 0 100 2"
              preserveAspectRatio="none"
              aria-hidden="true"
            >
              <defs>
                <linearGradient id="hg-gFlow" x1="0" y1="0" x2="1" y2="0">
                  <stop offset="0" stop-color="#0096C7" />
                  <stop offset="1" stop-color="#00D2FF" />
                </linearGradient>
              </defs>
              <path
                id="hg-flowPathH"
                d="M0 1 H100"
                fill="none"
                stroke="url(#hg-gFlow)"
                stroke-width="2"
                pathLength="100"
                vector-effect="non-scaling-stroke"
              />
            </svg>
            <svg
              class="flow-track hg-flow-track--v"
              viewBox="0 0 2 100"
              preserveAspectRatio="none"
              aria-hidden="true"
            >
              <defs>
                <linearGradient id="hg-gFlowV" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#0096C7" />
                  <stop offset="1" stop-color="#00D2FF" />
                </linearGradient>
              </defs>
              <path
                id="hg-flowPathV"
                d="M1 0 V100"
                fill="none"
                stroke="url(#hg-gFlowV)"
                stroke-width="2"
                pathLength="100"
                vector-effect="non-scaling-stroke"
              />
            </svg>
            <div class="hg-flow-dot" id="hg-flowDot" aria-hidden="true"></div>

            <div class="hg-flow-node" style="--x: 8.33%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-home" /></svg
              ></span>
              <span class="hg-flow-label">Visitor lands</span>
              <span class="hg-flow-caption">on your Build4U website</span>
            </div>
            <div class="hg-flow-node" style="--x: 25%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-chat" /></svg
              ></span>
              <span class="hg-flow-label">Reaches out</span>
              <span class="hg-flow-caption">form fill or WhatsApp message</span>
            </div>
            <div class="hg-flow-node" style="--x: 41.66%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-inbox" /></svg
              ></span>
              <span class="hg-flow-label">Lead enters CRM</span>
              <span class="hg-flow-caption"
                >captured automatically, instantly</span
              >
            </div>
            <div class="hg-flow-node" style="--x: 58.33%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-route" /></svg
              ></span>
              <span class="hg-flow-label">Right person assigned</span>
              <span class="hg-flow-caption">auto-routed by rules you set</span>
            </div>
            <div class="hg-flow-node" style="--x: 75%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-refresh" /></svg
              ></span>
              <span class="hg-flow-label">Auto follow-ups</span>
              <span class="hg-flow-caption"
                >WhatsApp + email until they reply</span
              >
            </div>
            <div class="hg-flow-node" style="--x: 91.66%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-trophy" /></svg
              ></span>
              <span class="hg-flow-label">Deal won</span>
              <span class="hg-flow-caption">revenue, on repeat</span>
            </div>
          </div>
        </div>
      </section>
</div>


  <section class="b4u-outcomes" aria-labelledby="b4u-outcomes-title">
    <div class="container b4u-outcomes-inner">
      <div class="b4u-outcomes-copy">
        <span class="b4u-outcomes-eyebrow"><span aria-hidden="true"></span>Technology with a purpose</span>
        <h2 id="b4u-outcomes-title">Practical technology, connected to business outcomes.</h2>
        <p>We use maintainable tools and official platforms to create clearer customer journeys — then measure the signals that matter.</p>
      </div>
      <div class="b4u-outcomes-visual" aria-label="Five connected services working together">
        <div class="b4u-outcomes-orbit" aria-hidden="true"></div>
        <div class="b4u-outcomes-center"><span>Build4U</span><small>connected growth</small></div>
        <span class="b4u-outcomes-node node-web">Website</span><span class="b4u-outcomes-node node-chat">WhatsApp</span><span class="b4u-outcomes-node node-search">SEO</span><span class="b4u-outcomes-node node-social">Social</span><span class="b4u-outcomes-node node-mail">Marketing</span>
      </div>
    </div>
  </section>

  <section class="b4u-service-stack b4u-services-stack" id="b4u-services-stack" aria-labelledby="b4u-service-stack-title">
    <div class="container b4u-stack-heading">
      <span class="b4u-outcomes-eyebrow"><span aria-hidden="true"></span>One connected growth system</span>
      <h2 id="b4u-service-stack-title">Five services. One stronger customer journey.</h2>
      <p>Scroll to explore how each part moves your business forward.</p>
    </div>
    <div class="b4u-stack-track"><svg class="b4u-services-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs><symbol id="b4u-svc-i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-heart" viewBox="0 0 24 24"><path d="M20.8 5.8a5.2 5.2 0 0 0-7.4 0L12 7.2l-1.4-1.4a5.2 5.2 0 0 0-7.4 7.4L12 22l8.8-8.8a5.2 5.2 0 0 0 0-7.4Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-message" viewBox="0 0 24 24"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 10h8M8 14h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol><symbol id="b4u-svc-i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol><symbol id="b4u-svc-i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M8 12l2-3 2 2 3-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol><symbol id="b4u-svc-i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol><symbol id="b4u-svc-i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></symbol><symbol id="b4u-svc-i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h.5a5.5 5.5 0 0 1 5.5 5.5V20M16 5.2a3.2 3.2 0 0 1 0 6.1M17 13a5.5 5.5 0 0 1 3.5 5.1V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol><symbol id="b4u-svc-i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol><symbol id="b4u-svc-i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol></defs></svg>
<section data-stack-index="0" style="--stack-index:0" class="service-section" id="b4u-service-website4u" aria-labelledby="b4u-service-website4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 01 / Digital foundation</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#b4u-svc-i-web"/></svg></span><h2 id="b4u-service-website4u-title">Website4U</h2></div>
        <span class="service-tagline">Websites built for business growth.</span>
        <p class="service-description">Fast, mobile-first websites that explain what you do, earn trust quickly and make it easy for the right customers to contact you.</p>
        <h3 class="capability-title">What’s included</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Business &amp; corporate websites</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Landing pages</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>E-commerce websites</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Website redesign</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Mobile-responsive development</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Performance optimisation</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Analytics integration</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Lead-generation forms</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>WhatsApp integration</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>SEO-ready architecture</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Website maintenance</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Domain &amp; hosting guidance</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#b4u-svc-i-target"/></svg><span><strong>Business benefit:</strong> stronger credibility, a better mobile experience, faster enquiries and a stronger foundation for search visibility.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>">Build My Website <svg aria-hidden="true"><use href="#b4u-svc-i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request Website Quote</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="website-composition" aria-hidden="true">
          <div class="browser-card">
            <div class="browser-bar"><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-address"></span></div>
            <div class="browser-body"><div class="browser-copy"><span></span><h4></h4><h4></h4><p></p><p></p><div class="browser-button"></div></div><div class="browser-art"></div></div>
          </div>
          <div class="floating-card website-speed"><strong>Mobile-first</strong><span>Fast, responsive experience</span></div>
          <div class="floating-card website-code"><svg><use href="#b4u-svc-i-code"/></svg><span><strong>SEO-ready</strong><span>Clean, maintainable structure</span></span></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative website composition</div>
      </div>
    </div>
  </section>
<section data-stack-index="1" style="--stack-index:1" class="service-section service-section--reverse" id="b4u-service-whatsapp4u" data-whatsapp-demo aria-labelledby="b4u-service-whatsapp4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 02 / Customer conversation</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#b4u-svc-i-whatsapp"/></svg></span><h2 id="b4u-service-whatsapp4u-title">WhatsApp4U</h2></div>
        <span class="service-tagline">Turn conversations into business.</span>
        <p class="service-description">Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform — with organised follow-up instead of scattered chats.</p>
        <h3 class="capability-title">What we can set up</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>WhatsApp Business Platform setup</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Enquiry entry points</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Customer notifications</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Sales &amp; support conversations</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Multi-user workflows</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>CRM &amp; form integrations</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Consent-aware messaging</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Ongoing optimisation</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#b4u-svc-i-message"/></svg><span><strong>Business benefit:</strong> faster responses, clearer ownership of enquiries and a more convenient channel for customers.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>">Explore WhatsApp4U <svg aria-hidden="true"><use href="#b4u-svc-i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request WhatsApp Consultation</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="whatsapp-composition b4u-wa-demo" data-wa-demo>
          <div class="chat-card">
            <div class="chat-head"><span class="chat-avatar"><svg><use href="#b4u-svc-i-whatsapp"/></svg></span><span><strong>Build4U Conversations</strong><span>Typically replies promptly</span></span><span class="chat-status">Connected</span></div>
            <div class="chat-body" data-wa-chat aria-live="polite" aria-label="WhatsApp conversation preview"><div class="chat-bubble" data-wa-step="0">Hi, I’d like to know more about your services.<small>10:24 AM</small></div><div class="chat-bubble chat-bubble--out" data-wa-step="1">Hello! Happy to help. What would you like to achieve?<small>10:24 AM ✓✓</small></div><div class="chat-bubble" data-wa-step="2">We need a new website and help with enquiries.<small>10:25 AM</small></div><div class="chat-bubble chat-bubble--out" data-wa-step="3">Great — let’s arrange a quick discovery call.<small>10:25 AM ✓✓</small></div></div>
            <div class="b4u-wa-typing" data-wa-typing aria-hidden="true"><i></i><i></i><i></i><span>Build4U is replying</span></div>
            <div class="chat-input"><span>Type a message…</span><span><svg><use href="#b4u-svc-i-arrow-right"/></svg></span></div><button type="button" class="b4u-wa-replay" data-wa-replay>Replay 9-second conversation</button><div class="b4u-wa-timer" aria-hidden="true"><span data-wa-progress></span></div>
          </div>
          <div class="whatsapp-orb"><svg><use href="#b4u-svc-i-whatsapp"/></svg></div>
          <div class="floating-card automation-card"><strong>Follow-up workflow</strong><div class="automation-row"><i></i>Enquiry received</div><div class="automation-row"><i></i>Assigned to team member</div><div class="automation-row"><i></i>Customer updated</div></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative conversation workflow</div>
        <a class="b4u-wa-live-link" href="https://wa.me/917007607191?text=Hi%2C%20I%27d%20like%20to%20explore%20WhatsApp4U." target="_blank" rel="noopener noreferrer">Start a real WhatsApp chat <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>
<section data-stack-index="2" style="--stack-index:2" class="service-section" id="b4u-service-seo4u" aria-labelledby="b4u-service-seo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 03 / Organic discovery</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#b4u-svc-i-seo"/></svg></span><h2 id="b4u-service-seo4u-title">SEO4U</h2></div>
        <span class="service-tagline">Get found when customers search.</span>
        <p class="service-description">Build sustainable organic visibility and attract qualified search traffic through technical improvements, useful content and a search-ready website.</p>
        <h3 class="capability-title">What we focus on</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Website &amp; SEO audits</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Keyword &amp; intent research</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Technical SEO</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>On-page optimisation</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Content structure</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Local search visibility</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Internal linking</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Performance &amp; reporting</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#b4u-svc-i-shield"/></svg><span><strong>Our promise:</strong> honest SEO work and clear reporting — never a guaranteed ranking or search result.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>">Get My SEO Audit <svg aria-hidden="true"><use href="#b4u-svc-i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Discuss SEO Goals</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="seo-composition" aria-hidden="true">
          <div class="search-card">
            <div class="search-field"><svg><use href="#b4u-svc-i-search"/></svg><span>professional manufacturing company</span><span>Search</span></div>
            <div class="search-results"><div class="search-result"><span class="search-rank">1</span><span><strong>Your Business — Official Website</strong><span>Clear product capabilities · Enquiry form · WhatsApp</span></span></div><div class="search-result"><span class="search-rank">2</span><span><strong>Industry Directory Listing</strong><span>Company profile and product categories</span></span></div><div class="search-result"><span class="search-rank">3</span><span><strong>Helpful Industry Resource</strong><span>Buyer guide and supplier information</span></span></div></div>
          </div>
          <div class="seo-orbit"><svg><use href="#b4u-svc-i-seo"/></svg></div>
          <div class="seo-bars"><div class="seo-bars-head"><span>Visibility trend</span><strong>Improving</strong></div><div class="seo-bar-chart"><span class="seo-bar" style="height:28%;--bar-delay:.1s"></span><span class="seo-bar" style="height:42%;--bar-delay:.2s"></span><span class="seo-bar" style="height:36%;--bar-delay:.3s"></span><span class="seo-bar" style="height:58%;--bar-delay:.4s"></span><span class="seo-bar" style="height:52%;--bar-delay:.5s"></span><span class="seo-bar" style="height:76%;--bar-delay:.6s"></span><span class="seo-bar" style="height:92%;--bar-delay:.7s"></span></div></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative search visibility interface</div>
      </div>
    </div>
  </section>
<section data-stack-index="3" style="--stack-index:3" class="service-section service-section--reverse" id="b4u-service-smo4u" aria-labelledby="b4u-service-smo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 04 / Brand engagement</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#b4u-svc-i-social"/></svg></span><h2 id="b4u-service-smo4u-title">SMO4U</h2></div>
        <span class="service-tagline">Strengthen your social presence.</span>
        <p class="service-description">Improve your brand presence, content consistency and engagement across social channels with a planned, business-led approach.</p>
        <h3 class="capability-title">What we can manage</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Social media strategy</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Profile optimisation</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Content planning</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Content calendar</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Brand consistency</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Community engagement</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Performance reporting</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Ongoing optimisation</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#b4u-svc-i-heart"/></svg><span><strong>Business benefit:</strong> a more recognisable brand, a consistent presence and more opportunities for meaningful engagement.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/services/smo4u/' ) ); ?>">Improve My Social Presence <svg aria-hidden="true"><use href="#b4u-svc-i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request Social Media Review</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="social-composition" aria-hidden="true">
          <div class="social-dashboard">
            <div class="social-dashboard-head"><strong>Social workspace</strong><span>Content plan</span></div>
            <div class="social-post"><div class="social-post-art"></div><div class="social-post-copy"><strong>A clearer story for your brand.</strong><p></p><p></p><div class="social-post-actions"><span><svg><use href="#b4u-svc-i-heart"/></svg>248</span><span><svg><use href="#b4u-svc-i-message"/></svg>36</span><span><svg><use href="#b4u-svc-i-arrow-up-right"/></svg>18</span></div></div></div>
            <div class="social-metrics"><div class="social-metric"><span>Reach</span><strong>8.6k</strong></div><div class="social-metric"><span>Engagement</span><strong>6.8%</strong></div><div class="social-metric"><span>Profile visits</span><strong>316</strong></div></div>
          </div>
          <div class="engagement-ring"><strong>74%</strong></div>
          <div class="content-calendar"><strong>Publishing schedule</strong><div class="calendar-grid"><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span><span>8</span><span>9</span><span>10</span><span>11</span><span>12</span><span>13</span><span>14</span><span>15</span><span>16</span><span>17</span><span>18</span><span>19</span><span>20</span><span>21</span></div></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative social media workspace</div>
      </div>
    </div>
  </section>
<section data-stack-index="4" style="--stack-index:4" class="service-section" id="b4u-service-marketing4u" aria-labelledby="b4u-service-marketing4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <div class="service-index">Service 05 / Lead nurture</div>
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#b4u-svc-i-email"/></svg></span><h2 id="b4u-service-marketing4u-title">Marketing4U</h2></div>
        <span class="service-tagline">Nurture leads into customers.</span>
        <p class="service-description">Use targeted and automated email communication to engage prospects and existing customers — with consent, relevance and clear reporting.</p>
        <h3 class="capability-title">What we can deliver</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Email strategy</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Newsletter campaigns</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Lead nurture sequences</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Audience segmentation</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Email template design</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Automation workflows</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Consent management</li>
          <li><svg aria-hidden="true"><use href="#b4u-svc-i-check"/></svg>Campaign reporting</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#b4u-svc-i-users"/></svg><span><strong>Business benefit:</strong> stay top-of-mind, nurture interest and encourage repeat business without manual follow-up.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>">Start Email Marketing <svg aria-hidden="true"><use href="#b4u-svc-i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request Marketing Consultation</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="visual-halo"></div>
        <div class="email-composition" aria-hidden="true">
          <div class="email-window">
            <div class="email-window-bar"><span></span><span></span><span></span><strong>Marketing4U Campaign Studio</strong></div>
            <div class="email-body"><div class="email-subject"><svg><use href="#b4u-svc-i-email"/></svg>A useful update for your customers</div><div class="email-canvas"><div class="email-hero"><span></span><strong>Stay connected with what matters.</strong><p></p><p></p><div class="email-hero-button"></div></div><div class="email-side"><div class="email-side-card"><span>Audience</span><strong>Engaged leads</strong></div><div class="email-side-card"><span>Sequence</span><strong>Welcome flow</strong></div><div class="email-side-card"><span>Status</span><strong>Ready to send</strong></div></div></div></div>
          </div>
          <div class="email-flow"><span class="flow-node"><i><svg><use href="#b4u-svc-i-users"/></svg></i>New lead</span><span class="flow-line"></span><span class="flow-node"><i><svg><use href="#b4u-svc-i-mail"/></svg></i>Welcome email</span><span class="flow-line"></span><span class="flow-node"><i><svg><use href="#b4u-svc-i-message"/></svg></i>Follow-up</span></div>
          <div class="floating-card email-float"><strong>Nurture</strong><span>Relevant, consent-based communication</span></div>
        </div>
        <div class="visual-caption"><span></span>Illustrative email campaign interface</div>
      </div>
    </div>
  </section>
    </div>
    <p class="b4u-stack-endnote">Built around your customers. Connected to your business goals.</p>
  </section>

  <section id="home-service-suite" class="section b4u-addition b4u-suite" aria-labelledby="home-service-suite-title">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Explore our services</span>
        <h2 class="h2" id="home-service-suite-title">Thoughtful details. A stronger experience.</h2>
        <p>From the first impression to the follow-up, each service is designed to make your digital journey feel clear, connected and distinctly yours.</p>
      </div>
      <!-- Local, optimized demo photography; see assets/photos/README.md for source credits. -->
      <div class="b4u-service-grid">

        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/services/crm4u/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/team-collaboration.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">01</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-3m4 3V7m4 8v-5m4 5V4"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">CUSTOMER RELATIONSHIPS</span>
            <strong>CRM4U</strong>
            <span>Every enquiry, follow-up and opportunity in a clear pipeline.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/web-workspace.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">02</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18v16H3zM3 9h18M7 6.5h.01M10 6.5h.01"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">BRAND EXPERIENCE</span>
            <strong>Website4U</strong>
            <span>A responsive website shaped around your business and your customers.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/analytics.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">03</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M11 3a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm6 14 4 4M8 12l2 2 4-4"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">ORGANIC VISIBILITY</span>
            <strong>SEO4U</strong>
            <span>Research-led pages built around the questions your buyers ask.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/messaging.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">04</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><?php echo build4u_whatsapp_icon( 19 ); ?></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">CUSTOMER CONVERSATIONS</span>
            <strong>WhatsApp4U</strong>
            <span>Organise conversations and help every enquiry reach the right person.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/services/smo4u/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/social-media.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">05</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 5a2.5 2.5 0 1 0 0 .01M6 12a2.5 2.5 0 1 0 0 .01M18 19a2.5 2.5 0 1 0 0 .01M8.2 10.8l7.5-4.5m-7.5 6.9 7.5 4.5"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">SOCIAL PRESENCE</span>
            <strong>SMO4U</strong>
            <span>Plan consistent social publishing with a clearer path to enquiries.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/creative-team.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">06</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 13v-2a2 2 0 0 1 2-2h3l8-4v16l-8-4H6a2 2 0 0 1-2-2Zm5 2 1.5 5M18 9a4 4 0 0 1 0 6"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">CAMPAIGN STRATEGY</span>
            <strong>Marketing4U</strong>
            <span>Bring campaign planning, content and follow-up into one workflow.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/development.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">07</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">PURPOSE-BUILT TOOLS</span>
            <strong>Custom Plugin Development</strong>
            <span>Focused plugins for forms, payments and CRM workflows.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/payments.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">08</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5h18v14H3zM3 10h18m-13 5h4"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">SIMPLE CHECKOUTS</span>
            <strong>Payments & Billing</strong>
            <span>Payment, deposit and subscription flows scoped to the way you sell.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
        <a class="b4u-service-card" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
          <span class="b4u-service-photo">
            <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/business-team.webp' ) ); ?>" alt="" width="900" height="620" loading="lazy" decoding="async">
            <span class="b4u-service-photo-shade" aria-hidden="true"></span>
            <span class="b4u-service-number">09</span>
            <span class="b4u-service-icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h6v6H4zM14 5h6v6h-6zM4 15h6v5H4zM14 15h6v5h-6z"/></svg></span>
          </span>
          <span class="b4u-service-copy">
            <span class="b4u-service-kicker">CONNECTED SYSTEMS</span>
            <strong>CRM + Website Integration</strong>
            <span>Keep on-brand website forms connected to your lead pipeline.</span>
            <span class="b4u-service-action">Explore service <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
          </span>
        </a>
      </div>
    </div>
  </section>
  <?php build4u_render_industries( 'home' ); ?>
  <section class="marquee-band" aria-label="Our services">
    <div class="marquee">
      <div class="marquee-track">
        <div class="marquee-set">
          <a href="<?php echo esc_url( home_url( '/services/crm4u/' ) ); ?>" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>CRM4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Website4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SEO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>WhatsApp4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/smo4u/' ) ); ?>" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SMO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Marketing4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div>
        <div class="marquee-set" aria-hidden="true">
          <a href="<?php echo esc_url( home_url( '/services/crm4u/' ) ); ?>" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>CRM4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Website4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SEO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>WhatsApp4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/smo4u/' ) ); ?>" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SMO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Marketing4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></div></section>
  <section id="problems" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">The real problems</span>
        <h2 class="h2">The problems we are called in to fix</h2>
        <p>These are not hypothetical. They are the requests that arrive every week from businesses that already have a website, a CRM or an agency.</p></div>
      <div class="problem-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="problem-card">
            <span class="problem-tag">Lost leads</span>
            <h3 class="h3">Enquiries arrive and then vanish</h3>
            <p>A form lands in an inbox, a chat arrives on a staff phone, a call request is written on paper. By Friday nobody can say which enquiries were answered.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>Every enquiry becomes a CRM lead with its source attached.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 60ms;">
          <article class="problem-card">
            <span class="problem-tag">CRM branded forms</span>
            <h3 class="h3">The CRM sends customers to its own page</h3>
            <p>Most CRMs give you a hosted form with their URL and their branding. A visitor who was ready to enquire now has to leave your website to fill it in.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>Forms are built in your theme. The CRM receives the lead behind the scenes.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 120ms;">
          <article class="problem-card">
            <span class="problem-tag">Plugin bloat</span>
            <h3 class="h3">One plugin, twenty features, three used</h3>
            <p>A single marketplace plugin can ship sliders, pop-ups, forms, analytics and a builder. You use a fraction, but every visitor downloads all of it.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>A small plugin we write for your exact requirement.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 180ms;">
          <article class="problem-card">
            <span class="problem-tag">WooCommerce</span>
            <h3 class="h3">A whole store just to take a payment</h3>
            <p>You wanted one gateway for a deposit or a subscription, and the answer was WooCommerce: products, carts, checkout templates and add-ons to maintain.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>The gateway is connected to your page. No store required.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 240ms;">
          <article class="problem-card">
            <span class="problem-tag">SEO promises</span>
            <h3 class="h3">“Page one in fifteen days”</h3>
            <p>Rankings that appear that fast are borrowed or bought. They fade quickly, and the domain carries the damage long after the invoice is paid.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>Research first, then content, with honest timelines.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 300ms;">
          <article class="problem-card">
            <span class="problem-tag">No follow-up</span>
            <h3 class="h3">Marketing spends, memory forgets</h3>
            <p>There is no reminder, no owner and no stage. The lead that was not closed this week is quietly forgotten next week, and the campaign gets blamed.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>CRM automation owns the follow-up, not a person's memory.</span></p></article></div></div></div></section>
  <section id="services" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">What we do</span>
        <h2 class="h2">Six services. One connected system.</h2>
        <p>CRM first, then the website, organic search, WhatsApp, social and email that feed it. Start with one service or combine them.</p></div>
      <div class="svc-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
              <span class="svc-cat">CRM Solution &amp; Integration</span>
              <h3 class="h3">CRM4U</h3>
              <p class="svc-short">Every Lead in One Pipeline</p>
              <p>We provide the CRM solution and connect it to your website, so every form, WhatsApp chat and campaign reply becomes a lead your team can actually work.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Connect My CRM
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="<?php echo esc_url( home_url( '/services/crm4u/' ) ); ?>" class="link-arrow">Learn more about CRM4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></span>
              <span class="svc-cat">Website Development</span>
              <h3 class="h3">Website4U</h3>
              <p class="svc-short">Fast, Secure, Connected Websites</p>
              <p>Business websites built on our own code and plugins, connected to your CRM, with payment gateways that do not need WooCommerce.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Build My Website
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" class="link-arrow">Learn more about Website4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="11" cy="11" r="7"></circle>
                  <path d="m21 21-4.3-4.3"></path></svg></span>
              <span class="svc-cat">Search Engine Optimisation</span>
              <h3 class="h3">SEO4U</h3>
              <p class="svc-short">Rank on Real Search Behaviour</p>
              <p>Research-based SEO: we study what your buyers actually search, then build the pages, content and blogs that can rank for it.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Get My Keyword Research
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" class="link-arrow">Learn more about SEO4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col span3" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <?php echo build4u_whatsapp_icon( 22 ); ?></span>
              <span class="svc-cat">WhatsApp Business API</span>
              <h3 class="h3">WhatsApp4U</h3>
              <p class="svc-short">Conversations That Convert</p>
              <p>The official WhatsApp Business Platform, connected to your website and CRM, with automation, approved templates and a shared team inbox.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Explore WhatsApp4U
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" class="link-arrow">Learn more about WhatsApp4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col span3" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="18" cy="5" r="3"></circle>
                  <circle cx="6" cy="12" r="3"></circle>
                  <circle cx="18" cy="19" r="3"></circle>
                  <path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"></path></svg></span>
              <span class="svc-cat">Social Media Optimisation</span>
              <h3 class="h3">SMO4U</h3>
              <p class="svc-short">Organic Social, Automated</p>
              <p>Organic social with automation behind it: a planned calendar, scheduled posting, reply automation and leads captured into your CRM.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Automate My Social Presence
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="<?php echo esc_url( home_url( '/services/smo4u/' ) ); ?>" class="link-arrow">Learn more about SMO4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col span3" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"></path></svg></span>
              <span class="svc-cat">Email &amp; Marketing Automation</span>
              <h3 class="h3">Marketing4U</h3>
              <p class="svc-short">Follow-Up That Never Forgets</p>
              <p>Consent-based email and marketing automation connected to your CRM, so every lead is nurtured until it is ready to buy.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Start Marketing Automation
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" class="link-arrow">Learn more about Marketing4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div></div></div></section>
  <section id="crm-connection" class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">CRM connection</span>
        <h2 class="h2">Your website keeps its theme. Your leads go to the CRM.</h2>
        <p>We do not give you a CRM form page. We connect your website to the CRM, so the form looks like your business and the lead still lands where your team works.</p></div>
      <ol class="flow">
        <li class="reveal in flow-step" style="transition-delay: 0ms;">
          <span class="flow-num">01</span>
          <h3>Visitor sends the form</h3>
          <p>A form, quote request or pop-up on your own page, in your own design, on your own domain.</p></li>
        <li class="reveal in flow-step" style="transition-delay: 70ms;">
          <span class="flow-num">02</span>
          <h3>A lead is created</h3>
          <p>The CRM gets the lead with source, page, campaign and time attached. No email digging, no retyping.</p></li>
        <li class="reveal in flow-step" style="transition-delay: 140ms;">
          <span class="flow-num">03</span>
          <h3>Automation takes over</h3>
          <p>Scoring, owner assignment, an instant acknowledgement and the first follow-up task, sent within seconds.</p></li>
        <li class="reveal in flow-step" style="transition-delay: 210ms;">
          <span class="flow-num">04</span>
          <h3>Your team sells</h3>
          <p>Calls, notes, quotes and stages live on one record, so reporting reflects what really happened.</p></li></ol>
      <div class="crm-split">
        <article class="crm-panel">
          <span class="crm-panel-label">What we connect</span>
          <h3 class="h3">Everything that produces a lead</h3>
          <ul class="tick-list">
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Website forms and landing pages</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>WhatsApp chats and enquiry buttons</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Call requests and brochure downloads</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Campaign replies from email and social</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Existing leads imported from Excel or an old CRM</li></ul></article>
        <article class="crm-panel is-accent">
          <span class="crm-panel-label">What stays yours</span>
          <h3 class="h3">Your design, your domain, your data</h3>
          <ul class="tick-list">
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Your fonts, colours, spacing and buttons</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>No CRM-branded form page or redirect</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>No iframe, no login wall, no third-party widget</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Consent text and privacy links you control</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Fast pages: the connection adds no heavy scripts</li></ul></article></div></div></section>
  <section id="no-plugins" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">No plugin bloat</span>
        <h2 class="h2">We write our own plugins. You load only what you use.</h2>
        <p>Market plugins are built for everybody's requirements, which is why they arrive with features you will never switch on. Every one of those features is code that runs, slows the site and can be exploited.</p></div>
      <div class="reveal in cmp-wrap table-wrap" style="transition-delay: 0ms;">
        <table>
          <caption class="sr-only">A market plugin compared with a plugin we develop</caption>
          <thead>
            <tr>
              <th scope="col">What it means for your site</th>
              <th scope="col" class="col-old">A market plugin</th>
              <th scope="col" class="col-new">Our own plugin</th></tr></thead>
          <tbody>
            <tr>
              <td class="first">Features shipped</td>
              <td class="bad">20+ features, most switched off</td>
              <td class="new good">Only the features your business uses</td></tr>
            <tr>
              <td class="first">Page weight</td>
              <td class="bad">Every visitor downloads all of it</td>
              <td class="new good">A few KB, loaded only where it is needed</td></tr>
            <tr>
              <td class="first">Security</td>
              <td class="bad">Public code, a known target, patched on the vendor's schedule</td>
              <td class="new good">Small, purpose-built code, ours to patch immediately</td></tr>
            <tr>
              <td class="first">Cost</td>
              <td class="bad">A licence per site, renewed every year</td>
              <td class="new good">One build you own, with the source</td></tr>
            <tr>
              <td class="first">Dependencies</td>
              <td class="bad">Must match a theme, builder or plugin version</td>
              <td class="new good">Written for your website only</td></tr></tbody></table></div>
      <div class="pay-grid">
        <article class="pay-card">
          <span class="pay-flag">The usual answer</span>
          <h3 class="h3">You want a payment gateway, so install WooCommerce</h3>
          <ul class="minus-list">
            <li>A product catalogue, cart and checkout you did not ask for</li>
            <li>Checkout templates and tax rules to configure</li>
            <li>Add-ons for the things the store does not do</li>
            <li>Another platform to update, back up and monitor</li></ul></article>
        <article class="pay-card is-accent">
          <span class="pay-flag">Our answer</span>
          <h3 class="h3">We connect the gateway directly to your website</h3>
          <ul class="tick-list">
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Payments, deposits and subscriptions on your own page</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>The gateway confirms by webhook, so orders and CRM records are created automatically</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>No store platform, no cart, no checkout plugin</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>WooCommerce only if you genuinely sell a catalogue</li></ul></article></div></div></section>
  <section id="seo-reality" class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Organic search</span>
        <h2 class="h2">SEO is research, not a one-day magic trick</h2>
        <p>It is not a fifteen-day fix and it is not a monthly switch. We analyse the website, study the searches your buyers actually type, and then earn the ranking with pages and content.</p></div>
      <div class="seo-split">
        <ol class="track">
          <li class="reveal in track-row" style="transition-delay: 0ms;">
            <span class="track-phase">Weeks 1–2</span>
            <div class="track-body">
              <h3>Analysis</h3>
              <p>Your website, competitors and the queries that already bring impressions. Nothing is written before this.</p></div></li>
          <li class="reveal in track-row" style="transition-delay: 70ms;">
            <span class="track-phase">Weeks 3–6</span>
            <div class="track-body">
              <h3>Structure and content</h3>
              <p>Technical fixes, page structure, titles, internal links and the first content cluster published.</p></div></li>
          <li class="reveal in track-row" style="transition-delay: 140ms;">
            <span class="track-phase">Months 2–4</span>
            <div class="track-body">
              <h3>Traction</h3>
              <p>Pages start earning impressions and clicks for lower-competition, high-intent searches.</p></div></li>
          <li class="reveal in track-row" style="transition-delay: 210ms;">
            <span class="track-phase">Month 4 onward</span>
            <div class="track-body">
              <h3>Compounding</h3>
              <p>Content and links accumulate, competitive terms move, and pages are refreshed rather than abandoned.</p></div></li></ol>
        <div class="reveal in kw-card" style="transition-delay: 0ms;">
          <span class="eyebrow">What we research</span>
          <h3 class="h3">The queries your buyers type</h3>
          <div class="kw-cloud">
            <span class="kw-chip">crm software for small business</span>
            <span class="kw-chip">crm integration with website</span>
            <span class="kw-chip">wordpress plugin development company</span>
            <span class="kw-chip">payment gateway integration without woocommerce</span>
            <span class="kw-chip">whatsapp business api provider</span>
            <span class="kw-chip">seo agency for manufacturers</span>
            <span class="kw-chip">google business profile optimisation</span>
            <span class="kw-chip">how to get more leads from website</span></div>
          <p class="fine">Sample research themes. Your own list is built from your market, your Search Console data and the questions your sales team answers.</p></div></div>
      <div class="reveal in seo-note" style="transition-delay: 0ms;">
        <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="M12 6v6l4 2"></path></svg>
        <p>
          <strong>Honest expectation:</strong> first movement usually appears after six to twelve weeks of consistent work, and compounds for months after that. Anyone promising page one in fifteen days is selling a trick you will pay for twice.</p></div></div></section>
  <section id="automation" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Automation</span>
        <h2 class="h2">The repetitive work runs itself</h2>
        <p>Social posting, replies, follow-ups and reminders can be automated. Judgement, pricing and closing a deal cannot, so we automate the first and leave the second to your team.</p></div>
      <div class="auto-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="18" cy="5" r="3"></circle>
                <circle cx="6" cy="12" r="3"></circle>
                <circle cx="18" cy="19" r="3"></circle>
                <path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"></path></svg></span>
            <h3 class="h3">Social posting on schedule</h3>
            <p>One approved calendar, published automatically across your channels, so the profile never goes quiet in a busy month.</p></article></div>
        <div class="reveal in col" style="transition-delay: 50ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span>
            <h3 class="h3">Replies and DM capture</h3>
            <p>Common questions answered instantly, and real enquiries captured as CRM leads with the channel attached.</p></article></div>
        <div class="reveal in col" style="transition-delay: 100ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"></path></svg></span>
            <h3 class="h3">Email journeys</h3>
            <p>Welcome, quote follow-up, reminder and re-engagement sequences triggered by the CRM stage, not by memory.</p></article></div>
        <div class="reveal in col" style="transition-delay: 150ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
            <h3 class="h3">Lead routing and tasks</h3>
            <p>New leads assigned to the right person with a first-response task, so nobody waits for a Monday meeting.</p></article></div>
        <div class="reveal in col" style="transition-delay: 200ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M3 3v18h18"></path>
                <path d="m7 14 4-4 3 3 5-6"></path></svg></span>
            <h3 class="h3">Reporting digests</h3>
            <p>A weekly summary of leads by source, unanswered conversations and campaigns worth repeating.</p></article></div>
        <div class="reveal in col" style="transition-delay: 250ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></span>
            <h3 class="h3">Backups and update routine</h3>
            <p>Scheduled backups, monitored updates and a security review on a fixed cycle, not when something breaks.</p></article></div></div></div></section>
  <section class="section tight">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">At a glance</span>
        <h2 class="h2">Our offer, at a glance</h2>
        <p>Real counts from our current offer: services, plans, process steps and common questions.</p></div>
      <div class="count-band">
        <div class="count-tile">
          <b>6</b>
          <span>Digital services</span></div>
        <div class="count-tile">
          <b>3</b>
          <span>Plans to choose from</span></div>
        <div class="count-tile">
          <b>4</b>
          <span>Steps in our process</span></div>
        <div class="count-tile">
          <b>10</b>
          <span>Common questions answered</span></div></div></div></section>
  <section id="live-demo" class="section featured-demo">
    <div class="demo-glow" aria-hidden="true"></div>
    <div class="container split demo-split">
      <div class="reveal in" style="transition-delay: 0ms;">
        <span class="eyebrow">02 · Live demonstration</span>
        <h2 class="h2">Test how our WhatsApp bot converts incoming leads</h2>
        <p class="lead">Three quick questions qualify a lead and book a consultation in seconds. Try it below: tap an option to start the conversation.</p>
        <ul class="demo-points">
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg> Runs on the official WhatsApp Business Platform</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg> Qualifies budget, requirement and timing</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg> Hands warm leads to your sales team</li></ul>
        <button type="button" class="btn btn-primary">Deploy this on your number
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div>
      <div class="reveal in" style="transition-delay: 120ms;">
        <div class="demo-frame">
          <span class="live-tag">
            <span class="pulse" aria-hidden="true"></span>LIVE</span>
          <div class="chat">
            <div class="chat-head">
              <div class="chat-avatar">B</div>
              <div>
                <b>Build4U Growth Assistant</b>
                <small>Official WhatsApp Business Platform · Online</small></div></div>
            <div class="chat-body" aria-live="polite">
              <div class="bubble bot">Welcome to Build4U. What is your primary digital growth objective this quarter?</div>
              <div class="chat-options">
                <button type="button" class="chat-option">Website &amp; SEO</button>
                <button type="button" class="chat-option">WhatsApp Business API</button>
                <button type="button" class="chat-option">CRM &amp; lead follow-up</button>
                <button type="button" class="chat-option">Social &amp; email marketing</button></div></div>
            <div class="chat-foot">
              <span>Demo conversation · 3 quick questions</span>
              <button type="button" class="restart">Restart</button></div></div></div>
        <p class="demo-hint">
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="m6 9 6 6 6-6"></path></svg> Tap an option to try it</p></div></div></section>
  <section id="solutions" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Solutions</span>
        <h2 class="h2">Solutions built around business goals</h2>
        <p>Choose the outcome you want. We combine the right services to get there.</p></div>
      <div class="goal-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="goal-card">
            <h3 class="h3">Capture Every Lead</h3>
            <div class="chip-row">
              <span class="chip">CRM4U</span>
              <span class="chip">Website4U</span>
              <span class="chip">WhatsApp4U</span></div>
            <p>Forms, chats and calls become CRM leads with their source attached, so nothing is lost between the website, WhatsApp and the sales team.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 70ms;">
          <article class="goal-card">
            <h3 class="h3">Get Found by Buyers</h3>
            <div class="chip-row">
              <span class="chip">SEO4U</span>
              <span class="chip">Website4U</span></div>
            <p>Query research, technical fixes and content that earns rankings for the searches your customers actually type.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 140ms;">
          <article class="goal-card">
            <h3 class="h3">Follow Up Automatically</h3>
            <div class="chip-row">
              <span class="chip">CRM4U</span>
              <span class="chip">Marketing4U</span>
              <span class="chip">WhatsApp4U</span></div>
            <p>Instant acknowledgement, reminders, quote follow-up and re-engagement, triggered by the CRM instead of somebody's memory.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 210ms;">
          <article class="goal-card">
            <h3 class="h3">Sell Online Without WooCommerce</h3>
            <div class="chip-row">
              <span class="chip">Website4U</span>
              <span class="chip">CRM4U</span></div>
            <p>A gateway connected directly to your pages for payments, deposits and subscriptions, with orders and customers tracked in the CRM.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 280ms;">
          <article class="goal-card">
            <h3 class="h3">Grow B2B Sales</h3>
            <div class="chip-row">
              <span class="chip">Website4U</span>
              <span class="chip">CRM4U</span>
              <span class="chip">SEO4U</span>
              <span class="chip">SMO4U</span></div>
            <p>A credible B2B website, LinkedIn presence, search visibility and a pipeline that keeps decision-makers followed up.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 350ms;">
          <article class="goal-card">
            <h3 class="h3">Cut Plugin Risk</h3>
            <div class="chip-row">
              <span class="chip">Website4U</span>
              <span class="chip">CRM4U</span></div>
            <p>Replace stacked market plugins with small, purpose-built code: faster pages, fewer vulnerabilities and a clear update routine.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div></div>
      <div class="center-cta">
        <a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>" class="btn btn-line">See all solutions and industries
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></section>
  <section class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Why businesses choose us</span>
        <h2 class="h2">Why teams move their website and CRM to us</h2>
        <p>Less third-party code, fewer lost leads, and one team responsible for the website, the CRM and the follow-up in between.</p></div>
      <div class="why-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Our own plugins, not market plugins</h3>
            <p>We build lightweight plugins for the exact features you need. No twenty-feature plugin carrying code you never use, and no unknown update path.</p></article></div>
        <div class="reveal in col" style="transition-delay: 60ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Smaller attack surface, fewer vulnerabilities</h3>
            <p>Most WordPress incidents start in an outdated or bloated third-party plugin. Less foreign code means fewer doors, and everything we ship is ours to patch.</p></article></div>
        <div class="reveal in col" style="transition-delay: 120ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Your design, your CRM</h3>
            <p>Forms and lead capture follow your website's theme. The CRM receives the lead behind the scenes, so your visitors never see someone else's branding.</p></article></div>
        <div class="reveal in col" style="transition-delay: 180ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Independent of third-party tools</h3>
            <p>No page builder, no form vendor, no store platform required. If a vendor changes its pricing or shutters a product, your website keeps working.</p></article></div>
        <div class="reveal in col" style="transition-delay: 240ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Payments without WooCommerce</h3>
            <p>If you need a gateway, we connect the gateway. You do not install a store, products and a shelf of add-ons to accept one payment.</p></article></div>
        <div class="reveal in col" style="transition-delay: 300ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">SEO built on research, not promises</h3>
            <p>We study real search behaviour, map the queries to pages and produce the content. Honest timelines, no guaranteed rankings, reporting tied to enquiries.</p></article></div></div></div></section>
  <section class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">How it works</span>
        <h2 class="h2">From first call to steady growth</h2>
        <p>A clear four-step process with agreed milestones and plain-language reporting.</p></div>
      <div class="steps">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">01</span></div>
            <h3>Discover</h3>
            <p>Understand your business, audience, problems and growth objectives.</p></div></div>
        <div class="reveal in col" style="transition-delay: 100ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">02</span></div>
            <h3>Plan</h3>
            <p>Create the website, communication and marketing strategy.</p></div></div>
        <div class="reveal in col" style="transition-delay: 200ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">03</span></div>
            <h3>Build &amp; Launch</h3>
            <p>Design, develop, integrate, test and deploy the required solutions.</p></div></div>
        <div class="reveal in col" style="transition-delay: 300ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">04</span></div>
            <h3>Optimise &amp; Grow</h3>
            <p>Measure results and continuously improve campaigns, content and conversion.</p></div></div></div></div></section>
  <section class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Flexible plans</span>
        <h2 class="h2">Predictable packages, quoted to your scope</h2>
        <p>Every business is different, so every plan is quoted to your scope. No lock-in, and no surprise licence fees for plugins.</p></div>
      <div class="pricing-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <div class="price">
            <h3>Starter</h3>
            <p class="price-desc">For small businesses putting their presence and lead capture in place.</p>
            <div class="price-cost custom">Custom quote</div>
            <p class="price-note">Scoped to your business</p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Business website or landing page</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Theme-native enquiry forms connected to your CRM</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Google Business Profile setup</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>WhatsApp chat button with lead logging</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Analytics and conversion tracking</li></ul>
            <button type="button" class="btn btn-ghost btn-block">Get custom quote
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div>
        <div class="reveal in col" style="transition-delay: 100ms;">
          <div class="price hot">
            <span class="hot-pill">Recommended</span>
            <h3>Growth</h3>
            <p class="price-desc">For businesses actively generating, capturing and nurturing leads.</p>
            <div class="price-cost custom">Custom quote</div>
            <p class="price-note">Scoped to your business</p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Everything in Starter</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>CRM pipeline, lead scoring and follow-up automation</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Research-based SEO: keyword map, pages and content</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Social media automation and scheduling</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Email nurture sequences connected to the CRM</li></ul>
            <button type="button" class="btn btn-primary btn-block">Get custom quote
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div>
        <div class="reveal in col" style="transition-delay: 200ms;">
          <div class="price">
            <h3>Scale</h3>
            <p class="price-desc">For businesses that need deeper automation, integrations and ongoing optimisation.</p>
            <div class="price-cost custom">Custom quote</div>
            <p class="price-note">Scoped to your business</p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Everything in Growth</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>WhatsApp Business Platform with automation</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Custom plugin development for your workflows</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Payment gateway and billing integrations</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Conversion optimisation and reporting dashboards</li></ul>
            <button type="button" class="btn btn-ghost btn-block">Get custom quote
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div></div>
      <div class="center-cta">
        <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="btn btn-line">Compare plans in detail
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></section>
  

  <section id="home-visual-cards" class="section alt b4u-addition b4u-visuals" aria-labelledby="home-visual-cards-title">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">A closer look</span>
        <h2 class="h2" id="home-visual-cards-title">Digital experiences, designed around real people.</h2>
        <p>Clear tools for the moments that matter: finding a lead, earning trust and making the next step easy.</p>
      </div>
      <div class="b4u-visual-grid">
        <article class="b4u-visual-card">
          <div class="b4u-visual-art b4u-art-crm" aria-hidden="true">
            <div class="b4u-mini-window"><div class="b4u-mini-top"><i></i><i></i><i></i><span>Lead pipeline</span></div><div class="b4u-pipeline"><div><small>NEW</small><b><i></i><i></i><i></i></b></div><div><small>IN REVIEW</small><b><i></i><i></i></b></div><div><small>READY</small><b><i></i><i></i></b></div></div><div class="b4u-mini-footer"><span>Follow-up due</span><b>Today <i></i></b></div></div>
            <span class="b4u-art-orbit one"></span><span class="b4u-art-orbit two"></span>
          </div>
          <div class="b4u-visual-copy"><span class="b4u-card-index">01 / SEE THE WHOLE PIPELINE</span><h3>Every enquiry has a next step.</h3><p>Make conversations easier to track, prioritise and follow up.</p><a href="<?php echo esc_url( home_url( '/services/crm4u/' ) ); ?>">Explore CRM4U <span aria-hidden="true">↗</span></a></div>
        </article>
        <article class="b4u-visual-card">
          <div class="b4u-visual-art b4u-art-web" aria-hidden="true">
            <div class="b4u-browser"><div class="b4u-browser-bar"><i></i><i></i><i></i><span></span></div><div class="b4u-browser-body"><div class="b4u-browser-copy"><i></i><b></b><b></b><small></small></div><div class="b4u-browser-image"><span></span><i></i><i></i></div></div><div class="b4u-phone"><span></span><i></i><i></i><b></b></div></div>
            <span class="b4u-art-orbit one"></span><span class="b4u-art-orbit two"></span>
          </div>
          <div class="b4u-visual-copy"><span class="b4u-card-index">02 / FEEL AT HOME ON EVERY SCREEN</span><h3>Your brand, beautifully considered.</h3><p>A clear, responsive website that feels like your business at every size.</p><a href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>">Explore Website4U <span aria-hidden="true">↗</span></a></div>
        </article>
        <article class="b4u-visual-card">
          <div class="b4u-visual-art b4u-art-search" aria-hidden="true">
            <div class="b4u-search-card"><div class="b4u-search-top"><span class="b4u-search-icon"></span><span>What customers are looking for</span></div><div class="b4u-query"><i></i><b></b><small></small></div><div class="b4u-query active"><i></i><b></b><small></small></div><div class="b4u-query"><i></i><b></b><small></small></div><div class="b4u-search-trend"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div></div>
            <span class="b4u-art-orbit one"></span><span class="b4u-art-orbit two"></span>
          </div>
          <div class="b4u-visual-copy"><span class="b4u-card-index">03 / GROW WITH INTENTION</span><h3>Be useful before you try to rank.</h3><p>Build search visibility around real questions and meaningful pages.</p><a href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>">Explore SEO4U <span aria-hidden="true">↗</span></a></div>
        </article>
      </div>
    </div>
  </section>
  <section id="home-image-split" class="section b4u-addition b4u-image-split" aria-labelledby="home-image-split-title">
    <div class="container b4u-image-split-grid">
      <div class="b4u-image-split-copy">
        <span class="eyebrow">Made for your customers</span>
        <h2 class="h2" id="home-image-split-title">A digital home that feels like your business.</h2>
        <p>Your website is often the first conversation someone has with your brand. Give them a clear welcome, an easy next step and a consistent experience on every screen.</p>
        <ul class="b4u-image-points">
          <li><span aria-hidden="true">01</span><strong>Brand-led design</strong></li>
          <li><span aria-hidden="true">02</span><strong>Thoughtful mobile layouts</strong></li>
          <li><span aria-hidden="true">03</span><strong>Enquiries connected to your workflow</strong></li>
        </ul>
        <a class="b4u-text-link" href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>">Explore Website4U <span aria-hidden="true">→</span></a>
      </div>
      <figure class="b4u-image-split-figure">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/development.webp' ) ); ?>" alt="A laptop displaying a web design and development workspace" width="1600" height="1120" loading="lazy" decoding="async">
        <span class="b4u-image-split-wash" aria-hidden="true"></span>
        <span class="b4u-image-split-label"><i aria-hidden="true"></i> BUILT FOR THE WAY YOU WORK</span>
        <figcaption>A more considered digital experience</figcaption>
        <div class="b4u-image-float" aria-hidden="true"><span>YOUR BRAND</span><strong>One clear next step.</strong><i></i></div>
      </figure>
    </div>
  </section>

  <section id="home-human-side" class="section alt b4u-addition b4u-human-side" aria-labelledby="home-human-title">
    <div class="container b4u-human-grid">
      <figure class="b4u-human-figure">
        <div class="b4u-human-photo"><img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/brand-workshop.webp' ) ); ?>" alt="A creative team sharing ideas with colourful sticky notes in a bright office" width="1100" height="760" loading="lazy" decoding="async"></div>
        <figcaption class="b4u-human-caption"><span aria-hidden="true">✳</span><span><strong>Built with you.</strong><small>Not just for you.</small></span></figcaption>
        <span class="b4u-human-photo-label" aria-hidden="true">01 / THE HUMAN SIDE</span>
      </figure>
      <div class="b4u-human-copy">
        <span class="eyebrow"><i aria-hidden="true"></i> More than a website</span>
        <h2 class="h2" id="home-human-title">Good things happen when we <em>build together.</em></h2>
        <p>You know your business. We know how to bring it online. We listen, ask better questions and build alongside you, so what we make feels unmistakably yours.</p>
        <div class="b4u-human-note"><span aria-hidden="true"></span><p><strong>Real people. Clear conversations.</strong><span>No jargon. No disappearing acts.</span></p></div>
        <a class="b4u-text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Tell us what you’re building <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>

  <section id="home-image-stories" class="section alt b4u-addition b4u-image-stories" aria-labelledby="home-image-stories-title">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">The customer journey</span>
        <h2 class="h2" id="home-image-stories-title">Small moments can move a customer forward.</h2>
        <p>Make each touchpoint feel considered, from discovering your business to getting a helpful response.</p>
      </div>
      <div class="b4u-story-grid">
        <article class="b4u-story-card">
          <div class="b4u-story-image"><img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/team-collaboration.webp' ) ); ?>" alt="A team collaborating around a table" width="1000" height="720" loading="lazy" decoding="async"><span>01 / DISCOVER</span></div>
          <div class="b4u-story-copy"><h3>Be easy to find.</h3><p>Useful pages help the right people understand what you offer.</p></div>
        </article>
        <article class="b4u-story-card">
          <div class="b4u-story-image"><img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/creative-team.webp' ) ); ?>" alt="Colleagues working together on digital tools" width="1000" height="720" loading="lazy" decoding="async"><span>02 / CONNECT</span></div>
          <div class="b4u-story-copy"><h3>Make it simple to enquire.</h3><p>Keep the path from interest to conversation clear and on-brand.</p></div>
        </article>
        <article class="b4u-story-card">
          <div class="b4u-story-image"><img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/photos/business-team.webp' ) ); ?>" alt="A small business team discussing customer work" width="1000" height="720" loading="lazy" decoding="async"><span>03 / FOLLOW THROUGH</span></div>
          <div class="b4u-story-copy"><h3>Keep the conversation moving.</h3><p>Give your team the context to respond with care and consistency.</p></div>
        </article>
      </div>
    </div>
  </section>



  <section id="home-lead-journey" class="section b4u-addition b4u-journey" aria-labelledby="home-lead-journey-title">
    <div class="container b4u-journey-layout">
      <div class="b4u-journey-copy">
        <span class="eyebrow">One connected journey</span>
        <h2 class="h2" id="home-lead-journey-title">From first click to a real conversation.</h2>
        <p class="b4u-journey-lead">A useful website should do more than look polished. It should make it easy to enquire, keep the context, and help your team know what to do next.</p>
        <ul class="b4u-journey-points">
          <li><span aria-hidden="true">01</span><div><strong>Make the next step clear</strong><small>Focused pages and forms that feel part of your brand.</small></div></li>
          <li><span aria-hidden="true">02</span><div><strong>Keep the enquiry in context</strong><small>Connect the conversation to the tools your team uses.</small></div></li>
          <li><span aria-hidden="true">03</span><div><strong>Follow through with care</strong><small>Give each lead a clear owner and a sensible next action.</small></div></li>
        </ul>
        <a class="b4u-text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Talk through your customer journey <span aria-hidden="true">→</span></a>
      </div>
      <div class="b4u-journey-visual" role="img" aria-label="Illustration of a lead moving from a website form to a CRM conversation and a team follow-up">
        <div class="b4u-journey-glow" aria-hidden="true"></div>
        <div class="b4u-journey-head"><span><i></i> THE CUSTOMER JOURNEY</span><small>Designed around your workflow</small></div>
        <div class="b4u-journey-flow">
          <div class="b4u-journey-node"><span class="b4u-journey-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18m-13 4h8m-8 3h5"/></svg></span><strong>Your website</strong><small>A clear enquiry</small></div>
          <span class="b4u-journey-connector" aria-hidden="true"><i></i></span>
          <div class="b4u-journey-node"><span class="b4u-journey-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-3m4 3V7m4 8v-5m4 5V4"/></svg></span><strong>Your CRM</strong><small>Context retained</small></div>
          <span class="b4u-journey-connector" aria-hidden="true"><i></i></span>
          <div class="b4u-journey-node"><span class="b4u-journey-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12a8 8 0 0 1 16 0v5a2 2 0 0 1-2 2h-2v-6h4M4 13h4v6H6a2 2 0 0 1-2-2zM12 20h2"/></svg></span><strong>Your team</strong><small>A timely follow-up</small></div>
        </div>
        <div class="b4u-journey-foot"><span class="b4u-journey-check" aria-hidden="true">✓</span><p><strong>One thoughtful system</strong><small>Each connection is scoped to your needs.</small></p><span class="b4u-journey-pulse" aria-hidden="true"></span></div>
      </div>
    </div>
  </section>

  <section id="home-quality" class="section alt b4u-addition b4u-quality" aria-labelledby="home-quality-title">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Quality by design</span>
        <h2 class="h2" id="home-quality-title">Solid foundations, in every detail.</h2>
        <p>There are no borrowed certification badges here. These are the practical standards we consider as we shape your build.</p>
      </div>
      <div class="b4u-quality-grid">
        <article class="b4u-quality-card"><span class="b4u-quality-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 20v-4h8v4M8 9h.01M12 9h.01M16 9h.01"/></svg></span><h3>Usable by more people</h3><p>Plan clear hierarchy, readable contrast and keyboard-friendly interactions.</p><span class="b4u-quality-index">01 — ACCESSIBILITY</span></article>
        <article class="b4u-quality-card"><span class="b4u-quality-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 10-13h-7z"/></svg></span><h3>Light on its feet</h3><p>Keep the experience focused and avoid adding code that does not serve the page.</p><span class="b4u-quality-index">02 — PERFORMANCE</span></article>
        <article class="b4u-quality-card"><span class="b4u-quality-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg></span><h3>Mindful of privacy</h3><p>Consider what data a flow needs and make consent clear where it applies.</p><span class="b4u-quality-index">03 — PRIVACY</span></article>
        <article class="b4u-quality-card"><span class="b4u-quality-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4zM8 9h8m-8 4h5m-5 3h8"/></svg></span><h3>Clear to hand over</h3><p>Keep the setup understandable, with practical guidance for the people who run it.</p><span class="b4u-quality-index">04 — OWNERSHIP</span></article>
      </div>
      <p class="b4u-quality-note"><span aria-hidden="true">✳</span> Any formal certification or compliance requirement is scoped and verified separately for your project.</p>
    </div>
  </section>

  <section id="home-integrations" class="section b4u-addition b4u-integrations" aria-labelledby="home-integrations-title">
    <div class="container">
      <div class="b4u-integration-panel">
        <div class="b4u-integration-copy">
          <span class="eyebrow">Your ecosystem</span>
          <h2 class="h2" id="home-integrations-title">Make your tools work together.</h2>
          <p>Keep the systems that suit your business. We map the workflow first, then scope only the connections that are useful.</p>
          <a class="b4u-text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Discuss your current setup <span aria-hidden="true">→</span></a>
        </div>
        <div class="b4u-integration-list" aria-label="Common integration categories">
          <div><span class="b4u-integration-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-3m4 3V7m4 8v-5m4 5V4"/></svg></span><span><strong>CRM &amp; enquiry forms</strong><small>Capture useful context from the first contact.</small></span></div>
          <div><span class="b4u-integration-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.2 11.6a8.2 8.2 0 0 1-12 7.1L3 20l1.3-4.7a8.2 8.2 0 1 1 15.9-3.7Z"/></svg></span><span><strong>Messaging &amp; follow-up</strong><small>Connect approved conversation channels to your process.</small></span></div>
          <div><span class="b4u-integration-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-13 5h4"/></svg></span><span><strong>Payments &amp; billing</strong><small>Plan payment flows that fit the way you sell.</small></span></div>
          <div><span class="b4u-integration-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7"/></svg></span><span><strong>Search &amp; measurement</strong><small>Understand the visits and enquiries that matter.</small></span></div>
        </div>
        <p class="b4u-integration-foot">Provider features, account plans and API access can affect what is possible; we confirm those details before work begins.</p>
      </div>
    </div>
  </section>

  <section id="home-case-studies" class="section alt b4u-addition b4u-case-studies" aria-labelledby="home-case-studies-title">
    <div class="container b4u-proof-layout">
      <div class="b4u-proof-visual" aria-hidden="true">
        <div class="b4u-proof-label"><span></span> HOW WE DOCUMENT THE WORK</div>
        <div class="b4u-proof-route"><div><small>01 / UNDERSTAND</small><strong>The challenge</strong><i></i></div><span></span><div><small>02 / BUILD</small><strong>The approach</strong><i></i></div><span></span><div><small>03 / REVIEW</small><strong>Verified outcomes</strong><i></i></div></div>
        <div class="b4u-proof-note"><b>Client approval</b><span>Always requested before publication.</span></div>
        <div class="b4u-proof-caption">A case study framework — not a client result.</div>
      </div>
      <div class="b4u-proof-copy">
        <span class="eyebrow">Proof, with permission</span>
        <h2 class="h2" id="home-case-studies-title">Good work deserves honest evidence.</h2>
        <p>We publish case studies only after the client approves the story and the results have been verified. No inflated numbers, no anonymous claims presented as proof.</p>
        <a class="b4u-proof-link" href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">Explore case studies <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>

  <section id="home-client-voice" class="section b4u-addition b4u-client-voice" aria-labelledby="home-client-voice-title">
    <div class="container">
      <div class="b4u-voice-card">
        <div class="b4u-voice-mark" aria-hidden="true">“</div>
        <div class="b4u-voice-copy">
          <span class="eyebrow">Client voices</span>
          <h2 class="h2" id="home-client-voice-title">Real words. Shared with permission.</h2>
          <p>We will add a client testimonial here when the client has approved the exact words and how their name is shown. Until then, this space stays honest.</p>
          <a class="b4u-text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Talk with our team about your project <span aria-hidden="true">→</span></a>
        </div>
        <div class="b4u-voice-seal" aria-label="Testimonials are shared only after client approval"><span>THE BUILD4U PROMISE</span><strong>Client first.</strong><small>Always with approval.</small><i aria-hidden="true">✳</i></div>
      </div>
    </div>
  </section>

  <?php get_template_part( 'template-parts/home-trust' ); ?>

  <section id="home-project-cta" class="section b4u-addition b4u-final-cta" aria-labelledby="home-project-cta-title">
    <div class="container">
      <div class="b4u-final-panel">
        <div class="b4u-final-orbit" aria-hidden="true"><span></span><i></i><b></b></div>
        <div class="b4u-final-copy">
          <span class="eyebrow">Make the next step count</span>
          <h2 class="h2" id="home-project-cta-title">Let’s make your digital journey feel connected.</h2>
          <p>Tell us what is working, what feels stuck, and where you want your business to go next.</p>
          <a class="b4u-final-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Start a conversation <span aria-hidden="true">→</span></a>
        </div>
        <div class="b4u-final-aside"><span>BUILT AROUND YOUR BUSINESS</span><div><i></i><strong>Clear plan</strong></div><div><i></i><strong>Right-sized build</strong></div><div><i></i><strong>Room to grow</strong></div></div>
      </div>
    </div>
  </section>

  <section id="faq" class="section">
    <div class="container faq-split">
      <div class="reveal in faq-aside" style="transition-delay: 0ms;">
        <span class="eyebrow">Frequently asked questions</span>
        <h2>Got questions? We have answers.</h2>
        <p>Everything about our services, onboarding and how we work with you.</p>
        <div class="faq-contact">
          <h3 class="h3">Still need help? Contact us</h3>
          <ul>
            <li>
              <a href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer">
                <?php echo build4u_whatsapp_icon( 18 ); ?> WhatsApp us</a></li>
            <li>
              <a href="tel:+917007607191">
                <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> +91 700 760 7191</a></li>
            <li>
              <a href="mailto:support@build4u.in">
                <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                  <path d="m22 6-10 7L2 6"></path></svg> support@build4u.in</a></li>
            <li>
              <span>
                <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                  <circle cx="12" cy="10" r="3"></circle></svg> MIG-49, Barra-6, Kanpur (UP) 208027, India</span></li></ul></div>
        <button type="button" class="btn btn-ghost">Request a consultation
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div>
      <div class="reveal in" style="transition-delay: 120ms;">
        <div class="faq-list">
          <div class="faq open">
            <button type="button" class="faq-q" aria-expanded="true">
              <span>What do you mean by a CRM solution?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>We set up a CRM and connect your website, forms, WhatsApp and campaigns to it. Enquiries become leads with their source attached, and follow-up is tracked instead of remembered. We also connect the CRM you already use.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Will the forms on my website look like my website or like the CRM?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Like your website. Forms are built with your own theme, fonts and buttons, and visitors never leave the page. The CRM receives the lead in the background, so there is no CRM-branded form page.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Do you use WordPress plugins?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Rarely. We develop our own plugins for forms, payments, CRM sync and similar jobs, because a market plugin usually carries features you do not need, extra scripts, and a long history of vulnerabilities.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>You said you do not need WooCommerce for payments. How?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>WooCommerce is a store platform. If you only need a payment, deposit or subscription, we connect the gateway directly to your own page. A payment then becomes an order, a receipt and a CRM activity without a store to maintain.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Why not use one big plugin that does everything?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Because you pay for it on every page view. A plugin with twenty features, when you use three, loads code you never asked for, slows the site down and adds attack surface. A small purpose-built plugin loads only what matters.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>How long does SEO take?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>SEO is research-based work and it takes time. We spend the first weeks analysing your website, competitors and the queries your buyers type, then produce the pages and blogs. Movement usually appears from six to twelve weeks and compounds after that. It is not a one-day solution or a fifteen-day fix.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Do you guarantee first-page rankings?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>No. Nobody controls search results. We commit to the research, the content and transparent reporting, and we explain every change we make.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Do you automate social media?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Yes. We plan the content and then automate scheduling, publishing, replies to common questions, comment and DM flows and lead capture into your CRM. Real conversations are handed to a person.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Are we dependent on third-party tools after this?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>As little as possible. Your website runs on code you own, your CRM holds your data, and integrations are documented. You are not locked to a page builder, a form vendor or us.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>How do I start?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Book a free CRM and website assessment. We review your website, enquiries and search visibility, then tell you what to fix first, including when a smaller first step makes more sense.</div></div></div></div></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
