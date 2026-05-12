@extends('layouts.resident')

@section('title','Alerts')
@section('page-title','System Alerts')

@push('styles')
<style>
.page{padding:32px 28px;}
@media(max-width:640px){.page{padding:20px 16px;}}

.page-head h2{
  font-family:'Sora',sans-serif;
  font-weight:800;
  font-size:1.3rem;
  color:var(--navy);
}

.page-head p{
  font-size:.875rem;
  color:var(--muted);
}

.alerts-list{
  display:flex;
  flex-direction:column;
  gap:12px;
  margin-top:20px;
}

.alert-card{
  background:white;
  border:1px solid var(--border);
  border-radius:14px;
  padding:18px 20px;
  display:flex;
  gap:16px;
}

.alert-icon{
  width:44px;
  height:44px;
  border-radius:12px;
  display:flex;
  align-items:center;
  justify-content:center;
}

.alert-icon svg{
  width:22px;
  height:22px;
  stroke-width:1.8;
  fill:none;
}

.alert-icon.critical{background:#FEF2F2;}
.alert-icon.critical svg{stroke:var(--danger);}

.alert-icon.warning{background:#FEF9C3;}
.alert-icon.warning svg{stroke:var(--risk);}

.alert-icon.info{background:var(--blue-light);}
.alert-icon.info svg{stroke:var(--blue);}

.alert-title{
  font-family:'Sora',sans-serif;
  font-weight:700;
  color:var(--navy);
  font-size:.92rem;
}

.alert-desc{
  font-size:.82rem;
  color:var(--muted);
  margin-top:4px;
}

.alert-meta{
  font-size:.72rem;
  color:#94A3B8;
  margin-top:6px;
}

.badge{
  display:inline-block;
  padding:3px 9px;
  border-radius:999px;
  font-size:.68rem;
  font-weight:700;
  margin-left:6px;
}

.badge.active{background:var(--blue-light);color:var(--blue);}
.badge.resolved{background:#F0FDF4;color:#16A34A;}
.badge.dismissed{background:#F1F5F9;color:#64748B;}

.empty{
  text-align:center;
  padding:60px;
  color:var(--muted);
}
</style>
@endpush

@section('content')
<div class="page">

  <div class="page-head">
    <h2>System Alerts</h2>
    <p>Updates from the WaterWatch system</p>
  </div>

  @if($alerts->isEmpty())
    <div class="empty">No alerts available.</div>
  @else
    <div class="alerts-list">
      @foreach($alerts as $alert)
        <div class="alert-card">

          <div class="alert-icon {{ $alert->type }}">
            @if($alert->type === 'critical')
              <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            @elseif($alert->type === 'warning')
              <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/></svg>
            @else
              <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
            @endif
          </div>

          <div>
            <div class="alert-title">
              {{ $alert->title }}

              <span class="badge {{ $alert->status }}">
                {{ ucfirst($alert->status) }}
              </span>
            </div>

            <div class="alert-desc">
              {{ $alert->description }}
            </div>

            <div class="alert-meta">
              {{ $alert->created_at->format('M d, Y h:i A') }}
              @if($alert->creator)
                · By {{ $alert->creator->name }}
              @endif
            </div>
          </div>

        </div>
      @endforeach
    </div>
  @endif

</div>
@endsection