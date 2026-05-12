@extends('layouts.resident')

@section('title', 'Water Sources — WaterWatch')
@section('page-title', 'Water Sources')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
  .sources-page { flex:1; padding:28px; overflow-y:auto; background:var(--bg); }
  @media(max-width:640px){ .sources-page{ padding:16px; } }

  .sources-grid {
    display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:20px; max-width:1400px; margin:0 auto;
  }

  .source-card {
    background:white; border:1.5px solid var(--border); border-radius:14px; overflow:hidden;
    transition:border-color .2s, box-shadow .2s, transform .15s;
  }
  .source-card:hover { border-color:var(--blue); box-shadow:0 8px 24px rgba(37,99,235,.12); transform:translateY(-2px); }

  .source-header {
    padding:18px; border-bottom:1px solid var(--border); background:var(--blue-light);
  }
  .source-name { font-family:'Sora',sans-serif; font-weight:700; font-size:1rem; color:var(--navy); margin-bottom:6px; }
  .source-type { font-size:.78rem; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; font-weight:600; }

  .source-body { padding:18px; }
  
  .info-row {
    display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; padding-bottom:12px; border-bottom:1px solid var(--border);
  }
  .info-row:last-child { border-bottom:none; margin-bottom:0; padding-bottom:0; }
  .info-label { font-size:.75rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:var(--muted); }
  .info-value { font-size:.875rem; color:var(--navy); font-weight:600; }

  .status-badge {
    display:inline-flex; align-items:center; gap:6px; padding:5px 10px; border-radius:999px;
    font-size:.72rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase;
  }
  .status-badge .dot { width:8px; height:8px; border-radius:50%; }
  .status-badge.safe { background:#DCFCE7; color:#16A34A; }
  .status-badge.safe .dot { background:#16A34A; }
  .status-badge.under_revision, .status-badge.risk { background:#FEF9C3; color:#CA8A04; }
  .status-badge.under_revision .dot, .status-badge.risk .dot { background:#CA8A04; }
  .status-badge.ecoli_positive { background:#FECDD3; color:#BE123C; }
  .status-badge.ecoli_positive .dot { background:#BE123C; }
  .status-badge.coliform_positive { background:#E0E7FF; color:#4338CA; }
  .status-badge.coliform_positive .dot { background:#4338CA; }
  .status-badge.both_positive { background:#E9D5FF; color:#7C3AED; }
  .status-badge.both_positive .dot { background:#7C3AED; }
  .status-badge.contaminated { background:#FEE2E2; color:#DC2626; }
  .status-badge.contaminated .dot { background:#DC2626; }

  .source-map {
    width:100%; height:200px; border-radius:10px; margin-bottom:12px; border:1px solid var(--border);
  }

  .map-link {
    width:100%; padding:9px; background:var(--blue-light); color:var(--blue); border:1px solid #BFDBFE; border-radius:9px;
    font-family:'Inter',sans-serif; font-size:.82rem; font-weight:600; cursor:pointer;
    transition:background .2s, color .2s; text-align:center; text-decoration:none; display:block;
  }
  .map-link:hover { background:var(--blue); color:white; border-color:var(--blue); }

  .notes-section {
    background:var(--bg); border:1px solid var(--border); border-radius:10px; padding:12px;
    margin-top:12px; font-size:.82rem; color:var(--text); line-height:1.5;
  }

  .last-checked {
    font-size:.72rem; color:var(--muted); margin-top:12px; text-align:center;
  }

  /* Filter bar */
  .filter-bar {
    background:white; border:1px solid var(--border); border-radius:14px;
    padding:18px 20px; margin-bottom:24px;
    display:flex; align-items:flex-end; gap:16px; flex-wrap:wrap;
    max-width:1400px; margin-left:auto; margin-right:auto;
  }
  .filter-group { display:flex; flex-direction:column; gap:6px; }
  .filter-label { font-size:.67rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); }
  .filter-input, .filter-select {
    padding:9px 13px; border:1.5px solid var(--border); border-radius:9px;
    font-family:'Inter',sans-serif; font-size:.875rem; color:var(--text);
    outline:none; transition:border-color .2s; background:white;
  }
  .filter-input:focus, .filter-select:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
  .btn-filter {
    padding:9px 20px; background:var(--blue); color:white; border:none;
    border-radius:9px; font-family:'Sora',sans-serif; font-size:.82rem; font-weight:700;
    cursor:pointer; transition:background .2s, transform .15s;
  }
  .btn-filter:hover { background:var(--blue-dark); transform:translateY(-1px); }

  .empty-state { padding:48px; text-align:center; }
  .empty-state svg { width:48px; height:48px; stroke:#CBD5E1; fill:none; stroke-width:1.4; margin:0 auto 16px; display:block; }
  .empty-state h4 { font-family:'Sora',sans-serif; font-weight:700; color:var(--navy); margin-bottom:6px; }
  .empty-state p { font-size:.875rem; color:var(--muted); }
</style>
@endpush

@section('content')
<div class="sources-page">

  <!-- Filter Bar -->
  <div class="filter-bar">
    <div class="filter-group">
      <label class="filter-label">Search</label>
      <input type="text" class="filter-input" id="searchInput" placeholder="Source name or barangay..." style="min-width:200px;"/>
    </div>
    <div class="filter-group">
      <label class="filter-label">Type</label>
      <select class="filter-select" id="typeFilter">
        <option value="all">All Types</option>
        <option value="Spring">Spring</option>
        <option value="Well">Well</option>
        <option value="River">River</option>
        <option value="Reservoir">Reservoir</option>
        <option value="Deep Well">Deep Well</option>
      </select>
    </div>
    <div class="filter-group">
      <label class="filter-label">Status</label>
      <select class="filter-select" id="statusFilter">
        <option value="all">All Statuses</option>
        <option value="safe">Safe</option>
        <option value="under_revision">Under Revision</option>
        <option value="ecoli_positive">E. coli Positive</option>
        <option value="coliform_positive">Coliform Positive</option>
        <option value="both_positive">Both Positive</option>
        <option value="contaminated">Contaminated</option>
        <option value="risk">Legacy At Risk</option>
      </select>
    </div>
    <button class="btn-filter" onclick="applyFilter()">Filter</button>
    <button class="btn-filter" onclick="resetFilter()" style="background:var(--muted);">Reset</button>
  </div>

  <!-- Sources Grid -->
  <div class="sources-grid" id="sourcesGrid">
    @if($sources->count() > 0)
      @foreach($sources as $source)
        <div class="source-card" data-type="{{ $source->type }}" data-status="{{ $source->status }}" data-name="{{ strtolower($source->name) }}" data-barangay="{{ strtolower($source->barangay) }}">
          <div class="source-header">
            <div class="source-name">{{ $source->name }}</div>
            <div class="source-type">{{ $source->type }}</div>
          </div>
          <div class="source-body">
            <div class="info-row">
              <span class="info-label">Status</span>
              <span class="status-badge {{ $source->status }}">
                <span class="dot"></span>{{ ucfirst($source->status) }}
              </span>
            </div>
            <div class="info-row">
              <span class="info-label">Location</span>
              <span class="info-value">{{ $source->barangay }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Coordinates</span>
              <span class="info-value">{{ number_format($source->latitude, 4) }}, {{ number_format($source->longitude, 4) }}</span>
            </div>
            @if($source->last_checked_at)
              <div class="last-checked">
                Last checked: {{ $source->last_checked_at->format('M d, Y \a\t h:i A') }}
              </div>
            @endif
            @if($source->notes)
              <div class="notes-section">
                <strong style="color:var(--navy);">Notes:</strong><br>
                {{ $source->notes }}
              </div>
            @endif
            <a href="{{ route('resident.dashboard') }}" class="map-link">View on Map</a>
          </div>
        </div>
      @endforeach
    @else
      <div class="empty-state" style="grid-column:1/-1;">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
        <h4>No water sources available</h4>
        <p>Water sources will appear here once they are registered in the system.</p>
      </div>
    @endif
  </div>

</div>
@endsection

@push('scripts')
<script>
  function applyFilter() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const type = document.getElementById('typeFilter').value;
    const status = document.getElementById('statusFilter').value;

    document.querySelectorAll('.source-card').forEach(card => {
      const matchSearch = search === '' || 
        card.dataset.name.includes(search) || 
        card.dataset.barangay.includes(search);
      const matchType = type === 'all' || card.dataset.type === type;
      const matchStatus = status === 'all' || card.dataset.status === status;

      card.style.display = matchSearch && matchType && matchStatus ? '' : 'none';
    });
  }

  function resetFilter() {
    document.getElementById('searchInput').value = '';
    document.getElementById('typeFilter').value = 'all';
    document.getElementById('statusFilter').value = 'all';
    document.querySelectorAll('.source-card').forEach(card => card.style.display = '');
  }

  // Filter on input
  document.getElementById('searchInput').addEventListener('input', applyFilter);
  document.getElementById('typeFilter').addEventListener('change', applyFilter);
  document.getElementById('statusFilter').addEventListener('change', applyFilter);
</script>
@endpush
