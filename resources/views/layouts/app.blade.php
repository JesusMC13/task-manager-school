<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TaskManager') }} - @yield('title')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Scrollbar personalizada */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e2e8f0;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #1e1e2f 0%, #2d2d44 100%);
            color: white;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transform: rotate(-5deg);
            transition: transform 0.3s;
        }

        .sidebar-header:hover .logo-icon {
            transform: rotate(0deg);
        }

        .sidebar-header h3 {
            font-size: 1.3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
        }

        .user-info {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255,255,255,0.05);
            margin: 1rem;
            border-radius: 12px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
        }

        .user-details h6 {
            color: white;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .user-details span {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin-top: 2rem;
        }

        .nav-item {
            margin: 0.5rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.9rem 1.2rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
            gap: 12px;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            box-shadow: 0 10px 20px -10px #6366f1;
        }

        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
        }

        .nav-link.logout {
            color: #f87171;
        }

        .nav-link.logout:hover {
            background: rgba(248, 113, 113, 0.1);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            padding: 25px 35px;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            border-radius: 16px;
            padding: 1rem 1.8rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e293b, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 0.7rem 1rem 0.7rem 2.8rem;
            border: 2px solid #e2e8f0;
            border-radius: 40px;
            width: 320px;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .search-box input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
            width: 360px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .notification-badge {
            position: relative;
            cursor: pointer;
            width: 42px;
            height: 42px;
            background: #f8fafc;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            border: 2px solid #e2e8f0;
        }

        .notification-badge:hover {
            border-color: #6366f1;
        }

        .notification-badge i {
            font-size: 1.2rem;
            color: #1e293b;
        }

        .badge-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            border: 2px solid white;
        }

        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 40px;
            transition: all 0.3s;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
        }

        .user-dropdown:hover {
            border-color: #6366f1;
        }

        .user-dropdown img {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            object-fit: cover;
        }

        .user-dropdown span {
            font-weight: 600;
            color: #1e293b;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -10px rgba(99,102,241,0.15);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.3rem 1.5rem;
            font-weight: 600;
            border-radius: 20px 20px 0 0 !important;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Stat Cards */
        .stat-card {
            padding: 1.8rem;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 1.5rem;
            bottom: 1.5rem;
            font-size: 4rem;
            opacity: 0.2;
        }

        .stat-card h3 {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0 0 5px 0;
        }

        .stat-card p {
            margin: 0;
            opacity: 0.9;
            font-weight: 500;
        }

        .stat-card.primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
        .stat-card.warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
        .stat-card.success { background: linear-gradient(135deg, #10b981, #34d399); }
        .stat-card.danger { background: linear-gradient(135deg, #ef4444, #f87171); }

        /* Badges */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .badge-pendiente {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-completada {
            background: #d1fae5;
            color: #059669;
        }

        .badge-vencida {
            background: #fee2e2;
            color: #dc2626;
        }

        /* Botones */
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px #6366f1;
        }

        .btn-outline-primary {
            border: 2px solid #6366f1;
            color: #6366f1;
            border-radius: 40px;
            font-weight: 600;
        }

        .btn-outline-primary:hover {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
        }

        /* List Group */
        .list-group-item {
            border: none;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.5rem;
            transition: all 0.3s;
        }

        .list-group-item:hover {
            background: #f8fafc;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        /* Progress */
        .progress {
            height: 8px;
            border-radius: 20px;
            background: #e2e8f0;
        }

        .progress-bar {
            border-radius: 20px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }

        /* Alertas */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left-color: #10b981;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left-color: #ef4444;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left-color: #f59e0b;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 15px 20px;
            }

            .search-box input {
                width: 200px;
            }

            .search-box input:focus {
                width: 250px;
            }
        }

        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease;
        }
    </style>

    @stack('styles')
</head>
<body>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">
            <i class="bi bi-check2-square"></i>
        </div>
        <h3>TaskManager</h3>
    </div>

    @auth
        <div class="user-info">
            <div class="user-avatar">
                <i class="bi bi-person"></i>
            </div>
            <div class="user-details">
                <h6>{{ Auth::user()->name }}</h6>
                <span><i class="bi bi-envelope"></i> {{ Auth::user()->email }}</span>
            </div>
        </div>
    @endauth

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('tareas.index') }}" class="nav-link {{ request()->routeIs('tareas.index') ? 'active' : '' }}">
                <i class="bi bi-list-task"></i>
                <span>Mis Tareas</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('tareas.create') }}" class="nav-link {{ request()->routeIs('tareas.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i>
                <span>Nueva Tarea</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('materias.index') }}" class="nav-link {{ request()->routeIs('materias.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i>
                <span>Materias</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('recordatorios.index') }}" class="nav-link {{ request()->routeIs('recordatorios.*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i>
                <span>Recordatorios</span>
            </a>
        </li>

        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <a href="#" class="nav-link logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </form>
        </li>
    </ul>

    <div class="text-center mt-auto p-3" style="opacity: 0.5; font-size: 0.8rem;">
        <i class="bi bi-code-slash"></i> v2.0.0
    </div>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <h4 class="page-title">@yield('page-title', 'Dashboard')</h4>

        <div class="navbar-actions">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Buscar tareas..." id="globalSearch">
            </div>

            <div class="notification-badge">
                <i class="bi bi-bell"></i>
                <span class="badge-count">3</span>
            </div>

            @auth
                <div class="user-dropdown">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff&size=40" alt="User">
                    <span>{{ Auth::user()->name }}</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
            @endauth
        </div>
    </div>

    <!-- Alertas -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Contenido principal -->
    @yield('content')
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<script>
    // Toggle sidebar en móvil
    const toggleBtn = document.createElement('button');
    toggleBtn.className = 'btn btn-primary d-lg-none position-fixed';
    toggleBtn.style.cssText = 'bottom: 20px; right: 20px; z-index: 1001; border-radius: 50%; width: 50px; height: 50px;';
    toggleBtn.innerHTML = '<i class="bi bi-list"></i>';
    document.body.appendChild(toggleBtn);

    toggleBtn.addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('show');
    });

    // Búsqueda global
    let searchTimeout;
    document.getElementById('globalSearch')?.addEventListener('keyup', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if (this.value.length > 2) {
                window.location.href = "{{ route('tareas.buscar') }}?q=" + encodeURIComponent(this.value);
            }
        }, 500);
    });

    // Cerrar alertas automáticamente
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
</script>

@stack('scripts')
</body>
</html>
