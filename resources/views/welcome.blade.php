<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WaterWatch — Keeping Your Community's Water Safe</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="manifest" href="/manifest.json" />
  <link rel="apple-touch-icon" href="/icon-192.png" />
  <meta name="theme-color" content="#0f172a" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --blue: #2563EB;
      --blue-dark: #1D4ED8;
      --blue-light: #EFF6FF;
      --navy: #0F172A;
      --text: #1E293B;
      --muted: #64748B;
      --border: #E2E8F0;
      --white: #FFFFFF;
      --bg: #F8FAFC;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Inter', sans-serif;
      color: var(--text);
      background: var(--white);
      overflow-x: hidden;
    }

    /* ── NAV ── */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 6vw; height: 64px;
      background: rgba(255,255,255,0.88);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      transition: box-shadow .3s;
    }
    nav.scrolled { box-shadow: 0 2px 20px rgba(0,0,0,.07); }

    .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .nav-logo {
      width: 36px; height: 36px; border-radius: 10px;
      background: var(--blue);
      display: flex; align-items: center; justify-content: center;
    }
    .nav-logo svg { width: 20px; height: 20px; fill: white; }
    .nav-brand span { font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1.05rem; color: var(--navy); }

    .nav-links { display: flex; gap: 32px; list-style: none; }
    .nav-links a { text-decoration: none; color: var(--muted); font-size: .9rem; font-weight: 500; transition: color .2s; }
    .nav-links a:hover { color: var(--navy); }

    .nav-actions { display: flex; gap: 12px; align-items: center; }
    .btn-ghost { background: none; border: 1.5px solid var(--border); color: var(--navy); padding: 8px 20px; border-radius: 8px; font-size: .875rem; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: border-color .2s, background .2s; }
    .btn-ghost:hover { border-color: var(--blue); background: var(--blue-light); }
    .btn-primary { background: var(--blue); color: white; border: none; padding: 8px 20px; border-radius: 8px; font-size: .875rem; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: background .2s, transform .15s; }
    .btn-primary:hover { background: var(--blue-dark); transform: translateY(-1px); }

    /* ── HERO ── */
    #hero {
      min-height: 100vh;
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      text-align: center;
      padding: 100px 6vw 80px;
      position: relative;
      overflow: hidden;
      background: linear-gradient(160deg, #EFF6FF 0%, #F8FAFC 50%, #EFF6FF 100%);
    }

    /* Animated map dots background */
    .hero-bg {
      position: absolute; inset: 0; pointer-events: none; z-index: 0;
      opacity: .35;
    }
    .dot {
      position: absolute; border-radius: 50%;
      background: var(--blue);
      animation: pulse-dot 3s ease-in-out infinite;
    }
    @keyframes pulse-dot {
      0%, 100% { opacity: .2; transform: scale(1); }
      50% { opacity: .6; transform: scale(1.4); }
    }

    .badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: white; border: 1px solid var(--border);
      padding: 6px 16px; border-radius: 999px;
      font-size: .78rem; font-weight: 600; letter-spacing: .08em;
      color: var(--blue); text-transform: uppercase;
      margin-bottom: 28px;
      position: relative; z-index: 1;
      animation: fadeUp .6s ease both;
    }
    .badge svg { width: 14px; height: 14px; fill: var(--blue); }

    h1 {
      font-family: 'Sora', sans-serif;
      font-size: clamp(2.4rem, 5.5vw, 4.2rem);
      font-weight: 800; line-height: 1.12;
      color: var(--navy);
      max-width: 780px;
      position: relative; z-index: 1;
      animation: fadeUp .7s .1s ease both;
    }
    h1 .accent { color: var(--blue); }

    .hero-sub {
      margin-top: 24px;
      font-size: 1.05rem; color: var(--muted); max-width: 520px; line-height: 1.65;
      position: relative; z-index: 1;
      animation: fadeUp .7s .2s ease both;
    }

    .hero-actions {
      margin-top: 40px; display: flex; gap: 14px; justify-content: center;
      position: relative; z-index: 1;
      animation: fadeUp .7s .3s ease both;
    }
    .btn-hero-dark {
      background: var(--navy); color: white; border: none;
      padding: 14px 28px; border-radius: 10px;
      font-size: .95rem; font-weight: 600; cursor: pointer;
      font-family: 'Inter', sans-serif;
      display: flex; align-items: center; gap: 8px;
      transition: transform .2s, box-shadow .2s;
    }
    .btn-hero-dark:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(15,23,42,.2); }
    .btn-hero-outline {
      background: white; color: var(--navy); border: 1.5px solid var(--border);
      padding: 14px 28px; border-radius: 10px;
      font-size: .95rem; font-weight: 600; cursor: pointer;
      font-family: 'Inter', sans-serif;
      transition: border-color .2s, transform .2s;
    }
    .btn-hero-outline:hover { border-color: var(--blue); transform: translateY(-2px); }

    .stats {
      margin-top: 72px;
      display: flex; gap: 60px; justify-content: center;
      position: relative; z-index: 1;
      animation: fadeUp .7s .45s ease both;
    }
    .stat { text-align: center; }
    .stat-val { font-family: 'Sora', sans-serif; font-size: 2rem; font-weight: 800; color: var(--navy); }
    .stat-val.blue { color: var(--blue); }
    .stat-label { font-size: .72rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); margin-top: 4px; }

    /* ── FEATURES ── */
    #features { background: white; padding: 100px 6vw; }
    .section-header { text-align: center; margin-bottom: 60px; }
    .section-header h2 {
      font-family: 'Sora', sans-serif; font-size: clamp(1.8rem, 3.5vw, 2.6rem);
      font-weight: 800; color: var(--navy); margin-bottom: 16px;
    }
    .section-header p { color: var(--muted); font-size: 1rem; max-width: 560px; margin: 0 auto; line-height: 1.65; }

    .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; max-width: 1100px; margin: 0 auto; }
    .feature-card {
      border: 1px solid var(--border); border-radius: 16px; padding: 36px 30px;
      background: white; transition: transform .25s, box-shadow .25s, border-color .25s;
    }
    .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(37,99,235,.1); border-color: #BFDBFE; }
    .feature-icon {
      width: 52px; height: 52px; border-radius: 12px;
      background: var(--blue-light); display: flex; align-items: center; justify-content: center;
      margin-bottom: 24px;
    }
    .feature-icon svg { width: 24px; height: 24px; stroke: var(--blue); fill: none; stroke-width: 1.8; }
    .feature-card h3 { font-family: 'Sora', sans-serif; font-size: 1.05rem; font-weight: 700; color: var(--navy); margin-bottom: 12px; }
    .feature-card p { color: var(--muted); font-size: .9rem; line-height: 1.65; }

    /* ── STAKEHOLDERS ── */
    #stakeholders { background: var(--bg); padding: 100px 6vw; }
    .stakeholders-inner {
      max-width: 1100px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;
    }
    .stakeholders-left h2 {
      font-family: 'Sora', sans-serif; font-size: clamp(1.8rem, 3vw, 2.4rem);
      font-weight: 800; color: var(--navy); margin-bottom: 16px;
    }
    .stakeholders-left > p { color: var(--muted); font-size: 1rem; line-height: 1.65; margin-bottom: 32px; }

    .role-cards { display: flex; flex-direction: column; gap: 16px; }
    .role-card {
      background: white; border: 1px solid var(--border); border-radius: 14px; padding: 24px;
      transition: box-shadow .2s, border-color .2s;
    }
    .role-card:hover { box-shadow: 0 8px 24px rgba(37,99,235,.08); border-color: #BFDBFE; }
    .role-card-head { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .role-icon { width: 38px; height: 38px; border-radius: 10px; background: var(--blue-light); display: flex; align-items: center; justify-content: center; }
    .role-icon svg { width: 20px; height: 20px; stroke: var(--blue); fill: none; stroke-width: 1.8; }
    .role-card h4 { font-family: 'Sora', sans-serif; font-weight: 700; font-size: .95rem; color: var(--navy); }
    .role-card ul { list-style: none; display: flex; flex-direction: column; gap: 7px; }
    .role-card ul li { font-size: .875rem; color: var(--muted); display: flex; align-items: flex-start; gap: 8px; }
    .role-card ul li::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--blue); flex-shrink: 0; margin-top: 6px; }

    /* Dashboard mock */
    .dashboard-mock {
      background: var(--blue);
      border-radius: 24px; padding: 28px;
      box-shadow: 0 32px 64px rgba(37,99,235,.3);
      transform: perspective(800px) rotateY(-6deg) rotateX(2deg);
      transition: transform .4s ease;
    }
    .dashboard-mock:hover { transform: perspective(800px) rotateY(-2deg) rotateX(1deg); }
    .mock-window {
      background: white; border-radius: 14px; overflow: hidden;
    }
    .mock-bar {
      background: white; padding: 12px 16px;
      display: flex; align-items: center; justify-content: space-between;
      border-bottom: 1px solid var(--border);
    }
    .mock-bar span { font-family: 'Sora', sans-serif; font-size: .85rem; font-weight: 700; color: var(--navy); }
    .mock-dots { display: flex; gap: 6px; }
    .mock-dots span { width: 10px; height: 10px; border-radius: 50%; }
    .mock-dots .r { background: #FF5F57; }
    .mock-dots .y { background: #FEBC2E; }
    .mock-dots .g { background: #28C840; }
    .mock-body { padding: 16px; }
    .mock-row { height: 12px; background: #EFF6FF; border-radius: 6px; margin-bottom: 10px; }
    .mock-row.short { width: 65%; }
    .mock-cards-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 20px; }
    .mock-card-block { height: 72px; background: #DBEAFE; border-radius: 10px; }
    .mock-map { height: 100px; background: linear-gradient(135deg, #DBEAFE, #BFDBFE); border-radius: 10px; margin-top: 12px; display: flex; align-items: center; justify-content: center; }
    .mock-map span { font-size: .72rem; font-weight: 600; color: var(--blue); letter-spacing: .05em; }

    /* ── ABOUT ── */
    #about { background: white; padding: 100px 6vw; }
    .about-inner { max-width: 700px; margin: 0 auto; text-align: center; }
    .water-icon-big { width: 64px; height: 64px; margin: 0 auto 28px; }
    .water-icon-big svg { width: 64px; height: 64px; stroke: var(--blue); fill: none; stroke-width: 1.4; }
    .about-inner h2 {
      font-family: 'Sora', sans-serif; font-size: clamp(1.8rem, 3vw, 2.4rem);
      font-weight: 800; color: var(--navy); margin-bottom: 32px;
    }
    .blockquote {
      border-left: 3px solid var(--blue); text-align: left;
      padding: 20px 28px; background: var(--blue-light); border-radius: 0 12px 12px 0;
      font-size: .97rem; color: var(--text); line-height: 1.7; font-style: italic;
      margin-bottom: 24px;
    }
    .about-credit { font-size: .85rem; color: var(--muted); font-weight: 500; }
    .about-credit strong { color: var(--navy); }

    /* ── FOOTER ── */
    footer {
      background: white; border-top: 1px solid var(--border);
      padding: 32px 6vw;
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 16px;
    }
    .footer-brand { display: flex; align-items: center; gap: 10px; }
    .footer-brand .nav-logo { width: 30px; height: 30px; border-radius: 8px; }
    .footer-brand .nav-logo svg { width: 16px; height: 16px; }
    .footer-brand span { font-family: 'Sora', sans-serif; font-weight: 700; font-size: .95rem; color: var(--navy); }
    .footer-copy { font-size: .82rem; color: var(--muted); }
    .footer-links { display: flex; gap: 24px; }
    .footer-links a { font-size: .82rem; color: var(--muted); text-decoration: none; transition: color .2s; }
    .footer-links a:hover { color: var(--navy); }

    /* ── ANIMATIONS ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .reveal {
      opacity: 0; transform: translateY(30px);
      transition: opacity .6s ease, transform .6s ease;
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
      .features-grid { grid-template-columns: 1fr; max-width: 480px; }
      .stakeholders-inner { grid-template-columns: 1fr; }
      .dashboard-mock { transform: none; }
      .nav-links { display: none; }
      .stats { gap: 32px; }
    }
    @media (max-width: 560px) {
      .hero-actions { flex-direction: column; align-items: center; }
      .stats { flex-direction: column; gap: 20px; }
      footer { flex-direction: column; align-items: center; text-align: center; }
    }
  </style>
</head>
<body>

<!-- NAV -->
<nav id="navbar">
  <a href="#" class="nav-brand">
    <div class="nav-logo">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/>
      </svg>
    </div>
    <span>WaterWatch</span>
  </a>
  <ul class="nav-links">
    <li><a href="#features">Features</a></li>
    <li><a href="#stakeholders">Who it's for</a></li>
    <li><a href="#about">About</a></li>
  </ul>
  <div class="nav-actions">
        <button class="btn-ghost" id="installBtn" style="display:none;">Install App</button>

        <a href="{{ route('login') }}">
            <button class="btn-ghost">Login</button>
        </a>

        <a href="{{ route('register') }}">
            <button class="btn-primary">Register</button>
        </a>

  </div>
</nav>

<!-- HERO -->
<section id="hero">
  <!-- Animated dots bg -->
  <div class="hero-bg" id="dotsBg"></div>

  <div class="badge">
    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    Community Health Protection
  </div>

  <h1>Keeping your community's <span class="accent">water safe and clean.</span></h1>

  <p class="hero-sub">We use smart maps and weather tracking to warn you about water pollution before it becomes a problem for your family.</p>

<div class="hero-actions">
  <a href="{{ route('map') }}">
    <button class="btn-hero-dark">
      View Map
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </button>
  </a>
  <a href="{{ route('login') }}">
    <button class="btn-hero-outline">Login</button>
  </a>
</div>

  <div class="stats">
    <div class="stat"><div class="stat-val">124</div><div class="stat-label">Validated Sources</div></div>
    <div class="stat"><div class="stat-val blue">99.2%</div><div class="stat-label">System Uptime</div></div>
    <div class="stat"><div class="stat-val">6hr</div><div class="stat-label">Forecast Window</div></div>
  </div>
</section>

<!-- FEATURES -->
<section id="features">
  <div class="section-header reveal">
    <h2>Powerful Features for Better Resource Management</h2>
    <p>Providing advanced tools to monitor, analyze, and communicate water source conditions efficiently.</p>
  </div>
  <div class="features-grid">
    <div class="feature-card reveal">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
      </div>
      <h3>Interactive Web-GIS</h3>
      <p>Visualize water source locations across your community. Easily track status updates and see distribution areas in real time.</p>
    </div>
    <div class="feature-card reveal" style="transition-delay:.1s">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24"><path d="M8 19c-2.2 0-4-1.8-4-4 0-1.7 1.1-3.2 2.6-3.8-.1-.4-.1-.8-.1-1.2C6.5 7.3 9.1 5 12 5c2.3 0 4.3 1.3 5.3 3.2C18.8 8.5 20 10 20 12c0 2.8-2.2 5-5 5"/><path d="M12 12v9M9 18l3 3 3-3"/></svg>
      </div>
      <h3>Predictive Forecasting</h3>
      <p>Integrated weather API monitors rainfall conditions to generate alerts for potential contamination risks before they happen.</p>
    </div>
    <div class="feature-card reveal" style="transition-delay:.2s">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
      </div>
      <h3>Efficient Reporting</h3>
      <p>Empower residents to report concerns and allow officials to verify data, ensuring a transparent and accountable feedback loop.</p>
    </div>
  </div>
</section>

<!-- STAKEHOLDERS -->
<section id="stakeholders">
  <div class="stakeholders-inner">
    <div class="stakeholders-left reveal">
      <h2>Designed for Every Stakeholder</h2>
      <p>WaterWatch centralizes information into a single platform, catering to the specific needs of residents, barangay officials, and health administrators.</p>
      <div class="role-cards">
        <div class="role-card">
          <div class="role-card-head">
            <div class="role-icon">
              <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            </div>
            <h4>Families &amp; Locals</h4>
          </div>
          <ul>
            <li>See if your water is safe</li>
            <li>Get alerts on your phone</li>
            <li>Report water problems</li>
            <li>Check local water history</li>
          </ul>
        </div>
        <div class="role-card">
          <div class="role-card-head">
            <div class="role-icon">
              <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h4>City Teams &amp; Officials</h4>
          </div>
          <ul>
            <li>Check and verify reports</li>
            <li>Update official water status</li>
            <li>Send out emergency alerts</li>
            <li>Manage water sources</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Dashboard mockup -->
    <div class="reveal" style="transition-delay:.15s">
      <div class="dashboard-mock">
        <div class="mock-window">
          <div class="mock-bar">
            <span>Admin Dashboard</span>
            <div class="mock-dots"><span class="r"></span><span class="y"></span><span class="g"></span></div>
          </div>
          <div class="mock-body">
            <div class="mock-row"></div>
            <div class="mock-row short"></div>
            <div class="mock-cards-row">
              <div class="mock-card-block"></div>
              <div class="mock-card-block"></div>
              <div class="mock-card-block"></div>
            </div>
            <div class="mock-map"><span>INTERACTIVE MAP VIEW</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="about-inner reveal">
    <div class="water-icon-big">
      <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
        <path d="M32 6C32 6 14 26 14 40a18 18 0 0036 0C50 26 32 6 32 6z" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M22 42a12 12 0 008 8" stroke-linecap="round"/>
      </svg>
    </div>
    <h2>Access to safe water is a necessity, not a luxury.</h2>
    <div class="blockquote">
      "While traditional laboratory tests are reliable, they often lack the timeliness needed for immediate response. WaterWatch bridges this gap using GIS and data-driven forecasting."
    </div>
    <p class="about-credit"><strong>Southern Leyte State University</strong> &bull; Capstone Project 2026</p>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-brand">
    <div class="nav-logo">
      <svg viewBox="0 0 24 24" fill="white"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
    </div>
    <span>WaterWatch</span>
  </div>
  <p class="footer-copy">&copy; 2026 WaterWatch Project Team. All Rights Reserved.</p>
  <div class="footer-links">
    <a href="{{ route('privacy') }}">Privacy</a>
    <a href="{{ route('terms') }}">Terms</a>
    <a href="#">Contact</a>
  </div>
</footer>

<script>
  // Nav scroll effect
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 20);
  });

  // Scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
  }, { threshold: 0.12 });
  reveals.forEach(el => obs.observe(el));

  // Animated background dots
  const bg = document.getElementById('dotsBg');
  for (let i = 0; i < 18; i++) {
    const d = document.createElement('div');
    d.className = 'dot';
    const size = Math.random() * 8 + 4;
    d.style.cssText = `
      width:${size}px; height:${size}px;
      top:${Math.random()*100}%; left:${Math.random()*100}%;
      animation-delay:${Math.random()*3}s;
      animation-duration:${2.5 + Math.random()*2}s;
    `;
    bg.appendChild(d);
  }

  const installBtn = document.getElementById('installBtn');
  let deferredPrompt = null;

  window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredPrompt = event;
    installBtn.style.display = 'inline-flex';
  });

  installBtn.addEventListener('click', async () => {
    if (!deferredPrompt) return;

    deferredPrompt.prompt();
    const choiceResult = await deferredPrompt.userChoice;

    if (choiceResult.outcome === 'accepted') {
      installBtn.style.display = 'none';
    }
    deferredPrompt = null;
  });

  window.addEventListener('appinstalled', () => {
    installBtn.style.display = 'none';
  });

  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/service-worker.js')
      .then(() => console.log('Service worker registered.'))
      .catch((error) => console.warn('Service worker registration failed:', error));
  }
</script>
</body>
</html>