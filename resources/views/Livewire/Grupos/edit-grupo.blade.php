<div class="container py-4">
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h2 class="m-0 font-weight-bold" style="color: #1a429b;">
                <i class="fas fa-edit mr-2"></i> Editar Grupo
            </h2>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('grupos.index') }}" class="btn btn-secondary font-weight-bold shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> Volver al Listado
            </a>
        </div>
    </div>

    <div class="card shadow-sm" style="border-top: 4px solid #1a429b;">
        <div class="card-header bg-light">
            <h5 class="m-0 font-weight-bold text-dark">Modificar Parámetros del Grupo</h5>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="save">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Código del Grupo <span class="text-danger">*</span></label>
                                <input type="text" wire:model="codigo" class="form-control form-control-lg text-uppercase" placeholder="Ej: G1" required>
                                @error('codigo') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-8 form-group mb-3">
                                <label class="font-weight-bold text-muted">Nombre del Grupo <span class="text-danger">*</span></label>
                                <input type="text" wire:model="nombre" class="form-control form-control-lg" placeholder="Ej: Grupo 1 de Mayo" required>
                                @error('nombre') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted"><i class="fas fa-user-tie mr-1 text-primary"></i> Límite de Propietarios <span class="text-danger">*</span></label>
                                <input type="number" wire:model="limite_propietarios" class="form-control" placeholder="Ej: 24" min="0" required>
                                @error('limite_propietarios') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted"><i class="fas fa-id-card mr-1 text-success"></i> Límite de Conductores <span class="text-danger">*</span></label>
                                <input type="number" wire:model="limite_conductores" class="form-control" placeholder="Ej: 24" min="0" required>
                                @error('limite_conductores') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 text-center border-left">
                        <label class="font-weight-bold text-muted d-block mb-2"><i class="fas fa-image mr-1"></i> Logo del Grupo</label>
                        
                        <div class="mb-3">
                            <!-- Lógica de previsualización: Nueva vs Actual -->
                            @if ($logo)
                                <img src="{{ $logo->temporaryUrl() }}" class="img-thumbnail rounded shadow-sm" style="max-height: 140px; max-width: 100%; object-fit: contain;">
                            @elseif ($logo_path_actual)
                                <img src="{{ asset('storage/' . $logo_path_actual) }}" class="img-thumbnail rounded shadow-sm" style="max-height: 140px; max-width: 100%; object-fit: contain;">
                            @else
                                <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center mx-auto border text-muted" style="width: 140px; height: 140px; border-style: dashed !important;">
                                    <i class="fas fa-images fa-2x mb-2 text-secondary"></i>
                                    <span style="font-size: 0.8rem;">Sin Logo</span>
                                </div>
                            @endif
                        </div>

                        <div class="custom-file">
                            <input type="file" wire:model="logo" class="custom-file-input" id="subirLogo" accept="image/*">
                            <label class="custom-file-label btn btn-sm btn-outline-secondary text-truncate" for="subirLogo">Cambiar Imagen</label>
                        </div>
                        
                        <div wire:loading wire:target="logo" class="text-primary mt-1 small font-weight-bold">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Procesando archivo...
                        </div>
                        @error('logo') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-right">
                    <a href="{{ route('grupos.index') }}" class="btn btn-light border font-weight-bold px-4 mr-2">Cancelar</a>
                    <button type="submit" class="btn font-weight-bold px-4 shadow-sm" style="background-color: #fbd214; color: #1a429b;">
                        <i class="fas fa-save mr-1"></i> Actualizar Grupo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>