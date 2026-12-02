<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Configuración</title>
    <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/app.css', 'resources/css/auth.css'])
</head>
<body>
    <div class="container mt-4">
        <h2>Editar Configuración</h2>
        
        <form action="{{ route('configuracion.update', $configAlerta->_id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="zona" class="form-label">Zona</label>
                <input type="text" class="form-control" id="zona" name="zona" value="{{ $configAlerta->zona }}" readonly>
            </div>
            
            <div class="mb-3">
                <label for="hora_activacion_inicio" class="form-label">Hora Inicio de Activación</label>
                <input type="time" class="form-control" id="hora_activacion_inicio" name="hora_activacion_inicio" value="{{ $configAlerta->hora_activacion_inicio }}" required>
            </div>
            
            <div class="mb-3">
                <label for="hora_activacion_fin" class="form-label">Hora Fin de Activación</label>
                <input type="time" class="form-control" id="hora_activacion_fin" name="hora_activacion_fin" value="{{ $configAlerta->hora_activacion_fin }}" required>
            </div>
            
            <button type="submit" class="btn btn-success">Guardar Cambios</button>
            <a href="{{ route('configuracion') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>


</body>
</html>