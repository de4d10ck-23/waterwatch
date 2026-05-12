@extends('layouts.admin')
@section('title','System Alerts — WaterWatch Admin')
@push('styles')
<style>
.page{padding:32px 28px;}@media(max-width:640px){.page{padding:20px 16px;}}
.page-head{margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
.page-head h2{font-family:'Sora',sans-serif;font-weight:800;font-size:1.3rem;color:var(--navy);}
.page-head p{font-size:.875rem;color:var(--muted);margin-top:2px;}
.btn-primary{padding:9px 18px;background:var(--blue);color:white;border:none;border-radius:9px;font-family:'Sora',sans-serif;font-size:.82rem;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background .2s;}
.btn-primary svg{width:15px;height:15px;stroke:white;fill:none;stroke-width:2;}
.btn-primary:hover{background:var(--blue-dark);}
.alert-success{background:#DCFCE7;border:1px solid #BBF7D0;color:#16A34A;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:.875rem;}
.alert-error{background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:.875rem;}
.alerts-list{display:flex;flex-direction:column;gap:12px;}
.alert-card{background:white;border:1px solid var(--border);border-radius:14px;padding:18px 20px;display:flex;align-items:flex-start;gap:16px;transition:box-shadow .2s;}
.alert-card:hover{box-shadow:0 4px 16px rgba(0,0,0,.06);}
.alert-card.resolved{opacity:.6;}
.alert-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.alert-icon svg{width:22px;height:22px;fill:none;stroke-width:1.8;}
.alert-icon.critical{background:#FEF2F2;}.alert-icon.critical svg{stroke:var(--danger);}
.alert-icon.warning{background:#FEF9C3;}.alert-icon.warning svg{stroke:var(--risk);}
.alert-icon.info{background:var(--blue-light);}.alert-icon.info svg{stroke:var(--blue);}
.alert-body{flex:1;}
.alert-title-row{display:flex;align-items:center;gap:8px;margin-bottom:4px;}
.alert-title{font-family:'Sora',sans-serif;font-weight:700;font-size:.92rem;color:var(--navy);}
.alert-desc{font-size:.82rem;color:var(--muted);line-height:1.5;margin-bottom:6px;}
.alert-meta{font-size:.72rem;color:#94A3B8;}
.badge{display:inline-flex;padding:3px 9px;border-radius:999px;font-size:.68rem;font-weight:700;}
.badge.critical{background:#FEE2E2;color:#DC2626;}
.badge.warning{background:#FEF9C3;color:#CA8A04;}
.badge.info{background:var(--blue-light);color:var(--blue);}
.badge.resolved{background:#F0FDF4;color:#16A34A;}
.badge.dismissed{background:var(--bg);color:var(--muted);}
.alert-actions{display:flex;gap:8px;flex-shrink:0;}
.a-btn{padding:6px 14px;border-radius:8px;border:1.5px solid var(--border);background:white;font-family:'Inter',sans-serif;font-size:.76rem;font-weight:600;color:var(--muted);cursor:pointer;transition:border-color .2s,color .2s;}
.a-btn.resolve{border-color:var(--safe);color:var(--safe);}
.a-btn.dismiss:hover{border-color:var(--danger);color:var(--danger);}
.empty-state{text-align:center;padding:60px 20px;background:white;border:1px solid var(--border);border-radius:14px;}
.empty-state svg{width:48px;height:48px;stroke:#CBD5E1;fill:none;stroke-width:1.4;margin:0 auto 16px;display:block;}
.empty-state h3{font-family:'Sora',sans-serif;font-weight:700;color:var(--navy);margin-bottom:8px;}
/* Modal */
.modal-overlay{position:fixed;inset:0;z-index:2000;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;pointer-events:none;transition:opacity .3s;}
.modal-overlay.open{opacity:1;pointer-events:all;}
.modal{background:white;border-radius:20px;padding:28px;width:100%;max-width:440px;transform:translateY(20px);transition:transform .3s;box-shadow:0 24px 64px rgba(0,0,0,.15);}
.modal-overlay.open .modal{transform:translateY(0);}
.modal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
.modal-head h3{font-family:'Sora',sans-serif;font-weight:800;font-size:1.05rem;color:var(--navy);}
.modal-close{background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;}
.modal-close svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2;}
.form-group{margin-bottom:14px;}
.f-label{display:block;font-size:.67rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:6px;}
.f-input,.f-select,.f-textarea{width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:9px;font-family:'Inter',sans-serif;font-size:.875rem;color:var(--text);outline:none;transition:border-color .2s;}
.f-input:focus,.f-select:focus,.f-textarea:focus{border-color:var(--blue);}
.f-textarea{resize:vertical;min-height:80px;}
.modal-submit{width:100%;padding:12px;background:var(--blue);color:white;border:none;border-radius:10px;font-family:'Sora',sans-serif;font-size:.9rem;font-weight:700;cursor:pointer;transition:background .2s;}
.modal-submit:hover{background:var(--blue-dark);}
</style>
@endpush
@section('content')
<div class="page">
  <div class="page-head">
    <div><h2>System Alerts</h2><p>Monitor and manage active system alerts</p></div>
    <button class="btn-primary" onclick="document.getElementById('sendAlertModal').classList.add('open')">
      <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Send Alert
    </button>
  </div>
  @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert-error">{{ $errors->first() }}</div>@endif

  @if($alerts->isEmpty())
    <div class="empty-state">
      <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
      <h3>No alerts yet</h3>
      <p>Click "Send Alert" to notify residents and staff.</p>
    </div>
  @else
    <div class="alerts-list">
      @foreach($alerts as $alert)
      <div class="alert-card {{ $alert->status !== 'active' ? 'resolved' : '' }}">
        <div class="alert-icon {{ $alert->type }}">
          @if($alert->type === 'critical')
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          @elseif($alert->type === 'warning')
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
          @else
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          @endif
        </div>
        <div class="alert-body">
          <div class="alert-title-row">
            <span class="alert-title">{{ $alert->title }}</span>
            <span class="badge {{ $alert->status === 'active' ? $alert->type : $alert->status }}">{{ ucfirst($alert->status === 'active' ? $alert->type : $alert->status) }}</span>
          </div>
          <div class="alert-desc">{{ $alert->description }}</div>
          <div class="alert-meta">{{ $alert->created_at->format('M d, Y · h:i A') }} · By {{ $alert->creator->name ?? 'System' }}</div>
        </div>
        @if($alert->status === 'active')
        <div class="alert-actions">
          <form method="POST" action="{{ route('admin.alerts.resolve', $alert) }}" style="margin:0;">
            @csrf
            <button type="submit" class="a-btn resolve">Resolve</button>
          </form>
          <form method="POST" action="{{ route('admin.alerts.dismiss', $alert) }}" style="margin:0;">
            @csrf
            <button type="submit" class="a-btn dismiss">Dismiss</button>
          </form>
        </div>
        @endif
      </div>
      @endforeach
    </div>
  @endif
</div>

<!-- SEND ALERT MODAL -->
<div class="modal-overlay" id="sendAlertModal">
  <div class="modal">
    <div class="modal-head">
      <h3>Send System Alert</h3>
      <button class="modal-close" onclick="document.getElementById('sendAlertModal').classList.remove('open')"><svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
    </div>
    <form method="POST" action="{{ route('admin.alerts.store') }}">
      @csrf
      <div class="form-group">
        <label class="f-label">Alert Type</label>
        <select name="type" class="f-select" required>
          <option value="info">Info</option>
          <option value="warning">Warning</option>
          <option value="critical">Critical</option>
        </select>
      </div>
      <div class="form-group">
        <label class="f-label">Title</label>
        <input type="text" name="title" class="f-input" placeholder="e.g. Contamination Detected" required/>
      </div>
      <div class="form-group">
        <label class="f-label">Description</label>
        <textarea name="description" class="f-textarea" placeholder="Describe the alert in detail..." required></textarea>
      </div>
      <button type="submit" class="modal-submit">Send Alert</button>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
document.getElementById('sendAlertModal').addEventListener('click', function(e) {
  if (e.target === this) this.classList.remove('open');
});
</script>
@endpush