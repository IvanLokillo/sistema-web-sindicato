<div class="container-fluid py-4">
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h2 class="m-0 font-weight-bold" style="color: var(--color-primario, #1a429b);">
                <i class="fas fa-user-edit mr-2"></i> Editar Datos de Socio
            </h2>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('socios.index') }}" class="btn btn-secondary font-weight-bold shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> Volver al Listado
            </a>
        </div>
    </div>

    <form wire:submit.prevent="update">
        <div class="row">
            <!-- COLUMNA PRINCIPAL DE DATOS -->
            <div class="col-md-9">

                <!-- 1. IDENTIFICACIÓN -->
                <div class="card shadow-sm mb-4" style="border-top: 4px solid var(--color-primario, #1a429b);">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-id-card mr-2" style="color: var(--color-primario, #1a429b);"></i>Identificación del Socio</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Tipo de Socio</label>
                                <input type="text" class="form-control font-weight-bold text-danger bg-light" value="{{ $tipo_socio === 'Conductor' ? 'Asalariado' : $tipo_socio }}" disabled readonly>
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Código Asignado</label>
                                <input type="text" class="form-control font-weight-bold text-danger bg-light" wire:model="codigo" disabled readonly>
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Grupo asignado</label>
                                <select wire:model="grupo_id" class="form-control {{ $tipo_socio === 'Propietario' ? 'bg-light text-danger font-weight-bold' : '' }}" {{ $tipo_socio === 'Propietario' ? 'disabled' : '' }}>
                                    <option value="">-- Sin Grupo --</option>
                                    @foreach($grupos as $g)
                                        <option value="{{ $g->id }}">{{ $g->nombre }} ({{ $g->codigo }})</option>
                                    @endforeach
                                </select>
                                @if($tipo_socio === 'Propietario')
                                    <small class="text-muted"><i class="fas fa-lock"></i> El grupo no se puede cambiar para Propietarios.</small>
                                @else
                                    <small class="text-success"><i class="fas fa-unlock"></i> Cambio permitido para Conductores.</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. DATOS GENERALES -->
                <div class="card shadow-sm mb-4" style="border-top: 4px solid var(--color-primario, #1a429b);">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-user mr-2" style="color: var(--color-primario, #1a429b);"></i>Datos Personales Generales</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 form-group mb-3">
                                <label class="font-weight-bold text-muted">Nombre Completo <span class="text-danger">*</span></label>
                                <input type="text" wire:model="nombre_completo" class="form-control" required>
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">C.I. <span class="text-danger">*</span></label>
                                <input type="text" wire:model="ci" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Fecha de Ingreso</label>
                                <input type="date" wire:model="fecha_ingreso" class="form-control">
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Teléfono</label>
                                <input type="text" wire:model="telefono" class="form-control">
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Celular</label>
                                <input type="text" wire:model="celular" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 form-group mb-3">
                                <label class="font-weight-bold text-muted">Dirección</label>
                                <input type="text" wire:model="direccion" class="form-control">
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Categoría de Licencia</label>
                                <select wire:model="categoria_licencia" class="form-control">
                                    <option value="">Seleccione...</option>
                                    <option value="A">Categoría A</option>
                                    <option value="B">Categoría B</option>
                                    <option value="C">Categoría C</option>
                                    <option value="P">Categoría Particular (P)</option>
                                    <option value="M">Categoría Motociclista (M)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted">Garante (Nombre)</label>
                                <input type="text" wire:model="garante" class="form-control">
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted">Cód. Garante / CI</label>
                                <input type="text" wire:model="cod_garante" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. DATOS DEL VEHÍCULO -->
                <div class="card shadow-sm mb-4" style="border-top: 4px solid var(--color-secundario, #fbd214);">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-car mr-2" style="color: var(--color-secundario, #fbd214);"></i>Datos del Vehículo</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Vehículo (Marca/Modelo)</label>
                                <input type="text" wire:model="vehiculo" class="form-control">
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Placa</label>
                                <input type="text" wire:model="placa" class="form-control" placeholder="Ej: 4766-XYZ">
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Chasis</label>
                                <input type="text" wire:model="chasis" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Color</label>
                                <input type="text" wire:model="color" class="form-control">
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">Combustible</label>
                                <select wire:model="tipo_combustible" class="form-control">
                                    <option value="">Seleccione...</option>
                                    <option value="Gasolina">Gasolina</option>
                                    <option value="GNV">GNV</option>
                                    <option value="Diésel">Diésel</option>
                                    <option value="Gasolina/GNV">Gasolina / GNV</option>
                                    <option value="Diésel/GNV">Diésel / GNV</option>
                                    <option value="Eléctrico">Eléctrico</option>
                                    <option value="Híbrido">Híbrido</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted">RUA</label>
                                <input type="text" wire:model="rua" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4 form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" wire:model="vehiculo_a_su_nombre" class="custom-control-input" id="vehiculo_a_su_nombre">
                                    <label class="custom-control-label font-weight-bold text-muted" for="vehiculo_a_su_nombre">Vehículo a su nombre</label>
                                </div>
                            </div>
                            <div class="col-md-4 form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" wire:model="doc_privado" class="custom-control-input" id="doc_privado">
                                    <label class="custom-control-label font-weight-bold text-muted" for="doc_privado">Tiene Documento Privado</label>
                                </div>
                            </div>
                            <div class="col-md-4 form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" wire:model="poder" class="custom-control-input" id="poder">
                                    <label class="custom-control-label font-weight-bold text-muted" for="poder">Tiene Poder Legal</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. OTROS Y OBSERVACIONES -->
                <div class="card shadow-sm mb-4" style="border-top: 4px solid var(--color-primario, #1a429b);">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-file-alt mr-2" style="color: var(--color-primario, #1a429b);"></i>Otros Detalles</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" wire:model="bloqueado_aportes" class="custom-control-input" id="bloqueado_aportes">
                                    <label class="custom-control-label font-weight-bold text-danger" for="bloqueado_aportes">
                                        <i class="fas fa-ban mr-1"></i> Bloqueado para Aportes / Hojas de ruta
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted">Antecedentes</label>
                                <textarea wire:model="antecedentes" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted">Observaciones</label>
                                <textarea wire:model="observaciones" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- COLUMNA LATERAL (FOTO Y BOTÓN GUARDAR) -->
            <div class="col-md-3">
                <div class="card shadow-sm sticky-top" style="top: 20px; border-top: 4px solid var(--color-secundario, #fbd214);">
                    <div class="card-header bg-light text-center">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-camera mr-2" style="color: var(--color-secundario, #fbd214);"></i>Fotografía</h6>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            @if ($foto)
                                <img src="{{ $foto->temporaryUrl() }}" class="img-thumbnail rounded" style="width: 180px; height: 210px; object-fit: cover; border: 2px solid var(--color-secundario, #fbd214);">
                                <small class="text-success d-block font-weight-bold mt-2">Nueva foto cargada</small>
                            @elseif ($foto_actual)
                                <img src="{{ asset('storage/' . $foto_actual) }}" class="img-thumbnail rounded shadow-sm" style="width: 180px; height: 210px; object-fit: cover;">
                                <small class="text-muted d-block mt-2">Foto actual registrada</small>
                            @else
                                <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center mx-auto border text-muted shadow-sm" style="width: 180px; height: 210px;">
                                    <i class="fas fa-user fa-4x mb-2 text-secondary"></i>
                                    <span style="font-size: 0.9rem;">Sin foto</span>
                                </div>
                            @endif
                        </div>

                        <div class="custom-file mb-2">
                            <input type="file" wire:model="foto" class="custom-file-input" id="subirFoto" accept="image/*">
                            <label class="custom-file-label btn btn-sm btn-outline-primary text-truncate text-left" for="subirFoto" style="cursor: pointer;">Cambiar Foto</label>
                        </div>
                        <div wire:loading wire:target="foto" class="text-primary mt-1 font-weight-bold mb-2" style="font-size: 0.8rem;">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Cargando imagen...
                        </div>
                        @error('foto') <span class="text-danger small d-block mb-2">{{ $message }}</span> @enderror
                        
                        <hr>
                        
                        <button type="submit" class="btn font-weight-bold btn-block shadow-sm text-white" style="background-color: var(--color-primario, #1a429b); border: none;">
                            <i class="fas fa-save mr-1"></i> GUARDAR CAMBIOS
                        </button>
                        <a href="{{ route('socios.index') }}" class="btn btn-light border font-weight-bold btn-block mt-2">
                            Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>