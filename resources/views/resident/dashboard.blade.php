@extends('layouts.resident')

@section('title', 'Dashboard — WaterWatch')
@section('page-title', 'Live Map Explorer')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
  .map-page { display:flex; height:calc(100vh - var(--topbar-h)); overflow:hidden; }
  @media(max-width:640px){ .map-page{ flex-direction:column; height:calc(100vh - var(--topbar-h) - var(--bottomnav-h)); } }

  .map-sidebar { width:272px; flex-shrink:0; background:white; border-right:1px solid var(--border); display:flex; flex-direction:column; overflow:hidden; }
  @media(max-width:1024px) and (min-width:641px){ .map-sidebar{ width:220px; } }
  @media(max-width:640px){ .map-sidebar{ width:100%; height:auto; border-right:none; border-top:1px solid var(--border); order:2; max-height:260px; } }

  .env-card{ margin:12px; border-radius:13px; background:var(--navy); padding:16px; position:relative; overflow:hidden; flex-shrink:0; }
  .env-card::before{ content:''; position:absolute; right:-10px; top:-10px; width:65px; height:65px; border-radius:50%; background:rgba(255,255,255,.05); }
  .env-label{ font-size:.6rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#94A3B8; margin-bottom:4px; display:flex; align-items:center; gap:5px; }
  .env-dot{ width:6px; height:6px; border-radius:50%; background:var(--safe); animation:blink 2s infinite; }
  @keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
  .env-status{ font-family:'Sora',sans-serif; font-size:1.4rem; font-weight:800; color:white; margin-bottom:4px; }
  .env-meta{ font-size:.72rem; color:#94A3B8; display:flex; align-items:center; gap:4px; }
  .env-meta svg{ width:12px; height:12px; stroke:#94A3B8; fill:none; stroke-width:1.8; }
  .env-bg-icon{ position:absolute; right:12px; top:50%; transform:translateY(-50%); opacity:.1; }
  .env-bg-icon svg{ width:44px; height:44px; stroke:white; fill:none; stroke-width:1.4; }

  .points-head{ display:flex; align-items:center; justify-content:space-between; padding:8px 14px 4px; flex-shrink:0; }
  .points-head span{ font-size:.62rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); }
  .points-list{ flex:1; overflow-y:auto; padding:0 12px 12px; }
  .points-list::-webkit-scrollbar{ width:3px; }
  .points-list::-webkit-scrollbar-thumb{ background:var(--border); border-radius:99px; }
  .points-empty{ text-align:center; padding:24px 12px; color:var(--muted); font-size:.82rem; }

  .point-card{ border:1px solid var(--border); border-radius:10px; padding:11px 13px; margin-bottom:7px; cursor:pointer; display:flex; align-items:center; justify-content:space-between; transition:border-color .2s,box-shadow .2s,transform .15s; }
  .point-card:hover{ border-color:#BFDBFE; box-shadow:0 3px 10px rgba(37,99,235,.08); transform:translateX(2px); }
  .point-card.active{ border-color:var(--blue); background:var(--blue-light); }
  .point-name{ font-family:'Sora',sans-serif; font-size:.8rem; font-weight:700; color:var(--navy); margin-bottom:3px; }
  .status-badge{ display:inline-flex; align-items:center; gap:4px; font-size:.65rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; }
  .status-dot{ width:6px; height:6px; border-radius:50%; }
  .status-dot.safe{ background:var(--safe); } .status-badge.safe{ color:var(--safe); }
  .status-dot.ecoli_positive{ background:#F43F5E; } .status-badge.ecoli_positive{ color:#F43F5E; }
  .status-dot.coliform_positive{ background:#4338CA; } .status-badge.coliform_positive{ color:#4338CA; }
  .status-dot.both_positive{ background:#8B5CF6; } .status-badge.both_positive{ color:#8B5CF6; }
  .status-dot.under_revision{ background:#FBBF24; } .status-badge.under_revision{ color:#FBBF24; }
  .status-dot.risk{ background:var(--risk); } .status-badge.risk{ color:var(--risk); }
  .status-dot.contaminated{ background:var(--danger); } .status-badge.contaminated{ color:var(--danger); }
  .point-pin svg{ width:14px; height:14px; stroke:var(--muted); fill:none; stroke-width:1.8; }

  .report-wrap{ padding:10px 12px; border-top:1px solid var(--border); flex-shrink:0; }
  .btn-report{ width:100%; padding:11px; background:var(--blue); color:white; border:none; border-radius:10px; font-family:'Sora',sans-serif; font-size:.85rem; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; transition:background .2s,transform .15s,box-shadow .2s; text-decoration:none; }
  .btn-report svg{ width:15px; height:15px; stroke:white; fill:none; stroke-width:2; }
  .btn-report:hover{ background:var(--blue-dark); transform:translateY(-1px); box-shadow:0 6px 14px rgba(37,99,235,.28); }

  .map-wrap{ flex:1; position:relative; }
  @media(max-width:640px){ .map-wrap{ order:1; min-height:320px; } }
  #map{ width:100%; height:100%; }

  .map-legend{ position:absolute; top:12px; right:12px; z-index:500; background:white; border-radius:12px; padding:12px 16px; box-shadow:0 4px 18px rgba(0,0,0,.1); min-width:180px; }
  @media(max-width:640px){ .map-legend{ top:8px; right:8px; padding:9px 12px; min-width:150px; } }
  .legend-title{ font-size:.62rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); margin-bottom:8px; display:flex; align-items:center; gap:5px; }
  .legend-title svg{ width:12px; height:12px; stroke:var(--muted); fill:none; stroke-width:1.8; }
  .legend-item{ display:flex; align-items:center; justify-content:space-between; margin-bottom:5px; }
  .legend-left{ display:flex; align-items:center; gap:6px; }
  .legend-dot{ width:8px; height:8px; border-radius:50%; }
  .legend-dot.safe{background:var(--safe);} .legend-dot.ecoli_positive{background:#F43F5E;} .legend-dot.coliform_positive{background:#4338CA;} .legend-dot.both_positive{background:#8B5CF6;} .legend-dot.under_revision{background:#FBBF24;} .legend-dot.risk{background:var(--risk);} .legend-dot.contaminated{background:var(--danger);}
  .legend-label{ font-size:.76rem; font-weight:600; color:var(--text); }
  .legend-count{ font-size:.76rem; font-weight:700; color:var(--blue); }
  .legend-note{ font-size:.64rem; color:#94A3B8; margin-top:7px; line-height:1.5; font-style:italic; }
  @media(max-width:640px){ .legend-note{ display:none; } }

  .locating-toast{ position:absolute; bottom:14px; left:50%; transform:translateX(-50%); z-index:500; background:var(--navy); color:white; padding:8px 16px; border-radius:999px; font-size:.76rem; font-weight:600; display:flex; align-items:center; gap:6px; box-shadow:0 4px 14px rgba(0,0,0,.2); transition:opacity .4s; white-space:nowrap; }
  .locating-spinner{ width:12px; height:12px; border:2px solid rgba(255,255,255,.3); border-top-color:white; border-radius:50%; animation:spin .7s linear infinite; }
  @keyframes spin{to{transform:rotate(360deg)}}

  .filter-tabs{ display:flex; gap:3px; background:var(--bg); border-radius:8px; padding:3px; }
  .filter-tab{ padding:5px 11px; border-radius:6px; border:none; font-family:'Inter',sans-serif; font-size:.76rem; font-weight:600; cursor:pointer; background:none; color:var(--muted); transition:background .2s,color .2s; }
  .filter-tab.active{ background:white; color:var(--navy); box-shadow:0 1px 4px rgba(0,0,0,.08); }
  .filter-tab:hover:not(.active){ color:var(--navy); }
  @media(max-width:480px){ .filter-tab{ padding:4px 7px; font-size:.68rem; } }

  .leaflet-popup-content-wrapper{ border-radius:12px !important; box-shadow:0 8px 24px rgba(0,0,0,.12) !important; }
  .leaflet-popup-content{ margin:0 !important; }
  .popup-inner{ padding:12px 14px; }
  .popup-name{ font-family:'Sora',sans-serif; font-weight:700; font-size:.86rem; color:var(--navy); margin-bottom:3px; }
  .popup-status{ font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; }
  .popup-status.safe{color:var(--safe);} .popup-status.risk{color:var(--risk);} .popup-status.contaminated{color:var(--danger);}
  .popup-detail{ font-size:.75rem; color:var(--muted); margin-top:4px; line-height:1.5; }

  /* Success flash */
  .alert-success{ background:#DCFCE7; border:1px solid #BBF7D0; color:#16A34A; border-radius:10px; padding:10px 16px; font-size:.82rem; font-weight:500; display:flex; align-items:center; gap:8px; position:absolute; top:12px; left:50%; transform:translateX(-50%); z-index:600; white-space:nowrap; box-shadow:0 4px 14px rgba(0,0,0,.1); }
  .alert-success svg{ width:15px; height:15px; stroke:#16A34A; fill:none; stroke-width:2.5; flex-shrink:0; }
</style>
@endpush

@section('topbar-actions')
<div class="filter-tabs">
  <button class="filter-tab active" onclick="filterMarkers('all',this)">All</button>
  <button class="filter-tab" onclick="filterMarkers('safe',this)">Safe</button>
  <button class="filter-tab" onclick="filterMarkers('ecoli_positive',this)">E. coli Positive</button>
  <button class="filter-tab" onclick="filterMarkers('coliform_positive',this)">Coliform Positive</button>
  <button class="filter-tab" onclick="filterMarkers('both_positive',this)">Both Positive</button>
  <button class="filter-tab" onclick="filterMarkers('under_revision',this)">Under Revision</button>
</div>
@endsection

@section('content')
<div class="map-page">

  <div class="map-wrap">
    <div id="map"></div>

    @if(session('success'))
      <div class="alert-success">
        <svg viewBox="0 0 24 24"><polyline points="20,6 9,17 4,12"/></svg>
        {{ session('success') }}
      </div>
    @endif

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
      <div class="env-bg-icon">
        <svg viewBox="0 0 24 24"><path d="M8 19c-2.2 0-4-1.8-4-4 0-1.7 1.1-3.2 2.6-3.8C6.2 10.8 6 10.4 6 10c0-3.3 2.7-6 6-6s6 2.7 6 6c0 .4-.1.8-.2 1.2C19.3 11.8 20 13.3 20 15c0 2.2-1.8 4-4 4"/></svg>
      </div>
    </div>

    <div class="points-head"><span>Monitoring Points</span></div>
    <div class="points-list" id="pointsList">
      <div class="points-empty">Loading sources...</div>
    </div>

    <div class="report-wrap">
      <a href="{{ route('resident.report.create') }}" class="btn-report">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
        Report a Concern
      </a>
    </div>
  </aside>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  var SC = {
    safe:'#22C55E',
    ecoli_positive:'#F43F5E',
    coliform_positive:'#4338CA',
    both_positive:'#8B5CF6',
    under_revision:'#FBBF24',
    risk:'#F59E0B',
    contaminated:'#EF4444'
  };
  var SL = {
    safe:'Safe',
    ecoli_positive:'E. coli Positive',
    coliform_positive:'Coliform Positive',
    both_positive:'Both Positive',
    under_revision:'Under Revision',
    risk:'At Risk',
    contaminated:'Contaminated'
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
    AM.forEach(function(item){ item.marker.remove(); item.circle.remove(); });
    AM = [];

    sources.forEach(function(src) {
      var m = L.marker([src.latitude, src.longitude], {icon: mkIcon(src.status)})
        .bindPopup(
          '<div class="popup-inner">'
          + '<div class="popup-name">' + src.name + '</div>'
          + '<div class="popup-status ' + src.status + '">' + SL[src.status] + '</div>'
          + '<div class="popup-detail">' + src.type + ' &mdash; ' + (src.notes || 'No additional notes.') + '</div>'
          + '</div>',
          {maxWidth:220}
        );

      var c = L.circle([src.latitude, src.longitude], {
        color: SC[src.status], fillColor: SC[src.status],
        fillOpacity:.12, weight:2,
        radius: src.status === 'contaminated' ? 140 : 90
      });

      AM.push({marker:m, circle:c, status:src.status, name:src.name, lat:src.latitude, lng:src.longitude});
      m.addTo(map); c.addTo(map);
    });

    document.getElementById('countSafe').textContent        = sources.filter(function(s){return s.status==='safe';}).length;
    document.getElementById('countEcoliPositive').textContent= sources.filter(function(s){return s.status==='ecoli_positive';}).length;
    document.getElementById('countColiformPositive').textContent = sources.filter(function(s){return s.status==='coliform_positive';}).length;
    document.getElementById('countBothPositive').textContent = sources.filter(function(s){return s.status==='both_positive';}).length;
    document.getElementById('countUnderRevision').textContent = sources.filter(function(s){return s.status==='under_revision';}).length;

    renderPoints(sources, currentFilter);
  }

  function renderPoints(sources, filter) {
    var list = document.getElementById('pointsList');
    list.innerHTML = '';

    var filtered = filter === 'all' ? sources : sources.filter(function(s){ return s.status === filter; });

    if (filtered.length === 0) {
      list.innerHTML = '<div class="points-empty">' + (sources.length === 0 ? 'No sources available yet.' : 'No sources match this filter.') + '</div>';
      return;
    }

    filtered.forEach(function(s) {
      var card = document.createElement('div');
      card.className = 'point-card';
      card.innerHTML =
        '<div>'
        + '<div class="point-name">' + s.name + '</div>'
        + '<div class="status-badge ' + s.status + '"><span class="status-dot ' + s.status + '"></span>' + SL[s.status] + '</div>'
        + '</div>'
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
      show ? (item.marker.addTo(map), item.circle.addTo(map)) : (item.marker.remove(), item.circle.remove());
    });
  }

  function filterMarkers(filter, btn) {
    document.querySelectorAll('.filter-tab').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    currentFilter = filter;
    applyFilter(filter);
    renderPoints(allSources, filter);
  }

  // Load from DB
  function loadSources() {
    fetch('/api/water-sources')
      .then(function(r){ return r.json(); })
      .then(function(sources) { allSources = sources; renderSources(sources); })
      .catch(function() { document.getElementById('pointsList').innerHTML = '<div class="points-empty">Could not load sources.</div>'; });
  }

  loadSources();
  setInterval(loadSources, 60000);

  // Geolocation
  var toast = document.getElementById('locatingToast');
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
      map.flyTo([pos.coords.latitude, pos.coords.longitude], 15, {animate:true, duration:2});
      L.circleMarker([pos.coords.latitude, pos.coords.longitude], {radius:9, color:'#2563EB', fillColor:'#2563EB', fillOpacity:.3, weight:3}).addTo(map);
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
</script>
@endpush