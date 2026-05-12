<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up — WaterWatch</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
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
      background: white; border-radius: 24px;
      padding: 40px 36px;
      width: 100%; max-width: 440px;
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
    }
    .close-btn:hover { color: var(--navy); }
    .close-btn svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 2; }

    .logo-wrap { display: flex; justify-content: center; margin-bottom: 20px; }
    .logo-box {
      width: 60px; height: 60px; border-radius: 16px;
      background: var(--blue);
      display: flex; align-items: center; justify-content: center;
    }
    .logo-box svg { width: 32px; height: 32px; fill: white; }

    .card-title {
      text-align: center; font-family: 'Sora', sans-serif;
      font-size: 1.5rem; font-weight: 800; color: var(--navy); margin-bottom: 6px;
    }
    .card-sub { text-align: center; color: var(--muted); font-size: .875rem; margin-bottom: 28px; }

    /* Role selector — residents only for sign up */
    .role-note {
      background: var(--blue-light); border: 1px solid #BFDBFE;
      border-radius: 10px; padding: 10px 14px;
      font-size: .82rem; color: var(--blue); font-weight: 500;
      margin-bottom: 24px; text-align: center;
    }

    .form-group { margin-bottom: 18px; }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
    .form-label {
      display: block; font-size: .7rem; font-weight: 600;
      letter-spacing: .08em; text-transform: uppercase;
      color: var(--muted); margin-bottom: 8px;
    }
    .form-input {
      width: 100%; padding: 12px 16px;
      border: 1.5px solid var(--border); border-radius: 10px;
      font-family: 'Inter', sans-serif; font-size: .9rem;
      color: var(--text); background: white;
      transition: border-color .2s, box-shadow .2s; outline: none;
    }
    .form-input:focus {
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(37,99,235,.12);
    }
    .form-input::placeholder { color: #CBD5E1; }

    /* Password strength */
    .strength-bar {
      display: flex; gap: 4px; margin-top: 8px;
    }
    .strength-seg {
      height: 3px; flex: 1; border-radius: 99px;
      background: var(--border); transition: background .3s;
    }
    .strength-seg.weak   { background: #EF4444; }
    .strength-seg.fair   { background: #F59E0B; }
    .strength-seg.strong { background: #10B981; }

    .terms {
      display: flex; align-items: flex-start; gap: 10px;
      margin-bottom: 24px; cursor: pointer;
    }
    .terms input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--blue); margin-top: 2px; flex-shrink: 0; }
    .terms span { font-size: .83rem; color: var(--muted); line-height: 1.5; }
    .terms a { color: var(--blue); font-weight: 600; text-decoration: none; }
    .terms a:hover { text-decoration: underline; }

    .btn-submit {
      width: 100%; padding: 14px;
      background: var(--blue); color: white; border: none;
      border-radius: 12px; font-family: 'Sora', sans-serif;
      font-size: 1rem; font-weight: 700; cursor: pointer;
      transition: background .2s, transform .15s, box-shadow .2s;
      margin-bottom: 24px;
    }
    .btn-submit:hover {
      background: var(--blue-dark); transform: translateY(-1px);
      box-shadow: 0 8px 20px rgba(37,99,235,.3);
    }

    .login-row {
      text-align: center; font-size: .875rem; color: var(--muted);
    }
    .login-row a { color: var(--blue); font-weight: 600; text-decoration: none; }
    .login-row a:hover { text-decoration: underline; }

    .alert-error {
      background: #FEF2F2; border: 1px solid #FECACA;
      color: #DC2626; border-radius: 10px;
      padding: 12px 16px; font-size: .875rem; margin-bottom: 20px;
    }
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

  <h1 class="card-title">Create Account</h1>
  <p class="card-sub">join waterwatch as a resident</p>

  <div class="role-note">
    🏠 Resident accounts only — Admin accounts are created by administrators.
  </div>

  @if ($errors->any())
    <div class="alert-error">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('register.post') }}">
    @csrf

    <!-- Name row -->
    <div class="form-row-2">
      <div>
        <label class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-input"
          placeholder="Juan" value="{{ old('first_name') }}" required/>
      </div>
      <div>
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-input"
          placeholder="Dela Cruz" value="{{ old('last_name') }}" required/>
      </div>
    </div>

    <!-- Email -->
    <div class="form-group">
      <label class="form-label">Email Address</label>
      <input type="email" name="email" class="form-input"
        placeholder="juan@email.com" value="{{ old('email') }}" required/>
    </div>

    <!-- Barangay -->
    <div class="form-group">
      <label class="form-label">Barangay</label>
      <input type="text" name="barangay" class="form-input"
        placeholder="e.g. Barangay Poblacion" value="{{ old('barangay') }}" required/>
    </div>

    <!-- Password -->
    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" id="passwordInput"
        class="form-input" placeholder="Min. 8 characters"
        required autocomplete="new-password" oninput="checkStrength(this.value)"/>
      <div class="strength-bar">
        <div class="strength-seg" id="seg1"></div>
        <div class="strength-seg" id="seg2"></div>
        <div class="strength-seg" id="seg3"></div>
        <div class="strength-seg" id="seg4"></div>
      </div>
    </div>

    <!-- Confirm Password -->
    <div class="form-group">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="password_confirmation"
        class="form-input" placeholder="Re-enter password"
        required autocomplete="new-password"/>
    </div>

    <!-- Terms -->
    <label class="terms">
      <input type="checkbox" name="terms" required/>
      <span>I agree to the <a href="{{ route('terms') }}">Terms of Service</a> and <a href="{{ route('privacy') }}">Privacy Policy</a> of WaterWatch.</span>
    </label>

    <button type="submit" class="btn-submit">Create Resident Account</button>

  </form>

  <p class="login-row">Already have an account? <a href="{{ route('login') }}">Log In</a></p>

</div>

<script>
  function checkStrength(val) {
    const segs = [
      document.getElementById('seg1'),
      document.getElementById('seg2'),
      document.getElementById('seg3'),
      document.getElementById('seg4'),
    ];
    segs.forEach(s => { s.className = 'strength-seg'; });

    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const cls = score <= 1 ? 'weak' : score <= 2 ? 'fair' : 'strong';
    for (let i = 0; i < score; i++) segs[i].classList.add(cls);
  }
</script>

</body>
</html>