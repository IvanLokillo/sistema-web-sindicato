<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Extracto de Socio - {{ $socio->codigo }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            margin: 0;
            padding: 20px;
        }
        .header-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo-img {
            max-height: 70px;
            margin-bottom: 5px;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 12px;
            margin: 2px 0;
        }
        .socio-info {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
            display: flex;
            justify-content: space-between;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            border-bottom: 1px solid #000;
            border-top: 1px solid #000;
            text-align: left;
            padding: 5px 0;
            font-size: 11px;
        }
        td {
            padding: 3px 0;
            font-size: 11px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

    @php
        $sindicato = \App\Models\Sindicato::first();
        $anioActual = \Carbon\Carbon::now('America/La_Paz')->year;
        
        $records = \App\Models\Recaudacion::where('socio_id', $socio->id)
            ->orderBy('fecha_emision', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $saldoAcumulado = 0;
        $saldoAnterior = 0;
        $movimientosEsteAnio = [];

        foreach ($records as $record) {
            $fechaEmision = \Carbon\Carbon::parse($record->fecha_emision);
            $venta = $record->monto;
            $cobro = ($record->estado == 'pendiente') ? 0 : $record->monto;

            $saldoAcumulado += $venta;
            $saldoAcumulado -= $cobro;
            if ($saldoAcumulado < 0) $saldoAcumulado = 0;

            if ($fechaEmision->year < $anioActual) {
                $saldoAnterior = $saldoAcumulado;
            } else {
                $movimientosEsteAnio[] = [
                    'fecha'    => $fechaEmision->format('d-m-Y'),
                    'numero'   => $record->id,
                    'concepto' => $record->numero_recibo ?? 'H.R. SEMANAL',
                    'venta'    => $venta,
                    'cobro'    => $cobro,
                    'saldo'    => $saldoAcumulado
                ];
            }
        }
    @endphp

    <div class="header-container">
        @if($sindicato && $sindicato->logo)
            <img src="{{ asset('storage/' . $sindicato->logo) }}" class="logo-img" alt="Logo">
        @else
            <h2 class="title">{{ $sindicato->nombre ?? 'SINDICATO MINISUR' }}</h2>
        @endif
        <div class="title" style="margin-top:5px;">Tarjeta de Socios</div>
        <div class="subtitle">(Expresado en Moneda Nacional)</div>
    </div>

    <div class="socio-info">
        <div>{{ $socio->codigo }} - {{ strtoupper($socio->nombre_completo) }}</div>
        <div>C.I.: {{ $socio->ci }}</div>
        <div>Placa: {{ strtoupper($socio->placa ?? 'S/P') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Fecha</th>
                <th style="width: 8%;">Número</th>
                <th style="width: 46%;">Concepto</th>
                <th class="text-right" style="width: 12%;">Ventas</th>
                <th class="text-right" style="width: 12%;">Cobros</th>
                <th class="text-right" style="width: 12%;">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @if($saldoAnterior > 0)
                <tr>
                    <td>01-01-{{ $anioActual }}</td>
                    <td>1</td>
                    <td>SALDO GESTION ANTERIOR {{ $anioActual - 1 }}</td>
                    <td class="text-right">{{ number_format($saldoAnterior, 2) }}</td>
                    <td class="text-right"></td>
                    <td class="text-right">{{ number_format($saldoAnterior, 2) }}</td>
                </tr>
            @endif

            @foreach($movimientosEsteAnio as $mov)
                <tr>
                    <td>{{ $mov['fecha'] }}</td>
                    <td>{{ str_pad($mov['numero'], 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $mov['concepto'] }}</td>
                    <td class="text-right">{{ $mov['venta'] > 0 ? number_format($mov['venta'], 2) : '' }}</td>
                    <td class="text-right">{{ $mov['cobro'] > 0 ? number_format($mov['cobro'], 2) : '' }}</td>
                    <td class="text-right">{{ number_format($mov['saldo'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>