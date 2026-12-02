<?php

namespace App\Services;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MqttService
{
    protected $mqttClient;

    public function __construct()
    {
        $server = 'broker.emqx.io'; // Dirección del broker MQTT
        $port = 1883;
        $clientId = 'laravelClient';

        $settings = new ConnectionSettings();
        $this->mqttClient = new MqttClient($server, $port, $clientId);
        $this->mqttClient->connect($settings);
    }

    public function listenForMessages()
    {
        $topics = [
            'alarma/movimiento/zona1',
            'alarma/movimiento/zona2',
            'alarma/movimiento/zona3'
        ];

        foreach ($topics as $topic) {
            $this->mqttClient->subscribe($topic, function (string $topic, string $message) {
                Log::info("Mensaje recibido en {$topic}: {$message}");
            
                $data = json_decode($message, true);
            
                if (isset($data['zona']) && isset($data['fecha']) && isset($data['hora'])) {
                    Log::info("Datos decodificados correctamente: " . json_encode($data));
            
                    $response = Http::post('http://127.0.0.1:8000/api/apiRegistros', [
                        'zona' => $data['zona'],
                        'fecha' => $data['fecha'],
                        'hora' => $data['hora'],
                    ]);
            
                    Log::info("Respuesta de la API: " . $response->body());
                } else {
                    Log::error("Error: JSON mal formado o campos faltantes");
                }
            }, 0);
            
        }

        $this->mqttClient->loop();
    }
}
