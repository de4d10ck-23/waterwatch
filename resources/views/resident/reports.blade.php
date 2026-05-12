@extends('layouts.resident')

@section('title', 'Submit Report — WaterWatch')
@section('page-title', 'Report a Concern')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
  .report-page { flex:1; overflow-y:auto; padding:28px; background:var(--bg); }
  @media(max-width:640px){ .report-page{ padding:16px; } }

  .report-grid {
    display:grid; grid-template-columns:1fr 1fr; gap:20px; max-width:1000px; margin:0 auto;
  }
  @media(max-width:800px){ .report-grid{ grid-template-columns:1fr; } }

  .card { background:white; border:1px solid var(--border); border-radius:16px; padding:24px; }
  .card-title { font-family:'Sora',sans-serif; font-weight:700; font-size:.95rem; color:var(--navy); margin-bottom:18px; padding-bottom:12px; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:8px; }
  .card-title svg { width:16px; height:16px; stroke:var(--blue); fill:none; stroke-width:2; }

  .form-group { margin-bottom:16px; }
  .f-label { display:block; font-size:.67rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); margin-bottom:7px; }
  .f-input,.f-select,.f-textarea {
    width:100%; padding:11px 14px;
    border:1.5px solid var(--border); border-radius:10px;
    font-family:'Inter',sans-serif; font-size:.875rem; color:var(--text);
    outline:none; transition:border-color .2s,box-shadow .2s; background:white;
  }
  .f-input:focus,.f-select:focus,.f-textarea:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
  .f-textarea { resize:vertical; min-height:100px; }

  /* Concern type cards */
  .concern-cards { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
  .concern-card {
    border:1.5px solid var(--border); border-radius:12px; padding:16px 12px;
    cursor:pointer; text-align:center; transition:border-color .2s, background .2s;
    position:relative;
  }
  .concern-card:hover { border-color:#BFDBFE; background:var(--blue-light); }
  .concern-card.selected { border-color:var(--blue); background:var(--blue-light); }
  .concern-card input[type="radio"] { position:absolute; opacity:0; }
  .concern-icon { width:40px; height:40px; border-radius:10px; background:var(--bg); display:flex; align-items:center; justify-content:center; margin:0 auto 10px; transition:background .2s; }
  .concern-card.selected .concern-icon { background:var(--blue); }
  .concern-icon svg { width:20px; height:20px; stroke:var(--muted); fill:none; stroke-width:1.8; transition:stroke .2s; }
  .concern-card.selected .concern-icon svg { stroke:white; }
  .concern-name { font-family:'Sora',sans-serif; font-weight:700; font-size:.82rem; color:var(--navy); margin-bottom:4px; }
  .concern-desc { font-size:.72rem; color:var(--muted); line-height:1.4; }
  .concern-card.selected .concern-name { color:var(--blue); }

  /* Map picker */
  .map-picker { height:220px; border-radius:10px; overflow:hidden; border:1.5px solid var(--border); margin-bottom:8px; }
  .map-hint { font-size:.75rem; color:var(--muted); margin-bottom:12px; display:flex; align-items:center; gap:5px; }
  .map-hint svg { width:13px; height:13px; stroke:var(--blue); fill:none; stroke-width:2; flex-shrink:0; }
  .coords-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
  .coords-badge {
    padding:9px 12px; background:var(--bg); border-radius:8px;
    font-size:.78rem; color:var(--muted); font-family:'Inter',sans-serif;
    border:1px solid var(--border);
  }
  .coords-badge span { display:block; font-size:.62rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:var(--muted); margin-bottom:2px; }
  .coords-badge strong { color:var(--navy); font-size:.82rem; }

  /* Photo upload */
  .photo-upload {
    border:2px dashed var(--border); border-radius:12px; padding:24px;
    text-align:center; cursor:pointer; transition:border-color .2s, background .2s;
    position:relative;
  }
  .photo-upload:hover { border-color:var(--blue); background:var(--blue-light); }
  .photo-upload input[type="file"] { position:absolute; inset:0; opacity:0; cursor:pointer; }
  .photo-upload svg { width:32px; height:32px; stroke:#CBD5E1; fill:none; stroke-width:1.4; margin:0 auto 10px; display:block; }
  .photo-upload p { font-size:.82rem; color:var(--muted); }
  .photo-upload strong { color:var(--blue); }
  .photo-preview { margin-top:12px; display:none; }
  .photo-preview img { width:100%; border-radius:8px; max-height:160px; object-fit:cover; }

  /* Submit area */
  .submit-area { grid-column:span 2; }
  @media(max-width:800px){ .submit-area{ grid-column:span 1; } }

  .alert-success { background:#DCFCE7; border:1px solid #BBF7D0; color:#16A34A; border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:.875rem; font-weight:500; display:flex; align-items:center; gap:8px; }
  .alert-success svg { width:16px; height:16px; stroke:#16A34A; fill:none; stroke-width:2; flex-shrink:0; }
  .alert-error { background:#FEF2F2; border:1px solid #FECACA; color:#DC2626; border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:.875rem; }

  .btn-submit {
    width:100%; padding:14px; background:var(--blue); color:white; border:none;
    border-radius:12px; font-family:'Sora',sans-serif; font-size:1rem; font-weight:700;
    cursor:pointer; transition:background .2s, transform .15s, box-shadow .2s;
    display:flex; align-items:center; justify-content:center; gap:8px;
  }
  .btn-submit svg { width:18px; height:18px; stroke:white; fill:none; stroke-width:2; }
  .btn-submit:hover { background:var(--blue-dark); transform:translateY(-1px); box-shadow:0 8px 20px rgba(37,99,235,.3); }
  .btn-cancel {
    width:100%; padding:12px; background:none; color:var(--muted);
    border:1.5px solid var(--border); border-radius:12px;
    font-family:'Inter',sans-serif; font-size:.9rem; font-weight:600;
    cursor:pointer; margin-top:10px; transition:border-color .2s, color .2s;
    text-decoration:none; display:block; text-align:center;
  }
  .btn-cancel:hover { border-color:var(--navy); color:var(--navy); }

  /* Leaflet popup */
  .leaflet-popup-content-wrapper { border-radius:10px !important; }
  .leaflet-popup-content { margin:10px 14px !important; font-size:.82rem; font-family:'Inter',sans-serif; color:var(--navy); font-weight:600; }
</style>
@endpush

@section('content')
<div class="report-page">

  @if(session('success'))
    <div class="alert-success" style="max-width:1000px;margin:0 auto 20px;">
      <svg viewBox="0 0 24 24"><polyline points="20,6 9,17 4,12"/></svg>
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="alert-error" style="max-width:1000px;margin:0 auto 20px;">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('resident.reports.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="report-grid">

      <!-- LEFT COLUMN -->
      <div>

        <!-- Water Source Type -->
        <div class="card" style="margin-bottom:20px;">
          <div class="card-title">
            <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
            Water Source Type
          </div>
          <div class="form-group">
            <label class="f-label">What type of water source is this?</label>
            <select name="source_type" class="f-select" required>
              <option value="">Select a type...</option>
              <option value="Spring" {{ old('source_type') == 'Spring' ? 'selected' : '' }}>Spring</option>
              <option value="Well" {{ old('source_type') == 'Well' ? 'selected' : '' }}>Well</option>
              <option value="River" {{ old('source_type') == 'River' ? 'selected' : '' }}>River</option>
              <option value="Reservoir" {{ old('source_type') == 'Reservoir' ? 'selected' : '' }}>Reservoir</option>
              <option value="Deep Well" {{ old('source_type') == 'Deep Well' ? 'selected' : '' }}>Deep Well</option>
              <option value="Other" {{ old('source_type') == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
          </div>
        </div>

        <!-- Concern Type -->
        <div class="card" style="margin-bottom:20px;">
          <div class="card-title">
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Concern Type
          </div>
          <p style="font-size:.82rem;color:var(--muted);margin-bottom:14px;">Select the type of contamination concern you are reporting.</p>
          <div class="concern-cards">
            <label class="concern-card {{ old('concern_type') == 'Unusual odor or taste' ? 'selected' : '' }}" id="card-odor">
              <input type="radio" name="concern_type" value="Unusual odor or taste" {{ old('concern_type') == 'Unusual odor or taste' ? 'checked' : '' }} required onchange="selectConcern('card-odor')"/>
              <div class="concern-icon">
                <svg viewBox="0 0 24 24"><path d="M12 2s5 2 5 8-5 12-5 12-5-7-5-12 5-8 5-8z"/></svg>
              </div>
              <div class="concern-name">Unusual odor or taste</div>
              <div class="concern-desc">Water smells or tastes abnormal, suggesting a safety concern.</div>
            </label>
            <label class="concern-card {{ old('concern_type') == 'Discoloration or debris' ? 'selected' : '' }}" id="card-discoloration">
              <input type="radio" name="concern_type" value="Discoloration or debris" {{ old('concern_type') == 'Discoloration or debris' ? 'checked' : '' }} onchange="selectConcern('card-discoloration')"/>
              <div class="concern-icon">
                <svg viewBox="0 0 24 24"><path d="M4 4h16v16H4z"/></svg>
              </div>
              <div class="concern-name">Discoloration or debris</div>
              <div class="concern-desc">Water appears cloudy, colored, or contains visible particles.</div>
            </label>
          </div>
        </div>

        <!-- Description -->
        <div class="card">
          <div class="card-title">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
            Description
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="f-label">Describe the issue in detail</label>
            <textarea name="description" class="f-textarea" placeholder="e.g. The water from this well has an unusual smell and appears discolored. Residents nearby have reported stomach issues...">{{ old('description') }}</textarea>
          </div>
        </div>

      </div>

      <!-- RIGHT COLUMN -->
      <div>

        <!-- Map Pinpoint -->
        <div class="card" style="margin-bottom:20px;">
          <div class="card-title">
            <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Pin the Location
          </div>
          <div class="map-picker" id="reportMap"></div>
          <p class="map-hint">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Click on the map to mark the exact location of the concern.
          </p>
          <div class="coords-row">
            <div class="coords-badge">
              <span>Latitude</span>
              <strong id="latDisplay">Not set</strong>
            </div>
            <div class="coords-badge">
              <span>Longitude</span>
              <strong id="lngDisplay">Not set</strong>
            </div>
          </div>
          <input type="hidden" name="pinned_lat" id="pinnedLat" value="{{ old('pinned_lat') }}"/>
          <input type="hidden" name="pinned_lng" id="pinnedLng" value="{{ old('pinned_lng') }}"/>
        </div>

        <!-- Photo Upload -->
        <div class="card">
          <div class="card-title">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
            Upload Photo
          </div>
          <div class="photo-upload" id="photoUpload">
            <input type="file" name="photo" id="photoInput" accept="image/jpg,image/jpeg,image/png" onchange="previewPhoto(this)"/>
            <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17,8 12,3 7,8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <p><strong>Click to upload</strong> or drag and drop</p>
            <p style="font-size:.72rem;margin-top:4px;">JPG, JPEG, PNG — max 5MB</p>
          </div>
          <div class="photo-preview" id="photoPreview">
            <img id="photoImg" src="" alt="Preview"/>
            <button type="button" onclick="clearPhoto()" style="margin-top:8px;background:none;border:none;color:var(--danger);font-size:.78rem;font-weight:600;cursor:pointer;">✕ Remove photo</button>
          </div>
        </div>

      </div>

      <!-- SUBMIT AREA -->
      <div class="submit-area">
        <div class="card">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
              <div style="font-family:'Sora',sans-serif;font-weight:700;font-size:.95rem;color:var(--navy);margin-bottom:4px;">Ready to submit?</div>
              <div style="font-size:.82rem;color:var(--muted);">Your report will be reviewed by an administrator. You will be notified of the outcome.</div>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
              <a href="{{ route('resident.dashboard') }}" class="btn-cancel" style="width:auto;padding:11px 20px;margin:0;">Cancel</a>
              <button type="submit" class="btn-submit" style="width:auto;padding:11px 24px;">
                <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22,2 15,22 11,13 2,9"/></svg>
                Submit Report
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  // ── MAP PICKER ──
  var reportMap = L.map('reportMap').setView([10.1300, 124.8460], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(reportMap);

  var pinMarker = null;

  // Try to center on user location
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
      reportMap.setView([pos.coords.latitude, pos.coords.longitude], 15);
    });
  }

  reportMap.on('click', function(e) {
    var lat = e.latlng.lat.toFixed(7);
    var lng = e.latlng.lng.toFixed(7);

    // Update hidden inputs
    document.getElementById('pinnedLat').value = lat;
    document.getElementById('pinnedLng').value = lng;

    // Update display
    document.getElementById('latDisplay').textContent = lat;
    document.getElementById('lngDisplay').textContent = lng;

    // Move/add marker
    if (pinMarker) {
      pinMarker.setLatLng([lat, lng]);
    } else {
      pinMarker = L.marker([lat, lng], {
        icon: L.divIcon({
          html: '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="38" viewBox="0 0 28 38"><path d="M14 0C6.268 0 0 6.268 0 14c0 10.5 14 24 14 24S28 24.5 28 14C28 6.268 21.732 0 14 0z" fill="#2563EB" opacity=".9"/><circle cx="14" cy="14" r="5.5" fill="white" opacity=".9"/></svg>',
          className:'', iconSize:[28,38], iconAnchor:[14,38], popupAnchor:[0,-40]
        })
      }).addTo(reportMap).bindPopup('📍 Concern location').openPopup();
    }
  });

  // Restore pin if old values exist
  var oldLat = '{{ old("pinned_lat") }}';
  var oldLng = '{{ old("pinned_lng") }}';
  if (oldLat && oldLng) {
    document.getElementById('latDisplay').textContent = oldLat;
    document.getElementById('lngDisplay').textContent = oldLng;
    pinMarker = L.marker([oldLat, oldLng]).addTo(reportMap);
    reportMap.setView([oldLat, oldLng], 15);
  }

  // ── CONCERN CARDS ──
  function selectConcern(cardId) {
    document.querySelectorAll('.concern-card').forEach(function(c){ c.classList.remove('selected'); });
    document.getElementById(cardId).classList.add('selected');
  }

  // ── PHOTO UPLOAD ──
  function previewPhoto(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('photoImg').src = e.target.result;
        document.getElementById('photoPreview').style.display = 'block';
        document.getElementById('photoUpload').style.borderColor = 'var(--blue)';
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  function clearPhoto() {
    document.getElementById('photoInput').value = '';
    document.getElementById('photoPreview').style.display = 'none';
    document.getElementById('photoUpload').style.borderColor = 'var(--border)';
  }
</script>
@endpush