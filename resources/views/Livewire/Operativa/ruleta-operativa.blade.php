<div class="card shadow-sm border-0 mb-4" style="border-top: 4px solid var(--color-secundario, #fbd214);">
    <div class="card-header text-white d-flex flex-wrap justify-content-between align-items-center" style="background-color: var(--color-primario, #1a429b);">
        <div>
            <h5 class="mb-0 font-weight-bold">
                <i class="fas fa-sync-alt mr-2"></i> Ruleta Operativa de Rotación Diaria
            </h5>
            <small class="text-light">
                Permutación Circular Activa: <strong>{{ $ruleta['cantidad_activa'] }}/{{ max($ruleta['total_lineas'], $ruleta['total_grupos']) }}</strong> pares operando
            </small>
        </div>

        <div class="d-flex align-items-center mt-2 mt-md-0">
            <label class="mb-0 mr-2 small font-weight-bold text-white">Fecha:</label>
            <input type="date" wire:model.live="fecha_seleccionada" class="form-control form-control-sm mr-2" style="width: 150px;">
            @if(!$esHoy)
                <button wire:click="volverHoy" class="btn btn-sm font-weight-bold" style="background-color: var(--color-secundario, #fbd214); color: #000;">
                    Hoy
                </button>
            @endif
        </div>
    </div>

    <div class="card-body bg-white">
        {{-- ALERTAS DE EMPAREJAMIENTO (Cuando sobran líneas o grupos) --}}
        @if($ruleta['lineas_espera']->count() > 0)
            <div class="alert alert-warning shadow-sm py-2 mb-3">
                <i class="fas fa-clock mr-1"></i>
                <strong>Línea(s) en espera de par:</strong>
                @foreach($ruleta['lineas_espera'] as $le)
                    <span class="badge badge-dark mx-1">Línea {{ $le->numero_linea }}</span>
                @endforeach
                <small class="d-block text-muted mt-1">Se integrará(n) automáticamente a la ruleta en cuanto se registre un nuevo grupo.</small>
            </div>
        @endif

        @if($ruleta['grupos_espera']->count() > 0)
            <div class="alert alert-warning shadow-sm py-2 mb-3">
                <i class="fas fa-clock mr-1"></i>
                <strong>Grupo(s) en espera de par:</strong>
                @foreach($ruleta['grupos_espera'] as $ge)
                    <span class="badge badge-dark mx-1">{{ $ge->nombre }} ({{ $ge->codigo }})</span>
                @endforeach
                <small class="d-block text-muted mt-1">Se integrará(n) automáticamente a la ruleta en cuanto se registre una nueva línea.</small>
            </div>
        @endif

        @if($ruleta['cantidad_activa'] === 0)
            <div class="text-center py-5 text-muted">
                <i class="fas fa-dharmachakra fa-3x mb-3"></i>
                <h5>Aún no hay suficientes pares (Línea + Grupo) para iniciar la ruleta.</h5>
                <p class="mb-0">Registra al menos 1 Línea y 1 Grupo en el sistema.</p>
            </div>
        @else
            <div class="row align-items-center">
                {{-- COLUMNA IZQUIERDA: RULETA VISUAL SVG --}}
                <div class="col-lg-6 text-center mb-4 mb-lg-0">
                    <div class="mb-2">
                        <span class="badge badge-pill px-3 py-2 text-uppercase" style="background-color: var(--color-primario, #1a429b); color: white; font-size: 0.85rem;">
                            <i class="far fa-calendar-check mr-1"></i> {{ $ruleta['fecha_formateada'] }}
                        </span>
                    </div>

                    @php
                        $n = $ruleta['cantidad_activa'];
                        $anguloSector = 360 / $n;
                        $cx = 250;
                        $cy = 250;
                        $rExterior = 235;
                        $rMedio = 165;
                        $rInterior = 38;
                        $coloresInternos = ['#1a429b', '#2b57b8', '#143378', '#3665cc', '#0f2861', '#22499e'];
                    @endphp

                    <div style="max-width: 470px; margin: 0 auto;">
                        <svg viewBox="0 0 500 500" class="w-100 h-auto" style="filter: drop-shadow(0px 6px 12px rgba(0,0,0,0.18));">
                            {{-- Borde exterior decorativo --}}
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $rExterior + 5 }}" fill="#0f2c6b" />

                            @foreach($ruleta['asignaciones'] as $index => $item)
                                @php
                                    // Empezamos desde arriba (-90 grados)
                                    $startDeg = ($index * $anguloSector) - 90;
                                    $endDeg = (($index + 1) * $anguloSector) - 90;
                                    $midDeg = ($startDeg + $endDeg) / 2;

                                    $startRad = deg2rad($startDeg);
                                    $endRad = deg2rad($endDeg);
                                    $midRad = deg2rad($midDeg);

                                    // Coordenadas anillo exterior (Líneas)
                                    $x1Ext = $cx + $rExterior * cos($startRad);
                                    $y1Ext = $cy + $rExterior * sin($startRad);
                                    $x2Ext = $cx + $rExterior * cos($endRad);
                                    $y2Ext = $cy + $rExterior * sin($endRad);

                                    $x1Med = $cx + $rMedio * cos($startRad);
                                    $y1Med = $cy + $rMedio * sin($startRad);
                                    $x2Med = $cx + $rMedio * cos($endRad);
                                    $y2Med = $cy + $rMedio * sin($endRad);

                                    // Coordenadas anillo interior (Grupos)
                                    $x1Int = $cx + $rInterior * cos($startRad);
                                    $y1Int = $cy + $rInterior * sin($startRad);
                                    $x2Int = $cx + $rInterior * cos($endRad);
                                    $y2Int = $cy + $rInterior * sin($endRad);

                                    $largeArc = $anguloSector > 180 ? 1 : 0;

                                    // Path anillo exterior (Línea)
                                    $pathExterior = "M $x1Med $y1Med L $x1Ext $y1Ext A $rExterior $rExterior 0 $largeArc 1 $x2Ext $y2Ext L $x2Med $y2Med A $rMedio $rMedio 0 $largeArc 0 $x1Med $y1Med Z";

                                    // Path anillo interior (Grupo)
                                    $pathInterior = "M $x1Int $y1Int L $x1Med $y1Med A $rMedio $rMedio 0 $largeArc 1 $x2Med $y2Med L $x2Int $y2Int A $rInterior $rInterior 0 $largeArc 0 $x1Int $y1Int Z";

                                    // Posición texto Línea (Anillo exterior)
                                    $rTextoLinea = ($rExterior + $rMedio) / 2;
                                    $txLinea = $cx + $rTextoLinea * cos($midRad);
                                    $tyLinea = $cy + $rTextoLinea * sin($midRad);
                                    $rotLinea = $midDeg + 90;

                                    // Posición texto Grupo (Radial en anillo interior)
                                    $rTextoGrupo = ($rMedio + $rInterior) / 2 + 5;
                                    $txGrupo = $cx + $rTextoGrupo * cos($midRad);
                                    $tyGrupo = $cy + $rTextoGrupo * sin($midRad);
                                    // Ajuste para que el texto siempre se lea derecho y no de cabeza
                                    $rotGrupo = ($midDeg > 90 && $midDeg < 270) ? $midDeg + 180 : $midDeg;

                                    $colorSector = $coloresInternos[$index % count($coloresInternos)];
                                @endphp

                                {{-- Sector Exterior: LÍNEA (Fondo amarillo institucional) --}}
                                <path d="{{ $pathExterior }}" fill="#fbd214" stroke="#0f2c6b" stroke-width="2.5" />
                                <text x="{{ $txLinea }}" y="{{ $tyLinea }}"
                                      fill="#0f2c6b"
                                      font-size="{{ $n > 12 ? '14' : '18' }}"
                                      font-weight="900"
                                      text-anchor="middle"
                                      dominant-baseline="middle"
                                      transform="rotate({{ $rotLinea }}, {{ $txLinea }}, {{ $tyLinea }})">
                                    {{ $item['numero_linea'] }}
                                </text>

                                {{-- Sector Interior: GRUPO (Fondo azul institucional rotatorio) --}}
                                <path d="{{ $pathInterior }}" fill="{{ $colorSector }}" stroke="#fbd214" stroke-width="2" />
                                <text x="{{ $txGrupo }}" y="{{ $tyGrupo }}"
                                      fill="#ffffff"
                                      font-size="{{ $n > 12 ? '9' : '11' }}"
                                      font-weight="bold"
                                      text-anchor="middle"
                                      dominant-baseline="middle"
                                      transform="rotate({{ $rotGrupo }}, {{ $txGrupo }}, {{ $tyGrupo }})">
                                    {{ \Illuminate\Support\Str::limit(strtoupper($item['grupo_nombre']), 14) }}
                                </text>
                            @endforeach

                            {{-- Eje Central de la Ruleta --}}
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $rInterior }}" fill="#fbd214" stroke="#0f2c6b" stroke-width="4" />
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="14" fill="#0f2c6b" />
                        </svg>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle"></i> Anillo exterior: <strong>Líneas fijas</strong> | Anillo interior: <strong>Grupos (rotan cada día a las 00:00)</strong>
                    </small>
                </div>

                {{-- COLUMNA DERECHA: TABLA DE ASIGNACIÓN DEL DÍA --}}
                <div class="col-lg-6">
                    <div class="table-responsive" style="max-height: 440px; overflow-y: auto;">
                        <table class="table table-bordered table-hover table-sm text-center mb-0">
                            <thead class="text-white" style="background-color: var(--color-primario, #1a429b);">
                                <tr>
                                    <th>Línea</th>
                                    <th>Ruta</th>
                                    <th>Grupo Asignado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ruleta['asignaciones'] as $item)
                                    <tr>
                                        <td class="align-middle font-weight-bold" style="background-color: #fff9db; color: #0f2c6b; font-size: 1.05rem;">
                                            {{ $item['numero_linea'] }}
                                        </td>
                                        <td class="align-middle small text-muted">
                                            {{ $item['origen'] }} - {{ $item['destino'] }}
                                        </td>
                                        <td class="align-middle font-weight-bold" style="color: var(--color-primario, #1a429b);">
                                            {{ $item['grupo_nombre'] }}
                                            <span class="badge badge-warning text-dark ml-1">{{ $item['grupo_codigo'] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>