{{-- ══════════════════════════════════════════════════
FILE: resources/views/admin/activity.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Recent Activity — WaterWatch Admin')
@push('styles')
<style>
.page{padding:32px 28px;}@media(max-width:640px){.page{padding:20px 16px;}}
.page-head{margin-bottom:24px;}
.page-head h2{font-family:'Sora',sans-serif;font-weight:800;font-size:1.3rem;color:var(--navy);}
.page-head p{font-size:.875rem;color:var(--muted);margin-top:2px;}
.table-card{background:white;border:1px solid var(--border);border-radius:14px;overflow:hidden;}
.table-card-head{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.table-card-head h3{font-family:'Sora',sans-serif;font-weight:700;font-size:.95rem;color:var(--navy);}
table{width:100%;border-collapse:collapse;}
thead tr{background:var(--bg);}
thead th{padding:10px 18px;text-align:left;font-size:.67rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--border);}
tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:#FAFBFF;}
tbody td{padding:13px 18px;font-size:.875rem;color:var(--text);}
.act-dot{width:9px;height:9px;border-radius:50%;display:inline-block;margin-right:6px;}
.act-dot.blue{background:var(--blue);}
.act-dot.green{background:var(--safe);}
.act-dot.yellow{background:var(--risk);}
.act-dot.gray{background:#94A3B8;}
</style>
@endpush
@section('content')
<div class="page">
  <div class="page-head">
    <h2>Recent Activity</h2>
    <p>Full log of all system and user activity</p>
  </div>
  <div class="table-card">
    <span style="font-size:.82rem;color:var(--muted);">
      {{ $logs->count() }} entries
    </span>
    <div style="overflow-x:auto;">
      <table>
        <thead><tr><th>Time</th><th>Event</th><th>By</th><th>Details</th></tr></thead>

        <tbody>
          @forelse($logs as $log)
          <tr>
            <td style="color:var(--muted);font-size:.82rem;">
              {{ $log->created_at->diffForHumans() }}
            </td>

            <td>
              <span class="act-dot {{ $log->color }}"></span>
              {{ $log->event }}
            </td>

            <td style="font-weight:600;">
              {{ $log->performed_by ?? 'System' }}
            </td>

            <td style="color:var(--muted);font-size:.82rem;">
              {{ $log->details }}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="4" style="text-align:center;padding:30px;color:var(--muted);">
              No activity logs found.
            </td>
          </tr>
          @endforelse
        </tbody>


      </table>
    </div>
  </div>
</div>
@endsection