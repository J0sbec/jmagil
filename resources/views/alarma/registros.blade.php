<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <title>Registro Alertas</title>
    <style>
        /* Fondo con degradado */
        body {
            background: linear-gradient(to bottom, #6A1B9A, #AB47BC);
            color: white;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.9) !important;
        }

        /* Tabla */
        .table {
            background-color: #D1C4E9;
            color: black;
        }

        .table th {
            background-color: #7B1FA2;
            color: white;
        }

        .table tbody tr:hover {
            background-color: #E1BEE7;
        }

        /* Botón rojo de eliminar */
        .btn-danger {
            background-color: #B71C1C;
            border-color: #901e2e;
        }

        .btn-danger:hover {
            background-color: #901e2e;
            border-color: #7B1FA2;
        }

        /* Contenedor */
        .container {
            background-color: #D1C4E9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h1, h2 {
            color: white;
        }
    </style>
</head>

<body>
    <!-- Barra de Navegación -->
    <nav class="navbar navbar-dark w-100 position-absolute top-0">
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

    <div class="container mt-5">
        <h1 class="text-center">Registro Alertas</h1>

        @if (Auth::guest())
        <script>
            window.location.href = '../';
        </script>
        @endif

        <h2 class="mb-4">Lista de registros</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Zona</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registros as $registro)
                <tr>
                    <td>{{$registro->zona }}</td>
                    <td>{{$registro->fecha}}</td>
                    <td>{{$registro->hora}}</td>
                    <td>
                        <form action="{{ route('registros.delete', $registro->_id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Borrar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
    const options = {
        connectTimeout: 4000,
        clientId: 'mqttx_e7313a0c',
        keepalive: 60,
        clean: true,
    };

    const WebSocket_URL = 'ws://broker.emqx.io:8083/mqtt';
    const client = mqtt.connect(WebSocket_URL, options);

    client.on('connect', () => {
        console.log('Conectado a MQTT');

        // Suscribirse a los tópicos de eventos de los sensores
        client.subscribe("alarma/movimiento/pasilloDerecho");
        client.subscribe("alarma/movimiento/entrada");
        client.subscribe("alarma/movimiento/pasilloIzquierdo");
    });

    client.on('message', (topic, message) => {
        console.log('mensaje recibido');
        console.log(datos.zona);
        console.log(datos.fecha);
        console.log(datos.hora);
    });
</script>

</html>
