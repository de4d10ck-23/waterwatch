@extends('layouts.admin')
@section('title', 'Water Sources — WaterWatch Admin')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
  .page { padding:32px 28px; }
  @media(max-width:640px){ .page{ padding:20px 16px; } }
  .page-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
  .page-head h2 { font-family:'Sora',sans-serif; font-weight:800; font-size:1.3rem; color:var(--navy); }
  .page-head p { font-size:.875rem; color:var(--muted); margin-top:2px; }
  .btn-primary { padding:9px 18px; background:var(--blue); color:white; border:none; border-radius:9px; font-family:'Sora',sans-serif; font-size:.82rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px; transition:background .2s; }
  .btn-primary svg { width:15px; height:15px; stroke:white; fill:none; stroke-width:2; }
  .btn-primary:hover { background:var(--blue-dark); }

  .alert-success { background:#DCFCE7; border:1px solid #BBF7D0; color:#16A34A; border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:.875rem; }
  .alert-error { background:#FEF2F2; border:1px solid #FECACA; color:#DC2626; border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:.875rem; }

  .sources-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
  @media(max-width:1000px){ .sources-grid{ grid-template-columns:repeat(2,1fr); } }
  @media(max-width:600px){ .sources-grid{ grid-template-columns:1fr; } }

  .source-card { background:white; border:1px solid var(--border); border-radius:14px; padding:20px; transition:box-shadow .2s,transform .2s; }
  .source-card:hover { box-shadow:0 8px 24px rgba(0,0,0,.07); transform:translateY(-2px); }
  .source-card-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
  .source-icon { width:40px; height:40px; border-radius:10px; background:var(--blue-light); display:flex; align-items:center; justify-content:center; }
  .source-icon svg { width:20px; height:20px; stroke:var(--blue); fill:none; stroke-width:1.8; }
  .badge { display:inline-flex; align-items:center; gap:4px; padding:3px 9px; border-radius:999px; font-size:.7rem; font-weight:700; }
  .badge.safe { background:#DCFCE7; color:#16A34A; }
  .badge.under_revision, .badge.risk { background:#FEF9C3; color:#CA8A04; }
  .badge.ecoli_positive { background:#FECDD3; color:#BE123C; }
  .badge.coliform_positive { background:#E0E7FF; color:#4338CA; }
  .badge.both_positive { background:#E9D5FF; color:#7C3AED; }
  .badge.contaminated { background:#FEE2E2; color:#DC2626; }
  .source-name { font-family:'Sora',sans-serif; font-weight:700; font-size:.95rem; color:var(--navy); margin-bottom:4px; }
  .source-type { font-size:.78rem; color:var(--muted); margin-bottom:8px; }
  .source-meta { font-size:.78rem; color:var(--muted); line-height:1.7; }
  .source-actions { display:flex; gap:8px; margin-top:14px; padding-top:14px; border-top:1px solid var(--border); }
  .s-btn { flex:1; padding:7px; border-radius:8px; border:1.5px solid var(--border); background:white; font-family:'Inter',sans-serif; font-size:.78rem; font-weight:600; color:var(--muted); cursor:pointer; transition:border-color .2s,color .2s; }
  .s-btn:hover { border-color:var(--blue); color:var(--blue); }
  .s-btn.danger:hover { border-color:var(--danger); color:var(--danger); }

  .empty-state { text-align:center; padding:60px 20px; background:white; border:1px solid var(--border); border-radius:14px; }
  .empty-state svg { width:48px; height:48px; stroke:#CBD5E1; fill:none; stroke-width:1.4; margin:0 auto 16px; display:block; }
  .empty-state h3 { font-family:'Sora',sans-serif; font-weight:700; color:var(--navy); margin-bottom:8px; }
  .empty-state p { font-size:.875rem; color:var(--muted); }

  /* Modal */
  .modal-overlay { position:fixed; inset:0; z-index:2000; background:rgba(15,23,42,.5); backdrop-filter:blur(4px); display:flex; align-items:center; justify-content:center; padding:16px; opacity:0; pointer-events:none; transition:opacity .3s; }
  .modal-overlay.open { opacity:1; pointer-events:all; }
  .modal { background:white; border-radius:20px; padding:28px; width:100%; max-width:520px; max-height:90vh; overflow-y:auto; transform:translateY(20px); transition:transform .3s; box-shadow:0 24px 64px rgba(0,0,0,.15); }
  .modal-overlay.open .modal { transform:translateY(0); }
  .modal-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
  .modal-head h3 { font-family:'Sora',sans-serif; font-weight:800; font-size:1.05rem; color:var(--navy); }
  .modal-close { background:none; border:none; cursor:pointer; color:var(--muted); padding:4px; }
  .modal-close svg { width:18px; height:18px; stroke:currentColor; fill:none; stroke-width:2; }
  .form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
  .form-group { margin-bottom:14px; }
  .f-label { display:block; font-size:.67rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); margin-bottom:6px; }
  .f-input,.f-select,.f-textarea { width:100%; padding:10px 13px; border:1.5px solid var(--border); border-radius:9px; font-family:'Inter',sans-serif; font-size:.875rem; color:var(--text); outline:none; transition:border-color .2s,box-shadow .2s; }
  .f-input:focus,.f-select:focus,.f-textarea:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
  .f-textarea { resize:vertical; min-height:70px; }
  .map-picker { height:200px; border-radius:10px; overflow:hidden; border:1.5px solid var(--border); margin-bottom:8px; }
  .map-hint { font-size:.75rem; color:var(--muted); margin-bottom:14px; }
  .modal-submit { width:100%; padding:12px; background:var(--blue); color:white; border:none; border-radius:10px; font-family:'Sora',sans-serif; font-size:.9rem; font-weight:700; cursor:pointer; transition:background .2s; }
  .modal-submit:hover { background:var(--blue-dark); }
  .modal-delete { width:100%; padding:10px; background:none; color:var(--danger); border:1.5px solid var(--danger); border-radius:10px; font-family:'Inter',sans-serif; font-size:.875rem; font-weight:600; cursor:pointer; margin-top:8px; transition:background .2s,color .2s; }
  .modal-delete:hover { background:#FEF2F2; }
</style>
@endpush

@section('content')
<div class="page">
  <div class="page-head">
    <div>
      <h2>Water Sources</h2>
      <p>Manage and monitor all registered water sources</p>
    </div>
    <button class="btn-primary" onclick="openAddModal()">
      <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add Source
    </button>
  </div>

  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
  @endif

  @if($sources->isEmpty())
    <div class="empty-state">
      <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
      <h3>No water sources yet</h3>
      <p>Click "Add Source" to add your first water source to the map.</p>
    </div>
  @else
    <div class="sources-grid">
      @foreach($sources as $source)
        <div class="source-card">
          <div class="source-card-head">
            <div class="source-icon">
              <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
            </div>
            <span class="badge {{ $source->status }}">{{ ucfirst($source->status) }}</span>
          </div>
          <div class="source-name">{{ $source->name }}</div>
          <div class="source-type">{{ $source->type }}</div>
          <div class="source-meta">
            📍 {{ $source->barangay ?? 'N/A' }}<br>
            🌐 {{ $source->latitude }}, {{ $source->longitude }}<br>
            🕐 {{ $source->last_checked_at ? $source->last_checked_at->diffForHumans() : 'Never' }}<br>
            @if($source->notes)
              📝 {{ Str::limit($source->notes, 60) }}
            @endif
          </div>
          <div class="source-actions">
            <button class="s-btn" onclick="openEditModal({{ $source->toJson() }})">Edit</button>
            <button class="s-btn danger" onclick="openDeleteModal({{ $source->id }}, '{{ $source->name }}')">Remove</button>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>

<!-- ADD MODAL -->
<div class="modal-overlay" id="addModal">
  <div class="modal">
    <div class="modal-head">
      <h3>Add Water Source</h3>
      <button class="modal-close" onclick="closeModal('addModal')"><svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
    </div>
    <form method="POST" action="{{ route('admin.water-sources.store') }}">
      @csrf
      <div class="form-group">
        <label class="f-label">Source Name</label>
        <input type="text" name="name" class="f-input" placeholder="e.g. Brgy. San Jose Spring" required/>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label class="f-label">Type</label>
          <select name="type" class="f-select" required>
            <option value="">Select type...</option>
            <option>Spring</option><option>Well</option><option>River</option>
            <option>Reservoir</option><option>Deep Well</option><option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label class="f-label">Status</label>
          <select name="status" class="f-select" required>
            <option value="safe">Safe</option>
            <option value="under_revision">Under Revision</option>
            <option value="ecoli_positive">E. coli Positive</option>
            <option value="coliform_positive">Coliform Positive</option>
            <option value="both_positive">Both Positive</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="f-label">Barangay</label>
        <input type="text" name="barangay" class="f-input" placeholder="e.g. Barangay Poblacion"/>
      </div>
      <div class="form-group">
        <label class="f-label">Pin Location on Map <span style="color:var(--muted);font-weight:400;text-transform:none;letter-spacing:0">(click to set)</span></label>
        <div class="map-picker" id="addMapPicker"></div>
        <p class="map-hint">Click on the map to set the exact coordinates of this water source.</p>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label class="f-label">Latitude</label>
          <input type="text" name="latitude" id="addLat" class="f-input" placeholder="10.1300" required/>
        </div>
        <div class="form-group">
          <label class="f-label">Longitude</label>
          <input type="text" name="longitude" id="addLng" class="f-input" placeholder="124.8460" required/>
        </div>
      </div>
      <div class="form-group">
        <label class="f-label">Notes</label>
        <textarea name="notes" class="f-textarea" placeholder="Additional notes about this source..."></textarea>
      </div>
      <button type="submit" class="modal-submit">Add Water Source</button>
    </form>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-head">
      <h3>Edit Water Source</h3>
      <button class="modal-close" onclick="closeModal('editModal')"><svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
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
          <select name="type" id="editType" class="f-select" required>
            <option>Spring</option><option>Well</option><option>River</option>
            <option>Reservoir</option><option>Deep Well</option><option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label class="f-label">Status</label>
          <select name="status" id="editStatus" class="f-select" required>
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
      <div class="form-group">
        <label class="f-label">Pin Location on Map</label>
        <div class="map-picker" id="editMapPicker"></div>
        <p class="map-hint">Click on the map to update coordinates.</p>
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
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal" style="max-width:380px;text-align:center;">
    <div class="modal-head" style="justify-content:center;border-bottom:none;padding-bottom:0;">
      <h3>Remove Water Source</h3>
    </div>
    <p style="color:var(--muted);font-size:.875rem;margin-bottom:24px;">Are you sure you want to remove <strong id="deleteName"></strong>? This cannot be undone.</p>
    <form method="POST" id="deleteForm">
      @csrf
      @method('DELETE')
      <button type="submit" class="modal-submit" style="background:var(--danger);">Yes, Remove</button>
      <button type="button" class="modal-delete" onclick="closeModal('deleteModal')">Cancel</button>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  var defaultCenter = [10.1300, 124.8460];
  var addMap, addMarker, editMap, editMarker;

  function openAddModal() {
    document.getElementById('addModal').classList.add('open');
    setTimeout(function() {
      if (!addMap) {
        addMap = L.map('addMapPicker').setView(defaultCenter, 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(addMap);
        addMap.on('click', function(e) {
          var lat = e.latlng.lat.toFixed(7);
          var lng = e.latlng.lng.toFixed(7);
          document.getElementById('addLat').value = lat;
          document.getElementById('addLng').value = lng;
          if (addMarker) addMap.removeLayer(addMarker);
          addMarker = L.marker([lat, lng]).addTo(addMap);
        });

        // Try to get user's location
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(function(position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            addMap.setView([lat, lng], 15);
            document.getElementById('addLat').value = lat.toFixed(7);
            document.getElementById('addLng').value = lng.toFixed(7);
            if (addMarker) addMap.removeLayer(addMarker);
            addMarker = L.marker([lat, lng]).addTo(addMap);
          }, function() {
            // Fallback to default if geolocation fails
            addMap.setView(defaultCenter, 14);
          });
        }
      }
      addMap.invalidateSize();
    }, 300);
  }

  function openEditModal(source) {
    document.getElementById('editName').value     = source.name;
    document.getElementById('editType').value     = source.type;
    document.getElementById('editStatus').value   = source.status;
    document.getElementById('editBarangay').value = source.barangay || '';
    document.getElementById('editLat').value      = source.latitude;
    document.getElementById('editLng').value      = source.longitude;
    document.getElementById('editNotes').value    = source.notes || '';
    document.getElementById('editForm').action    = '/admin/water-sources/' + source.id;
    document.getElementById('editModal').classList.add('open');

    setTimeout(function() {
      if (!editMap) {
        editMap = L.map('editMapPicker').setView([source.latitude, source.longitude], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(editMap);
        editMap.on('click', function(e) {
          var lat = e.latlng.lat.toFixed(7);
          var lng = e.latlng.lng.toFixed(7);
          document.getElementById('editLat').value = lat;
          document.getElementById('editLng').value = lng;
          if (editMarker) editMap.removeLayer(editMarker);
          editMarker = L.marker([lat, lng]).addTo(editMap);
        });
      }
      editMap.setView([source.latitude, source.longitude], 15);
      if (editMarker) editMap.removeLayer(editMarker);
      editMarker = L.marker([source.latitude, source.longitude]).addTo(editMap);
      editMap.invalidateSize();
    }, 300);
  }

  function openDeleteModal(id, name) {
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteForm').action = '/admin/water-sources/' + id;
    document.getElementById('deleteModal').classList.add('open');
  }

  function closeModal(id) {
    document.getElementById(id).classList.remove('open');
  }

  document.querySelectorAll('.modal-overlay').forEach(function(el) {
    el.addEventListener('click', function(e) {
      if (e.target === el) el.classList.remove('open');
    });
  });
</script>
@endpush