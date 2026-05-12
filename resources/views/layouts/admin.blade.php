<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Admin — WaterWatch')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
  @stack('styles')
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --blue:#2563EB; --blue-dark:#1D4ED8; --blue-light:#EFF6FF;
      --navy:#0F172A; --text:#1E293B; --muted:#64748B;
      --border:#E2E8F0; --white:#FFFFFF; --bg:#F8FAFC;
      --safe:#22C55E; --risk:#F59E0B; --danger:#EF4444;
      --sidebar-w:240px;
    }
    html, body { height:100%; font-family:'Inter',sans-serif; background:var(--bg); }

    .sidebar {
      position:fixed; top:0; left:0; bottom:0;
      width:var(--sidebar-w); z-index:200;
      background:white; border-right:1px solid var(--border);
      display:flex; flex-direction:column; overflow:hidden;
    }
    .sidebar-brand { display:flex; align-items:center; gap:10px; padding:20px 18px 16px; }
    .brand-logo { width:36px; height:36px; border-radius:10px; background:var(--blue); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .brand-logo svg { width:20px; height:20px; fill:white; }
    .brand-name { font-family:'Sora',sans-serif; font-weight:700; font-size:1.05rem; color:var(--navy); }

    .sidebar-scroll { flex:1; overflow-y:auto; padding:8px 10px; }
    .sidebar-scroll::-webkit-scrollbar { width:3px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background:var(--border); border-radius:99px; }

    .nav-section { margin-bottom:6px; }
    .nav-section-label { font-size:.62rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#CBD5E1; padding:10px 10px 4px; display:block; }
    .nav-item {
      display:flex; align-items:center; gap:10px;
      padding:9px 12px; border-radius:10px;
      text-decoration:none; color:var(--muted);
      font-size:.875rem; font-weight:600;
      transition:background .2s, color .2s; margin-bottom:2px;
    }
    .nav-item svg { width:18px; height:18px; stroke:currentColor; fill:none; stroke-width:1.8; flex-shrink:0; }
    .nav-item:hover { background:var(--bg); color:var(--navy); }
    .nav-item.active { background:var(--blue); color:white; }
    .nav-item.active svg { stroke:white; }

    .sidebar-bottom { padding:12px 10px; border-top:1px solid var(--border); }
    .user-row { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; background:var(--bg); margin-bottom:8px; }
    .user-avatar { width:32px; height:32px; border-radius:50%; background:var(--blue); display:flex; align-items:center; justify-content:center; font-family:'Sora',sans-serif; font-size:.78rem; font-weight:700; color:white; flex-shrink:0; }
    .user-info span:first-child { display:block; font-size:.82rem; font-weight:700; color:var(--navy); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:140px; }
    .user-info span:last-child { font-size:.7rem; color:var(--muted); }
    .btn-logout { width:100%; padding:9px; background:none; border:1.5px solid var(--border); border-radius:10px; font-family:'Inter',sans-serif; font-size:.82rem; font-weight:600; color:var(--muted); cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; transition:border-color .2s, color .2s, background .2s; }
    .btn-logout svg { width:15px; height:15px; stroke:currentColor; fill:none; stroke-width:2; }
    .btn-logout:hover { border-color:var(--danger); color:var(--danger); background:#FEF2F2; }

    /* Tablet: icon only */
    @media(max-width:1024px) and (min-width:641px) {
      :root { --sidebar-w:64px; }
      .brand-name, .nav-item span, .nav-section-label, .user-info, .btn-logout span { display:none; }
      .nav-item { justify-content:center; padding:10px; }
      .user-row { justify-content:center; }
      .sidebar-brand { justify-content:center; padding:20px 0 16px; }
      .btn-logout { padding:9px 0; }
    }

    /* Mobile: hidden */
    @media(max-width:640px) {
      .sidebar { display:none; }
      :root { --sidebar-w:0px; }
    }

    .main { margin-left:var(--sidebar-w); min-height:100vh; transition:margin-left .25s; }
    @media(max-width:640px) { .main { margin-left:0; padding-bottom:64px; } }

    /* Mobile bottom nav */
    .bottom-nav { display:none; }
    @media(max-width:640px) {
      .bottom-nav {
        display:flex; position:fixed; bottom:0; left:0; right:0; z-index:300;
        background:white; border-top:1px solid var(--border);
        height:64px; padding:0 4px; align-items:center; justify-content:space-around;
      }
    }
    .bnav-item { display:flex; flex-direction:column; align-items:center; gap:2px; text-decoration:none; color:var(--muted); font-size:.56rem; font-weight:600; text-transform:uppercase; padding:6px 8px; flex:1; }
    .bnav-item svg { width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:1.8; }
    .bnav-item.active { color:var(--blue); }
  </style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">
      <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
    </div>
    <span class="brand-name">WaterWatch</span>
  </div>

  <div class="sidebar-scroll">
    <div class="nav-section">
      <span class="nav-section-label">Menu</span>
      <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        <span>Dashboard</span>
      </a>
      <a href="{{ route('admin.map') }}" class="nav-item {{ request()->routeIs('admin.map') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><polygon points="1,6 1,22 8,18 16,22 23,18 23,2 16,6 8,2"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
        <span>Map Explorer</span>
      </a>
      <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        <span>Reports</span>
      </a>
      <a href="{{ route('admin.water-sources') }}" class="nav-item {{ request()->routeIs('admin.water-sources') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
        <span>Water Sources</span>
      </a>
    </div>

    <div class="nav-section">
      <span class="nav-section-label">Management</span>
      <a href="{{ route('admin.alerts') }}" class="nav-item {{ request()->routeIs('admin.alerts') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
        <span>System Alerts</span>
      </a>

      <a href="{{ route('admin.activity') }}" class="nav-item {{ request()->routeIs('admin.activity') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><polyline points="22,12 18,12 15,21 9,3 6,12 2,12"/></svg>
        <span>Recent Activity</span>
      </a>
    </div>

    <div class="nav-section">
      <span class="nav-section-label">My</span>
      <a href="{{ route('admin.account') }}" class="nav-item {{ request()->routeIs('admin.account') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span>Account</span>
      </a>

    </div>
  </div>

  <div class="sidebar-bottom">
    <div class="user-row">
      <div class="user-avatar">{{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}</div>
      <div class="user-info">
        <span>{{ Auth::user()->first_name ?? Auth::user()->name }}</span>
        <span>Administrator</span>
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

<div class="main">
  @yield('content')
</div>

<!-- Mobile bottom nav -->
<nav class="bottom-nav">
  <a href="{{ route('admin.dashboard') }}" class="bnav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    Home
  </a>
  <a href="{{ route('admin.map') }}" class="bnav-item {{ request()->routeIs('admin.map') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24"><polygon points="1,6 1,22 8,18 16,22 23,18 23,2 16,6 8,2"/></svg>
    Map
  </a>
  <a href="{{ route('admin.reports') }}" class="bnav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
    Reports
  </a>

  <form method="POST" action="{{ route('logout') }}" style="flex:1;display:flex;justify-content:center;">
    @csrf
    <button type="submit" class="bnav-item" style="background:none;border:none;cursor:pointer;font-family:'Inter',sans-serif;">
      <svg viewBox="0 0 24 24" style="width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.8;"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Logout
    </button>
  </form>
</nav>

@stack('scripts')
</body>
</html>