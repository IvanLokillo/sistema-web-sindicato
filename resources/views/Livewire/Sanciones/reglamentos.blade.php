<div class="container-fluid py-4">
    <div class="row mb-3">
        <div class="col-12">
            <h2 class="font-weight-bold text-dark"><i class="fas fa-gavel mr-2"></i> Configuración de Reglamentos</h2>
            <p class="text-muted">Administra las faltas y sanciones permitidas en el sindicato.</p>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('message') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Formulario -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white font-weight-bold">
                    {{ $isEditMode ? 'Editar Reglamento' : 'Nuevo Reglamento' }}
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}">
                        <div class="form-group">
                            <label>Descripción de la Falta</label>
                            <textarea wire:model="descripcion" class="form-control" rows="3" placeholder="Ej: Faltar a la asamblea general sin justificación..."></textarea>
                            @error('descripcion') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Categoría</label>
                            <select wire:model="categoria" class="form-control">
                                <option value="Leve">Falta Leve</option>
                                <option value="Intermedia">Falta Intermedia</option>
                                <option value="Grave">Falta Grave</option>
                            </select>
                            @error('categoria') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-{{ $isEditMode ? 'warning' : 'success' }} btn-block">
                                <i class="fas fa-save mr-1"></i> {{ $isEditMode ? 'Actualizar' : 'Guardar Reglamento' }}
                            </button>
                            @if($isEditMode)
                                <button type="button" wire:click="resetInputFields" class="btn btn-secondary btn-block mt-2">Cancelar</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabla de Reglamentos -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold text-secondary">Listado de Faltas</h5>
                    <input type="text" wire:model.live="search" class="form-control w-50" placeholder="Buscar regla...">
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Descripción</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reglamentos as $reg)
                                <tr>
                                    <td class="align-middle">{{ $reg->descripcion }}</td>
                                    <td class="align-middle">
                                        @if($reg->categoria == 'Leve')
                                            <span class="badge badge-info">Leve</span>
                                        @elseif($reg->categoria == 'Intermedia')
                                            <span class="badge badge-warning">Intermedia</span>
                                        @else
                                            <span class="badge badge-danger">Grave</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <button wire:click="toggleActivo({{ $reg->id }})" class="btn btn-sm btn-{{ $reg->activo ? 'success' : 'secondary' }}">
                                            {{ $reg->activo ? 'Activo' : 'Inactivo' }}
                                        </button>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button wire:click="edit({{ $reg->id }})" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No se encontraron reglamentos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">
                    {{ $reglamentos->links() }}
                </div>
            </div>
        </div>
    </div>
</div>