<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Live Map — WaterWatch</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --blue:#2563EB; --blue-dark:#1D4ED8; --blue-light:#EFF6FF;
      --navy:#0F172A; --text:#1E293B; --muted:#64748B;
      --border:#E2E8F0; --white:#FFFFFF; --bg:#F1F5F9;
      --safe:#22C55E; --risk:#F59E0B; --danger:#EF4444;
      --topbar-h:56px; --sidebar-w:272px; --bottomnav-h:60px;
    }
    html, body { height:100%; font-family:'Inter',sans-serif; background:var(--bg); overflow:hidden; }

    /* TOPBAR */
    .topbar {
      position:fixed; top:0; left:0; right:0; z-index:300;
      height:var(--topbar-h); background:white; border-bottom:1px solid var(--border);
      display:flex; align-items:center; justify-content:space-between; padding:0 20px;
    }
    .topbar-left { display:flex; align-items:center; gap:10px; }
    .brand-logo { width:34px; height:34px; border-radius:9px; background:var(--blue); display:flex; align-items:center; justify-content:center; }
    .brand-logo svg { width:18px; height:18px; fill:white; }
    .brand-text span:first-child { display:block; font-family:'Sora',sans-serif; font-weight:700; font-size:.95rem; color:var(--navy); line-height:1.2; }
    .brand-text span:last-child { font-size:.62rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--blue); }

    .topbar-center {
      display:flex; gap:3px; background:var(--bg); border-radius:8px; padding:3px;
      position:absolute; left:50%; transform:translateX(-50%);
    }
    @media(max-width:640px){ .topbar-center{ position:static; transform:none; } }
    .filter-tab { padding:5px 12px; border-radius:6px; border:none; font-family:'Inter',sans-serif; font-size:.76rem; font-weight:600; cursor:pointer; background:none; color:var(--muted); transition:background .2s,color .2s; }
    .filter-tab.active { background:white; color:var(--navy); box-shadow:0 1px 4px rgba(0,0,0,.08); }
    .filter-tab:hover:not(.active) { color:var(--navy); }
    @media(max-width:480px){ .filter-tab{ padding:4px 8px; font-size:.68rem; } }

    .topbar-right { display:flex; align-items:center; gap:8px; }
    .guest-badge { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:999px; background:#FEF9C3; border:1px solid #FDE047; font-size:.72rem; font-weight:600; color:#854D0E; }
    .guest-badge svg { width:13px; height:13px; stroke:#854D0E; fill:none; stroke-width:2; }
    @media(max-width:640px){ .guest-badge{ display:none; } }
    .btn-topbar {
      display:inline-flex; align-items:center; gap:6px;
      padding:7px 14px; border-radius:8px; border:1.5px solid var(--border);
      font-family:'Inter',sans-serif; font-size:.8rem; font-weight:600; color:var(--muted);
      text-decoration:none; background:none; cursor:pointer; transition:border-color .2s,color .2s;
    }
    .btn-topbar svg { width:14px; height:14px; stroke:currentColor; fill:none; stroke-width:2; }
    .btn-topbar:hover { border-color:var(--blue); color:var(--blue); }
    .btn-topbar-primary {
      display:inline-flex; align-items:center; gap:6px;
      padding:7px 16px; border-radius:8px; background:var(--blue); color:white; border:none;
      font-family:'Sora',sans-serif; font-size:.8rem; font-weight:700;
      text-decoration:none; cursor:pointer; transition:background .2s;
    }
    .btn-topbar-primary:hover { background:var(--blue-dark); }

    /* LAYOUT */
    .layout { display:flex; height:100vh; padding-top:var(--topbar-h); }
    @media(max-width:640px){ .layout{ flex-direction:column; padding-bottom:var(--bottomnav-h); } }

    /* MAP */
    .map-wrap { flex:1; position:relative; }
    @media(max-width:640px){ .map-wrap{ order:1; min-height:320px; } }
    #map { width:100%; height:100%; }

    /* SIDEBAR */
    .map-sidebar { width:var(--sidebar-w); flex-shrink:0; background:white; border-left:1px solid var(--border); display:flex; flex-direction:column; overflow:hidden; }
    @media(max-width:1024px) and (min-width:641px){ .map-sidebar{ width:220px; } }
    @media(max-width:640px){ .map-sidebar{ width:100%; height:auto; border-left:none; border-top:1px solid var(--border); order:2; max-height:250px; } }

    .env-card { margin:12px; border-radius:13px; background:var(--navy); padding:16px; position:relative; overflow:hidden; flex-shrink:0; }
    .env-card::before { content:''; position:absolute; right:-10px; top:-10px; width:65px; height:65px; border-radius:50%; background:rgba(255,255,255,.05); }
    .env-label { font-size:.6rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#94A3B8; margin-bottom:4px; display:flex; align-items:center; gap:5px; }
    .env-dot { width:6px; height:6px; border-radius:50%; background:var(--safe); animation:blink 2s infinite; }
    @keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
    .env-status { font-family:'Sora',sans-serif; font-size:1.4rem; font-weight:800; color:white; margin-bottom:4px; }
    .env-meta { font-size:.72rem; color:#94A3B8; display:flex; align-items:center; gap:4px; }
    .env-meta svg { width:12px; height:12px; stroke:#94A3B8; fill:none; stroke-width:1.8; }
    .env-bg-icon { position:absolute; right:12px; top:50%; transform:translateY(-50%); opacity:.1; }
    .env-bg-icon svg { width:44px; height:44px; stroke:white; fill:none; stroke-width:1.4; }

    .points-head { display:flex; align-items:center; padding:8px 14px 4px; flex-shrink:0; }
    .points-head span { font-size:.62rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); }
    .points-list { flex:1; overflow-y:auto; padding:0 12px 12px; }
    .points-list::-webkit-scrollbar { width:3px; }
    .points-list::-webkit-scrollbar-thumb { background:var(--border); border-radius:99px; }
    .point-card { border:1px solid var(--border); border-radius:10px; padding:11px 13px; margin-bottom:7px; cursor:pointer; display:flex; align-items:center; justify-content:space-between; transition:border-color .2s,box-shadow .2s,transform .15s; }
    .point-card:hover { border-color:#BFDBFE; box-shadow:0 3px 10px rgba(37,99,235,.08); transform:translateX(-2px); }
    .point-card.active { border-color:var(--blue); background:var(--blue-light); }
    .point-name { font-family:'Sora',sans-serif; font-size:.8rem; font-weight:700; color:var(--navy); margin-bottom:3px; }
    .status-badge { display:inline-flex; align-items:center; gap:4px; font-size:.65rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; }
    .status-dot { width:6px; height:6px; border-radius:50%; }
    .status-dot.safe,.status-badge.safe { background:var(--safe); color:var(--safe); }
    .status-dot.under_revision,.status-badge.under_revision { background:#FBBF24; color:#F59E0B; }
    .status-dot.ecoli_positive,.status-badge.ecoli_positive { background:#F43F5E; color:#B91C1C; }
    .status-dot.coliform_positive,.status-badge.coliform_positive { background:#4338CA; color:#3730A3; }
    .status-dot.both_positive,.status-badge.both_positive { background:#8B5CF6; color:#6D28D9; }
    .status-dot.risk,.status-badge.risk { background:var(--risk); color:var(--risk); }
    .status-dot.contaminated,.status-badge.contaminated { background:var(--danger); color:var(--danger); }
    .point-pin svg { width:14px; height:14px; stroke:var(--muted); fill:none; stroke-width:1.8; }
    .points-empty { text-align:center; padding:24px 12px; color:var(--muted); font-size:.82rem; }

    .report-wrap { padding:10px 12px; border-top:1px solid var(--border); flex-shrink:0; }
    .btn-report { width:100%; padding:11px; background:var(--blue); color:white; border:none; border-radius:10px; font-family:'Sora',sans-serif; font-size:.85rem; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; text-decoration:none; transition:background .2s,transform .15s,box-shadow .2s; }
    .btn-report svg { width:15px; height:15px; stroke:white; fill:none; stroke-width:2; }
    .btn-report:hover { background:var(--blue-dark); transform:translateY(-1px); box-shadow:0 6px 14px rgba(37,99,235,.28); }

    .map-legend { position:absolute; top:12px; left:12px; z-index:500; background:white; border-radius:12px; padding:12px 16px; box-shadow:0 4px 18px rgba(0,0,0,.1); min-width:180px; }
    @media(max-width:640px){ .map-legend{ padding:9px 12px; min-width:150px; } }
    .legend-title { font-size:.62rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); margin-bottom:8px; display:flex; align-items:center; gap:5px; }
    .legend-title svg { width:12px; height:12px; stroke:var(--muted); fill:none; stroke-width:1.8; }
    .legend-item { display:flex; align-items:center; justify-content:space-between; margin-bottom:5px; }
    .legend-left { display:flex; align-items:center; gap:6px; }
    .legend-dot { width:8px; height:8px; border-radius:50%; }
    .legend-dot.safe { background:var(--safe); }
    .legend-dot.under_revision { background:#FBBF24; }
    .legend-dot.ecoli_positive { background:#F43F5E; }
    .legend-dot.coliform_positive { background:#4338CA; }
    .legend-dot.both_positive { background:#8B5CF6; }
    .legend-dot.contaminated { background:var(--danger); }
    .legend-dot.risk { background:var(--risk); }
    .legend-label { font-size:.76rem; font-weight:600; color:var(--text); }
    .legend-count { font-size:.76rem; font-weight:700; color:var(--blue); }
    .legend-note { font-size:.64rem; color:#94A3B8; margin-top:7px; line-height:1.5; font-style:italic; }
    @media(max-width:640px){ .legend-note{ display:none; } }

    .locating-toast { position:absolute; bottom:14px; left:50%; transform:translateX(-50%); z-index:500; background:var(--navy); color:white; padding:8px 16px; border-radius:999px; font-size:.76rem; font-weight:600; display:flex; align-items:center; gap:6px; box-shadow:0 4px 14px rgba(0,0,0,.2); transition:opacity .4s; white-space:nowrap; }
    .locating-spinner { width:12px; height:12px; border:2px solid rgba(255,255,255,.3); border-top-color:white; border-radius:50%; animation:spin .7s linear infinite; }
    @keyframes spin{to{transform:rotate(360deg)}}

    .leaflet-popup-content-wrapper { border-radius:12px !important; box-shadow:0 8px 24px rgba(0,0,0,.12) !important; }
    .leaflet-popup-content { margin:0 !important; }
    .popup-inner { padding:13px 15px; }
    .popup-name { font-family:'Sora',sans-serif; font-weight:700; font-size:.88rem; color:var(--navy); margin-bottom:3px; }
    .popup-status { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; }
    .popup-status.safe{color:var(--safe);} .popup-status.ecoli_positive{color:#F43F5E;} .popup-status.coliform_positive{color:#4338CA;} .popup-status.both_positive{color:#8B5CF6;} .popup-status.under_revision{color:#FBBF24;} .popup-status.risk{color:var(--risk);} .popup-status.contaminated{color:var(--danger);}
    .popup-detail { font-size:.75rem; color:var(--muted); margin-top:4px; line-height:1.5; }
    .popup-hint { margin-top:8px; padding-top:8px; border-top:1px solid var(--border); font-size:.72rem; color:var(--blue); font-weight:600; }
    .popup-hint a { color:var(--blue); text-decoration:none; }
    .popup-hint a:hover { text-decoration:underline; }

    .modal-overlay { position:fixed; inset:0; z-index:2000; background:rgba(15,23,42,.5); backdrop-filter:blur(4px); display:flex; align-items:center; justify-content:center; padding:16px; opacity:0; pointer-events:none; transition:opacity .3s; }
    .modal-overlay.open { opacity:1; pointer-events:all; }
    .modal-card { background:white; border-radius:20px; padding:32px 28px; width:100%; max-width:380px; text-align:center; transform:translateY(20px); transition:transform .3s; box-shadow:0 24px 64px rgba(0,0,0,.15); }
    .modal-overlay.open .modal-card { transform:translateY(0); }
    .modal-icon { width:56px; height:56px; border-radius:16px; background:var(--blue-light); display:flex; align-items:center; justify-content:center; margin:0 auto 20px; }
    .modal-icon svg { width:28px; height:28px; stroke:var(--blue); fill:none; stroke-width:1.8; }
    .modal-card h3 { font-family:'Sora',sans-serif; font-weight:800; font-size:1.1rem; color:var(--navy); margin-bottom:8px; }
    .modal-card p { font-size:.875rem; color:var(--muted); margin-bottom:24px; line-height:1.6; }
    .modal-actions { display:flex; gap:10px; }
    .modal-btn-primary { flex:1; padding:12px; background:var(--blue); color:white; border:none; border-radius:10px; font-family:'Sora',sans-serif; font-size:.875rem; font-weight:700; cursor:pointer; text-decoration:none; display:flex; align-items:center; justify-content:center; transition:background .2s; }
    .modal-btn-primary:hover { background:var(--blue-dark); }
    .modal-btn-cancel { flex:1; padding:12px; background:none; color:var(--muted); border:1.5px solid var(--border); border-radius:10px; font-family:'Inter',sans-serif; font-size:.875rem; font-weight:600; cursor:pointer; transition:border-color .2s,color .2s; }
    .modal-btn-cancel:hover { border-color:var(--navy); color:var(--navy); }

    .bottom-nav { display:none; }
    @media(max-width:640px){
      .bottom-nav { display:flex; position:fixed; bottom:0; left:0; right:0; z-index:300; background:white; border-top:1px solid var(--border); height:var(--bottomnav-h); padding:0 4px; align-items:center; justify-content:space-around; }
    }
    .bottom-nav-item { display:flex; flex-direction:column; align-items:center; gap:3px; text-decoration:none; color:var(--muted); font-size:.58rem; font-weight:600; letter-spacing:.03em; text-transform:uppercase; padding:6px 10px; flex:1; }
    .bottom-nav-item svg { width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:1.8; }
    .bottom-nav-item.active { color:var(--blue); }
  </style>
</head>
<body>

<header class="topbar">
  <div class="topbar-left">
    <div class="brand-logo">
      <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
    </div>
    <div class="brand-text">
      <span>WaterWatch</span>
      <span>Live Explorer</span>
    </div>
  </div>

  <div class="topbar-center">
    <button class="filter-tab active" onclick="filterMarkers('all',this)">All</button>
    <button class="filter-tab" onclick="filterMarkers('safe',this)">Safe</button>
    <button class="filter-tab" onclick="filterMarkers('ecoli_positive',this)">E. coli Positive</button>
    <button class="filter-tab" onclick="filterMarkers('coliform_positive',this)">Coliform Positive</button>
    <button class="filter-tab" onclick="filterMarkers('both_positive',this)">Both Positive</button>
    <button class="filter-tab" onclick="filterMarkers('under_revision',this)">Under Revision</button>
  </div>

  <div class="topbar-right">
      <div class="guest-badge">
        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Viewing as Guest
      </div>
      <a href="{{ url('/') }}" class="btn-topbar">
        <svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Back
      </a>
      <a href="{{ route('login') }}" class="btn-topbar-primary">Login</a>
  </div>
</header>

<div class="layout">
  <div class="map-wrap">
    <div id="map"></div>
    <div class="map-legend">
      <div class="legend-title"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>Map Legend</div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot safe"></div><span class="legend-label">Safe Sources</span></div><span class="legend-count" id="countSafe">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot ecoli_positive"></div><span class="legend-label">E. coli Positive</span></div><span class="legend-count" id="countEcoliPositive">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot coliform_positive"></div><span class="legend-label">Coliform Positive</span></div><span class="legend-count" id="countColiformPositive">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot both_positive"></div><span class="legend-label">Both Positive</span></div><span class="legend-count" id="countBothPositive">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot under_revision"></div><span class="legend-label">Under Revision</span></div><span class="legend-count" id="countUnderRevision">0</span></div>
      <p class="legend-note">Markers represent verified field data points as of current hour.</p>
    </div>
    <div class="locating-toast" id="locatingToast">
      <div class="locating-spinner"></div>Locating your position...
    </div>
  </div>

  <aside class="map-sidebar">
    <div class="env-card">
      <div class="env-label"><span class="env-dot"></span>Environment Index</div>
      <div class="env-status" id="envStatus">Loading...</div>
      <div class="env-meta">
        <svg viewBox="0 0 24 24"><path d="M8 19c-2.2 0-4-1.8-4-4 0-1.7 1.1-3.2 2.6-3.8C6.2 10.8 6 10.4 6 10c0-3.3 2.7-6 6-6s6 2.7 6 6c0 .4-.1.8-.2 1.2C19.3 11.8 20 13.3 20 15c0 2.2-1.8 4-4 4"/></svg>
        <span id="envMeta">Fetching weather...</span>
      </div>
      <div class="env-bg-icon"><svg viewBox="0 0 24 24"><path d="M8 19c-2.2 0-4-1.8-4-4 0-1.7 1.1-3.2 2.6-3.8C6.2 10.8 6 10.4 6 10c0-3.3 2.7-6 6-6s6 2.7 6 6c0 .4-.1.8-.2 1.2C19.3 11.8 20 13.3 20 15c0 2.2-1.8 4-4 4"/></svg></div>
    </div>
    <div class="points-head"><span>Monitoring Points</span></div>
    <div class="points-list" id="pointsList">
      <div class="points-empty">Loading sources...</div>
    </div>
    <div class="report-wrap">
      @auth
        <button class="btn-report" onclick="window.location.href='{{ route('resident.dashboard') }}'">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          Report a Concern
        </button>
      @else
        <button class="btn-report" onclick="openPrompt()">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          Report a Concern
        </button>
      @endauth
    </div>
  </aside>
</div>

<nav class="bottom-nav">
  <a href="{{ url('/') }}" class="bottom-nav-item">
    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
    Home
  </a>
  <a href="{{ route('map') }}" class="bottom-nav-item active">
    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
    Map
  </a>
  @auth
    <a href="{{ route('resident.dashboard') }}" class="bottom-nav-item">
      <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
      Dashboard
    </a>
  @else
    <a href="{{ route('login') }}" class="bottom-nav-item">
      <svg viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><polyline points="10,17 15,12 10,7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
      Login
    </a>
  @endauth
</nav>

@guest
<div class="modal-overlay" id="loginPrompt">
  <div class="modal-card">
    <div class="modal-icon">
      <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    </div>
    <h3>Login to Report</h3>
    <p>You need a WaterWatch account to submit a concern. It's free and only takes a minute!</p>
    <div class="modal-actions">
      <a href="{{ route('login') }}" class="modal-btn-primary">Log In</a>
      <button class="modal-btn-cancel" onclick="closePrompt()">Maybe Later</button>
    </div>
  </div>
</div>
@endguest

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  var SC = {
    safe:'#22C55E',
    under_revision:'#FBBF24',
    ecoli_positive:'#F43F5E',
    coliform_positive:'#4338CA',
    both_positive:'#8B5CF6',
    contaminated:'#EF4444',
    risk:'#F59E0B'
  };
  var SL = {
    safe:'Safe',
    under_revision:'Under Revision',
    ecoli_positive:'E. coli Positive',
    coliform_positive:'Coliform Positive',
    both_positive:'Both Positive',
    contaminated:'Contaminated',
    risk:'At Risk'
  };
  var AM = [];
  var allSources = [];
  var currentFilter = 'all';

  var map = L.map('map').setView([10.1300, 124.8460], 14);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);

  function mkIcon(s) {
    return L.divIcon({
      html: '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="38" viewBox="0 0 28 38"><path d="M14 0C6.268 0 0 6.268 0 14c0 10.5 14 24 14 24S28 24.5 28 14C28 6.268 21.732 0 14 0z" fill="' + SC[s] + '" opacity=".9"/><circle cx="14" cy="14" r="5.5" fill="white" opacity=".9"/></svg>',
      className:'', iconSize:[28,38], iconAnchor:[14,38], popupAnchor:[0,-40]
    });
  }

  function renderSources(sources) {
    // Remove old markers
    AM.forEach(function(item) { item.marker.remove(); item.circle.remove(); });
    AM = [];

    sources.forEach(function(src) {
      var hint = '';
      @guest
      hint = '<div class="popup-hint"><a href="/login">Log in</a> to report an issue here.</div>';
      @endguest

      var popupContent = '<div class="popup-inner">'
        + '<div class="popup-name">' + src.name + '</div>'
        + '<div class="popup-status ' + src.status + '">' + SL[src.status] + '</div>'
        + '<div class="popup-detail">' + src.type + ' &mdash; ' + (src.notes || 'No additional notes.') + '</div>'
        + hint
        + '</div>';

      var m = L.marker([src.latitude, src.longitude], {icon: mkIcon(src.status)})
        .bindPopup(popupContent, {maxWidth:230});
      var c = L.circle([src.latitude, src.longitude], {
        color: SC[src.status], fillColor: SC[src.status],
        fillOpacity: .12, weight: 2,
        radius: ['contaminated','ecoli_positive','coliform_positive','both_positive'].includes(src.status) ? 140 : 90
      });
      AM.push({marker:m, circle:c, status:src.status, name:src.name, lat:src.latitude, lng:src.longitude});
      m.addTo(map);
      c.addTo(map);
    });

    // Update legend counts
    document.getElementById('countSafe').textContent = sources.filter(function(s){return s.status==='safe';}).length;
    document.getElementById('countEcoliPositive').textContent = sources.filter(function(s){return s.status==='ecoli_positive';}).length;
    document.getElementById('countColiformPositive').textContent = sources.filter(function(s){return s.status==='coliform_positive';}).length;
    document.getElementById('countBothPositive').textContent = sources.filter(function(s){return s.status==='both_positive';}).length;
    document.getElementById('countUnderRevision').textContent = sources.filter(function(s){return s.status==='under_revision';}).length;

    // Re-apply current filter
    applyFilter(currentFilter);
    renderPoints(sources, currentFilter);
  }

  function renderPoints(sources, filter) {
    var list = document.getElementById('pointsList');
    list.innerHTML = '';
    var filtered = filter === 'all' ? sources : sources.filter(function(s){ return s.status === filter; });

    if (filtered.length === 0) {
      list.innerHTML = '<div class="points-empty">No sources found.</div>';
      return;
    }

    filtered.forEach(function(s) {
      var card = document.createElement('div');
      card.className = 'point-card';
      card.innerHTML = '<div><div class="point-name">' + s.name + '</div>'
        + '<div class="status-badge ' + s.status + '"><span class="status-dot ' + s.status + '"></span>' + SL[s.status] + '</div></div>'
        + '<div class="point-pin"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg></div>';
      card.addEventListener('click', function() {
        document.querySelectorAll('.point-card').forEach(function(c){ c.classList.remove('active'); });
        card.classList.add('active');
        map.flyTo([s.latitude, s.longitude], 16, {animate:true, duration:1});
        var found = AM.find(function(m){ return m.name === s.name; });
        if (found) found.marker.openPopup();
      });
      list.appendChild(card);
    });
  }

  function applyFilter(filter) {
    AM.forEach(function(item) {
      var show = filter === 'all' || item.status === filter;
      if (show) { item.marker.addTo(map); item.circle.addTo(map); }
      else { item.marker.remove(); item.circle.remove(); }
    });
  }

  function filterMarkers(filter, btn) {
    document.querySelectorAll('.filter-tab').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    currentFilter = filter;
    applyFilter(filter);
    renderPoints(allSources, filter);
  }

  // ── LOAD FROM DATABASE ──
  function loadSources() {
    fetch('/api/water-sources')
      .then(function(r){ return r.json(); })
      .then(function(sources) {
        allSources = sources;
        renderSources(sources);
      })
      .catch(function() {
        document.getElementById('pointsList').innerHTML = '<div class="points-empty">Could not load sources.</div>';
      });
  }

  loadSources();
  setInterval(loadSources, 60000); // refresh every 60 seconds

  // Geolocation
  var toast = document.getElementById('locatingToast');
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
      map.flyTo([pos.coords.latitude, pos.coords.longitude], 15, {animate:true, duration:2});
      L.circleMarker([pos.coords.latitude, pos.coords.longitude], {
        radius:9, color:'#2563EB', fillColor:'#2563EB', fillOpacity:.3, weight:3
      }).addTo(map);
      toast.style.opacity = '0';
      setTimeout(function(){ toast.style.display='none'; }, 500);
    }, function() {
      toast.innerHTML = '📍 Using default location (Maasin)';
      setTimeout(function(){ toast.style.opacity='0'; setTimeout(function(){ toast.style.display='none'; }, 500); }, 2000);
    });
  } else {
    toast.style.display = 'none';
  }

  // Weather
  function updateWeather(lat, lon) {
    fetch('/weather?lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lon))
      .then(function(r){ return r.json(); })
      .then(function(data) {
        if (data.status && data.meta) {
          document.getElementById('envStatus').textContent = data.status;
          document.getElementById('envMeta').textContent   = data.meta;
          return;
        }

        document.getElementById('envStatus').textContent = 'Stable';
        document.getElementById('envMeta').textContent   = 'Weather data unavailable';
      })
      .catch(function() {
        document.getElementById('envStatus').textContent = 'Stable';
        document.getElementById('envMeta').textContent   = 'Weather data unavailable';
      });
  }

  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
      updateWeather(pos.coords.latitude, pos.coords.longitude);
    }, function() {
      updateWeather(10.13, 124.846);
    });
  } else {
    updateWeather(10.13, 124.846);
  }

  // Login prompt
  function openPrompt() {
    var el = document.getElementById('loginPrompt');
    if (el) el.classList.add('open');
  }
  function closePrompt() {
    var el = document.getElementById('loginPrompt');
    if (el) el.classList.remove('open');
  }
  var overlay = document.getElementById('loginPrompt');
  if (overlay) {
    overlay.addEventListener('click', function(e) {
      if (e.target === this) closePrompt();
    });
  }
</script>
</body>
</html>