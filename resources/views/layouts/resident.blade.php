<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'WaterWatch')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
  @stack('styles')
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --blue:#2563EB; --blue-dark:#1D4ED8; --blue-light:#EFF6FF;
      --navy:#0F172A; --text:#1E293B; --muted:#64748B;
      --border:#E2E8F0; --white:#FFFFFF; --bg:#F1F5F9;
      --safe:#22C55E; --risk:#F59E0B; --danger:#EF4444;
      --sidebar-w:240px; --topbar-h:56px; --bottomnav-h:64px;
    }
    html,body { height:100%; font-family:'Inter',sans-serif; background:var(--bg); }

    /* ── SIDEBAR ── */
    .sidebar {
      position:fixed; top:0; left:0; bottom:0;
      width:var(--sidebar-w); z-index:200;
      background:white; border-right:1px solid var(--border);
      display:flex; flex-direction:column;
      transition:width .25s ease;
    }
    .sidebar-brand {
      display:flex; align-items:center; gap:10px;
      padding:18px 16px 14px; border-bottom:1px solid var(--border);
      overflow:hidden; white-space:nowrap;
    }
    .brand-logo {
      width:36px; height:36px; border-radius:10px;
      background:var(--blue); display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .brand-logo svg { width:20px; height:20px; fill:white; }
    .brand-text span:first-child { display:block; font-family:'Sora',sans-serif; font-weight:700; font-size:.95rem; color:var(--navy); line-height:1.2; }
    .brand-text span:last-child { font-size:.62rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--blue); }
    .sidebar-nav { flex:1; padding:14px 10px; display:flex; flex-direction:column; gap:3px; overflow:hidden; }
    .nav-section-label { font-size:.62rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#CBD5E1; padding:10px 10px 4px; white-space:nowrap; transition:opacity .2s; }
    .nav-item {
      display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px;
      text-decoration:none; color:var(--muted); font-size:.875rem; font-weight:600;
      transition:background .2s,color .2s; white-space:nowrap; overflow:hidden;
    }
    .nav-item svg { width:18px; height:18px; stroke:currentColor; fill:none; stroke-width:1.8; flex-shrink:0; }
    .nav-item:hover { background:var(--bg); color:var(--navy); }
    .nav-item.active { background:var(--blue-light); color:var(--blue); }
    .nav-item.active svg { stroke:var(--blue); }
    .sidebar-bottom { padding:10px; border-top:1px solid var(--border); }
    .user-card { display:flex; align-items:center; gap:10px; padding:10px; border-radius:10px; background:var(--bg); margin-bottom:8px; overflow:hidden; }
    .user-avatar { width:32px; height:32px; border-radius:50%; background:var(--blue); display:flex; align-items:center; justify-content:center; font-family:'Sora',sans-serif; font-size:.8rem; font-weight:700; color:white; flex-shrink:0; }
    .user-info span:first-child { display:block; font-size:.82rem; font-weight:700; color:var(--navy); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .user-info span:last-child { font-size:.7rem; color:var(--muted); }
    .btn-logout { width:100%; padding:9px; background:none; border:1.5px solid var(--border); border-radius:10px; font-family:'Inter',sans-serif; font-size:.82rem; font-weight:600; color:var(--muted); cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; transition:border-color .2s,color .2s,background .2s; }
    .btn-logout svg { width:15px; height:15px; stroke:currentColor; fill:none; stroke-width:2; flex-shrink:0; }
    .btn-logout:hover { border-color:var(--danger); color:var(--danger); background:#FEF2F2; }

    /* Tablet: icon-only */
    @media(max-width:1024px) and (min-width:641px) {
      :root { --sidebar-w:64px; }
      .brand-text,.nav-item span,.nav-section-label,.user-info,.btn-logout span { opacity:0; width:0; pointer-events:none; overflow:hidden; }
      .user-card,.nav-item,.sidebar-brand { justify-content:center; }
      .btn-logout { padding:9px 0; }
    }

    /* Mobile: hide sidebar */
    @media(max-width:640px) {
      .sidebar { display:none; }
      :root { --sidebar-w:0px; }
    }

    /* ── MAIN ── */
    .main { margin-left:var(--sidebar-w); min-height:100vh; display:flex; flex-direction:column; transition:margin-left .25s; }
    @media(max-width:640px) { .main { margin-left:0; padding-bottom:var(--bottomnav-h); } }

    /* ── TOPBAR ── */
    .topbar {
      position:sticky; top:0; z-index:100;
      background:white; border-bottom:1px solid var(--border);
      padding:0 20px; height:var(--topbar-h);
      display:flex; align-items:center; justify-content:space-between;
    }
    .topbar-left { display:flex; align-items:center; gap:10px; }
    /* Mobile logo in topbar */
    .topbar-mobile-logo { display:none; }
    @media(max-width:640px) { .topbar-mobile-logo { display:flex; align-items:center; gap:8px; } }
    .topbar-mobile-logo .brand-logo { width:30px; height:30px; border-radius:8px; }
    .topbar-mobile-logo .brand-logo svg { width:16px; height:16px; }
    .topbar-mobile-logo span { font-family:'Sora',sans-serif; font-weight:700; font-size:.9rem; color:var(--navy); }
    .topbar-title { font-family:'Sora',sans-serif; font-weight:800; font-size:1rem; color:var(--navy); }
    @media(max-width:640px) { .topbar-title { display:none; } }
    .topbar-right { display:flex; align-items:center; gap:8px; }

    /* ── BOTTOM NAV — mobile only ── */
    .bottom-nav { display:none; }
    @media(max-width:640px) {
      .bottom-nav {
        display:flex; position:fixed; bottom:0; left:0; right:0; z-index:300;
        background:white; border-top:1px solid var(--border);
        height:var(--bottomnav-h); padding:0 4px;
        align-items:center; justify-content:space-around;
      }
    }
    .bottom-nav-item {
      display:flex; flex-direction:column; align-items:center; gap:3px;
      text-decoration:none; color:var(--muted);
      font-size:.58rem; font-weight:600; letter-spacing:.03em; text-transform:uppercase;
      padding:6px 10px; border-radius:10px; flex:1;
      transition:color .2s;
    }
    .bottom-nav-item svg { width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:1.8; }
    .bottom-nav-item.active { color:var(--blue); }
    .bottom-nav-logout {
      display:flex; flex-direction:column; align-items:center; gap:3px;
      font-size:.58rem; font-weight:600; letter-spacing:.03em; text-transform:uppercase;
      color:var(--muted); background:none; border:none; cursor:pointer;
      font-family:'Inter',sans-serif; padding:6px 10px; flex:1;
    }
    .bottom-nav-logout svg { width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:1.8; }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">
      <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
    </div>
    <div class="brand-text">
      <span>WaterWatch</span>
      <span>Resident Portal</span>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="{{ route('resident.dashboard') }}" class="nav-item {{ request()->routeIs('resident.dashboard') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
      <span>Dashboard</span>
    </a>
    <a href="{{ route('resident.history') }}" class="nav-item {{ request()->routeIs('resident.history', 'resident.report.create') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
      <span>Reports & History</span>
    </a>
    <div class="nav-section-label" style="margin-top:6px">Info</div>
    <a href="{{ route('resident.water-sources') }}" class="nav-item {{ request()->routeIs('resident.water-sources') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
      <span>Water Sources</span>
    </a>
    <a href="{{ route('resident.alerts') }}" class="nav-item {{ request()->routeIs('resident.alerts') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
      <span>Alerts</span>
    </a>

    <a href="{{ route('resident.account') }}" class="nav-item {{ request()->routeIs('resident.account') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24"><path d="M12 12a5 5 0 100-10 5 5 0 000 10z"/><path d="M4 22a8 8 0 0116 0"/></svg>
      <span>Account</span>
    </a>
  </nav>



  <div class="sidebar-bottom">
    <div class="user-card">
      <div class="user-avatar">{{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}</div>
      <div class="user-info">
        <span>{{ Auth::user()->first_name ?? Auth::user()->name }}</span>
        <span>Resident</span>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn-logout">
        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        <span>Logout</span>
      </button>
    </form>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <div class="topbar-mobile-logo">
        <div class="brand-logo"><svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg></div>
        <span>WaterWatch</span>
      </div>
      <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
    </div>
    <div class="topbar-right">@yield('topbar-actions')</div>
  </header>
  @yield('content')
</div>

<!-- BOTTOM NAV (mobile) -->
<nav class="bottom-nav">
  <a href="{{ route('resident.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('resident.dashboard') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
    Map
  </a>
  <a href="{{ route('resident.history') }}" class="bottom-nav-item {{ request()->routeIs('resident.history', 'resident.report.create') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
    Reports
  </a>
  <a href="#" class="bottom-nav-item">
    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
    Sources
  </a>
  <form method="POST" action="{{ route('logout') }}" style="flex:1;display:flex;justify-content:center;">
    @csrf
    <button type="submit" class="bottom-nav-logout">
      <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Logout
    </button>
  </form>
</nav>

@stack('scripts')
</body>
</html>