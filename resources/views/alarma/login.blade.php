<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/app.css', 'resources/css/login.css'])
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(to bottom, #AB47BC, #E1BEE7);
            background-attachment: fixed;
            color: white;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.9) !important;
        }

        .btn-primary {
            background-color: #7B1FA2;
            border: none;
        }

        .btn-primary:hover {
            background-color: #6A1B9A;
        }

        .login-card {
            background-color: rgba(255, 255, 255, 0.9);
            color: black;
            border-radius: 12px;
            padding: 20px;
            max-width: 400px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .formulario-login,
        .formulario-registro {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
            position: absolute;
            width: 100%;
        }

        .formulario-login.active,
        .formulario-registro.active {
            opacity: 1;
            transform: scale(1);
            position: relative;
        }

        .toggle-link {
            color: #7B1FA2;
            cursor: pointer;
        }

        .toggle-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">
    <nav class="navbar navbar-dark w-100 position-fixed top-0">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('index') }}">Inicio</a>
            @if(Auth::check())
                <a class="navbar-brand" href="{{ route('registros') }}">Registros</a>
                <a class="navbar-brand" href="{{ route('control') }}">Control</a>
                <a class="navbar-brand" href="{{ route('configuracion') }}">Configuración</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link navbar-brand">Cerrar Sesión</button>
                </form>
            @else
                <a class="navbar-brand" href="{{ route('login') }}">Login</a>
            @endif
        </div>
    </nav>

    <div class="container mt-5 pt-5">
        <div id="auth-form" class="login-card mx-auto">
            <div class="formulario-login active">
                <div class="text-center mb-3">
                    <span class="d-inline-block bg-primary text-white rounded-circle p-3" style="font-size: 1.5rem;">🔒</span>
                </div>
                <h2 class="text-center fw-bold">Iniciar sesión</h2>
                <form action="{{ route('login.login') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Correo electrónico</label>
                        <input type="email" name="correo" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="password" class="form-control pe-5" required>
                            <button type="button" class="btn btn-outline-secondary border-0 bg-transparent position-absolute top-50 end-0 translate-middle-y me-4 p-2" onclick="togglePassword('password')">
                                👁
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
                </form>
                <div class="text-center mt-3">
                    <span class="toggle-link" onclick="toggleForm()">¿No tienes cuenta? Regístrate</span>
                </div>
            </div>

            <div class="formulario-registro">
                <div class="text-center mb-3">
                    <span class="d-inline-block bg-primary text-white rounded-circle p-3" style="font-size: 1.5rem;">📝</span>
                </div>
                <h2 class="text-center fw-bold">Registrarse</h2>
                <form action="{{ route('login.store') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email-reg" class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" id="email-reg" class="form-control" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <label for="password-reg" class="form-label">Contraseña</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="password-reg" class="form-control pe-5" required>
                            <button type="button" class="btn btn-outline-secondary border-0 bg-transparent position-absolute top-50 end-0 translate-middle-y me-4 p-2" onclick="togglePassword('password-reg')">
                                👁
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                </form>
                <div class="text-center mt-3">
                    <span class="toggle-link" onclick="toggleForm()">¿Ya tienes cuenta? Inicia sesión</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleForm() {
            const loginForm = document.querySelector('.formulario-login');
            const registerForm = document.querySelector('.formulario-registro');

            if (loginForm.classList.contains('active')) {
                loginForm.classList.remove('active');
                setTimeout(() => registerForm.classList.add('active'), 300); // Espera la animación
            } else {
                registerForm.classList.remove('active');
                setTimeout(() => loginForm.classList.add('active'), 300);
            }
        }

        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>
