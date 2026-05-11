<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'TodoApp') — TodoApp</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
:root{--bg:#0f172a;--bg2:#1e293b;--bg3:#334155;--border:rgba(255,255,255,.08);--blue:#6366f1;--blue-h:#818cf8;--blue-dim:rgba(99,102,241,.12);--text:#f1f5f9;--text2:#94a3b8;--text3:#475569;--success:#22c55e;--warning:#f59e0b;--danger:#ef4444}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;font-size:15px;line-height:1.6;min-height:100vh;display:flex}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:var(--bg2)}::-webkit-scrollbar-thumb{background:var(--blue);border-radius:3px}
a{color:var(--blue-h);text-decoration:none}a:hover{text-decoration:underline}
.sidebar{width:240px;min-height:100vh;background:var(--bg2);border-right:1px solid var(--border);display:flex;flex-direction:column;flex-shrink:0;position:sticky;top:0;height:100vh;overflow-y:auto}
.sidebar-logo{padding:1.5rem;border-bottom:1px solid var(--border)}
.brand{font-size:1.5rem;font-weight:700;color:var(--blue-h);display:flex;align-items:center;gap:.5rem}
.tagline{font-size:.7rem;color:var(--text3);margin-top:.2rem;text-transform:uppercase;letter-spacing:.5px}
.sidebar-nav{padding:1rem 0;flex:1}
.nav-section{padding:.2rem 1rem .35rem;font-size:.65rem;font-weight:600;color:var(--text3);text-transform:uppercase;letter-spacing:1px;margin-top:.5rem}
.sidebar-nav a{display:flex;align-items:center;gap:.65rem;padding:.6rem 1.25rem;color:var(--text2);font-size:.875rem;font-weight:500;border-left:2px solid transparent;transition:all .15s;text-decoration:none}
.sidebar-nav a:hover,.sidebar-nav a.active{color:var(--blue-h);border-left-color:var(--blue);background:var(--blue-dim);text-decoration:none}
.sidebar-nav a i{font-size:1rem;width:18px}
.sidebar-user{padding:1rem 1.25rem;border-top:1px solid var(--border)}
.user-row{display:flex;align-items:center;gap:.7rem}
.avatar{width:34px;height:34px;background:var(--blue);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:#fff;flex-shrink:0}
.user-name{font-size:.82rem;font-weight:600;color:var(--text)}
.user-email{font-size:.7rem;color:var(--text3)}
.main{flex:1;min-width:0;padding:2rem 2.5rem}
.page-header{margin-bottom:1.75rem}
.page-header h1{font-size:1.75rem;font-weight:700;letter-spacing:-.5px}
.page-header p{color:var(--text2);margin-top:.25rem;font-size:.9rem}
.card{background:var(--bg2);border:1px solid var(--border);border-radius:12px}
.p3{padding:1.25rem}.p4{padding:1.5rem}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.55rem 1.25rem;border-radius:8px;font-family:inherit;font-size:.875rem;font-weight:600;cursor:pointer;border:none;transition:all .15s;text-decoration:none;white-space:nowrap}
.btn-primary{background:var(--blue);color:#fff}.btn-primary:hover{background:var(--blue-h);color:#fff;text-decoration:none}
.btn-ghost{background:transparent;color:var(--blue-h);border:1px solid var(--blue)}.btn-ghost:hover{background:var(--blue-dim);text-decoration:none;color:var(--blue-h)}
.btn-danger{background:transparent;color:var(--danger);border:1px solid var(--danger);padding:.4rem .85rem;font-size:.8rem}.btn-danger:hover{background:rgba(239,68,68,.1);text-decoration:none;color:var(--danger)}
.btn-success{background:var(--success);color:#fff}.btn-success:hover{opacity:.9;color:#fff;text-decoration:none}
.btn-sm{padding:.35rem .8rem;font-size:.8rem}
.btn-warning{background:var(--warning);color:#000}.btn-warning:hover{opacity:.9;color:#000;text-decoration:none}
.form-group{margin-bottom:1rem}
label.lbl{display:block;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.7px;color:var(--text2);margin-bottom:.4rem}
.input{width:100%;background:var(--bg3);border:1px solid var(--border);border-radius:8px;color:var(--text);padding:.6rem 1rem;font-family:inherit;font-size:.875rem;outline:none;transition:border-color .15s,box-shadow .15s}
.input:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(99,102,241,.15)}
.input::placeholder{color:var(--text3)}
select.input option{background:var(--bg3)}
textarea.input{resize:vertical;min-height:80px}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
.row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:.85rem}
.alert{padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;font-size:.875rem;display:flex;align-items:center;gap:.5rem}
.alert-success{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#4ade80}
.alert-error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171}
.badge{display:inline-flex;align-items:center;padding:.2rem .6rem;border-radius:99px;font-size:.7rem;font-weight:600}
.badge-blue{background:rgba(99,102,241,.15);color:var(--blue-h)}
.badge-green{background:rgba(34,197,94,.12);color:#4ade80}
.badge-yellow{background:rgba(245,158,11,.12);color:#fbbf24}
.badge-red{background:rgba(239,68,68,.12);color:#f87171}
.badge-gray{background:rgba(71,85,105,.3);color:var(--text2)}
.errors{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.3);border-radius:8px;padding:.85rem 1rem;margin-bottom:1rem}
.errors ul{list-style:none;padding:0}
.errors li{color:#f87171;font-size:.85rem;padding:.1rem 0}
.errors li::before{content:'• ';margin-right:.3rem}
@keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
.fade-up{animation:fadeUp .3s ease both}
.w100{width:100%;justify-content:center}
.flex-between{display:flex;justify-content:space-between;align-items:center}
.gap1{gap:.5rem}
.mt1{margin-top:.5rem}.mt2{margin-top:1rem}.mt3{margin-top:1.5rem}
.mb1{margin-bottom:.5rem}.mb2{margin-bottom:1rem}.mb3{margin-bottom:1.5rem}
@media(max-width:768px){body{flex-direction:column}.sidebar{width:100%;min-height:auto;height:auto;position:relative}.main{padding:1rem}}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="brand"><i class="bi bi-check2-square"></i> TodoApp</div>
    <div class="tagline">Stay organised. Get it done.</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Tasks</div>
    <a href="{{ route('tasks.index') }}" class="{{ request()->routeIs('tasks.index') && !request('filter') ? 'active' : '' }}">
      <i class="bi bi-list-task"></i> All Tasks
    </a>
    <a href="{{ route('tasks.create') }}" class="{{ request()->routeIs('tasks.create') ? 'active' : '' }}">
      <i class="bi bi-plus-circle"></i> Add Task
    </a>
    <div class="nav-section" style="margin-top:.75rem">Filter</div>
    <a href="{{ route('tasks.index', ['filter' => 'pending']) }}" class="{{ request('filter') === 'pending' ? 'active' : '' }}">
      <i class="bi bi-clock"></i> Pending
    </a>
    <a href="{{ route('tasks.index', ['filter' => 'completed']) }}" class="{{ request('filter') === 'completed' ? 'active' : '' }}">
      <i class="bi bi-check-circle"></i> Completed
    </a>
    <a href="{{ route('tasks.index', ['filter' => 'overdue']) }}" class="{{ request('filter') === 'overdue' ? 'active' : '' }}">
      <i class="bi bi-exclamation-triangle"></i> Overdue
    </a>
    <div class="nav-section" style="margin-top:.75rem">Organise</div>
    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
      <i class="bi bi-tags"></i> Categories
    </a>
  </nav>
  <div class="sidebar-user">
    <div class="user-row">
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div>
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-email">{{ auth()->user()->email }}</div>
      </div>
    </div>
    <form action="{{ route('logout') }}" method="POST" style="margin-top:.75rem">
      @csrf
      <button type="submit" class="btn btn-ghost w100" style="font-size:.8rem">
        <i class="bi bi-box-arrow-left"></i> Sign Out
      </button>
    </form>
  </div>
</aside>

<main class="main">
  @if(session('success'))
    <div class="alert alert-success fade-up"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-error fade-up"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
  @endif
  @yield('content')
</main>
</body>
</html>
