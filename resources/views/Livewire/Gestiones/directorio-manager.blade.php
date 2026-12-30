<div>
    <h2 class="mb-4">Administración de Directorios</h2>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> ¡Éxito!</h5>
            {{ session('message') }}
        </div>
    @endif

    <div class="row">
        <!-- Formulario de Registro (SE MANTIENE IGUAL) -->
        <div class="col-md-4">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Asignar Miembro</h3>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="guardarMiembro">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Gestión Inicio</label>
                                <input type="number" wire:model="gestion_inicio" class="form-control" placeholder="Ej: 2025">
                                @error('gestion_inicio') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Gestión Fin</label>
                                <input type="number" wire:model="gestion_fin" class="form-control" placeholder="Ej: 2026">
                                @error('gestion_fin') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Cargo (Ej: Secretario General)</label>
                            <input type="text" wire:model="cargo" class="form-control">
                            @error('cargo') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group position-relative">
                            <label>Socio (Nombre Completo)</label>

                            @if(!$socio_seleccionado_id)
                                <input type="text" wire:model.live="buscar_socio" class="form-control" placeholder="Escriba para buscar un socio..." autocomplete="off">
                                
                                @if(!empty($buscar_socio) && count($resultados_busqueda) > 0)
                                    <ul class="list-group position-absolute w-100 mt-1" style="z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                        @foreach($resultados_busqueda as $socio)
                                            <a href="#" wire:click.prevent="seleccionarSocio({{ $socio->id }}, '{{ $socio->nombre_completo }}')" class="list-group-item list-group-item-action py-2 text-primary font-weight-bold">
                                                <i class="fas fa-user-check mr-1"></i> {{ $socio->nombre_completo }}
                                            </a>
                                        @endforeach
                                    </ul>
                                @elseif(!empty($buscar_socio) && count($resultados_busqueda) == 0)
                                    <ul class="list-group position-absolute w-100 mt-1" style="z-index: 1000;">
                                        <li class="list-group-item text-muted text-center py-2">No se encontraron socios con ese nombre.</li>
                                    </ul>
                                @endif
                            @else
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light font-weight-bold" value="{{ $nombre_persona }}" readonly>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-danger" type="button" wire:click="removerSocioSeleccionado" title="Cambiar de socio">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <small class="text-success"><i class="fas fa-check-circle"></i> Socio asignado correctamente.</small>
                            @endif

                            @error('nombre_persona') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-block mt-4">
                            <i class="fas fa-save"></i> Guardar Miembro
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de Directorios Agrupada por Gestión -->
        <div class="col-md-8">
            
            @forelse($directoriosAgrupados as $periodo => $miembros)
                <div class="card card-outline card-info mb-4 shadow-sm">
                    <div class="card-header bg-light">
                        <h3 class="card-title font-weight-bold text-primary">
                            <i class="fas fa-calendar-alt mr-1"></i> Gestión: {{ $periodo }}
                        </h3>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Cargo</th>
                                    <th>Nombre</th>
                                    <th width="15%" class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($miembros as $m)
                                <tr>
                                    <td class="font-weight-bold text-secondary">{{ $m->cargo }}</td>
                                    <td>{{ $m->nombre_persona }}</td>
                                    <td class="text-center">
                                        <button wire:click="eliminarMiembro({{ $m->id }})" class="btn btn-sm btn-danger" title="Eliminar miembro">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="alert alert-default-info text-center py-5">
                    <i class="fas fa-users fa-3x mb-3 text-muted"></i><br>
                    <h5 class="text-muted">No hay directivos registrados históricamente.</h5>
                </div>
            @endforelse

        </div>
    </div>
</div>