<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In — TodoApp</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0f172a;color:#f1f5f9;font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem;background-image:radial-gradient(ellipse at 30% 40%,rgba(99,102,241,.08) 0,transparent 60%)}
.box{width:100%;max-width:400px}
.logo{text-align:center;margin-bottom:2rem}
.logo-mark{font-size:2.5rem;font-weight:700;color:#818cf8;display:flex;align-items:center;justify-content:center;gap:.5rem}
.logo p{color:#475569;font-size:.85rem;margin-top:.35rem}
.card{background:#1e293b;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:2rem}
h2{font-size:1.3rem;font-weight:700;margin-bottom:.25rem}
.sub{color:#94a3b8;font-size:.875rem;margin-bottom:1.5rem}
.form-group{margin-bottom:1rem}
label{display:block;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-bottom:.4rem}
input{width:100%;background:#334155;border:1px solid rgba(255,255,255,.08);border-radius:8px;color:#f1f5f9;padding:.6rem 1rem;font-family:inherit;font-size:.875rem;outline:none;transition:border-color .15s,box-shadow .15s}
input:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15)}
input::placeholder{color:#475569}
.btn{display:flex;align-items:center;justify-content:center;gap:.4rem;width:100%;padding:.65rem;border-radius:8px;font-family:inherit;font-size:.9rem;font-weight:600;cursor:pointer;border:none;background:#6366f1;color:#fff;margin-top:.5rem;transition:background .15s}
.btn:hover{background:#818cf8}
.errors{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:8px;padding:.75rem 1rem;margin-bottom:1rem;color:#f87171;font-size:.85rem}
.footer{text-align:center;margin-top:1.25rem;font-size:.85rem;color:#94a3b8}
.footer a{color:#818cf8;text-decoration:none}
.footer a:hover{text-decoration:underline}
.demo{background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);border-radius:8px;padding:.75rem 1rem;margin-bottom:1.25rem;font-size:.8rem;color:#94a3b8;text-align:center}
.demo strong{color:#818cf8}
</style>
</head>
<body>
<div class="box">
  <div class="logo">
    <div class="logo-mark"><i class="bi bi-check2-square"></i> TodoApp</div>
    <p>Your tasks, beautifully organised</p>
  </div>
  <div class="card">
    <h2>Welcome back</h2>
    <p class="sub">Sign in to your account</p>

    @if($errors->any())
      <div class="errors">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn"><i class="bi bi-box-arrow-in-right"></i> Sign In</button>
    </form>

    <div class="footer">
      Don't have an account? <a href="{{ route('register') }}">Create one</a>
    </div>
  </div>
</div>
</body>
</html>
