{{-- ══════════════════════════════════════════════════
FILE: resources/views/admin/reports.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Reports — WaterWatch Admin')
@push('styles')
<style>
.page{padding:32px 28px;}@media(max-width:640px){.page{padding:20px 16px;}}
.page-head{margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
.page-head h2{font-family:'Sora',sans-serif;font-weight:800;font-size:1.3rem;color:var(--navy);}
.page-head p{font-size:.875rem;color:var(--muted);margin-top:2px;}
.alert-success{background:#DCFCE7;border:1px solid #BBF7D0;color:#16A34A;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:.875rem;}
.filter-bar{background:white;border:1px solid var(--border);border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;}
.f-group{display:flex;flex-direction:column;gap:5px;}
.f-label{font-size:.65rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);}
.f-input,.f-select{padding:8px 12px;border:1.5px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:.85rem;color:var(--text);outline:none;background:white;transition:border-color .2s;}
.f-input:focus,.f-select:focus{border-color:var(--blue);}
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
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:999px;font-size:.7rem;font-weight:700;}
.badge.pending{background:#EFF6FF;color:var(--blue);}
.badge.verified{background:#DCFCE7;color:#16A34A;}
.badge.dismissed{background:var(--bg);color:var(--muted);}
.action-wrap{display:flex;gap:6px;}
.action-btn{padding:5px 12px;border-radius:7px;font-size:.75rem;font-weight:600;cursor:pointer;border:none;font-family:'Inter',sans-serif;transition:opacity .2s;}
.action-btn:hover{opacity:.8;}
.action-verify{background:var(--blue-light);color:var(--blue);}
.action-edit{background:#EFF6FF;color:var(--blue);}
.action-view{background:#F0FDF4;color:#16A34A;}
.action-dismiss{background:#FEF3C7;color:#D97706;}
.action-delete{background:#FEF2F2;color:var(--danger);}
.empty-row td{text-align:center;padding:40px;color:var(--muted);}

/* Modal Styles */
.modal{display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;}
.modal.active{display:flex;}
.modal-content{background:white;border-radius:14px;padding:28px;max-width:500px;width:90%;max-height:80vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.2);}
.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
.modal-header h3{font-family:'Sora',sans-serif;font-weight:700;font-size:1.1rem;color:var(--navy);}
.modal-close{background:none;border:none;font-size:1.5rem;cursor:pointer;color:var(--muted);transition:color .2s;}
.modal-close:hover{color:var(--navy);}
.modal-body{margin-bottom:20px;}
.form-group{margin-bottom:16px;display:flex;flex-direction:column;gap:6px;}
.form-group label{font-size:.78rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);}
.form-group input,.form-group textarea,.form-group select{padding:10px 12px;border:1.5px solid var(--border);border-radius:8px;font-family:'Inter',sans-serif;font-size:.875rem;color:var(--text);outline:none;transition:border-color .2s;}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{border-color:var(--blue);}
.form-group textarea{resize:vertical;min-height:100px;}
.modal-footer{display:flex;gap:10px;justify-content:flex-end;}
.modal-btn{padding:10px 16px;border-radius:8px;border:none;font-family:'Inter',sans-serif;font-weight:600;font-size:.875rem;cursor:pointer;transition:opacity .2s;}
.modal-btn:hover{opacity:.8;}
.modal-btn-primary{background:var(--blue);color:white;}
.modal-btn-danger{background:var(--danger);color:white;}
.modal-btn-secondary{background:var(--bg);color:var(--text);border:1.5px solid var(--border);}

</style>
@endpush
@section('content')
<div class="page">
  <div class="page-head">
    <div><h2>Reports</h2><p>Review and verify resident-submitted concerns</p></div>
  </div>
  @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
  <div class="filter-bar">
    <div class="f-group">
      <label class="f-label">Status</label>
      <select class="f-select" onchange="filterTable(this.value)">
        <option value="all">All</option>
        <option value="pending">Pending</option>
        <option value="verified">Verified</option>
        <option value="dismissed">Dismissed</option>
      </select>
    </div>
  </div>
  <div class="table-card">
    <div class="table-card-head">
      <h3>All Reports</h3>
      <span style="font-size:.82rem;color:var(--muted);">{{ $reports->count() }} records</span>
    </div>
    <div style="overflow-x:auto;">
      <table>
        <thead>
          <tr>
            <th>#</th><th>Date</th><th>Resident</th><th>Water Source</th><th>Concern</th><th>Status</th><th>Actions</th>
          </tr>
        </thead>
        <tbody id="reportsTable">
          @forelse($reports as $report)
          <tr data-status="{{ $report->status }}" data-id="{{ $report->id }}" data-date="{{ $report->created_at->format('M d, Y') }}" data-resident="{{ $report->user->first_name ?? $report->user->name }}" data-source="{{ $report->source_type }}" data-concern="{{ $report->concern_type }}" data-description="{{ $report->description }}" data-photo="{{ $report->photo }}" data-status="{{ ucfirst($report->status) }}" data-reviewed-by="{{ $report->reviewer ? $report->reviewer->first_name : 'N/A' }}" data-reviewed-at="{{ $report->reviewed_at ? $report->reviewed_at->format('M d, Y H:i') : 'N/A' }}">
            <td style="color:var(--muted);">{{ $report->id }}</td>
            <td style="color:var(--muted);font-size:.82rem;">{{ $report->created_at->format('M d, Y') }}</td>
            <td style="font-weight:600;">{{ $report->user->first_name ?? $report->user->name ?? 'Unknown' }}</td>
            <td>{{ $report->source_type }}</td>
            <td>{{ $report->concern_type }}</td>
            <td><span class="badge {{ $report->status }}">{{ ucfirst($report->status) }}</span></td>
            <td>
              <div class="action-wrap">
                <button type="button" class="action-btn action-view" onclick="openDetailsModal(this)">View Details</button>
                @if($report->status === 'pending')
                  <form method="POST" action="{{ route('admin.reports.verify', $report) }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="action-btn action-verify">Verify</button>
                  </form>
                  <form method="POST" action="{{ route('admin.reports.dismiss', $report) }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="action-btn action-dismiss">Dismiss</button>
                  </form>
                @endif
                <button type="button" class="action-btn action-edit" onclick="openEditModal({{ $report->id }}, '{{ $report->status }}')">Edit Status</button>
                <button type="button" class="action-btn action-delete" onclick="openDeleteModal({{ $report->id }})">Delete</button>
              </div>
            </td>
          </tr>
          @empty
          <tr class="empty-row"><td colspan="7">No reports submitted yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit Report Modal -->
<div class="modal" id="editModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Edit Report Status</h3>
      <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
    </div>
    <form id="editForm" method="POST" action="">
      @csrf
      @method('PUT')
      <div class="modal-body">
        <div class="form-group">
          <label>Status</label>
          <select id="editStatus" name="status" required>
            <option value="pending">Pending</option>
            <option value="verified">Verified</option>
            <option value="dismissed">Dismissed</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="modal-btn modal-btn-secondary" onclick="closeEditModal()">Cancel</button>
        <button type="submit" class="modal-btn modal-btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Report Modal -->
<div class="modal" id="deleteModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Delete Report</h3>
      <button type="button" class="modal-close" onclick="closeDeleteModal()">&times;</button>
    </div>
    <div class="modal-body">
      <p style="color:var(--text);margin-bottom:16px;">Are you sure you want to delete this report? This action cannot be undone.</p>
    </div>
    <div class="modal-footer">
      <button type="button" class="modal-btn modal-btn-secondary" onclick="closeDeleteModal()">Cancel</button>
      <form id="deleteForm" method="POST" action="" style="margin:0;">
        @csrf
        @method('DELETE')
        <button type="submit" class="modal-btn modal-btn-danger">Yes, Delete</button>
      </form>
    </div>
  </div>
</div>

<!-- Details Report Modal -->
<div class="modal" id="detailsModal">
  <div class="modal-content" style="max-width:600px;">
    <div class="modal-header">
      <h3>Report Details</h3>
      <button type="button" class="modal-close" onclick="closeDetailsModal()">&times;</button>
    </div>
    <div class="modal-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
        <div><strong>ID:</strong> <span id="details-id"></span></div>
        <div><strong>Date:</strong> <span id="details-date"></span></div>
        <div><strong>Resident:</strong> <span id="details-resident"></span></div>
        <div><strong>Water Source:</strong> <span id="details-source"></span></div>
        <div><strong>Concern:</strong> <span id="details-concern"></span></div>
        <div><strong>Status:</strong> <span id="details-status"></span></div>
        <div><strong>Reviewed By:</strong> <span id="details-reviewed-by"></span></div>
        <div><strong>Reviewed At:</strong> <span id="details-reviewed-at"></span></div>
      </div>
      <div style="margin-bottom:16px;">
        <strong>Description:</strong><br>
        <p id="details-description" style="margin-top:4px;color:var(--text);"></p>
      </div>
      <div id="photo-section" style="display:none;">
        <strong>Photo:</strong><br>
        <img id="details-photo" src="" alt="Report Photo" style="max-width:100%;border-radius:8px;margin-top:8px;">
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="modal-btn modal-btn-secondary" onclick="closeDetailsModal()">Close</button>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
function filterTable(status) {
  document.querySelectorAll('#reportsTable tr[data-status]').forEach(function(row) {
    row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
  });
}

function openEditModal(reportId, status) {
  document.getElementById('editStatus').value = status;
  document.getElementById('editForm').action = '{{ route("admin.reports.update", ":id") }}'.replace(':id', reportId);
  document.getElementById('editModal').classList.add('active');
}

function closeEditModal() {
  document.getElementById('editModal').classList.remove('active');
}

function openDeleteModal(reportId) {
  document.getElementById('deleteForm').action = '{{ route("admin.reports.destroy", ":id") }}'.replace(':id', reportId);
  document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
  document.getElementById('deleteModal').classList.remove('active');
}

function openDetailsModal(button) {
  const row = button.closest('tr');
  document.getElementById('details-id').textContent = row.dataset.id;
  document.getElementById('details-date').textContent = row.dataset.date;
  document.getElementById('details-resident').textContent = row.dataset.resident;
  document.getElementById('details-source').textContent = row.dataset.source;
  document.getElementById('details-concern').textContent = row.dataset.concern;
  document.getElementById('details-description').textContent = row.dataset.description || 'No description provided.';
  document.getElementById('details-status').textContent = row.dataset.status;
  document.getElementById('details-reviewed-by').textContent = row.dataset.reviewedBy;
  document.getElementById('details-reviewed-at').textContent = row.dataset.reviewedAt;

  const photoSection = document.getElementById('photo-section');
  const photoImg = document.getElementById('details-photo');
  if (row.dataset.photo) {
    photoImg.src = '/storage/' + row.dataset.photo;
    photoSection.style.display = 'block';
  } else {
    photoSection.style.display = 'none';
  }

  document.getElementById('detailsModal').classList.add('active');
}

function closeDetailsModal() {
  document.getElementById('detailsModal').classList.remove('active');
}

// Close modals when clicking outside
document.addEventListener('click', function(event) {
  var editModal = document.getElementById('editModal');
  var deleteModal = document.getElementById('deleteModal');
  if (event.target === editModal) closeEditModal();
  if (event.target === deleteModal) closeDeleteModal();
});
</script>
@endpush