<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/app.css'])
    <title>Página Informativa</title>
    <style>
        /* Fondo degradado para la página */
        body {
            background: linear-gradient(to bottom, #6A1B9A, #AB47BC);
            color: white;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.9) !important;
        }

        /* Estilo para los cards */
        .p-4.bg-light {
            background-color: #D1C4E9 !important;
        }

        /* Botones */
        .btn-link {
            color: #7B1FA2;
        }

        .btn-link:hover {
            color: #E1BEE7;
        }

        /* Botón rojo de desactivación */
        .btn-danger {
            background-color: #B71C1C;
        }

        .btn-danger:hover {
            background-color: #901e2e;
        }

        /* Estilo de los textos */
        .text-muted {
            color: #E8F5E9;
        }

        /* Imagen del logo */
        .img-fluid {
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Pie de página */
        footer {
            background-color: #7B1FA2;
        }

        footer p {
            color: white;
        }

        footer a {
            color: #E1BEE7;
        }
    </style>
</head>

<body>
    <!-- Barra de Navegación -->
    <nav class="navbar navbar-dark">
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

    <!-- Contenedor Principal -->
    <div class="container mt-4">
        <div class="row">
            <!-- Columna de Información -->
            <div class="col-md-6">
                <h4 class="fw-bold mb-3">SHATUCKS PRESENTA</h4>

                <!-- Descripción del Proyecto -->
                <div class="p-4 border bg-light rounded-3 shadow-sm mb-3">
                    <h5 class="fw-semibold mb-2">JMAGIL APM</h5>
                    <p class="text-muted mb-2">JMAGIL APM (de las iniciales Joshua Motion Alarm Gael Ismael Luna Alarma Por Movimiento)
                        es un sistema de alarma por movimiento desarrollado con la placa ESP32, sensores PIR 505 y buzzer. La programación
                        se realizó utilizando la plataforma Arduino, Laravel (framework PHP), Android Studio y un medio de mensajería MQTT,
                        en nuestro caso, MQTTX. Toda la información se guarda en una base de datos MongoDB.</p>
                    <p class="text-muted mb-2">Se creó una maqueta para la visualización del sistema. A continuación se presenta el diseño:</p>
                    <img src="{{ asset('images/disenio.png') }}" class="img-fluid rounded-3 shadow" alt="Diseño del Proyecto">
                    <p class="text-muted mb-2">El tiempo total de desarrollo fue de 4 semanas.</p>
                </div>

                <!-- Personas Involucradas -->
                <div class="p-4 border bg-light rounded-3 shadow-sm">
                    <h5 class="fw-semibold mb-2">Personas Involucradas</h5>
                    <ul class="text-muted mb-0">
                        <li>Joshua Duran Ruiz</li>
                        <li>Gael Graciano R.</li>
                        <li>Luna Amarantha Cruz Núñez</li>
                        <li>Izmael Nieves Zanches</li>
                    </ul>
                </div>
            </div>

            <!-- Columna de Imagen -->
            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <img src="{{ asset('images/jmagilLogo.jpg') }}" class="img-fluid rounded-3 shadow" alt="Logo del Proyecto">
            </div>
        </div>
    </div>

    <!-- Pie de Página -->
    <footer class="bg-dark text-white text-center p-3">
        <p>Contacto: <a href="mailto:shattucksAPM@gmail.com" class="text-white">shattucksAPM@gmail.com</a></p>
        <p>&copy; 2025 Shattucks. Todos los derechos reservados.</p>
    </footer>
</body>

</html>
