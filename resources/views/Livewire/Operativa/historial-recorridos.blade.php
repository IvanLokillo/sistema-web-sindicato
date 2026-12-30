<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="m-0 font-weight-bold" style="color: var(--color-primario, #1a429b);">
                <i class="fas fa-route mr-2"></i> Historial y Control de Recorridos
            </h2>
            <small class="text-muted">Verificación de escaneos QR, cumplimiento de línea diaria y geolocalización</small>
        </div>
    </div>

    {{-- PANEL DE BÚSQUEDA Y FILTRO DE FECHA --}}
    <div class="card shadow-sm mb-4" style="border-top: 4px solid var(--color-secundario, #fbd214);">
        <div class="card-body bg-light">
            <div class="row">
                {{-- Buscador de Socio --}}
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="font-weight-bold" style="color: var(--color-primario, #1a429b);">
                        <i class="fas fa-search mr-1"></i> Buscar Socio / Vehículo:
                    </label>
                    <input type="text"
                           wire:model.live="search"
                           class="form-control border-primary shadow-sm"
                           placeholder="Buscar por Placa, Código o Nombre del socio...">

                    @if(!empty($resultados))
                        <div class="list-group shadow mt-1 position-absolute w-100" style="z-index: 1000; max-height: 240px; overflow-y: auto;">
                            @foreach($resultados as $s)
                                <button type="button"
                                        wire:click="seleccionarSocio({{ $s->id }})"
                                        class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong style="color: var(--color-primario, #1a429b);">{{ $s->placa ?? 'S/P' }}</strong>
                                            — {{ $s->nombre_completo }}
                                        </div>
                                        <span class="badge badge-warning text-dark">
                                            {{ $s->codigo }} | {{ $s->grupo->nombre ?? 'Sin Grupo' }}
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Selector de Día / Mes / Año --}}
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="font-weight-bold" style="color: var(--color-primario, #1a429b);">
                        <i class="far fa-calendar-alt mr-1"></i> Fecha a consultar:
                    </label>
                    <div class="input-group shadow-sm">
                        <input type="date" wire:model.live="fecha_filtro" class="form-control border-primary">
                        <div class="input-group-append">
                            <button type="button" wire:click="hoy" class="btn font-weight-bold" style="background-color: var(--color-secundario, #fbd214); color: #000;" title="Ir a hoy">
                                Hoy
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Filtro por Estado --}}
                <div class="col-md-3">
                    <label class="font-weight-bold" style="color: var(--color-primario, #1a429b);">
                        <i class="fas fa-filter mr-1"></i> Estado:
                    </label>
                    <select wire:model.live="filtro_estado" class="form-control border-primary shadow-sm">
                        <option value="todos">Todos los registros</option>
                        <option value="cumplido">Solo Cumplidos</option>
                        <option value="observado">Solo Observados</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- FICHA DEL SOCIO SELECCIONADO Y EVALUACIÓN DE CUMPLIMIENTO DEL DÍA --}}
    @if($socioSeleccionado)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <div>
                        <span class="badge badge-primary px-2 py-1 mr-1">{{ $socioSeleccionado->tipo_socio ?? 'Socio' }}</span>
                        <span class="badge badge-warning text-dark px-2 py-1 mr-1">Cód: {{ $socioSeleccionado->codigo }}</span>
                        <span class="badge badge-dark px-2 py-1">Placa: {{ $socioSeleccionado->placa ?? 'S/P' }}</span>
                        <h4 class="font-weight-bold mt-2 mb-0" style="color: var(--color-primario, #1a429b);">
                            {{ mb_strtoupper($socioSeleccionado->nombre_completo) }}
                        </h4>
                        <small class="text-muted">
                            Grupo perteneciente: <strong>{{ $socioSeleccionado->grupo->nombre ?? 'Sin grupo asignado' }}</strong>
                            ({{ $socioSeleccionado->grupo->codigo ?? '-' }})
                        </small>
                    </div>
                    <button wire:click="limpiarSocio" class="btn btn-outline-secondary btn-sm mt-2 mt-md-0">
                        <i class="fas fa-times mr-1"></i> Ver todos los socios del día
                    </button>
                </div>

                @if($evaluacionDia)
                    <div class="alert alert-{{ $evaluacionDia['badge'] }} mb-0 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="fas {{ $evaluacionDia['badge'] === 'success' ? 'fa-check-circle' : ($evaluacionDia['badge'] === 'danger' ? 'fa-times-circle' : 'fa-exclamation-circle') }} fa-2x mr-3"></i>
                            <div>
                                <h6 class="font-weight-bold mb-1">{{ $evaluacionDia['titulo'] }} ({{ \Carbon\Carbon::parse($fecha_filtro)->format('d/m/Y') }})</h6>
                                <p class="mb-0 small">{{ $evaluacionDia['detalle'] }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- TABLA DE ESCANEOS Y GEOLOCALIZACIÓN QR --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: var(--color-primario, #1a429b);">
            <span class="font-weight-bold">
                <i class="fas fa-qrcode mr-2"></i>
                Escaneos Registrados — {{ \Carbon\Carbon::parse($fecha_filtro)->format('d/m/Y') }}
                @if($socioSeleccionado)
                    ({{ $socioSeleccionado->placa }})
                @endif
            </span>
            <span class="badge badge-warning text-dark font-weight-bold">
                Total: {{ $recorridos->count() }}
            </span>
        </div>

        <div class="card-body p-0 table-responsive bg-white">
            <table class="table table-hover table-striped align-middle mb-0 text-center">
                <thead style="background-color: #f4f6f9; color: var(--color-primario, #1a429b);">
                    <tr>
                        <th>Hora Escaneo</th>
                        <th>Socio / Placa</th>
                        <th>Grupo / Línea</th>
                        <th>Generación QR</th>
                        <th>Ubicación GPS (QR)</th>
                        <th>Controlador</th>
                        <th>Cumplimiento</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recorridos as $rec)
                        <tr>
                            <td class="align-middle">
                                <span class="font-weight-bold text-dark">
                                    {{ \Carbon\Carbon::parse($rec->fecha_hora_escaneo)->format('H:i:s') }}
                                </span><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($rec->fecha_recorrido)->format('d/m/Y') }}</small>
                            </td>

                            <td class="align-middle text-left">
                                <strong style="color: var(--color-primario, #1a429b);">{{ $rec->placa_registrada }}</strong>
                                <span class="badge badge-light border ml-1">{{ $rec->codigo_socio }}</span><br>
                                <small class="text-muted">{{ $rec->socio->nombre_completo ?? 'Socio eliminado' }}</small>
                            </td>

                            <td class="align-middle">
                                <span class="badge badge-warning text-dark font-weight-bold">
                                    Línea {{ $rec->numero_linea ?? ($rec->linea->numero_linea ?? 'S/L') }}
                                </span><br>
                                <small class="text-muted">{{ $rec->grupo->nombre ?? 'Sin grupo' }}</small>
                            </td>

                            <td class="align-middle">
                                <small class="font-weight-bold text-dark">
                                    {{ \Carbon\Carbon::parse($rec->fecha_generacion_qr)->format('d/m/Y') }}
                                </small><br>
                                <small class="text-secondary">
                                    <i class="far fa-clock"></i> {{ $rec->hora_generacion_qr }}
                                </small>
                            </td>

                            <td class="align-middle">
                                @if(!is_null($rec->latitud_qr) && !is_null($rec->longitud_qr))
                                    <small class="d-block font-monospace text-dark">
                                        {{ number_format($rec->latitud_qr, 6) }}, {{ number_format($rec->longitud_qr, 6) }}
                                    </small>
                                    @if(!is_null($rec->precision_gps_qr))
                                        <small class="text-muted d-block">Precisión: ±{{ number_format($rec->precision_gps_qr, 1) }} m</small>
                                    @endif
                                    <a href="https://www.google.com/maps?q={{ $rec->latitud_qr }},{{ $rec->longitud_qr }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-xs btn-outline-primary mt-1 px-2 py-0">
                                        <i class="fas fa-map-marker-alt text-danger mr-1"></i> Ver Mapa
                                    </a>
                                @else
                                    <span class="badge badge-light text-muted border">Sin GPS</span>
                                @endif
                            </td>

                            <td class="align-middle">
                                @if($rec->control)
                                    <span class="badge badge-dark">{{ $rec->control->codigo_control ?? 'ID ' . $rec->control_id }}</span><br>
                                    <small class="text-muted">{{ $rec->control->nombres }}</small>
                                @else
                                    <small class="text-muted">Control #{{ $rec->control_id }}</small>
                                @endif
                            </td>

                            <td class="align-middle">
                                @if($rec->estado_cumplimiento === 'cumplido')
                                    <span class="badge badge-success px-2 py-1">
                                        <i class="fas fa-check mr-1"></i> Cumplido
                                    </span>
                                @else
                                    <span class="badge badge-danger px-2 py-1">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Observado
                                    </span>
                                @endif

                                @if($rec->observacion)
                                    <small class="d-block text-danger mt-1" style="max-width: 220px; margin: 0 auto;">
                                        {{ $rec->observacion }}
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3" style="color: #ccc;"></i><br>
                                No existen escaneos registrados para esta búsqueda en la fecha seleccionada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>