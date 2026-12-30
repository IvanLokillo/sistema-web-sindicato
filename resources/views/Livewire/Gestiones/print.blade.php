<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen Financiero - Gestión {{ $gestion }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 13px; color: #333; margin: 30px; }
        
        .header-title { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #2c3e50; padding-bottom: 15px; }
        .header-title h1 { margin: 0; font-size: 20px; color: #2c3e50; text-transform: uppercase; }
        .header-title h2 { margin: 5px 0 0 0; font-size: 15px; color: #555; font-weight: normal; }
        
        .fecha-impresion { text-align: right; font-size: 11px; color: #777; margin-bottom: 15px; }
        
        .cards-totales { display: flex; justify-content: space-between; margin-bottom: 20px; gap: 15px; }
        .card { flex: 1; border: 1px solid #ddd; padding: 12px; border-radius: 6px; background-color: #f8f9fa; }
        .card-title { font-size: 11px; text-transform: uppercase; color: #666; font-weight: bold; }
        .card-value { font-size: 16px; font-weight: bold; margin-top: 5px; }
        .text-success { color: #2e7d32; }
        .text-danger { color: #c62828; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e0e0e0; padding: 10px 12px; }
        th { background-color: #2c3e50; color: #ffffff; text-align: center; font-size: 12px; text-transform: uppercase; }
        td:first-child { text-align: left; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        tfoot tr { background-color: #eaeded; font-weight: bold; border-top: 2px solid #2c3e50; }
        
        @media print {
            body { margin: 0; }
            th { background-color: #2c3e50 !important; color: #ffffff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tr:nth-child(even) { background-color: #f9f9f9 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tfoot tr { background-color: #eaeded !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .text-success { color: #2e7d32 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .text-danger { color: #c62828 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="header-title">
        <h1>{{ $nombreSindicato }}</h1>
        <h2>RESUMEN FINANCIERO MENSUAL - GESTIÓN {{ $gestion }}</h2>
    </div>

    <div class="fecha-impresion">
        Fecha de reporte: {{ \Carbon\Carbon::now('America/La_Paz')->format('d/m/Y H:i') }}
    </div>

    <div class="cards-totales">
        <div class="card">
            <div class="card-title">Total Ingresos Anuales</div>
            <div class="card-value text-success">Bs. {{ number_format($total_ingresos, 2) }}</div>
        </div>
        <div class="card">
            <div class="card-title">Total Deudas Pendientes</div>
            <div class="card-value text-danger">Bs. {{ number_format($total_deudas, 2) }}</div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="text-align: left;">Mes</th>
                <th class="text-right">Ingresos (Bs.)</th>
                <th class="text-right">Deudas Pendientes (Bs.)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($resumen_mensual as $item)
            <tr>
                <td>{{ $item['mes'] }}</td>
                <td class="text-right text-success">Bs. {{ number_format($item['ingresos'], 2) }}</td>
                <td class="text-right text-danger">Bs. {{ number_format($item['deudas'], 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">No existen datos registrados para esta gestión.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th style="text-align: right; background-color: transparent; color: #333;">TOTAL ANUAL:</th>
                <th class="text-right text-success">Bs. {{ number_format($total_ingresos, 2) }}</th>
                <th class="text-right text-danger">Bs. {{ number_format($total_deudas, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>