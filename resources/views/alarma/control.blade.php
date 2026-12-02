<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <title>Control de Alarma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Fondo con degradado */
        body {
    min-height: 100vh; /* Mínimo el 100% de la altura de la pantalla */
    background: linear-gradient(to bottom, #6A1B9A, #AB47BC);
    background-attachment: fixed; /* Fija el fondo para evitar cortes */
    color: white;
}


        /* Barra de navegación con más contraste */
        .navbar {
            background-color: rgba(0, 0, 0, 0.9) !important;
        }

        /* Cards */
        .card {
            background-color: #D1C4E9;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background-color: #7B1FA2;
            color: white;
            font-weight: bold;
        }

        .card-footer {
            background-color: #E1BEE7;
            color: black;
        }

        /* Botones */
        .btn-danger {
            background-color: #B71C1C;
            border-color: #901e2e;
        }

        .btn-danger:hover {
            background-color: #901e2e;
            border-color: #7B1FA2;
        }

        .btn-primary {
            background-color: #6A1B9A;
            border-color: #AB47BC;
        }

        .btn-primary:hover {
            background-color: #AB47BC;
            border-color: #E1BEE7;
        }
    </style>
</head>

<body>
    <!-- Barra de navegación fija en la parte superior -->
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

    <!-- Contenedor con margen superior para evitar la superposición -->
    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <!-- Zona 1: Entrada -->
            <div class="col-md-4">
                <form action="{{ route('control.accion', ['accion' => 1]) }}" method="post">
                    @csrf
                    <div class="card text-center">
                        <div class="card-header">
                            Zona de Alarma - Entrada
                        </div>
                        <div class="card-body">
                            <button type="submit" class="btn btn-danger">Encender</button>
                            <button type="submit" formaction="{{ route('control.accion', ['accion' => 0]) }}" class="btn btn-primary">Apagar</button>
                        </div>
                        <div class="card-footer">
                            Estado de la alarma
                        </div>
                    </div>
                </form>
            </div>

            <!-- Zona 2: Pasillo Izquierdo -->
            <div class="col-md-4">
                <form action="{{ route('control.accion', ['accion' => 3]) }}" method="post">
                    @csrf
                    <div class="card text-center">
                        <div class="card-header">
                            Zona de Alarma - Pasillo Izquierdo
                        </div>
                        <div class="card-body">
                            <button type="submit" class="btn btn-danger">Encender</button>
                            <button type="submit" formaction="{{ route('control.accion', ['accion' => 2]) }}" class="btn btn-primary">Apagar</button>
                        </div>
                        <div class="card-footer">
                            Estado de la alarma
                        </div>
                    </div>
                </form>
            </div>

            <!-- Zona 3: Pasillo Derecho -->
            <div class="col-md-4">
                <form action="{{ route('control.accion', ['accion' => 5]) }}" method="post">
                    @csrf
                    <div class="card text-center">
                        <div class="card-header">
                            Zona de Alarma - Pasillo Derecho
                        </div>
                        <div class="card-body">
                            <button type="submit" class="btn btn-danger">Encender</button>
                            <button type="submit" formaction="{{ route('control.accion', ['accion' => 4]) }}" class="btn btn-primary">Apagar</button>
                        </div>
                        <div class="card-footer">
                            Estado de la alarma
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
