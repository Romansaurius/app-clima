<!-- Actualizado - 2024 -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Clima</title>
    <link rel="stylesheet" href="interface.css">
</head>
<body>
    <header>
        <h1>App Clima</h1>
        <p>Datos meteorológicos en tiempo real</p>
    </header>

    <div id="controls">
        <div id="temp">
            <div class="metric-title">Temperatura</div>
            <div id="temp-int">00</div>
            <div id="temp-col">
                <div id="temp-unit">ºC</div>
                <div id="temp-dec">.00</div>
            </div>
        </div>
        <div id="humedad">
            <div class="metric-title">Humedad</div>
            <div id="humedad-int">00</div>
            <div id="humedad-col">
                <div id="humedad-unit">%</div>
                <div id="humedad-dec">.00</div>
            </div>
        </div>
        <div id="viento">
            <div class="metric-title">Viento</div>
            <div id="viento-int">00</div>
            <div id="viento-col">
                <div id="viento-unit">km/h</div>
                <div id="viento-dec">.00</div>
            </div>
        </div>
        <div id="incendio">
            <div class="metric-title">Riesgo de Incendio</div>
            <div id="incendio-int">00</div>
            <div id="incendio-col">
                <div id="incendio-unit">%</div>
                <div id="incendio-dec">.00</div>
            </div>
        </div>
    </div>
    <script src="refresh.js"></script>
</body>
</html>