<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="m-0 font-weight-bold" style="color: var(--color-primario, #1a429b);">
                <i class="fas fa-user-clock mr-2"></i> Personal de Control de Paradas
            </h2>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('message') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Formulario de Registro -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm" style="border-top: 4px solid var(--color-secundario, #fbd214);">
                <div class="card-header bg-light font-weight-bold">Registro de Control de Parada</div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold">Grupo Asignado <span class="text-danger">*</span></label>
                            <select wire:model.live="grupo_id" class="form-control border-primary" required>
                                <option value="">-- Seleccione un Grupo Activo --</option>
                                @foreach($grupos as $grupo)
                                    <option value="{{ $grupo->id }}">{{ $grupo->nombre }} ({{ $grupo->codigo }})</option>
                                @endforeach
                            </select>
                            @error('grupo_id') <span class="text-danger small">{{ $message }}</span> @enderror

                            @if($codigoPreview)
                                <div class="mt-2 p-2 rounded border d-flex justify-content-between align-items-center" style="background-color: #fff9db;">
                                    <small class="font-weight-bold text-dark"><i class="fas fa-key text-warning mr-1"></i> Código App a generar:</small>
                                    <span class="badge badge-dark px-2 py-1" style="font-size: 0.9rem; letter-spacing: 1px;">{{ $codigoPreview }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold">C.I. (Identificación Única) <span class="text-danger">*</span></label>
                            <input type="text" wire:model="ci" class="form-control" required>
                            @error('ci') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="text-muted font-weight-bold">Nombres <span class="text-danger">*</span></label>
                                <input type="text" wire:model="nombres" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="text-muted font-weight-bold">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" wire:model="apellidos" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold">Celular</label>
                            <input type="text" wire:model="celular" class="form-control">
                        </div>

                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold">Fotografía</label>
                            
                            @if ($foto)
                                <div class="text-center mb-3">
                                    <img src="{{ $foto->temporaryUrl() }}" class="img-thumbnail shadow-sm rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                                </div>
                            @endif

                            <div class="custom-file">
                                <input type="file" wire:model="foto" class="custom-file-input" accept="image/*">
                                <label class="custom-file-label text-truncate">Seleccionar imagen...</label>
                            </div>
                            <div wire:loading wire:target="foto" class="mt-1 small font-weight-bold" style="color: var(--color-primario, #1a429b);">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Cargando imagen...
                            </div>
                        </div>

                        <button type="submit" class="btn btn-block font-weight-bold shadow-sm mt-4" style="background-color: var(--color-primario, #1a429b); color: #ffffff;">
                            <i class="fas fa-save mr-1"></i> Registrar Personal de Control
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de personal -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover table-striped text-center align-middle mb-0">
                        <thead class="text-white" style="background-color: var(--color-primario, #1a429b);">
                            <tr>
                                <th>Foto</th>
                                <th>Código App</th>
                                <th>Nombre Completo</th>
                                <th>Grupo Asignado</th>
                                <th>C.I. / Celular</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($controles as $control)
                                <tr>
                                    <td class="align-middle">
                                        @if($control->foto_path)
                                            <img src="{{ asset('storage/' . $control->foto_path) }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary text-white d-inline-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge badge-warning text-dark px-2 py-1 font-weight-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                            {{ $control->codigo_control ?? 'SIN CÓDIGO' }}
                                        </span>
                                    </td>
                                    <td class="align-middle font-weight-bold">{{ mb_strtoupper($control->nombres . ' ' . $control->apellidos) }}</td>
                                    <td class="align-middle">
                                        @if($control->grupo)
                                            <span class="font-weight-bold" style="color: var(--color-primario, #1a429b);">{{ $control->grupo->nombre }}</span><br>
                                            <small class="text-muted">({{ $control->grupo->codigo }})</small>
                                        @else
                                            <span class="badge badge-secondary">Sin grupo</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge badge-light border text-dark">{{ $control->ci }}</span><br>
                                        <small class="text-muted">{{ $control->celular ?? '-' }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <button type="button" 
                                                class="btn btn-danger btn-sm" 
                                                onclick="confirm('¿Estás seguro de eliminar a {{ $control->nombres }}?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $control->id }})">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-muted">No hay personal de control registrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>