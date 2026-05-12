<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — WaterWatch</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="manifest" href="/manifest.json" />
  <meta name="theme-color" content="#0f172a" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --blue: #2563EB; --blue-dark: #1D4ED8; --blue-light: #EFF6FF;
      --navy: #0F172A; --text: #1E293B; --muted: #64748B;
      --border: #E2E8F0; --white: #FFFFFF; --bg: #F1F5F9;
    }
    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg);
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      padding: 24px;
    }
    .card {
      background: white; border-radius: 24px; padding: 40px 36px;
      width: 100%; max-width: 420px;
      box-shadow: 0 20px 60px rgba(0,0,0,.08);
      position: relative;
      animation: fadeUp .5s ease both;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .close-btn {
      position: absolute; top: 20px; right: 20px;
      background: none; border: none; cursor: pointer;
      color: var(--muted); padding: 4px; transition: color .2s;
      text-decoration: none; display: flex;
    }
    .close-btn:hover { color: var(--navy); }
    .close-btn svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 2; }

    .logo-wrap { display: flex; justify-content: center; margin-bottom: 20px; }
    .logo-box {
      width: 60px; height: 60px; border-radius: 16px;
      background: var(--blue); display: flex; align-items: center; justify-content: center;
    }
    .logo-box svg { width: 32px; height: 32px; fill: white; }

    .card-title { text-align: center; font-family: 'Sora', sans-serif; font-size: 1.5rem; font-weight: 800; color: var(--navy); margin-bottom: 6px; }
    .card-sub { text-align: center; color: var(--muted); font-size: .875rem; margin-bottom: 28px; }

    /* Role Selector - only 2 roles */
    .role-selector { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 28px; }
    .role-btn {
      border: 1.5px solid var(--border); border-radius: 12px; padding: 16px 8px;
      background: white; cursor: pointer;
      display: flex; flex-direction: column; align-items: center; gap: 6px;
      transition: border-color .2s, background .2s;
    }
    .role-btn:hover { border-color: #BFDBFE; background: var(--blue-light); }
    .role-btn.active { border-color: var(--blue); background: var(--blue-light); }
    .role-icon-wrap {
      width: 44px; height: 44px; border-radius: 12px;
      background: #E2E8F0; display: flex; align-items: center; justify-content: center;
      transition: background .2s;
    }
    .role-btn.active .role-icon-wrap { background: var(--blue); }
    .role-icon-wrap svg { width: 22px; height: 22px; stroke: var(--muted); fill: none; stroke-width: 1.8; transition: stroke .2s; }
    .role-btn.active .role-icon-wrap svg { stroke: white; }
    .role-name { font-family: 'Sora', sans-serif; font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--muted); transition: color .2s; }
    .role-btn.active .role-name { color: var(--blue); }
    .role-for { font-size: .7rem; color: #94A3B8; }

    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: .7rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
    .form-input {
      width: 100%; padding: 12px 16px;
      border: 1.5px solid var(--border); border-radius: 10px;
      font-family: 'Inter', sans-serif; font-size: .9rem; color: var(--text);
      outline: none; transition: border-color .2s, box-shadow .2s;
    }
    .form-input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
    .form-input::placeholder { color: #CBD5E1; }

    .form-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
    .remember { display: flex; align-items: center; gap: 8px; cursor: pointer; }
    .remember input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--blue); cursor: pointer; }
    .remember span { font-size: .85rem; color: var(--muted); }
    .forgot { font-size: .85rem; font-weight: 600; color: var(--blue); text-decoration: none; }
    .forgot:hover { text-decoration: underline; }

    .btn-submit {
      width: 100%; padding: 14px; background: var(--blue); color: white; border: none;
      border-radius: 12px; font-family: 'Sora', sans-serif; font-size: 1rem; font-weight: 700;
      cursor: pointer; transition: background .2s, transform .15s, box-shadow .2s; margin-bottom: 24px;
    }
    .btn-submit:hover { background: var(--blue-dark); transform: translateY(-1px); box-shadow: 0 8px 20px rgba(37,99,235,.3); }

    .signup-row { text-align: center; font-size: .875rem; color: var(--muted); }
    .signup-row a { color: var(--blue); font-weight: 600; text-decoration: none; }
    .signup-row a:hover { text-decoration: underline; }

    .alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; border-radius: 10px; padding: 12px 16px; font-size: .875rem; margin-bottom: 20px; }
  </style>
</head>
<body>
<div class="card">

  <a href="{{ url('/') }}" class="close-btn">
    <svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
  </a>

  <div class="logo-wrap">
    <div class="logo-box">
      <svg viewBox="0 0 24 24"><path d="M12 2C12 2 5 10 5 15a7 7 0 0014 0C19 10 12 2 12 2z"/></svg>
    </div>
  </div>

  <h1 class="card-title">Welcome Back</h1>
  <p class="card-sub">log in to your WaterWatch account</p>

  @if ($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('login.post') }}">
    @csrf

    <!-- Role Selector -->
    <div class="role-selector">
      <button type="button" class="role-btn active" data-role="resident" onclick="selectRole(this)">
        <div class="role-icon-wrap">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <span class="role-name">Resident</span>
        <span class="role-for">For Citizens</span>
      </button>
      <button type="button" class="role-btn" data-role="admin" onclick="selectRole(this)">
        <div class="role-icon-wrap">
          <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <span class="role-name">Admin</span>
        <span class="role-for">For Control</span>
      </button>
    </div>

    <input type="hidden" name="role" id="roleInput" value="resident"/>

    <div class="form-group">
      <label class="form-label" id="emailLabel">Resident Email</label>
      <input type="email" name="email" id="emailInput" class="form-input"
        placeholder="resident@waterwatch.gov"
        value="{{ old('email') }}" required autocomplete="email"/>
    </div>

    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-input"
        placeholder="••••••••" required autocomplete="current-password"/>
    </div>

    <div class="form-row">
      <label class="remember">
        <input type="checkbox" name="remember"/>
        <span>Remember me</span>
      </label>
      <a href="#" class="forgot">Forgot Pwd?</a>
    </div>

    <button type="submit" class="btn-submit" id="submitBtn">Log In as Resident</button>
  </form>

  <p class="signup-row">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
</div>

<script>
  const roleLabels = {
    resident: { email: 'Resident Email', placeholder: 'resident@waterwatch.gov', btn: 'Log In as Resident' },
    admin:    { email: 'Admin Email',    placeholder: 'admin@waterwatch.gov',    btn: 'Log In as Admin'    },
  };

  function selectRole(el) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    const role = el.dataset.role;
    document.getElementById('roleInput').value = role;
    const info = roleLabels[role];
    document.getElementById('emailLabel').textContent = info.email;
    document.getElementById('emailInput').placeholder = info.placeholder;
    document.getElementById('submitBtn').textContent = info.btn;
  }

  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/service-worker.js')
      .then(() => console.log('Service worker registered on login page.'))
      .catch((error) => console.warn('Service worker registration failed:', error));
  }
</script>
</body>
</html>