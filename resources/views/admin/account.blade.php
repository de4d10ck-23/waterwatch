```blade
@extends('layouts.admin')
@section('title','Account — WaterWatch Admin')

@push('styles')
<style>
.page{padding:32px 28px;max-width:700px;}@media(max-width:640px){.page{padding:20px 16px;}}
.page-head{margin-bottom:24px;}
.page-head h2{font-family:'Sora',sans-serif;font-weight:800;font-size:1.3rem;color:var(--navy);}
.page-head p{font-size:.875rem;color:var(--muted);margin-top:2px;}

.form-card{background:white;border:1px solid var(--border);border-radius:16px;padding:24px;margin-bottom:16px;}
.form-card h3{font-family:'Sora',sans-serif;font-weight:700;font-size:.95rem;color:var(--navy);margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--border);}

.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;}
@media(max-width:500px){.form-row{grid-template-columns:1fr;}}

.form-group{display:flex;flex-direction:column;gap:6px;}
.form-group.full{grid-column:span 2;}
@media(max-width:500px){.form-group.full{grid-column:span 1;}}

.f-label{font-size:.67rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);}
.f-input{padding:10px 13px;border:1.5px solid var(--border);border-radius:9px;font-family:'Inter',sans-serif;font-size:.875rem;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s;}
.f-input:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(37,99,235,.1);}

.avatar-row{display:flex;align-items:center;gap:16px;margin-bottom:20px;}
.big-avatar{width:64px;height:64px;border-radius:50%;background:var(--blue);display:flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:700;color:white;}
.avatar-info span:first-child{display:block;font-family:'Sora',sans-serif;font-weight:700;color:var(--navy);margin-bottom:2px;}
.avatar-info span:last-child{font-size:.78rem;color:var(--muted);}

.btn-save{padding:10px 24px;background:var(--blue);color:white;border:none;border-radius:9px;font-family:'Sora',sans-serif;font-size:.875rem;font-weight:700;cursor:pointer;transition:background .2s;}
.btn-save:hover{background:var(--blue-dark);}

.alert-success{
background:#DCFCE7;
border:1px solid #BBF7D0;
color:#15803D;
padding:12px 14px;
border-radius:10px;
margin-bottom:18px;
font-size:.85rem;
font-weight:600;
}

.alert-error{
background:#FEF2F2;
border:1px solid #FECACA;
color:#DC2626;
padding:12px 14px;
border-radius:10px;
margin-bottom:18px;
font-size:.85rem;
font-weight:600;
}

.input-error{
font-size:.75rem;
color:#DC2626;
margin-top:2px;
}
</style>
@endpush

@section('content')
<div class="page">

  @if(session('success'))
    <div class="alert-success">
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="alert-error">
      {{ $errors->first() }}
    </div>
  @endif

  <div class="page-head">
    <h2>My Account</h2>
    <p>Manage your administrator profile</p>
  </div>

  <form action="{{ route('admin.account.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-card">
      <div class="avatar-row">
        <div class="big-avatar">
          {{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}
        </div>

        <div class="avatar-info">
          <span>{{ Auth::user()->first_name ?? Auth::user()->name }}</span>
          <span>Administrator · {{ Auth::user()->email }}</span>
        </div>
      </div>

      <h3>Personal Information</h3>

      <div class="form-row">
        <div class="form-group">
          <label class="f-label">First Name</label>

          <input
            type="text"
            name="first_name"
            class="f-input"
            value="{{ old('first_name', Auth::user()->first_name) }}"
          >

          @error('first_name')
            <span class="input-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="f-label">Last Name</label>

          <input
            type="text"
            name="last_name"
            class="f-input"
            value="{{ old('last_name', Auth::user()->last_name) }}"
          >

          @error('last_name')
            <span class="input-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group full">
          <label class="f-label">Email Address</label>

          <input
            type="email"
            name="email"
            class="f-input"
            value="{{ old('email', Auth::user()->email) }}"
          >

          @error('email')
            <span class="input-error">{{ $message }}</span>
          @enderror
        </div>
      </div>

      <button type="submit" class="btn-save">
        Save Changes
      </button>
    </div>

    <div class="form-card">
      <h3>Change Password</h3>

      <div class="form-row">
        <div class="form-group full">
          <label class="f-label">New Password</label>

          <input
            type="password"
            name="password"
            class="f-input"
            placeholder="••••••••"
          >

          @error('password')
            <span class="input-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group full">
          <label class="f-label">Confirm Password</label>

          <input
            type="password"
            name="password_confirmation"
            class="f-input"
            placeholder="••••••••"
          >
        </div>
      </div>

      <button type="submit" class="btn-save">
        Update Password
      </button>
    </div>

  </form>
</div>
@endsection
```
