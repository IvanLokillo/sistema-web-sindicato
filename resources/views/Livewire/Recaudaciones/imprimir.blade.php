<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Imprimir Recibo #{{ str_pad($recaudacion->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            margin: 0;
            size: 80mm auto;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            width: 72mm;
            margin: 0 auto;
            padding-top: 10px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        .border-bottom {
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }

        .border-top {
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 5px;
        }

        .d-flex {
            display: flex;
            justify-content: space-between;
        }

        .ticket {
            page-break-after: always;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th, td {
            text-align: left;
            padding: 3px 0;
            font-size: 10px;
        }

        .right { text-align: right; }

        .qr-code img {
            display: block;
            margin: 15px auto 5px auto;
        }

        .firmas {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            text-align: center;
        }

        .linea-firma {
            width: 45%;
            border-top: 1px dashed #000;
            padding-top: 5px;
            font-size: 10px;
        }
    </style>
</head>

<body>
    @php
        $fecha = \Carbon\Carbon::parse($recaudacion->fecha_emision);
        $cajero = strtoupper($recaudacion->cajero->name ?? 'CAJERO');
        $sindicato = \App\Models\Sindicato::first();
        
        // Conversión a Bs
        $montoEntero = floor($recaudacion->monto);
        $centavos = sprintf('%02d', round(($recaudacion->monto - $montoEntero) * 100));
        
        // Función nativa para convertir números a letras
        if (!function_exists('numeroALetras')) {
            function numeroALetras($numero) {
                $unidades = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE', 'DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISEIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE', 'VEINTE'];
                $decenas = ['', '', '', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
                $centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];

                if ($numero == 0) return 'CERO';
                if ($numero == 100) return 'CIEN';
                if ($numero <= 20) return $unidades[$numero];

                $str = '';
                if ($numero > 99) {
                    $str .= $centenas[floor($numero / 100)] . ' ';
                    $numero = $numero % 100;
                }
                if ($numero > 20) {
                    $str .= $decenas[floor($numero / 10)];
                    $numero = $numero % 10;
                    if ($numero > 0) $str .= ' Y ' . $unidades[$numero];
                } else if ($numero > 0) {
                    $str .= $unidades[$numero];
                }
                return trim($str);
            }
        }

        $literal = numeroALetras($montoEntero);

        // QR Data usa el ID de la base de datos como correlativo
        $qrData = "Recibo:{$recaudacion->id}|Monto:{$recaudacion->monto}|Fecha:{$fecha->format('d-m-Y')}";
        
        // Lógica de condicionales
        $esAporte = ($recaudacion->tipo_transaccion == 'aporte');
        $tituloRecibo = $esAporte ? 'APORTES DE INGRESO (VOLUNTARIO)' : 'PAGO HOJA DE RUTA';
        $concepto = $esAporte ? 'PAGO APORTE' : 'PAGO HOJA DE RUTA';

        // Calcular qué número de cuota es basado en el historial del conductor
        $numeroCuota = \App\Models\Recaudacion::where('socio_id', $recaudacion->socio_id)
            ->where('tipo_transaccion', $recaudacion->tipo_transaccion)
            ->where('id', '<=', $recaudacion->id)
            ->count();
    @endphp

    @foreach(['ORIGINAL', 'COPIA'] as $tipo_copia)
    <div class="ticket">
        
        <!-- Control del Encabezado (Logo o Nombre) -->
        @if($sindicato && $sindicato->logo)
            <div class="text-center" style="margin-bottom: 5px;">
                <img src="{{ asset('storage/' . $sindicato->logo) }}" alt="Logo Sindicato" style="max-height: 60px; max-width: 100%;">
            </div>
        @else
            <div class="text-center">
                <h2 style="margin:0; letter-spacing: 2px;">{{ $sindicato->nombre ?? 'MINI SUR' }}</h2>
            </div>
        @endif
        
        <div class="border-bottom" style="margin-top: 5px;"></div>

        <div class="d-flex" style="margin-top: 10px;">
            <div>
                GESTION {{ $fecha->format('Y') }}<br>
                N.I.T.
            </div>
            <div class="text-right">
                {{ $fecha->format('d-m-Y') }}<br>
                {{ $fecha->format('H:i:s') }}<br>
                {{ $cajero }}
            </div>
        </div>

        <div class="text-center font-bold" style="margin: 15px 0 10px 0; font-size: 11px;">
            {{ $tituloRecibo }} - {{ $tipo_copia }}
        </div>

        <div class="d-flex">
            <!-- Utilizamos el ID de la base de datos para el número de recibo físico -->
            <div>NUMERO: &nbsp;&nbsp;&nbsp;<b>{{ str_pad($recaudacion->id, 5, '0', STR_PAD_LEFT) }}</b></div>
            <div>FECHA PAGO: {{ $fecha->format('d-m-Y') }}</div>
        </div>

        <div class="d-flex" style="margin-top: 5px; margin-bottom: 5px;">
            <div style="padding-left: 15px;">Tipo: Efectivo</div>
            <div style="padding-right: 15px;">Cuota: {{ $numeroCuota }}</div>
        </div>

        <div>
            @if($recaudacion->socio)
                Socio: {{ $recaudacion->socio->codigo }} - {{ strtoupper($recaudacion->socio->nombre_completo) }}<br>
                @if(!$esAporte)
                    Placa: {{ strtoupper($recaudacion->socio->placa ?? 'S/P') }}
                @endif
            @else
                Socio: CONSUMIDOR FINAL
            @endif
        </div>

        <div class="border-bottom" style="margin-top: 10px;"></div>

        <table>
            <thead>
                <tr>
                    <th style="width: 80%;">Transacción</th>
                    <th class="right" style="width: 20%;">Monto</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <!-- Se imprime exactamente lo que generó el backend de Taquilla -->
                    <td>{{ $recaudacion->numero_recibo }}</td>
                    <td class="right">{{ number_format($recaudacion->monto, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="border-top"></div>

        <div class="d-flex" style="margin-top: 5px;">
            <div style="width: 60%; text-align: right;">Totales :</div>
            <div style="width: 40%; text-align: right;">{{ number_format($recaudacion->monto, 2) }}</div>
        </div>

        <div style="margin-top: 10px; margin-bottom: 15px; padding-left: 20px;">
            Son : {{ $literal }} {{ $centavos }}/100 BOLIVIANOS
        </div>

        <div style="margin-bottom: 15px;">
            Concepto &nbsp;&nbsp;{{ $concepto }}
        </div>

        <div class="d-flex font-bold" style="justify-content: center; margin-top: 20px;">
            <div style="margin-right: 20px;">Saldo a la fecha :</div>
            <div>{{ number_format($recaudacion->monto, 2) }}</div>
        </div>

        <div class="qr-code">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($qrData) }}" alt="QR">
        </div>

        <div class="firmas">
            <div class="linea-firma">
                <span style="display: block; margin-top: -10px;">Recibido por</span>
                SECRETARIO DE HACIENDA
            </div>
            <div class="linea-firma">
                <span style="display: block; margin-top: -10px;">Firma Interesado</span>
                Nombre:
            </div>
        </div>
        <div class="text-center font-bold" style="margin-top: 10px; font-size: 14px; letter-spacing: 2px;">
            CANCELADO
        </div>
    </div>
    @endforeach

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>