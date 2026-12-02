# Sistema IoT de Control y Monitoreo de Alarmas (Jmagil)

Ecosistema tecnológico desarrollado en equipo para la gestión remota y monitoreo en tiempo real de sistemas de seguridad por zonas. El proyecto integra un backend y portal web en Laravel, comunicación mediante protocolo MQTT y HTTP, y firmware embebido en microcontroladores ESP32 con sensores de movimiento PIR.

## Arquitectura del sistema
* **Backend y Portal Web (Laravel):** API REST (`/api/apiRegistros`) y plataforma administrativa encargada de la autenticación de usuarios, control de estado de las alarmas y almacenamiento de registros históricos con fecha y hora.
* **Firmware Embebido (ESP32):** Código en C++ encargado de la lectura de sensores PIR independientes por zona (entrada, pasillo derecho y pasillo izquierdo), activación de alarmas sonoras (buzzers), sincronización horaria mediante NTP, suscripción a tópicos MQTT para control remoto y envío de alertas en formato JSON hacia la API.
* **Aplicación Móvil (Ecosistema completo):** Cliente móvil conectado al sistema para el encendido, apagado y bloqueo remoto de zonas, así como la consulta de bitácoras de movimiento (este repositorio contiene el código fuente del backend web y del firmware del microcontrolador).

## Funcionalidades principales
* **Detección de movimiento por zonas:** Monitoreo independiente de tres áreas físicas mediante sensores PIR conectados al ESP32.
* **Control y bloqueo remoto:** Activación, desactivación y bloqueo manual de alertas sonoras por zona mediante comandos MQTT y peticiones HTTP.
* **Registro de eventos en tiempo real:** Envío automático de alertas con marca de tiempo sincronizada vía NTP hacia la base de datos en MySQL.
* **Portal de gestión:** Interfaz web con control de acceso para consultar el historial de eventos y administrar el estado del sistema.

## Stack Tecnológico
* **Backend:** PHP, Laravel (Arquitectura MVC), API REST
* **Base de datos:** MySQL
* **IoT y Hardware:** C++ (Arduino), ESP32, Protocolo MQTT, HTTPClient, NTPClient, ArduinoJson
* **Frontend Web:** HTML5, CSS3, JavaScript, Blade

## Autor
* **Joshua Durán Ruiz** – [@J0sbec](https://github.com/J0sbec)
