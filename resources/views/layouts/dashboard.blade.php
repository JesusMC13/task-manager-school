<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TaskManager - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts - Inter + Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --dark: #0f172a;
            --darker: #020617;
            --light: #f8fafc;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --sidebar-width: 300px;
            --header-height: 80px;
            --border-radius: 16px;
            --card-radius: 20px;
            --card-shadow: 0 20px 35px -8px rgba(0,0,0,0.1), 0 5px 15px -8px rgba(0,0,0,0.06);
            --card-shadow-hover: 0 30px 45px -12px rgba(99,102,241,0.25);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Scrollbar personalizada */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--secondary));
        }

        /* Sidebar - Glassmorphism */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            color: white;
            transition: var(--transition);
            z-index: 1000;
            box-shadow: 10px 0 30px -10px rgba(0,0,0,0.3);
            border-right: 1px solid rgba(255,255,255,0.1);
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
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            transform: rotate(-5deg);
            transition: var(--transition);
            box-shadow: 0 10px 20px -5px rgba(99,102,241,0.5);
        }

        .sidebar-header:hover .logo-icon {
            transform: rotate(0deg);
        }

        .sidebar-header h3 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #fff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-info {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            margin: 0 1rem 1rem;
            border-radius: var(--border-radius);
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            box-shadow: 0 10px 20px -5px rgba(99,102,241,0.5);
        }

        .user-details h6 {
            margin: 0;
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }

        .user-details span {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-menu {
            padding: 1rem 0;
            list-style: none;
        }

        .nav-item {
            list-style: none;
            margin: 0.5rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: var(--transition);
            border-radius: var(--border-radius);
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 0 4px 4px 0;
            transform: scaleY(0);
            transition: var(--transition);
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            transform: scaleY(1);
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(139,92,246,0.2));
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .nav-link i {
            font-size: 1.3rem;
            min-width: 35px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link.active i {
            background: linear-gradient(135deg, #fff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link span {
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 25px 35px;
        }

        /* Navbar superior - Glassmorphism */
        .top-navbar {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 20px;
            padding: 1rem 1.8rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-title {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--dark), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 0.8rem 1.2rem 0.8rem 3rem;
            border: 2px solid var(--gray-light);
            border-radius: 40px;
            width: 350px;
            transition: var(--transition);
            font-size: 0.95rem;
            background: white;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99,102,241,0.15);
            width: 400px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 1.2rem;
        }

        .notification-badge {
            position: relative;
            cursor: pointer;
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            border: 2px solid var(--gray-light);
        }

        .notification-badge:hover {
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -10px var(--primary);
        }

        .notification-badge i {
            font-size: 1.3rem;
            color: var(--dark);
        }

        .badge-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, var(--danger), #f87171);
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
            padding: 0.5rem 1rem 0.5rem 0.5rem;
            border-radius: 40px;
            transition: var(--transition);
            background: white;
            border: 2px solid var(--gray-light);
        }

        .user-dropdown:hover {
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -10px var(--primary);
        }

        .user-dropdown img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
        }

        .user-dropdown span {
            font-weight: 600;
            color: var(--dark);
        }

        .user-dropdown i {
            color: var(--gray);
            font-size: 0.8rem;
        }

        /* Cards - Glassmorphism y efectos 3D */
        .card {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.5);
            margin-bottom: 25px;
            overflow: hidden;
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            transform: scaleX(0);
            transition: var(--transition);
        }

        .card:hover::before {
            transform: scaleX(1);
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--card-shadow-hover);
            background: white;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.5rem 1.8rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header i {
            color: var(--primary);
            margin-right: 10px;
        }

        .card-body {
            padding: 1.8rem;
        }

        /* Stat Cards - Gradientes animados */
        .stat-card {
            padding: 2rem 1.8rem;
            border-radius: var(--card-radius);
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0));
            transform: translateX(-100%);
            transition: var(--transition);
        }

        .stat-card:hover::before {
            transform: translateX(100%);
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 40px -20px rgba(0,0,0,0.3);
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 1.5rem;
            bottom: 1.5rem;
            font-size: 5rem;
            opacity: 0.2;
            color: white;
            transition: var(--transition);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.2) rotate(10deg);
            opacity: 0.3;
        }

        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0 0 5px 0;
            color: white;
        }

        .stat-card p {
            color: rgba(255,255,255,0.8);
            margin: 0;
            font-weight: 500;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card .stat-change {
            margin-top: 15px;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stat-card .stat-change i {
            font-size: 1rem;
        }

        .stat-card.primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 20px 30px -10px rgba(99,102,241,0.5);
        }

        .stat-card.success {
            background: linear-gradient(135deg, #10b981, #34d399);
            box-shadow: 0 20px 30px -10px rgba(16,185,129,0.5);
        }

        .stat-card.warning {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            box-shadow: 0 20px 30px -10px rgba(245,158,11,0.5);
        }

        .stat-card.danger {
            background: linear-gradient(135deg, #ef4444, #f87171);
            box-shadow: 0 20px 30px -10px rgba(239,68,68,0.5);
        }

        .stat-card.info {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            box-shadow: 0 20px 30px -10px rgba(59,130,246,0.5);
        }

        /* Badges modernos */
        .badge {
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
        }

        .badge-pendiente {
            background: linear-gradient(135deg, #f59e0b20, #fbbf2420);
            color: #f59e0b;
            border: 1px solid #f59e0b30;
        }

        .badge-completada {
            background: linear-gradient(135deg, #10b98120, #34d39920);
            color: #10b981;
            border: 1px solid #10b98130;
        }

        .badge-vencida {
            background: linear-gradient(135deg, #ef444420, #f8717120);
            color: #ef4444;
            border: 1px solid #ef444430;
        }

        /* Tablas modernas */
        .table {
            background: transparent;
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table thead th {
            background: rgba(99,102,241,0.05);
            border-bottom: 2px solid var(--primary);
            color: var(--dark);
            font-weight: 600;
            padding: 1.2rem 1rem;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-light);
        }

        .table tbody tr:hover {
            background: rgba(99,102,241,0.02);
        }

        /* Botones modernos */
        .btn {
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            box-shadow: 0 10px 20px -10px var(--primary);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -10px var(--primary);
        }

        /* Progress bars */
        .progress {
            height: 8px;
            border-radius: 20px;
            background: var(--gray-light);
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 20px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            position: relative;
            overflow: hidden;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, rgba(255,255,255,0.3), rgba(255,255,255,0));
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* Calendar */
        .fc-event {
            cursor: pointer;
            transition: var(--transition);
            border: none !important;
            border-radius: 8px !important;
            padding: 4px 8px !important;
            font-weight: 500 !important;
        }

        .fc-event:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        .fc-day-today {
            background: rgba(99,102,241,0.05) !important;
        }

        .fc-toolbar-title {
            font-size: 1.4rem !important;
            font-weight: 700 !important;
            color: var(--dark);
        }

        .fc-button {
            background: white !important;
            border: 2px solid var(--gray-light) !important;
            color: var(--dark) !important;
            font-weight: 600 !important;
            padding: 0.6rem 1.2rem !important;
            border-radius: 30px !important;
            transition: var(--transition) !important;
        }

        .fc-button:hover {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: white !important;
        }

        .fc-button-active {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: white !important;
        }

        /* List group moderno */
        .list-group-item {
            border: none;
            border-bottom: 1px solid var(--gray-light);
            padding: 1.2rem 1.5rem;
            transition: var(--transition);
            background: transparent;
        }

        .list-group-item:hover {
            background: rgba(99,102,241,0.05);
            transform: translateX(5px);
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        /* Animaciones */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.6s ease forwards;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .spinner {
            animation: spin 1s linear infinite;
        }

        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .search-box input {
                width: 250px;
            }

            .search-box input:focus {
                width: 300px;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .navbar-actions {
                gap: 15px;
            }

            .search-box input {
                width: 200px;
            }

            .search-box input:focus {
                width: 250px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px 20px;
            }

            .top-navbar {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .navbar-actions {
                justify-content: space-between;
            }

            .search-box {
                flex: 1;
            }

            .search-box input {
                width: 100%;
            }

            .search-box input:focus {
                width: 100%;
            }

            .user-dropdown span {
                display: none;
            }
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

    <div class="user-info">
        <div class="user-avatar">
            <i class="bi bi-person"></i>
        </div>
        <div class="user-details">
            <h6>{{ Auth::user()->name ?? 'Usuario' }}</h6>
            <span><i class="bi bi-envelope"></i> {{ Auth::user()->email ?? 'Estudiante' }}</span>
        </div>
    </div>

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
            <a href="{{ route('recordatorios.index') }}" class="nav-link {{ request()->routeIs('recordatorios.index') ? 'active' : '' }}">
                <i class="bi bi-bell"></i>
                <span>Recordatorios</span>
            </a>
        </li>
        <li class="nav-item mt-4">
            <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem;">
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">
                <i class="bi bi-gear"></i>
                <span>Configuración</span>
            </a>
        </li>
        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="nav-link w-100 text-start" style="background: none; border: none;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </li>
    </ul>

    <!-- Versión de la app -->
    <div class="mt-auto p-4" style="margin-top: auto;">
        <div class="text-center text-white-50" style="opacity: 0.5; font-size: 0.8rem;">
            <i class="bi bi-code-slash"></i> v2.0.0
        </div>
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

            <div class="notification-badge" data-bs-toggle="dropdown">
                <i class="bi bi-bell"></i>
                <span class="badge-count">3</span>
            </div>
            <ul class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;">
                <li><h6 class="dropdown-header">Notificaciones</h6></li>
                <li><a class="dropdown-item" href="#">
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle p-2 me-3">
                                <i class="bi bi-check"></i>
                            </div>
                            <div>
                                <strong>Tarea completada</strong>
                                <p class="mb-0 small text-muted">Matemáticas - Álgebra</p>
                            </div>
                        </div>
                    </a></li>
                <li><a class="dropdown-item" href="#">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning text-white rounded-circle p-2 me-3">
                                <i class="bi bi-exclamation"></i>
                            </div>
                            <div>
                                <strong>Próxima a vencer</strong>
                                <p class="mb-0 small text-muted">Historia - Ensayo</p>
                            </div>
                        </div>
                    </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-center" href="#">Ver todas</a></li>
            </ul>

            <div class="user-dropdown" data-bs-toggle="dropdown">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Usuario') }}&background=6366f1&color=fff&size=40&bold=true" alt="User">
                <span>{{ Auth::user()->name ?? 'Usuario' }}</span>
                <i class="bi bi-chevron-down"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end p-2">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Configuración</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Alertas modernas -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show animate-slide-in" role="alert" style="border-left: 4px solid #10b981;">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                </div>
                <div>
                    <strong>¡Éxito!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show animate-slide-in" role="alert" style="border-left: 4px solid #ef4444;">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                </div>
                <div>
                    <strong>¡Error!</strong> {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show animate-slide-in" role="alert" style="border-left: 4px solid #f59e0b;">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-exclamation-circle-fill fs-4"></i>
                </div>
                <div>
                    <strong>¡Atención!</strong> {{ session('warning') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Contenido principal -->
    @yield('content')
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Inicializar AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });

    // Toggle sidebar en móvil
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.createElement('button');
        toggleBtn.className = 'btn btn-primary d-lg-none position-fixed';
        toggleBtn.style.cssText = 'bottom: 20px; right: 20px; z-index: 1001; border-radius: 50%; width: 50px; height: 50px;';
        toggleBtn.innerHTML = '<i class="bi bi-list"></i>';
        document.body.appendChild(toggleBtn);

        toggleBtn.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    });

    // Búsqueda global con debounce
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
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);

    // Tooltips automáticos
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Efecto de carga skeleton
    window.addEventListener('load', function() {
        document.querySelectorAll('.skeleton').forEach(el => {
            el.classList.remove('skeleton');
        });
    });
</script>

@stack('scripts')
</body>
</html>
