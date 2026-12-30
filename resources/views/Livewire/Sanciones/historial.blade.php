<div class="container-fluid py-4">
    <div class="row mb-3">
        <div class="col-12">
            <h2 class="font-weight-bold text-dark"><i class="fas fa-user-shield mr-2"></i> Historial y Sanciones</h2>
        </div>
    </div>

    <!-- Buscador -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="font-weight-bold text-secondary mb-3"><i class="fas fa-search"></i> Buscar Socio</h5>
            <input type="text" wire:model.live="search" class="form-control form-control-lg" placeholder="Buscar por Nombre, Código o CI...">

            @if(count($resultados) > 0)
            <ul class="list-group mt-2 shadow-sm">
                @foreach($resultados as $item)
                <li class="list-group-item list-group-item-action d-flex align-items-center" style="cursor:pointer" wire:click="seleccionarSocio({{ $item->id }})">
                    <i class="fas fa-user text-muted mr-3"></i>
                    <div>
                        <span class="font-weight-bold text-dark">{{ $item->nombre_completo }}</span><br>
                        <small class="text-muted">Código: {{ $item->codigo }} | CI: {{ $item->ci }}</small>
                    </div>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>

    @if($socio_seleccionado)
    <div class="row">
        <!-- Formulario para Aplicar Sanción -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-top-danger">
                <div class="card-header bg-white">
                    <h5 class="font-weight-bold text-danger mb-0"><i class="fas fa-exclamation-triangle"></i> Aplicar Sanción</h5>
                    <small class="text-muted">Socio: {{ $socio_seleccionado->nombre_completo }}</small>
                </div>
                <div class="card-body">
                    @if (session()->has('message'))
                    <div class="alert alert-success small p-2">
                        <i class="fas fa-check"></i> {{ session('message') }}
                    </div>
                    @endif

                    <form wire:submit.prevent="guardarSancion">
                        <div class="form-group">
                            <label>Falta cometida</label>
                            <select wire:model="reglamento_id" class="form-control">
                                <option value="">-- Seleccione el reglamento --</option>
                                @foreach($reglamentos_activos as $reg)
                                <option value="{{ $reg->id }}">{{ $reg->categoria }}: {{ $reg->descripcion }}</option>
                                @endforeach
                            </select>
                            @error('reglamento_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Fecha de la infracción</label>
                            <input type="date" wire:model="fecha_sancion" class="form-control">
                            @error('fecha_sancion') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Observaciones (Opcional)</label>
                            <textarea wire:model="observaciones" class="form-control" rows="3" placeholder="Detalles extra de lo sucedido..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger btn-block mt-4">
                            <i class="fas fa-gavel mr-1"></i> Registrar Sanción Permanente
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Historial del Socio -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white font-weight-bold d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-history mr-1"></i> Historial Disciplinario</span>

                    <!-- BOTÓN DE IMPRESIÓN INTEGRADO -->
                    <button type="button"
                        onclick="window.open('{{ route('sanciones.print', $socio_seleccionado->id) }}', '_blank', 'width=800,height=600,scrollbars=yes,menubar=no,toolbar=no,location=no,status=no');"
                        class="btn btn-sm btn-warning">
                        <i class="fas fa-print"></i> Imprimir Historial
                    </button>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Falta (Reglamento)</th>
                                <th>Gravedad</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($socio_seleccionado->sanciones->sortByDesc('fecha_sancion') as $sancion)
                            <tr>
                                <td class="align-middle whitespace-nowrap">{{ \Carbon\Carbon::parse($sancion->fecha_sancion)->format('d/m/Y') }}</td>
                                <td class="align-middle">
                                    {{ $sancion->reglamento->descripcion ?? 'Reglamento no encontrado' }}
                                </td>
                                <td class="align-middle">
                                    @if($sancion->reglamento)
                                    @if($sancion->reglamento->categoria == 'Leve')
                                    <span class="badge badge-info">Leve</span>
                                    @elseif($sancion->reglamento->categoria == 'Intermedia')
                                    <span class="badge badge-warning">Intermedia</span>
                                    @else
                                    <span class="badge badge-danger">Grave</span>
                                    @endif
                                    @endif
                                </td>
                                <td class="align-middle text-muted small">
                                    {{ $sancion->observaciones ?? 'Sin observaciones' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-check-circle text-success mb-2" style="font-size: 2rem;"></i><br>
                                    El socio tiene un historial limpio.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>