<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TaskManager') }} - Registro</title>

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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Elementos decorativos */
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(60px);
            z-index: 0;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            top: -150px;
            right: -150px;
        }

        .shape-2 {
            width: 500px;
            height: 500px;
            bottom: -200px;
            left: -200px;
        }

        .shape-3 {
            width: 300px;
            height: 300px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 10;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Lado izquierdo - Formulario */
        .form-side {
            padding: 50px 40px;
            background: white;
        }

        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            transform: rotate(-5deg);
            transition: transform 0.3s;
        }

        .logo:hover .logo-icon {
            transform: rotate(0deg);
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-header h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #666;
            font-size: 1rem;
        }

        .form-header p a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .form-header p a:hover {
            text-decoration: underline;
        }

        /* Progress Bar */
        .progress-container {
            margin-bottom: 30px;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .step::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 1;
        }

        .step:first-child::before {
            left: 50%;
        }

        .step:last-child::before {
            right: 50%;
        }

        .step.active::before {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .step-number {
            width: 30px;
            height: 30px;
            background: #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            position: relative;
            z-index: 2;
            color: #666;
            font-weight: 600;
            transition: all 0.3s;
        }

        .step.active .step-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .step-label {
            font-size: 0.85rem;
            color: #999;
        }

        .step.active .step-label {
            color: #667eea;
            font-weight: 500;
        }

        /* Formulario */
        .form-step {
            display: block;
        }

        .form-step.hidden {
            display: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.2rem;
            transition: color 0.3s;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 14px 15px 14px 50px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }

        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .input-group input.is-invalid,
        .input-group select.is-invalid {
            border-color: #dc3545;
        }

        .password-strength {
            margin-top: 10px;
        }

        .strength-bar {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 5px;
        }

        .strength-progress {
            height: 100%;
            width: 0;
            transition: width 0.3s, background 0.3s;
        }

        .strength-progress.weak {
            background: #dc3545;
            width: 33.33%;
        }

        .strength-progress.medium {
            background: #ffc107;
            width: 66.66%;
        }

        .strength-progress.strong {
            background: #28a745;
            width: 100%;
        }

        .strength-text {
            font-size: 0.85rem;
            color: #666;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 20px 0;
        }

        .terms-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: #667eea;
        }

        .terms-checkbox label {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .terms-checkbox a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .terms-checkbox a:hover {
            text-decoration: underline;
        }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-register i {
            transition: transform 0.3s;
        }

        .btn-register:hover i {
            transform: translateX(5px);
        }

        .btn-next {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-prev {
            width: 100%;
            padding: 16px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            color: #666;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-prev:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .navigation-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 20px;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #666;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Lado derecho - Banner */
        .banner-side {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 50px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .banner-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><path d="M20 20 L80 20 L80 80 L20 80 Z" fill="none" stroke="white" stroke-width="2"/><circle cx="50" cy="50" r="20" fill="none" stroke="white" stroke-width="2"/></svg>') repeat;
            background-size: 50px 50px;
            opacity: 0.1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
        }

        .banner-title {
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .banner-features {
            margin: 30px 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .feature-text h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .feature-text p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .testimonial {
            margin-top: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .author-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .author-info h4 {
            font-size: 1rem;
            margin-bottom: 2px;
        }

        .author-info p {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .container {
                grid-template-columns: 1fr;
            }

            .banner-side {
                display: none;
            }

            .form-side {
                padding: 40px 30px;
            }
        }

        /* Loading spinner */
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-register.loading .spinner,
        .btn-next.loading .spinner {
            display: inline-block;
        }

        .btn-register.loading span,
        .btn-next.loading span {
            display: none;
        }
    </style>
</head>
<body>
<!-- Elementos decorativos -->
<div class="shape shape-1"></div>
<div class="shape shape-2"></div>
<div class="shape shape-3"></div>

<div class="container">
    <!-- Lado izquierdo - Formulario -->
    <div class="form-side">
        <div class="form-header">
            <a href="/" class="logo">
                <div class="logo-icon">
                    <i class="bi bi-check2-square"></i>
                </div>
                <span class="logo-text">TaskManager</span>
            </a>

            <h2>Crear cuenta</h2>
            <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
        </div>

        <!-- Progress Steps -->
        <div class="progress-container">
            <div class="progress-steps">
                <div class="step active" id="step1-indicator">
                    <div class="step-number">1</div>
                    <div class="step-label">Cuenta</div>
                </div>
                <div class="step" id="step2-indicator">
                    <div class="step-number">2</div>
                    <div class="step-label">Perfil</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Paso 1: Información básica -->
            <div class="form-step" id="step1">
                <div class="form-group">
                    <label for="name">
                        <i class="bi bi-person-fill"></i> Nombre completo
                    </label>
                    <div class="input-group">
                        <i class="bi bi-person"></i>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Ej. Juan Pérez"
                               class="@error('name') is-invalid @enderror"
                               required
                               autocomplete="name"
                               autofocus>
                    </div>
                    @error('name')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="bi bi-envelope-fill"></i> Correo electrónico
                    </label>
                    <div class="input-group">
                        <i class="bi bi-envelope"></i>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="ejemplo@correo.com"
                               class="@error('email') is-invalid @enderror"
                               required
                               autocomplete="email">
                    </div>
                    @error('email')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <button type="button" class="btn-next" id="nextBtn">
                    Continuar <i class="bi bi-arrow-right"></i>
                    <div class="spinner"></div>
                </button>
            </div>

            <!-- Paso 2: Contraseña y términos -->
            <div class="form-step hidden" id="step2">
                <div class="form-group">
                    <label for="password">
                        <i class="bi bi-lock-fill"></i> Contraseña
                    </label>
                    <div class="input-group">
                        <i class="bi bi-lock"></i>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Mínimo 8 caracteres"
                               class="@error('password') is-invalid @enderror"
                               required
                               autocomplete="new-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('password')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #999; cursor: pointer;">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-progress" id="strengthProgress"></div>
                        </div>
                        <span class="strength-text" id="strengthText">Ingresa una contraseña</span>
                    </div>
                    @error('password')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password-confirm">
                        <i class="bi bi-lock-fill"></i> Confirmar contraseña
                    </label>
                    <div class="input-group">
                        <i class="bi bi-lock"></i>
                        <input type="password"
                               id="password-confirm"
                               name="password_confirmation"
                               placeholder="Repite tu contraseña"
                               required
                               autocomplete="new-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('password-confirm')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #999; cursor: pointer;">
                            <i class="bi bi-eye" id="toggleConfirmIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="terms-checkbox">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms">
                        Acepto los <a href="#">Términos de servicio</a> y la
                        <a href="#">Política de privacidad</a>
                    </label>
                </div>

                <div class="navigation-buttons">
                    <button type="button" class="btn-prev" id="prevBtn">
                        <i class="bi bi-arrow-left"></i> Atrás
                    </button>
                    <button type="submit" class="btn-register" id="submitBtn">
                        <span>Registrarse</span>
                        <i class="bi bi-check-circle"></i>
                        <div class="spinner"></div>
                    </button>
                </div>
            </div>

            <div class="login-link">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
            </div>
        </form>
    </div>

    <!-- Lado derecho - Banner -->
    <div class="banner-side">
        <div class="banner-content">
            <h2 class="banner-title">
                Únete a miles de estudiantes que ya organizan sus tareas
            </h2>

            <div class="banner-features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Gestión completa</h4>
                        <p>Organiza todas tus tareas en un solo lugar</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-bell"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Recordatorios inteligentes</h4>
                        <p>Nunca olvides una entrega importante</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Estadísticas detalladas</h4>
                        <p>Visualiza tu progreso académico</p>
                    </div>
                </div>
            </div>

            <div class="testimonial">
                <p class="testimonial-text">
                    "Desde que uso TaskManager, he mejorado mis calificaciones. La organización es clave y esta app me ayuda mucho."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="bi bi-person"></i>
                    </div>
                    <div class="author-info">
                        <h4>Carlos Rodríguez</h4>
                        <p>Estudiante de Medicina</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Multi-step form
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step1Indicator = document.getElementById('step1-indicator');
    const step2Indicator = document.getElementById('step2-indicator');
    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');

    nextBtn.addEventListener('click', function() {
        // Validar paso 1
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;

        if (!name || !email) {
            alert('Por favor completa todos los campos');
            return;
        }

        if (!email.includes('@')) {
            alert('Ingresa un email válido');
            return;
        }

        // Cambiar al paso 2
        step1.classList.add('hidden');
        step2.classList.remove('hidden');
        step1Indicator.classList.remove('active');
        step2Indicator.classList.add('active');
    });

    prevBtn.addEventListener('click', function() {
        step2.classList.add('hidden');
        step1.classList.remove('hidden');
        step2Indicator.classList.remove('active');
        step1Indicator.classList.add('active');
    });

    // Password strength checker
    const passwordInput = document.getElementById('password');
    const strengthProgress = document.getElementById('strengthProgress');
    const strengthText = document.getElementById('strengthText');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;

        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/)) strength++;
        if (password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;

        strengthProgress.className = 'strength-progress';

        if (password.length === 0) {
            strengthProgress.style.width = '0';
            strengthText.textContent = 'Ingresa una contraseña';
        } else if (strength <= 2) {
            strengthProgress.classList.add('weak');
            strengthText.textContent = 'Contraseña débil';
        } else if (strength <= 4) {
            strengthProgress.classList.add('medium');
            strengthText.textContent = 'Contraseña media';
        } else {
            strengthProgress.classList.add('strong');
            strengthText.textContent = 'Contraseña fuerte';
        }
    });

    // Toggle password visibility
    function togglePassword(fieldId) {
        const input = document.getElementById(fieldId);
        const icon = fieldId === 'password' ?
            document.getElementById('togglePasswordIcon') :
            document.getElementById('toggleConfirmIcon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // Loading spinner on form submit
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });

    // Animación de entrada
    const inputs = document.querySelectorAll('.input-group input');
    inputs.forEach((input, index) => {
        input.style.animation = `slideIn 0.5s ease ${index * 0.1}s both`;
    });

    @if($errors->any())
    // Si hay errores, mostrar el paso correcto
    @if($errors->has('password') || $errors->has('terms'))
    step1.classList.add('hidden');
    step2.classList.remove('hidden');
    step1Indicator.classList.remove('active');
    step2Indicator.classList.add('active');
    @endif
    @endif
</script>

<style>
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .hidden {
        display: none;
    }

    .password-toggle {
        transition: color 0.3s;
    }

    .password-toggle:hover {
        color: #667eea !important;
    }
</style>
</body>
</html>
