<!DOCTYPE html>
<html>
<head>
    <title>Impresión</title>
    <!-- Agregamos el script para que dispare el cuadro de impresión al cargar -->
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
    <style>
        body { font-family: sans-serif; padding: 30px; }
        /* Si quieres que se vea igual a tu foto de extractos, 
           asegúrate de que aquí no haya clases de bootstrap que escondan el contenido */
    </style>
</head>
<body onload="window.print()">
    <!-- Encabezado que se ve en la foto -->
    <div style="text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px;">
        <h2>SINDICATO DE TRANSPORTE</h2>
        <h3>HISTORIAL DE SANCIONES</h3>
    </div>

    <!-- Datos del Socio -->
    <div style="margin-bottom: 20px;">
        <p><strong>Socio:</strong> {{ $socio->nombre_completo }}</p>
        <p><strong>Código:</strong> {{ $socio->codigo }} | <strong>C.I.:</strong> {{ $socio->ci }}</p>
        <p><strong>Grupo:</strong> {{ $socio->grupo->nombre ?? 'N/A' }}</p>
        @if($socio->tipo_socio == 'Propietario')
            <p><strong>Vehículo:</strong> {{ $socio->vehiculo }} | <strong>Placa:</strong> {{ $socio->placa }}</p>
        @endif
    </div>

    <!-- Tabla -->
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr style="background: #f2f2f2;">
                <th>Fecha</th>
                <th>Reglamento/Falta</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($socio->sanciones as $sancion)
            <tr>
                <td style="padding: 5px;">{{ \Carbon\Carbon::parse($sancion->fecha_sancion)->format('d/m/Y') }}</td>
                <td style="padding: 5px;">{{ $sancion->reglamento->descripcion ?? 'N/A' }}</td>
                <td style="padding: 5px;">{{ $sancion->observaciones }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>