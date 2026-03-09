<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TaskManager') }} - Organiza tus tareas escolares</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #fff;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            padding: 1.5rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-scrolled {
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .navbar-scrolled .nav-link {
            color: #333 !important;
        }

        .navbar-scrolled .brand-text {
            color: #667eea !important;
        }

        .navbar-scrolled .btn-outline {
            border-color: #667eea !important;
            color: #667eea !important;
        }

        .navbar-scrolled .btn-outline:hover {
            background: #667eea !important;
            color: #fff !important;
        }

        .navbar .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            transform: rotate(-5deg);
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover .brand-icon {
            transform: rotate(0deg);
        }

        .brand-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            transition: color 0.3s ease;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #fff;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link:hover {
            color: #fff;
        }

        .btn-outline {
            padding: 0.6rem 1.5rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: white;
            color: #667eea;
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            padding: 1rem 2.5rem;
            background: white;
            color: #667eea;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-primary i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .btn-primary:hover i {
            transform: translateX(5px);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-content {
            animation: slideInLeft 1s ease;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero-content .highlight {
            background: linear-gradient(135deg, #ffd166 0%, #ff9e00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .hero-content p {
            font-size: 1.2rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2.5rem;
        }

        .hero-stats {
            display: flex;
            gap: 3rem;
            margin-top: 3rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            display: block;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-image {
            position: relative;
            animation: slideInRight 1s ease;
        }

        .hero-image img {
            width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
            transform: perspective(1000px) rotateY(-15deg);
            transition: transform 0.5s ease;
        }

        .hero-image:hover img {
            transform: perspective(1000px) rotateY(-5deg);
        }

        .floating-card {
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 1.5rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: float 3s ease-in-out infinite;
        }

        .floating-card i {
            font-size: 2rem;
            color: #667eea;
        }

        .floating-card .card-content h4 {
            color: #333;
            margin-bottom: 0.2rem;
        }

        .floating-card .card-content p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }

        .card-1 {
            top: 10%;
            left: -10%;
            animation-delay: 0s;
        }

        .card-2 {
            bottom: 10%;
            right: -10%;
            animation-delay: 1s;
        }

        /* Shapes */
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(60px);
            z-index: 1;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            top: -100px;
            right: -100px;
            background: rgba(255, 255, 255, 0.2);
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            bottom: -50px;
            left: -50px;
            background: rgba(255, 255, 255, 0.15);
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.1);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: white;
            position: relative;
            z-index: 2;
        }

        .features .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .section-header p {
            color: #666;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            padding: 2.5rem 2rem;
            background: #f8f9fa;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }

        .feature-card h3 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta {
            padding: 100px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .cta .container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .cta h2 {
            font-size: 3rem;
            color: white;
            margin-bottom: 1.5rem;
        }

        .cta p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn-cta {
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-cta-primary {
            background: white;
            color: #667eea;
        }

        .btn-cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-cta-secondary {
            border: 2px solid white;
            color: white;
        }

        .btn-cta-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.2);
        }

        .cta-shape {
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(60px);
        }

        .cta-shape-1 {
            top: -100px;
            right: -100px;
        }

        .cta-shape-2 {
            bottom: -100px;
            left: -100px;
        }

        /* Footer */
        .footer {
            background: #1a1a2e;
            color: white;
            padding: 60px 0 20px;
        }

        .footer .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            margin-top: 1rem;
        }

        .footer-links h4 {
            margin-bottom: 1.5rem;
            color: #fff;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #667eea;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #667eea;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
        }

        /* Animations */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .hero .container {
                grid-template-columns: 1fr;
                text-align: center;
                padding-top: 100px;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-stats {
                justify-content: center;
            }

            .floating-card {
                display: none;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-cta {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="container">
        <a href="/" class="navbar-brand">
            <div class="brand-icon">
                <i class="bi bi-check2-square"></i>
            </div>
            <span class="brand-text">TaskManager</span>
        </a>
        <div class="nav-links">
            <a href="#features" class="nav-link">Características</a>
            <a href="#about" class="nav-link">Acerca de</a>
            <a href="#contact" class="nav-link">Contacto</a>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="btn-outline">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn-outline">
                        Registrarse <i class="bi bi-arrow-right"></i>
                    </a>
                @endauth
            @endif
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <!-- Shapes -->
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>

    <div class="container">
        <div class="hero-content">
            <h1>
                Organiza tus<br>
                <span class="highlight">tareas escolares</span><br>
                de manera inteligente
            </h1>
            <p>
                TaskManager te ayuda a gestionar todas tus tareas académicas en un solo lugar.
                Nunca más olvides una entrega importante.
            </p>

            @guest
                <a href="{{ route('register') }}" class="btn-primary">
                    Comienza gratis <i class="bi bi-arrow-right"></i>
                </a>
            @else
                <a href="{{ url('/home') }}" class="btn-primary">
                    Ir al Dashboard <i class="bi bi-arrow-right"></i>
                </a>
            @endguest

            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">10k+</span>
                    <span class="stat-label">Estudiantes</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">50k+</span>
                    <span class="stat-label">Tareas</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Satisfacción</span>
                </div>
            </div>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                 alt="TaskManager Dashboard">

            <div class="floating-card card-1">
                <i class="bi bi-check-circle-fill" style="color: #4CAF50;"></i>
                <div class="card-content">
                    <h4>¡Tarea completada!</h4>
                    <p>Matemáticas - Álgebra</p>
                </div>
            </div>

            <div class="floating-card card-2">
                <i class="bi bi-exclamation-triangle-fill" style="color: #FF9800;"></i>
                <div class="card-content">
                    <h4>Entrega mañana</h4>
                    <p>Historia - Ensayo final</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="features">
    <div class="container">
        <div class="section-header">
            <h2>Todo lo que necesitas para organizarte</h2>
            <p>TaskManager viene con todas las herramientas que necesitas para gestionar tu vida académica de manera eficiente.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-list-check"></i>
                </div>
                <h3>Gestión de Tareas</h3>
                <p>Crea, edita y elimina tareas fácilmente. Mantén un registro completo de todas tus responsabilidades académicas.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h3>Calendario Integrado</h3>
                <p>Visualiza todas tus entregas en un calendario interactivo. Nunca más pierdas una fecha importante.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-bell"></i>
                </div>
                <h3>Recordatorios</h3>
                <p>Configura recordatorios para tus tareas más importantes. Recibe notificantes antes de las entregas.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-graph-up"></i>
                </div>
                <h3>Estadísticas</h3>
                <p>Visualiza tu progreso con gráficas interactivas. Identifica tus materias con más carga de trabajo.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-cloud-arrow-up"></i>
                </div>
                <h3>Almacenamiento en la Nube</h3>
                <p>Tus tareas están seguras en la nube. Accede a ellas desde cualquier dispositivo, en cualquier momento.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3>Seguridad</h3>
                <p>Tus datos están protegidos con los más altos estándares de seguridad. Solo tú puedes acceder a tu información.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta">
    <div class="cta-shape cta-shape-1"></div>
    <div class="cta-shape cta-shape-2"></div>

    <div class="container">
        <h2>¿Listo para organizar tu vida académica?</h2>
        <p>Únete a miles de estudiantes que ya están usando TaskManager para gestionar sus tareas.</p>

        <div class="cta-buttons">
            @guest
                <a href="{{ route('register') }}" class="btn-cta btn-cta-primary">
                    Crear cuenta gratis <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('login') }}" class="btn-cta btn-cta-secondary">
                    Iniciar sesión
                </a>
            @else
                <a href="{{ url('/home') }}" class="btn-cta btn-cta-primary">
                    Ir al Dashboard <i class="bi bi-arrow-right"></i>
                </a>
            @endguest
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer" id="contact">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="/" class="navbar-brand" style="color: white;">
                    <div class="brand-icon" style="background: #667eea;">
                        <i class="bi bi-check2-square"></i>
                    </div>
                    <span class="brand-text" style="color: white;">TaskManager</span>
                </a>
                <p>Organiza tus tareas escolares de manera inteligente y eficiente.</p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-github"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Producto</h4>
                <ul>
                    <li><a href="#features">Características</a></li>
                    <li><a href="#">Precios</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Soporte</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Compañía</h4>
                <ul>
                    <li><a href="#">Acerca de</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Carreras</a></li>
                    <li><a href="#">Prensa</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Términos</a></li>
                    <li><a href="#">Privacidad</a></li>
                    <li><a href="#">Cookies</a></li>
                    <li><a href="#">Licencias</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} TaskManager. Todos los derechos reservados. Hecho con <i class="bi bi-heart-fill" style="color: #ff4444;"></i> para estudiantes</p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Intersection Observer for animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    document.querySelectorAll('.feature-card, .hero-content, .hero-image').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
</script>
</body>
</html>
