<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <title>Configuración Alertas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(to bottom, #6A1B9A, #AB47BC);
            background-attachment: fixed;
            color: white;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.9) !important;
        }

        .table {
            background-color: rgba(255, 255, 255, 0.9);
            color: black;
        }

        .card {
            background-color: #D1C4E9;
            color: black;
        }

        .btn-danger {
            background-color: #B71C1C;
            border: none;
        }

        .btn-primary {
            background-color: #7B1FA2;
            border: none;
        }
    </style>
</head>

<body>
    @php
    $role = request()->cookie('user_rol');
    if ($role != 'administrador') {
    echo '<script>
        window.location.href = "../";
    </script>';
    exit;
    }
    @endphp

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
        <h2 class="mb-4">Lista de configuraciones</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Zona</th>
                    <th>Hora Inicio de Activación</th>
                    <th>Hora Fin de Activación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($configuracion as $config)
                <tr>
                    <td>{{ $config->zona }}</td>
                    <td>{{ $config->hora_activacion_inicio }}</td>
                    <td>{{ $config->hora_activacion_fin }}</td>
                    <td>
                        <a href="{{ route('configuracion.editar', $config->_id) }}" class="btn btn-warning">Editar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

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

        const topic1 = "alarma/config/pasilloDerecho";
        const topic2 = "alarma/config/entrada";
        const topic3 = "alarma/config/pasilloIzquierdo";

        client.on('connect', () => {
            console.log('Conectado al broker MQTT');

            fetch('http://192.168.63.207:8000/api/apiConfiguracion')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta de la API');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log("Datos recibidos de la API:", data);

                    data.configuraciones.forEach(configuracion => {
                        const mensaje = {
                            zona: configuracion.zona,
                            estado: configuracion.estado,
                            hora_activacion_inicio: configuracion.hora_activacion_inicio,
                            hora_activacion_fin: configuracion.hora_activacion_fin,
                        };

                        console.log(`Publicando mensaje en el tema: ${configuracion.zona}`, mensaje);
                        switch (configuracion.zona) {
                            case 'entrada':
                                client.publish(topic2, JSON.stringify(mensaje), { qos: 1, retain: false });
                                break;
                            case 'pasilloIzquierdo':
                                client.publish(topic3, JSON.stringify(mensaje), { qos: 1, retain: false });
                                break;
                            case 'pasilloDerecho':
                                client.publish(topic1, JSON.stringify(mensaje), { qos: 1, retain: false });
                                break;
                            default:
                                console.log('Zona no reconocida:', configuracion.zona);
                        }
                    });
                })
                .catch(error => {
                    console.error('Error al consumir la API:', error);
                });
        });

        client.on('error', (error) => {
            console.error('Error de conexión al broker MQTT:', error);
        });
    </script>

</body>

</html>
