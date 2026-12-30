<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="m-0 font-weight-bold" style="color: var(--color-primario, #1a429b);">
                <i class="fas fa-route mr-2"></i> Gestión de Líneas y Rutas
            </h2>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i> {{ session('message') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Formulario de Registro -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm" style="border-top: 4px solid var(--color-secundario, #fbd214);">
                <div class="card-header bg-light font-weight-bold">Registrar Nueva Línea</div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold">Número de Línea (Ej: 826)</label>
                            <input type="text" wire:model="numero_linea" class="form-control" required>
                            @error('numero_linea') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold">Punto de Origen</label>
                            <input type="text" wire:model="origen" class="form-control" placeholder="Ej: Ceja" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold">Punto de Destino</label>
                            <input type="text" wire:model="destino" class="form-control" placeholder="Ej: Zona Sur" required>
                        </div>
                        <button type="submit" class="btn btn-block font-weight-bold shadow-sm mt-3" style="background-color: var(--color-primario, #1a429b); color: #ffffff;">
                            <i class="fas fa-save mr-1"></i> Guardar Línea
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabla de Resultados -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover table-striped text-center align-middle mb-0">
                        <thead class="text-white" style="background-color: var(--color-primario, #1a429b);">
                            <tr>
                                <th>Línea</th>
                                <th>Ruta (Origen - Destino)</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lineas as $linea)
                                <tr>
                                    <td class="font-weight-bold" style="font-size: 1.2rem; color: var(--color-primario, #1a429b);">{{ $linea->numero_linea }}</td>
                                    <td>{{ $linea->origen }} <i class="fas fa-arrow-right mx-2 text-muted"></i> {{ $linea->destino }}</td>
                                    <td><span class="badge badge-success">Activo</span></td>
                                    <td>
                                        <button wire:click="delete({{ $linea->id }})" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-muted">No hay líneas registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>