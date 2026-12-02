#include <WiFi.h>
#include <HTTPClient.h>
#include <PubSubClient.h>
#include <ArduinoJson.h>
#include <WiFiUdp.h>
#include <NTPClient.h>
#include <TimeLib.h>
#include <WebServer.h>

// WiFi (Configurar credenciales locales)
const char* ssid = "TU_RED_WIFI";
const char* password = "TU_PASSWORD_WIFI";

// MQTT
const char* mqtt_server = "broker.emqx.io";
const int mqtt_port = 1883;
WiFiClient espClient;
PubSubClient client(espClient);

// Web Server
WebServer server(80);

// API Laravel
const char* serverName = "http://TU_IP_SERVIDOR:8000/api/apiRegistros";

// Pines
const int sensorPasilloDerecho = 32;
const int sensorEntrada = 35;
const int sensorPasilloIzquierdo = 34;
const int buzzerPasilloDerecho = 12;
const int buzzerEntrada = 13;
const int buzzerPasilloIzquierdo = 14;

// Estados de sensores y buzzers
bool estadoPrevioPIR1 = false;
bool estadoPrevioPIR2 = false;
bool estadoPrevioPIR3 = false;
bool buzzerPasilloDerechoEncendido = false;
bool buzzerEntradaEncendido = false;
bool buzzerPasilloIzquierdoEncendido = false;

// Bloqueo manual (por app)
bool buzzerEntradaBloqueado = false;
bool buzzerPasilloDerechoBloqueado = false;
bool buzzerPasilloIzquierdoBloqueado = false;

// NTP
WiFiUDP ntpUDP;
NTPClient timeClient(ntpUDP, "pool.ntp.org", -6 * 3600, 3600000);

void setup() {
  Serial.begin(9600);
  WiFi.begin(ssid, password);

  Serial.print("Conectando a WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.print(".");
  }
  Serial.println("\nWiFi Conectado!");
  Serial.println("IP local: " + WiFi.localIP().toString());

  client.setServer(mqtt_server, mqtt_port);
  client.setCallback(callback);

  pinMode(sensorPasilloDerecho, INPUT);
  pinMode(sensorEntrada, INPUT);
  pinMode(sensorPasilloIzquierdo, INPUT);
  pinMode(buzzerPasilloDerecho, OUTPUT);
  pinMode(buzzerEntrada, OUTPUT);
  pinMode(buzzerPasilloIzquierdo, OUTPUT);

  digitalWrite(buzzerPasilloDerecho, LOW);
  digitalWrite(buzzerEntrada, LOW);
  digitalWrite(buzzerPasilloIzquierdo, LOW);

  reconnect();
  timeClient.begin();
  timeClient.update();

  // Rutas HTTP para app móvil
  server.on("/encender", handleEncender);
  server.on("/apagar", handleApagar);
  server.on("/ip", handleIP);
  server.begin();
}

void loop() {
  if (!client.connected()) reconnect();
  client.loop();
  server.handleClient();

  verificarSensor(sensorPasilloDerecho, "pasilloDerecho", buzzerPasilloDerecho, estadoPrevioPIR1, buzzerPasilloDerechoEncendido, buzzerPasilloDerechoBloqueado);
  verificarSensor(sensorEntrada, "entrada", buzzerEntrada, estadoPrevioPIR2, buzzerEntradaEncendido, buzzerEntradaBloqueado);
  verificarSensor(sensorPasilloIzquierdo, "pasilloIzquierdo", buzzerPasilloIzquierdo, estadoPrevioPIR3, buzzerPasilloIzquierdoEncendido, buzzerPasilloIzquierdoBloqueado);

  digitalWrite(buzzerPasilloDerecho, buzzerPasilloDerechoEncendido ? HIGH : LOW);
  digitalWrite(buzzerEntrada, buzzerEntradaEncendido ? HIGH : LOW);
  digitalWrite(buzzerPasilloIzquierdo, buzzerPasilloIzquierdoEncendido ? HIGH : LOW);

  delay(5000);
}

void verificarSensor(int sensor, String zona, int buzzer, bool &estadoPrevio, bool &buzzerEncendido, bool buzzerBloqueado) {
  int estadoActual = digitalRead(sensor);

  if (estadoActual == HIGH && !estadoPrevio) {
    Serial.println("Movimiento detectado en " + zona);

    if (!buzzerBloqueado) {
      buzzerEncendido = true;
      enviarAlerta(zona);
    } else {
      Serial.println("Buzzer bloqueado, no se activa");
    }

    estadoPrevio = true;
  }

  if (estadoActual == LOW) {
    estadoPrevio = false;
  }
}

void enviarAlerta(String zona) {
  timeClient.update();
  String fecha = String(day(timeClient.getEpochTime())) + "-" + String(month(timeClient.getEpochTime())) + "-" + String(year(timeClient.getEpochTime()));
  String hora = String(hour(timeClient.getEpochTime())) + ":" + String(minute(timeClient.getEpochTime())) + ":" + String(second(timeClient.getEpochTime()));

  StaticJsonDocument<200> doc;
  doc["zona"] = zona;
  doc["fecha"] = fecha;
  doc["hora"] = hora;

  char payload[256];
  serializeJson(doc, payload);

  String topic = "alarma/movimiento/" + zona;
  client.publish(topic.c_str(), payload);
  Serial.println("Mensaje MQTT enviado: " + String(payload));

  enviarDatosAPI(zona, fecha, hora);
}

void enviarDatosAPI(String zona, String fecha, String hora) {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    http.begin(serverName);
    http.addHeader("Content-Type", "application/json");

    StaticJsonDocument<200> doc;
    doc["zona"] = zona;
    doc["fecha"] = fecha;
    doc["hora"] = hora;

    String jsonPayload;
    serializeJson(doc, jsonPayload);

    Serial.println("Enviando datos a la API: " + jsonPayload);
    int httpResponseCode = http.POST(jsonPayload);
    if (httpResponseCode > 0) {
      Serial.println("Respuesta de la API: " + http.getString());
    } else {
      Serial.println("Error HTTP: " + String(httpResponseCode));
    }
    http.end();
  } else {
    Serial.println("No hay conexión WiFi. No se pudo enviar la alerta.");
  }
}

void callback(char* topic, byte* payload, unsigned int length) {
  String mensaje;
  for (int i = 0; i < length; i++) mensaje += (char)payload[i];

  Serial.println("Comando MQTT recibido: " + String(topic) + " -> " + mensaje);

  if (String(topic) == "alarma/control/buzzerPasilloDerecho") {
    buzzerPasilloDerechoEncendido = (mensaje == "encender");
  } else if (String(topic) == "alarma/control/buzzerEntrada") {
    buzzerEntradaEncendido = (mensaje == "encender");
  } else if (String(topic) == "alarma/control/buzzerPasilloIzquierdo") {
    buzzerPasilloIzquierdoEncendido = (mensaje == "encender");
  }
}

void reconnect() {
  while (!client.connected()) {
    Serial.print("Conectando a MQTT...");
    if (client.connect("ESP32_Alarma")) {
      Serial.println("Conectado!");
      client.subscribe("alarma/control/buzzerPasilloDerecho");
      client.subscribe("alarma/control/buzzerEntrada");
      client.subscribe("alarma/control/buzzerPasilloIzquierdo");
    } else {
      Serial.println("Fallo. Reintentando...");
      delay(5000);
    }
  }
}

void handleApagar() {
  String zona = server.arg("zona");
  Serial.println("HTTP /apagar -> " + zona);

  if (zona == "entrada") {
    buzzerEntradaEncendido = false;
    buzzerEntradaBloqueado = true;
  } else if (zona == "pasilloDerecho") {
    buzzerPasilloDerechoEncendido = false;
    buzzerPasilloDerechoBloqueado = true;
  } else if (zona == "pasilloIzquierdo") {
    buzzerPasilloIzquierdoEncendido = false;
    buzzerPasilloIzquierdoBloqueado = true;
  }

  server.send(200, "text/plain", "Apagado y bloqueado: " + zona);
}

void handleEncender() {
  String zona = server.arg("zona");
  Serial.println("HTTP /encender -> " + zona);

  if (zona == "entrada") {
    buzzerEntradaBloqueado = false;
    estadoPrevioPIR2 = false;
    buzzerEntradaEncendido = false;
  } else if (zona == "pasilloDerecho") {
    buzzerPasilloDerechoBloqueado = false;
    estadoPrevioPIR1 = false;
    buzzerPasilloDerechoEncendido = false;
  } else if (zona == "pasilloIzquierdo") {
    buzzerPasilloIzquierdoBloqueado = false;
    estadoPrevioPIR3 = false;
    buzzerPasilloIzquierdoEncendido = false;
  }

  server.send(200, "text/plain", "Zona desbloqueada: " + zona);
}

void handleIP() {
  IPAddress ip = WiFi.localIP();
  String respuesta = "IP local del ESP32: " + ip.toString();
  Serial.println(respuesta);
  server.send(200, "text/plain", respuesta);
}