<div>
    <div class="container mt-3 mb-4 no-print text-center">
        <button onclick="window.print()" class="btn font-weight-bold shadow-sm px-4 mr-2" style="background-color: #1a429b; color: white;">
            <i class="fas fa-print mr-2"></i> Imprimir Reporte
        </button>
        <a href="{{ route('grupos.index') }}" class="btn btn-secondary font-weight-bold shadow-sm px-4">
            <i class="fas fa-arrow-left mr-2"></i> Volver al Buscador
        </a>
    </div>

    <style>
        /* Estructura para que se vea como hoja de papel en la pantalla */
        .print-container { width: 100%; max-width: 210mm; margin: 0 auto; background: white; color: black; font-family: Arial, sans-serif; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.15); margin-bottom: 20px;}
        
        .header-table { width: 100%; margin-bottom: 10px; }
        .header-table td { vertical-align: top; border: none; }
        
        .table-print { width: 100%; border-collapse: collapse; }
        .table-print th, .table-print td { border: 1px solid #777; padding: 4px; font-size: 13px; }
        .table-print th { text-align: center; font-weight: normal; color: #555; padding-bottom: 8px;}
        .table-print td { height: 32px; color: #444; } /* Altura fija para que entren 24 exactos */

        /* Reglas estrictas para la impresora */
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            body { margin: 0; background: white; -webkit-print-color-adjust: exact; }
            .print-container { box-shadow: none; margin: 0; padding: 0; margin-bottom: 0; page-break-after: always; }
            .print-container.last-page { page-break-after: auto; }
        }
    </style>

    @forelse($socios_chunked as $index => $chunk)
        <div class="print-container {{ $loop->last ? 'last-page' : '' }}">
            
            <table class="header-table">
                <tr>
                    <td style="width: 30%; text-align: left;">
                        <div style="font-weight: bold; font-size: 12px; margin-top: 15px;">MINISUR2021</div>
                    </td>
                    <td style="width: 40%; text-align: center; vertical-align: bottom; padding-bottom: 5px;">
                        <h3 style="margin: 0; text-decoration: underline; font-weight: normal; font-size: 20px; color: #333;">
                            Listado de {{ ucfirst($tipo_lista) }}s
                        </h3>
                        <div style="font-size: 12px; font-weight: bold; margin-top: 5px; color: #555;">Grupo: {{ $grupo->nombre }}</div>
                    </td>
                    <td style="width: 30%; text-align: right;">
                        @if($grupo->logo_path)
                            <img src="{{ asset('storage/' . $grupo->logo_path) }}" style="max-height: 70px; max-width: 90px; object-fit: contain;">
                        @endif
                    </td>
                </tr>
            </table>

            <table class="table-print">
                <thead>
                    <tr>
                        <th style="width: 4%;">N°</th>
                        <th style="width: 12%;">Código</th>
                        
                        @if($tipo_lista == 'Propietario')
                            <th style="width: 12%;">Placa</th>
                            <th style="width: 40%;">Propietario</th>
                            <th style="width: 12%;">Serie</th>
                        @else
                            <th style="width: 52%;">Conductor</th>
                            <th style="width: 12%;">C.I.</th>
                        @endif
                        
                        <th style="width: 20%;">Firma</th>
                    </tr>
                </thead>
                <tbody>
                    @php $contador = ($index * 24) + 1; @endphp
                    
                    @foreach($chunk as $socio)
                        <tr>
                            <td style="text-align: center; color: #777;">{{ $contador++ }}</td>
                            <td style="text-align: center;">{{ $socio->codigo }}</td>
                            
                            @if($tipo_lista == 'Propietario')
                                <td style="text-align: center;">{{ $socio->nombre_completo === 'VACANTE' ? '' : ($socio->placa ?? '') }}</td>
                                <td>{{ $socio->nombre_completo === 'VACANTE' ? '' : mb_strtoupper($socio->nombre_completo) }}</td>
                                <td style="text-align: center;">{{ $socio->nombre_completo === 'VACANTE' ? '' : ($socio->serie ?? '') }}</td>
                            @else
                                <td>{{ $socio->nombre_completo === 'VACANTE' ? '' : mb_strtoupper($socio->nombre_completo) }}</td>
                                <td style="text-align: center;">{{ $socio->nombre_completo === 'VACANTE' ? '' : ($socio->ci ?? '') }}</td>
                            @endif
                            
                            <td></td>
                        </tr>
                    @endforeach

                    @php $filasFaltantes = 24 - $chunk->count(); @endphp
                    @for($i = 0; $i < $filasFaltantes; $i++)
                        <tr>
                            <td style="text-align: center; color: transparent;">{{ $contador++ }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            @if($tipo_lista == 'Propietario')
                                <td></td> 
                            @endif
                        </tr>
                    @endfor
                </tbody>
            </table>

            <div style="text-align: right; font-size: 11px; margin-top: 15px; color: #666; line-height: 1.3;">
                Pagina {{ $index + 1 }}<br>
                {{ date('d-m-Y') }}<br>
                {{ date('H:i:s') }}<br>
                ADMIN
            </div>
            
        </div>
    @empty
        <div class="container text-center py-5 no-print">
            <h4 class="text-muted">No hay {{ strtolower($tipo_lista) }}s registrados en este grupo.</h4>
            <a href="{{ route('grupos.index') }}" class="btn btn-secondary mt-3">Volver al Buscador</a>
        </div>
    @endforelse
</div>