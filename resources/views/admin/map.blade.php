@extends('layouts.admin')
@section('title','Map Explorer — WaterWatch Admin')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
  .map-page { display:flex; height:100vh; overflow:hidden; }
  .map-wrap { flex:1; position:relative; }
  #map { width:100%; height:100%; }

  .map-topbar {
    position:absolute; top:12px; left:50%; transform:translateX(-50%);
    z-index:500; display:flex; gap:3px; background:white;
    border-radius:10px; padding:4px; box-shadow:0 4px 16px rgba(0,0,0,.1);
  }
  .filter-tab { padding:6px 14px; border-radius:7px; border:none; font-family:'Inter',sans-serif; font-size:.78rem; font-weight:600; cursor:pointer; background:none; color:var(--muted); transition:background .2s,color .2s; }
  .filter-tab.active { background:var(--blue); color:white; }

  .map-legend { position:absolute; top:12px; right:12px; z-index:500; background:white; border-radius:12px; padding:12px 16px; box-shadow:0 4px 18px rgba(0,0,0,.1); min-width:180px; }
  .legend-title { font-size:.62rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); margin-bottom:8px; }
  .legend-item { display:flex; align-items:center; justify-content:space-between; margin-bottom:5px; }
  .legend-left { display:flex; align-items:center; gap:6px; }
  .legend-dot { width:8px; height:8px; border-radius:50%; }
  .legend-dot.safe{background:var(--safe);} .legend-dot.ecoli_positive{background:#F43F5E;} .legend-dot.coliform_positive{background:#4338CA;} .legend-dot.both_positive{background:#8B5CF6;} .legend-dot.under_revision{background:#FBBF24;} .legend-dot.risk{background:var(--risk);} .legend-dot.contaminated{background:var(--danger);}
  .legend-label { font-size:.76rem; font-weight:600; color:var(--text); }
  .legend-count { font-size:.76rem; font-weight:700; color:var(--blue); }

  .locating-toast { position:absolute; bottom:14px; left:50%; transform:translateX(-50%); z-index:500; background:var(--navy); color:white; padding:8px 16px; border-radius:999px; font-size:.76rem; font-weight:600; display:flex; align-items:center; gap:6px; box-shadow:0 4px 14px rgba(0,0,0,.2); transition:opacity .4s; white-space:nowrap; }
  .locating-spinner { width:12px; height:12px; border:2px solid rgba(255,255,255,.3); border-top-color:white; border-radius:50%; animation:spin .7s linear infinite; }
  @keyframes spin { to{transform:rotate(360deg)} }

  /* Popups */
  .leaflet-popup-content-wrapper { border-radius:12px !important; box-shadow:0 8px 24px rgba(0,0,0,.12) !important; }
  .leaflet-popup-content { margin:0 !important; }
  .popup-inner { padding:13px 15px; }
  .popup-name { font-family:'Sora',sans-serif; font-weight:700; font-size:.88rem; color:var(--navy); margin-bottom:3px; }
  .popup-status { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; }
  .popup-status.safe{color:var(--safe);} .popup-status.ecoli_positive{color:#F43F5E;} .popup-status.coliform_positive{color:#4338CA;} .popup-status.both_positive{color:#8B5CF6;} .popup-status.under_revision{color:#FBBF24;} .popup-status.risk{color:var(--risk);} .popup-status.contaminated{color:var(--danger);}
  .popup-detail { font-size:.75rem; color:var(--muted); margin-top:4px; line-height:1.5; }
  .popup-actions { margin-top:8px; padding-top:8px; border-top:1px solid var(--border); display:flex; gap:6px; }
  .p-btn { padding:5px 10px; border-radius:6px; border:none; font-size:.72rem; font-weight:600; cursor:pointer; font-family:'Inter',sans-serif; transition:opacity .2s; }
  .p-btn:hover { opacity:.8; }
  .p-edit { background:var(--blue-light); color:var(--blue); }
  .p-flag { background:#FEF2F2; color:var(--danger); }

  /* Edit modal */
  .modal-overlay { position:fixed; inset:0; z-index:2000; background:rgba(15,23,42,.5); backdrop-filter:blur(4px); display:flex; align-items:center; justify-content:center; padding:16px; opacity:0; pointer-events:none; transition:opacity .3s; }
  .modal-overlay.open { opacity:1; pointer-events:all; }
  .modal { background:white; border-radius:20px; padding:28px; width:100%; max-width:420px; transform:translateY(20px); transition:transform .3s; box-shadow:0 24px 64px rgba(0,0,0,.15); }
  .modal-overlay.open .modal { transform:translateY(0); }
  .modal-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
  .modal-head h3 { font-family:'Sora',sans-serif; font-weight:800; font-size:1.05rem; color:var(--navy); }
  .modal-close { background:none; border:none; cursor:pointer; color:var(--muted); padding:4px; }
  .modal-close svg { width:18px; height:18px; stroke:currentColor; fill:none; stroke-width:2; }
  .form-group { margin-bottom:14px; }
  .f-label { display:block; font-size:.67rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); margin-bottom:6px; }
  .f-input,.f-select,.f-textarea { width:100%; padding:10px 13px; border:1.5px solid var(--border); border-radius:9px; font-family:'Inter',sans-serif; font-size:.875rem; color:var(--text); outline:none; transition:border-color .2s; }
  .f-input:focus,.f-select:focus,.f-textarea:focus { border-color:var(--blue); }
  .f-textarea { resize:vertical; min-height:70px; }
  .form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
  .modal-submit { width:100%; padding:12px; background:var(--blue); color:white; border:none; border-radius:10px; font-family:'Sora',sans-serif; font-size:.9rem; font-weight:700; cursor:pointer; transition:background .2s; }
  .modal-submit:hover { background:var(--blue-dark); }
  .modal-delete { width:100%; padding:10px; background:none; color:var(--danger); border:1.5px solid var(--danger); border-radius:10px; font-family:'Inter',sans-serif; font-size:.875rem; font-weight:600; cursor:pointer; margin-top:8px; }
  .modal-delete:hover { background:#FEF2F2; }

  /* Empty state on map */
  .map-empty { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); z-index:400; background:white; border-radius:14px; padding:24px 32px; text-align:center; box-shadow:0 8px 24px rgba(0,0,0,.1); }
  .map-empty p { font-size:.875rem; color:var(--muted); margin-top:8px; }
  .map-empty a { color:var(--blue); font-weight:600; text-decoration:none; }
</style>
@endpush

@section('content')
<div class="map-page">
  <div class="map-wrap">
    <div id="map"></div>

    <div class="map-topbar">
      <button class="filter-tab active" onclick="filterMarkers('all',this)">All</button>
      <button class="filter-tab" onclick="filterMarkers('safe',this)">Safe</button>
      <button class="filter-tab" onclick="filterMarkers('ecoli_positive',this)">E. coli Positive</button>
      <button class="filter-tab" onclick="filterMarkers('coliform_positive',this)">Coliform Positive</button>
      <button class="filter-tab" onclick="filterMarkers('both_positive',this)">Both Positive</button>
      <button class="filter-tab" onclick="filterMarkers('under_revision',this)">Under Revision</button>
    </div>

    <div class="map-legend">
      <div class="legend-title">Map Legend</div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot safe"></div><span class="legend-label">Safe Sources</span></div><span class="legend-count" id="countSafe">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot ecoli_positive"></div><span class="legend-label">E. coli Positive</span></div><span class="legend-count" id="countEcoliPositive">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot coliform_positive"></div><span class="legend-label">Coliform Positive</span></div><span class="legend-count" id="countColiformPositive">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot both_positive"></div><span class="legend-label">Both Positive</span></div><span class="legend-count" id="countBothPositive">0</span></div>
      <div class="legend-item"><div class="legend-left"><div class="legend-dot under_revision"></div><span class="legend-label">Under Revision</span></div><span class="legend-count" id="countUnderRevision">0</span></div>
    </div>

    <div class="locating-toast" id="locatingToast">
      <div class="locating-spinner"></div>Locating...
    </div>

    <!-- Empty state shown when no sources in DB -->
    <div class="map-empty" id="mapEmpty" style="display:none;">
      <strong style="font-family:'Sora',sans-serif;color:var(--navy);">No water sources yet</strong>
      <p>Go to <a href="{{ route('admin.water-sources') }}">Water Sources</a> to add your first one.</p>
    </div>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-head">
      <h3>Edit Water Source</h3>
      <button class="modal-close" onclick="closeEditModal()">
        <svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <form method="POST" id="editForm">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label class="f-label">Source Name</label>
        <input type="text" name="name" id="editName" class="f-input" required/>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label class="f-label">Type</label>
          <select name="type" id="editType" class="f-select">
            <option>Spring</option><option>Well</option><option>River</option>
            <option>Reservoir</option><option>Deep Well</option><option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label class="f-label">Status</label>
          <select name="status" id="editStatus" class="f-select">
            <option value="safe">Safe</option>
            <option value="under_revision">Under Revision</option>
            <option value="ecoli_positive">E. coli Positive</option>
            <option value="coliform_positive">Coliform Positive</option>
            <option value="both_positive">Both Positive</option>
            <option value="contaminated">Contaminated</option>
            <option value="risk">Legacy At Risk</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="f-label">Barangay</label>
        <input type="text" name="barangay" id="editBarangay" class="f-input"/>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label class="f-label">Latitude</label>
          <input type="text" name="latitude" id="editLat" class="f-input" required/>
        </div>
        <div class="form-group">
          <label class="f-label">Longitude</label>
          <input type="text" name="longitude" id="editLng" class="f-input" required/>
        </div>
      </div>
      <div class="form-group">
        <label class="f-label">Notes</label>
        <textarea name="notes" id="editNotes" class="f-textarea"></textarea>
      </div>
      <button type="submit" class="modal-submit">Save Changes</button>
    </form>
    <form method="POST" id="deleteForm" onsubmit="return confirm('Remove this water source?')">
      @csrf
      @method('DELETE')
      <button type="submit" class="modal-delete">Remove This Source</button>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  var SC = {safe:'#22C55E', ecoli_positive:'#F43F5E', coliform_positive:'#4338CA', both_positive:'#8B5CF6', under_revision:'#FBBF24', risk:'#F59E0B', contaminated:'#EF4444'};
  var SL = {safe:'Safe', ecoli_positive:'E. coli Positive', coliform_positive:'Coliform Positive', both_positive:'Both Positive', under_revision:'Under Revision', risk:'At Risk', contaminated:'Contaminated'};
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

  function buildPopup(src) {
    return '<div class="popup-inner">'
      + '<div class="popup-name">' + src.name + '</div>'
      + '<div class="popup-status ' + src.status + '">' + SL[src.status] + '</div>'
      + '<div class="popup-detail">' + src.type + ' &mdash; ' + (src.notes || 'No notes.') + '</div>'
      + '<div class="popup-actions">'
      + '<button class="p-btn p-edit" onclick="openEditModal(' + src.id + ')">Edit</button>'
      + '<button class="p-btn p-flag" onclick="openFlagModal(' + src.id + ', \'' + src.name + '\')">Flag</button>'
      + '</div>'
      + '</div>';
  }

  function renderSources(sources) {
    AM.forEach(function(item) { item.marker.remove(); item.circle.remove(); });
    AM = [];

    if (sources.length === 0) {
      document.getElementById('mapEmpty').style.display = 'block';
    } else {
      document.getElementById('mapEmpty').style.display = 'none';
    }

    sources.forEach(function(src) {
      var m = L.marker([src.latitude, src.longitude], {icon: mkIcon(src.status)})
        .bindPopup(buildPopup(src), {maxWidth:240});
      var c = L.circle([src.latitude, src.longitude], {
        color: SC[src.status], fillColor: SC[src.status],
        fillOpacity: .12, weight: 2,
        radius: src.status === 'contaminated' ? 140 : 90
      });
      AM.push({marker:m, circle:c, status:src.status, source:src});
      m.addTo(map); c.addTo(map);
    });

    document.getElementById('countSafe').textContent = sources.filter(function(s){return s.status==='safe';}).length;
    document.getElementById('countEcoliPositive').textContent = sources.filter(function(s){return s.status==='ecoli_positive';}).length;
    document.getElementById('countColiformPositive').textContent = sources.filter(function(s){return s.status==='coliform_positive';}).length;
    document.getElementById('countBothPositive').textContent = sources.filter(function(s){return s.status==='both_positive';}).length;
    document.getElementById('countUnderRevision').textContent = sources.filter(function(s){return s.status==='under_revision';}).length;

    applyFilter(currentFilter);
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
  }

  // ── LOAD FROM DB ──
  function loadSources() {
    fetch('/api/water-sources')
      .then(function(r){ return r.json(); })
      .then(function(sources) {
        allSources = sources;
        renderSources(sources);
      })
      .catch(function(err) {
        console.error('Failed to load sources:', err);
      });
  }

  loadSources();
  setInterval(loadSources, 60000);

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
      toast.innerHTML = '📍 Default: Maasin';
      setTimeout(function(){ toast.style.opacity='0'; setTimeout(function(){ toast.style.display='none'; }, 500); }, 2000);
    });
  } else {
    toast.style.display = 'none';
  }

  // ── EDIT MODAL ──
  function openEditModal(id) {
    var src = allSources.find(function(s){ return s.id === id; });
    if (!src) return;
    document.getElementById('editName').value     = src.name;
    document.getElementById('editType').value     = src.type;
    document.getElementById('editStatus').value   = src.status;
    document.getElementById('editBarangay').value = src.barangay || '';
    document.getElementById('editLat').value      = src.latitude;
    document.getElementById('editLng').value      = src.longitude;
    document.getElementById('editNotes').value    = src.notes || '';
    document.getElementById('editForm').action    = '/admin/water-sources/' + id;
    document.getElementById('deleteForm').action  = '/admin/water-sources/' + id;
    document.getElementById('editModal').classList.add('open');
    // Close popup
    map.closePopup();
  }

  function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
  }

  document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
  });

  // ── FLAG (quick status update to contaminated) ──
  function openFlagModal(id, name) {
    if (!confirm('Flag "' + name + '" as contaminated?')) return;
    // Submit a PUT request to update status
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/water-sources/' + id;
    form.innerHTML = '@csrf @method("PUT")'
      .replace('@csrf', '<input type="hidden" name="_token" value="{{ csrf_token() }}">')
      .replace('@method("PUT")', '<input type="hidden" name="_method" value="PUT">');

    var src = allSources.find(function(s){ return s.id === id; });
    if (!src) return;

    var fields = {
      name: src.name, type: src.type, status: 'contaminated',
      latitude: src.latitude, longitude: src.longitude,
      barangay: src.barangay || '', notes: src.notes || ''
    };
    Object.keys(fields).forEach(function(key) {
      var input = document.createElement('input');
      input.type = 'hidden'; input.name = key; input.value = fields[key];
      form.appendChild(input);
    });

    document.body.appendChild(form);
    form.submit();
  }
</script>
@endpush