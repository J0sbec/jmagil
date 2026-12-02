<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Alarma</title>
    <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
</head>

<body onload="control('{{ $accion }}')">
    <script>
        const options = {
            connectTimeout: 4000,
            clientId: 'mqttx_' + Math.random().toString(16).substr(2, 8),
            keepalive: 60,
            clean: true,
        };

        const WebSocket_URL = 'ws://broker.emqx.io:8083/mqtt';
        const client = mqtt.connect(WebSocket_URL, options);

        client.on('connect', () => {
            console.log('Conectado a MQTT');
        });

        function control(accion) {
            let topic = "";
            let estado = "";

            switch (parseInt(accion)) { // Aseguramos que sea un número
                case 0:
                    topic = "alarma/control/buzzerEntrada";
                    estado = "apagar";
                    break;
                case 1:
                    topic = "alarma/control/buzzerEntrada";
                    estado = "encender";
                    break;
                case 2:
                    topic = "alarma/control/buzzerPasilloIzquierdo";
                    estado = "apagar";
                    break;
                case 3:
                    topic = "alarma/control/buzzerPasilloIzquierdo";
                    estado = "encender";
                    break;
                case 4:
                    topic = "alarma/control/buzzerPasilloDerecho";
                    estado = "apagar";
                    break;
                case 5:
                    topic = "alarma/control/buzzerPasilloDerecho";
                    estado = "encender";
                    break;
                default:
                    console.error("Acción inválida:", accion);
                    return;
            }

            client.publish(topic, estado, (error) => {
                if (error) console.error("Error al publicar", error);
                else console.log(`Comando enviado: ${topic} -> ${estado}`);
            });
        }
    </script>

</body>

</html>