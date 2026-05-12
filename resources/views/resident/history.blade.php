@extends('layouts.resident')

@section('title', 'Water History — WaterWatch')
@section('page-title', 'Water Source History')

@push('styles')
<style>
  .history-page { flex:1; padding:28px; overflow-y:auto; }

  /* ── FILTER BAR ── */
  .filter-bar {
    background:white; border:1px solid var(--border); border-radius:14px;
    padding:18px 20px; margin-bottom:24px;
    display:flex; align-items:flex-end; gap:16px; flex-wrap:wrap;
  }
  .filter-group { display:flex; flex-direction:column; gap:6px; }
  .filter-label { font-size:.67rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); }
  .filter-input, .filter-select {
    padding:9px 13px; border:1.5px solid var(--border); border-radius:9px;
    font-family:'Inter',sans-serif; font-size:.875rem; color:var(--text);
    outline:none; transition:border-color .2s, box-shadow .2s;
    background:white;
  }
  .filter-input:focus, .filter-select:focus {
    border-color:var(--blue); box-shadow:0 0 0 3px rgba(37,99,235,.1);
  }
  .btn-filter {
    padding:9px 20px; background:var(--blue); color:white; border:none;
    border-radius:9px; font-family:'Sora',sans-serif; font-size:.82rem; font-weight:700;
    cursor:pointer; transition:background .2s, transform .15s;
    align-self:flex-end;
  }
  .btn-filter:hover { background:var(--blue-dark); transform:translateY(-1px); }
  .btn-reset {
    padding:9px 16px; background:none; color:var(--muted);
    border:1.5px solid var(--border); border-radius:9px;
    font-family:'Inter',sans-serif; font-size:.82rem; font-weight:600;
    cursor:pointer; transition:border-color .2s, color .2s;
    align-self:flex-end;
  }
  .btn-reset:hover { border-color:var(--navy); color:var(--navy); }

  /* ── SUMMARY CARDS ── */
  .summary-cards {
    display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:24px;
  }
  .summary-card {
    background:white; border:1px solid var(--border); border-radius:12px;
    padding:16px 18px;
  }
  .summary-card-label { font-size:.67rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); margin-bottom:8px; }
  .summary-card-val { font-family:'Sora',sans-serif; font-size:1.6rem; font-weight:800; color:var(--navy); }
  .summary-card-val.safe { color:var(--safe); }
  .summary-card-val.risk { color:var(--risk); }
  .summary-card-val.danger { color:var(--danger); }

  /* ── TABLE ── */
  .table-wrap {
    background:white; border:1px solid var(--border); border-radius:14px; overflow:hidden;
  }
  .table-header {
    padding:16px 20px; border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
  }
  .table-header h3 { font-family:'Sora',sans-serif; font-weight:700; font-size:.95rem; color:var(--navy); }
  .table-header span { font-size:.8rem; color:var(--muted); }

  table { width:100%; border-collapse:collapse; }
  thead tr { background:var(--bg); }
  thead th {
    padding:11px 18px; text-align:left;
    font-size:.68rem; font-weight:700; letter-spacing:.07em;
    text-transform:uppercase; color:var(--muted);
    border-bottom:1px solid var(--border);
  }
  tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:#FAFBFF; }
  tbody td { padding:13px 18px; font-size:.875rem; color:var(--text); }
  td.source-name { font-weight:600; color:var(--navy); }
  td.date-col { color:var(--muted); font-size:.82rem; }
  td.type-col { color:var(--muted); font-size:.82rem; }

  .status-pill {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 10px; border-radius:999px;
    font-size:.72rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase;
  }
  .status-pill .dot { width:6px; height:6px; border-radius:50%; }
  .status-pill.safe { background:#DCFCE7; color:#16A34A; }
  .status-pill.safe .dot { background:#16A34A; }
  .status-pill.risk { background:#FEF9C3; color:#CA8A04; }
  .status-pill.risk .dot { background:#CA8A04; }
  .status-pill.contaminated { background:#FEE2E2; color:#DC2626; }
  .status-pill.contaminated .dot { background:#DC2626; }

  .change-arrow {
    display:inline-flex; align-items:center; gap:6px;
    font-size:.82rem; color:var(--muted);
  }
  .change-arrow svg { width:14px; height:14px; stroke:var(--muted); fill:none; stroke-width:2; }

  .notes-col { font-size:.8rem; color:var(--muted); max-width:220px; }

  /* Date range label */
  .date-range-label {
    background:var(--blue-light); border:1px solid #BFDBFE;
    border-radius:8px; padding:8px 14px; margin-bottom:18px;
    font-size:.82rem; font-weight:600; color:var(--blue);
    display:inline-flex; align-items:center; gap:6px;
  }
  .date-range-label svg { width:14px; height:14px; stroke:var(--blue); fill:none; stroke-width:2; }

  /* Empty state */
  .empty-state { padding:48px; text-align:center; }
  .empty-state svg { width:48px; height:48px; stroke:#CBD5E1; fill:none; stroke-width:1.4; margin:0 auto 16px; display:block; }
  .empty-state h4 { font-family:'Sora',sans-serif; font-weight:700; color:var(--navy); margin-bottom:6px; }
  .empty-state p { font-size:.875rem; color:var(--muted); }

  @media(max-width:900px) { .summary-cards{grid-template-columns:repeat(2,1fr);} }
</style>
@endpush

@section('topbar-actions')
<a href="{{ route('resident.report.create') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:.82rem;font-weight:600;color:white;background:var(--blue);text-decoration:none;padding:8px 14px;border-radius:8px;transition:background .2s;">
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
  New Report
</a>
@endsection

@section('content')
<div class="history-page">

  <!-- Filter Bar -->
  <div class="filter-bar">
    <div class="filter-group">
      <label class="filter-label">Start Date</label>
      <input type="date" class="filter-input" id="startDate"/>
    </div>
    <div class="filter-group">
      <label class="filter-label">Concern Type</label>
      <select class="filter-select" id="concernFilter">
        <option value="all">All Types</option>
        <option value="Unusual odor or taste">Unusual odor or taste</option>
        <option value="Discoloration or debris">Discoloration or debris</option>
      </select>
    </div>
    <div class="filter-group">
      <label class="filter-label">Status</label>
      <select class="filter-select" id="statusFilter">
        <option value="all">All Statuses</option>
        <option value="pending">Pending</option>
        <option value="verified">Verified</option>
        <option value="dismissed">Dismissed</option>
      </select>
    </div>
    <button class="btn-filter" onclick="applyFilter()">Apply Filter</button>
    <button class="btn-reset" onclick="resetFilter()">Reset</button>
  </div>

  <!-- Date Range Label -->
  <div class="date-range-label" id="dateRangeLabel" style="display:none;">
    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    <span id="dateRangeText"></span>
  </div>

  <!-- Summary Cards -->
  <div class="summary-cards">
    <div class="summary-card">
      <div class="summary-card-label">Total Reports</div>
      <div class="summary-card-val" id="totalCount">0</div>
    </div>
    <div class="summary-card">
      <div class="summary-card-label">Pending</div>
      <div class="summary-card-val" id="pendingCount">0</div>
    </div>
    <div class="summary-card">
      <div class="summary-card-label">Verified</div>
      <div class="summary-card-val safe" id="verifiedCount">0</div>
    </div>
    <div class="summary-card">
      <div class="summary-card-label">Dismissed</div>
      <div class="summary-card-val risk" id="dismissedCount">0</div>
    </div>
  </div>

  <!-- Table -->
  <div class="table-wrap">
    <div class="table-header">
      <h3>My Reports</h3>
      <span id="tableSubtitle">Showing all records</span>
    </div>
    <table>
      <thead>
        <tr>
          <th>Date & Time</th>
          <th>Water Source Type</th>
          <th>Concern Type</th>
          <th>Description</th>
          <th>Status</th>
          <th>Location</th>
        </tr>
      </thead>
      <tbody id="historyTableBody">
      </tbody>
    </table>
    <div class="empty-state" id="emptyState" style="display:none;">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
      <h4>No reports found</h4>
      <p>You haven't submitted any reports yet. <a href="{{ route('resident.report.create') }}" style="color:var(--blue);font-weight:600;">Report a concern</a></p>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
  const reportsData = {!! json_encode($reports->map(function($r) {
    return [
      'id' => $r->id,
      'date' => $r->created_at ? $r->created_at->format('Y-m-d H:i') : '',
      'source_type' => $r->source_type ?? '',
      'concern_type' => $r->concern_type ?? '',
      'description' => $r->description ?? '',
      'status' => $r->status ?? 'pending',
      'pinned_lat' => floatval($r->pinned_lat ?? 0),
      'pinned_lng' => floatval($r->pinned_lng ?? 0),
    ];
  })) !!};

  const statusLabels = { pending:'Pending', verified:'Verified', dismissed:'Dismissed' };
  const statusColors = { pending:'#FEF9C3', verified:'#DCFCE7', dismissed:'#FEE2E2' };

  function statusPill(s) {
    const colors = { pending:'#CA8A04', verified:'#16A34A', dismissed:'#DC2626' };
    return `<span class="status-pill ${s}" style="background:${statusColors[s]};color:${colors[s]};"><span class="dot"></span>${statusLabels[s]}</span>`;
  }

  function renderTable(data, subtitle) {
    const tbody = document.getElementById('historyTableBody');
    const empty = document.getElementById('emptyState');
    tbody.innerHTML = '';

    document.getElementById('tableSubtitle').textContent = subtitle || `Showing ${data.length} report${data.length!==1?'s':''}`;
    document.getElementById('totalCount').textContent = data.length;
    document.getElementById('pendingCount').textContent = data.filter(d=>d.status==='pending').length;
    document.getElementById('verifiedCount').textContent = data.filter(d=>d.status==='verified').length;
    document.getElementById('dismissedCount').textContent = data.filter(d=>d.status==='dismissed').length;

    if (data.length === 0) { empty.style.display='block'; return; }
    empty.style.display = 'none';

    data.forEach(row => {
      const tr = document.createElement('tr');
      const coords = row.pinned_lat && row.pinned_lng ? `${row.pinned_lat.toFixed(4)}, ${row.pinned_lng.toFixed(4)}` : 'Not set';
      tr.innerHTML = `
        <td class="date-col">${formatDate(row.date)}</td>
        <td class="source-name">${row.source_type}</td>
        <td class="type-col">${row.concern_type}</td>
        <td class="notes-col">${row.description || '—'}</td>
        <td>${statusPill(row.status)}</td>
        <td class="type-col">${coords}</td>
      `;
      tbody.appendChild(tr);
    });
  }

  function formatDate(str) {
    const d = new Date(str);
    return d.toLocaleDateString('en-PH', { month:'short', day:'numeric', year:'numeric' })
      + ' ' + d.toLocaleTimeString('en-PH', { hour:'2-digit', minute:'2-digit' });
  }

  function addDays(date, days) {
    const d = new Date(date); d.setDate(d.getDate()+days); return d;
  }

  function applyFilter() {
    const startVal  = document.getElementById('startDate').value;
    const concern   = document.getElementById('concernFilter').value;
    const status    = document.getElementById('statusFilter').value;
    const label     = document.getElementById('dateRangeLabel');
    const labelText = document.getElementById('dateRangeText');

    let filtered = [...reportsData];

    if (startVal) {
      const start = new Date(startVal);
      const end   = addDays(start, 6);
      end.setHours(23,59,59);
      filtered = filtered.filter(d => {
        const date = new Date(d.date);
        return date >= start && date <= end;
      });
      const fmt = d => d.toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'});
      labelText.textContent = `Showing: ${fmt(start)} — ${fmt(end)} (7-day window)`;
      label.style.display = 'inline-flex';
    } else {
      label.style.display = 'none';
    }

    if (concern !== 'all') filtered = filtered.filter(d => d.concern_type === concern);
    if (status !== 'all') filtered = filtered.filter(d => d.status === status);

    renderTable(filtered);
  }

  function resetFilter() {
    document.getElementById('startDate').value = '';
    document.getElementById('concernFilter').value = 'all';
    document.getElementById('statusFilter').value = 'all';
    document.getElementById('dateRangeLabel').style.display = 'none';
    renderTable(reportsData);
  }

  // Initial render
  renderTable(reportsData);
</script>
@endpush