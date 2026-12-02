<?php
namespace App\Http\Controllers;

use App\Services\MqttService;
use Illuminate\Http\Request;

class MqttController extends Controller
{
    protected $mqttService;

    public function __construct(MqttService $mqttService)
    {
        $this->mqttService = $mqttService;
    }

    public function sendMessage(Request $request)
    {
        $topic = env('MQTT_TOPIC');
        $message = $request->input('message');
        
        // Enviar el mensaje al broker MQTT
        $this->mqttService->sendMessage($topic, $message);

        return redirect('/send-message-form')->with('status', 'Mensaje enviado con éxito');
    }
}

