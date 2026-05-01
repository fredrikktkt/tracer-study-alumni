<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
   <title>@yield('title', 'Tracer Study UNIMA')</title>
<link rel="icon" type="image/png" href="{{ asset('images/logounima.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logounima.png') }}">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --primary-light: #3b82f6;
            --primary-soft: #eff6ff;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --bg: #f1f5f9;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); color: var(--text-dark); }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0; width: 260px; height: 100vh;
            background: linear-gradient(180deg, var(--primary-dark), var(--primary));
            color: white; padding: 20px; overflow-y: auto; transition: transform 0.3s; z-index: 1000;
        }
        .sidebar-brand .logo-icon { width: 44px; height: 44px; background: white; border-radius: 10px; padding: 3px; object-fit: contain; }
        .sidebar-brand .logo-icon { width: 42px; height: 42px; background: white; color: var(--primary); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; }
        .sidebar-brand h4 { font-size: 15px; margin: 0; }
        .sidebar-brand p { font-size: 11px; opacity: 0.8; }
        .sidebar nav a {
            display: flex; align-items: center; gap: 12px; padding: 12px 15px;
            color: rgba(255,255,255,0.85); text-decoration: none; border-radius: 8px;
            margin-bottom: 4px; transition: all 0.2s; font-size: 14px;
        }
        .sidebar nav a:hover, .sidebar nav a.active { background: rgba(255,255,255,0.15); color: white; }
        .sidebar nav a i { font-size: 18px; }

        /* Main content */
        .main { margin-left: 260px; min-height: 100vh; transition: margin 0.3s; }
        .topbar {
            background: white; padding: 15px 30px; display: flex; align-items: center;
            justify-content: space-between; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100;
        }
        .topbar h1 { font-size: 20px; }
        .topbar .user { display: flex; align-items: center; gap: 12px; }
        .topbar .user img, .topbar .user .avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; background: var(--primary-light); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; }
        .content { padding: 30px; }
        .toggle-btn { display: none; background: none; border: none; font-size: 24px; color: var(--primary); cursor: pointer; }

        /* Cards */
        .card-custom { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); margin-bottom: 20px; }

        /* Alerts */
        .alert { padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #dcfce7; color: #166534; border-left: 4px solid #16a34a; }
        .alert-danger { background: #fee2e2; color: #991b1b; border-left: 4px solid #dc2626; }

        /* Forms */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: var(--text-dark); }
        .form-control, .form-select {
            width: 100%; padding: 11px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px;
            font-size: 14px; font-family: inherit; transition: all 0.2s; background: white;
        }
        .form-control:focus, .form-select:focus { border-color: var(--primary-light); outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .btn {
            padding: 11px 22px; border-radius: 8px; border: none; font-weight: 500; cursor: pointer;
            font-size: 14px; font-family: inherit; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-block { width: 100%; justify-content: center; }
        .text-danger { color: #dc2626; font-size: 12px; margin-top: 4px; display: block; }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main { margin-left: 0; }
            .toggle-btn { display: block; }
        }
        @media (max-width: 576px) {
            .content { padding: 20px 15px; }
            .topbar { padding: 12px 15px; }
            .topbar h1 { font-size: 16px; }
            .card-custom { padding: 18px; }
        }
        .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; }
        .overlay.active { display: block; }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/logounima.png') }}" alt="UNIMA" class="logo-icon">
            <div>
                <h4>Tracer Study</h4>
                <p>UNIMA Alumni</p>
            </div>
        </div>
        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('alumni.index') }}" class="{{ request()->routeIs('alumni.index') ? 'active' : '' }}"><i class="bi bi-people"></i> Data Alumni</a>
            <a href="{{ route('survey.index') }}" class="{{ request()->routeIs('survey.*') ? 'active' : '' }}"><i class="bi bi-clipboard-check"></i> Survey Pekerjaan</a>
            <a href="{{ route('statistik.index') }}" class="{{ request()->routeIs('statistik.*') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Statistik Lulusan</a>
            <a href="{{ route('alumni.profile') }}" class="{{ request()->routeIs('alumni.profile') ? 'active' : '' }}"><i class="bi bi-person-circle"></i> Profile Saya</a>
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px;">
                @csrf
                <button type="submit" style="width:100%; background:rgba(255,255,255,0.1); border:none; color:white; padding:12px 15px; border-radius:8px; display:flex; align-items:center; gap:12px; cursor:pointer; font-family:inherit; font-size:14px;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>
    </aside>
    <div class="overlay" id="overlay"></div>

    <main class="main">
        <div class="topbar">
            <div style="display:flex; align-items:center; gap:15px;">
                <button class="toggle-btn" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="user">
                @php $alumni = auth()->user()->alumni; @endphp
                @if($alumni && $alumni->foto_profile)
                    <img src="{{ asset('storage/'.$alumni->foto_profile) }}" alt="profile">
                @else
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->email, 0, 1)) }}</div>
                @endif
                <div style="font-size:13px;">
                    <div style="font-weight:600;">{{ $alumni->nama_lengkap ?? 'User' }}</div>
                    <div style="color:var(--text-gray); font-size:11px;">{{ auth()->user()->email }}</div>
                </div>
            </div>
        </div>
        <div class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @yield('content')
        </div>
    </main>
    @else
        @yield('content')
    @endauth

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }
        document.getElementById('overlay')?.addEventListener('click', toggleSidebar);
    </script>
    @stack('scripts')
</body>
</html>