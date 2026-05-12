@extends('layouts.admin')
@section('title', 'Dashboard — WaterWatch Admin')

@push('styles')
<style>
  .page { padding:20px 16px; }
  @media(max-width:640px){ .page{ padding:16px 12px; } }

  .page-topbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:12px; }
  .page-greeting h2 { font-family:'Sora',sans-serif; font-weight:800; font-size:1.4rem; color:var(--navy); }
  .page-greeting p { font-size:.875rem; color:var(--muted); margin-top:3px; }
  .topbar-actions { display:flex; align-items:center; gap:12px; }
  .notif-btn { width:40px; height:40px; border-radius:50%; border:1.5px solid var(--border); background:white; display:flex; align-items:center; justify-content:center; cursor:pointer; position:relative; transition:border-color .2s; }
  .notif-btn svg { width:18px; height:18px; stroke:var(--muted); fill:none; stroke-width:1.8; }
  .notif-btn:hover { border-color:var(--blue); }
  .notif-badge { position:absolute; top:-3px; right:-3px; width:16px; height:16px; border-radius:50%; background:var(--danger); border:2px solid white; font-size:.55rem; font-weight:700; color:white; display:flex; align-items:center; justify-content:center; }
  .avatar-btn { width:40px; height:40px; border-radius:50%; background:var(--blue); display:flex; align-items:center; justify-content:center; font-family:'Sora',sans-serif; font-size:.85rem; font-weight:700; color:white; cursor:pointer; border:none; }

  .alert-success { background:#DCFCE7; border:1px solid #BBF7D0; color:#16A34A; border-radius:10px; padding:10px 14px; margin-bottom:16px; font-size:.85rem; font-weight:500; }

  .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:16px; }
  @media(max-width:1100px){ .stats-grid{ grid-template-columns:repeat(2,1fr); } }
  @media(max-width:500px){ .stats-grid{ grid-template-columns:1fr; } }

  .stat-card { background:white; border:1px solid var(--border); border-radius:12px; padding:16px; transition:box-shadow .2s,transform .2s; }
  .stat-card:hover { box-shadow:0 6px 20px rgba(0,0,0,.06); transform:translateY(-1px); }
  .stat-icon { width:36px; height:36px; border-radius:8px; background:var(--bg); display:flex; align-items:center; justify-content:center; margin-bottom:10px; }
  .stat-icon svg { width:18px; height:18px; stroke:var(--muted); fill:none; stroke-width:1.8; }
  .stat-icon.blue { background:var(--blue-light); } .stat-icon.blue svg { stroke:var(--blue); }
  .stat-icon.red  { background:#FEF2F2; }           .stat-icon.red svg  { stroke:var(--danger); }
  .stat-icon.green{ background:#F0FDF4; }            .stat-icon.green svg{ stroke:var(--safe); }
  .stat-icon.yellow{ background:#FEF9C3; }           .stat-icon.yellow svg{ stroke:var(--risk); }
  .stat-label { font-size:.67rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); margin-bottom:5px; }
  .stat-val { font-family:'Sora',sans-serif; font-size:1.6rem; font-weight:800; color:var(--navy); }

  .content-grid { display:grid; grid-template-columns:1fr 280px; gap:16px; }
  @media(max-width:1100px){ .content-grid{ grid-template-columns:1fr; } }

  .chart-card { background:white; border:1px solid var(--border); border-radius:12px; padding:18px; }
  .card-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
  .card-head-left h3 { font-family:'Sora',sans-serif; font-weight:700; font-size:1rem; color:var(--navy); }
  .card-head-left p { font-size:.82rem; color:var(--muted); margin-top:3px; }
  .card-tabs { display:flex; gap:6px; }
  .card-tab { padding:5px 12px; border-radius:6px; border:none; font-family:'Inter',sans-serif; font-size:.76rem; font-weight:600; cursor:pointer; background:var(--bg); color:var(--muted); transition:background .2s,color .2s; }
  .card-tab.active { background:var(--blue); color:white; }

  .activity-card { background:var(--navy); border-radius:12px; padding:18px; color:white; }
  .activity-title { font-family:'Sora',sans-serif; font-weight:700; font-size:.9rem; color:white; margin-bottom:14px; }
  .activity-list { display:flex; flex-direction:column; gap:12px; margin-bottom:16px; }
  .activity-item { display:flex; align-items:flex-start; gap:10px; }
  .activity-dot { width:9px; height:9px; border-radius:50%; flex-shrink:0; margin-top:4px; }
  .activity-dot.blue{background:var(--blue);} .activity-dot.green{background:var(--safe);} .activity-dot.gray{background:#475569;} .activity-dot.yellow{background:var(--risk);}
  .activity-info span:first-child { display:block; font-size:.82rem; font-weight:600; color:white; }
  .activity-info span:last-child { font-size:.72rem; color:#94A3B8; }
  .btn-view-logs { width:100%; padding:10px; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.1); border-radius:10px; font-family:'Sora',sans-serif; font-size:.78rem; font-weight:700; color:white; cursor:pointer; letter-spacing:.06em; text-transform:uppercase; transition:background .2s; text-decoration:none; display:block; text-align:center; }
  .btn-view-logs:hover { background:rgba(255,255,255,.15); }

  .quick-card { background:white; border:1px solid var(--border); border-radius:12px; padding:16px; margin-top:12px; }
  .quick-card h3 { font-family:'Sora',sans-serif; font-weight:700; font-size:.9rem; color:var(--navy); margin-bottom:14px; }
  .quick-actions { display:grid; grid-template-columns:repeat(1,1fr); gap:10px; }
  .quick-btn { padding:12px; border-radius:10px; border:1.5px solid var(--border); background:white; cursor:pointer; font-family:'Inter',sans-serif; font-size:.8rem; font-weight:600; color:var(--text); display:flex; align-items:center; gap:8px; transition:border-color .2s,background .2s,color .2s; text-decoration:none; }
  .quick-btn svg { width:16px; height:16px; stroke:var(--muted); fill:none; stroke-width:1.8; flex-shrink:0; }
  .quick-btn:hover { border-color:var(--blue); background:var(--blue-light); color:var(--blue); }
  .quick-btn:hover svg { stroke:var(--blue); }

  .empty-activity { text-align:center; padding:20px; color:#94A3B8; font-size:.82rem; }
</style>
@endpush

@section('content')
<div class="page">

  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif

  <div class="page-topbar">
    <div class="page-greeting">
      <h2>Hello, {{ Auth::user()->first_name ?? Auth::user()->name }} 👋</h2>
      <p id="datetime">Loading...</p>
    </div>
    <div class="topbar-actions">
      <button class="notif-btn" onclick="location.href=alertsUrl">
        <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
        @if($activeAlerts > 0)
          <span class="notif-badge">{{ $activeAlerts }}</span>
        @endif
      </button>
      <button class="avatar-btn" onclick="location.href=accountUrl">
        {{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}
      </button>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon blue">
        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
      </div>
      <div class="stat-label">Total Residents</div>
      <div class="stat-val">{{ $totalResidents }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">
        <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      </div>
      <div class="stat-label">Active Alerts</div>
      <div class="stat-val">{{ $activeAlerts }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">
        <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
      </div>
      <div class="stat-label">Water Sources</div>
      <div class="stat-val">{{ $totalSources }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon yellow">
        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
      </div>
      <div class="stat-label">Pending Reports</div>
      <div class="stat-val">{{ $pendingReports }}</div>
    </div>
  </div>

  <!-- Content Grid -->
  <div class="content-grid">
    <div>
      <div class="chart-card">
        <div class="card-head">
          <div class="card-head-left">
            <h3>Reports This Week</h3>
            <p>Number of reports submitted per day</p>
          </div>
          <div class="card-tabs">
            <button class="card-tab active" onclick="switchChart('reports',this)">Reports</button>
            <button class="card-tab" onclick="switchChart('sources',this)">Sources</button>
          </div>
        </div>
        <canvas id="utilizationChart" height="200"></canvas>
      </div>
      <div class="quick-card">
        <h3>Quick Actions</h3>
        <div class="quick-actions">
          <a href="{{ route('admin.water-sources') }}" class="quick-btn">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Add Water Source
          </a>

          <a href="{{ route('admin.alerts') }}" class="quick-btn">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
            Send Alert
          </a>
          <a href="{{ route('admin.reports') }}" class="quick-btn">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
            View Reports
          </a>
        </div>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="activity-card">
      <div class="activity-title">Recent Activity</div>
      <div class="activity-list">
        @forelse($recentActivity as $log)
          <div class="activity-item">
            <div class="activity-dot {{ $log->color }}"></div>
            <div class="activity-info">
              <span>{{ $log->event }}</span>
              <span>By {{ $log->performed_by }} &bull; {{ $log->created_at->diffForHumans() }}</span>
            </div>
          </div>
        @empty
          <div class="empty-activity">No activity yet.</div>
        @endforelse
      </div>
      <a href="{{ route('admin.activity') }}" class="btn-view-logs">View All Logs</a>
    </div>
  </div>
</div>
@endsection



@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>

  var alertsUrl = '{{ route("admin.alerts") }}';
  var accountUrl = '{{ route("admin.account") }}';
  // Live clock
  function updateTime() {
    var now = new Date();
    document.getElementById('datetime').textContent = now.toLocaleDateString('en-PH', {
      year:'numeric', month:'long', day:'numeric',
      hour:'2-digit', minute:'2-digit', second:'2-digit'
    });
  }
  updateTime();
  setInterval(updateTime, 1000);

  // Real chart data from DB
var reportsData = {!! json_encode($chartReports) !!};
var chartLabels = {!! json_encode($chartLabels) !!};
var sourcesData = {!! json_encode($chartSources) !!};
var sourcesLabels = {!! json_encode($chartSourceLabels) !!};

  var ctx = document.getElementById('utilizationChart').getContext('2d');
  var chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: chartLabels,
      datasets: [
        {
          label: 'Reports',
          data: reportsData,
          borderColor: '#2563EB',
          backgroundColor: 'rgba(37,99,235,.08)',
          borderWidth: 2.5,
          pointBackgroundColor: '#2563EB',
          pointRadius: 4,
          tension: 0.4,
          fill: true,
        },
        {
          label: 'Baseline',
          data: chartLabels.map(function(){ return Math.max(...reportsData) + 2; }),
          borderColor: 'rgba(203,213,225,.4)',
          backgroundColor: 'rgba(203,213,225,.04)',
          borderWidth: 1,
          pointRadius: 0,
          tension: 0.4,
          fill: true,
        }
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        x: {
          grid: { display: false },
          ticks: { font: { family: 'Inter', size: 11 }, color: '#94A3B8' }
        },
        y: {
          beginAtZero: true,
          grid: { color: 'rgba(226,232,240,.6)' },
          ticks: {
            font: { family: 'Inter', size: 11 },
            color: '#94A3B8',
            stepSize: 1,
            precision: 0
          }
        }
      }
    }
  });

  function switchChart(type, btn) {
    document.querySelectorAll('.card-tab').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');

    if (type === 'reports') {
      chart.data.labels = chartLabels;
      chart.data.datasets[0].data = reportsData;
      chart.data.datasets[0].label = 'Reports';
      chart.data.datasets[1].data = chartLabels.map(function(){ return Math.max(...reportsData) + 2; });
    } else {
      chart.data.labels = sourcesLabels;
      chart.data.datasets[0].data = sourcesData;
      chart.data.datasets[0].label = 'Sources';
      chart.data.datasets[1].data = sourcesLabels.map(function(){ return Math.max(...sourcesData) + 1; });
    }
    chart.update();
  }
</script>
@endpush