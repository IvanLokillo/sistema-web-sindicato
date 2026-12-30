<div>
    <div class="row mb-3">
        <div class="col-sm-6">
            <!-- Título usando el color primario del sistema -->
            <h2 class="m-0 font-weight-bold" style="color: var(--color-primario, #1a429b);">Crear Nuevo Socio</h2>
        </div>
    </div>

    @if (session()->has('message'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div class="row">
            <div class="col-md-8">
                <!-- Datos Generales: Borde y título con Color Primario -->
                <div class="card shadow-sm mb-4" style="border-top: 3px solid var(--color-primario, #1a429b);">
                    <div class="card-header bg-light">
                        <h3 class="card-title font-weight-bold" style="color: var(--color-primario, #1a429b);">
                            <i class="fas fa-id-card mr-2"></i> Datos Generales
                        </h3>
                    </div>
                    <div class="card-body row">
                        <div class="form-group col-md-4">
                            <label>Tipo de Socio <span class="text-danger">*</span></label>
                            <select wire:model.live="tipo_socio" class="form-control" required>
                                <option value="">-- Seleccionar --</option>
                                <option value="Propietario">Propietario</option>
                                <option value="Conductor">Asalariado</option>
                                <option value="Ocasional">Ocasional</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Grupo <span class="text-danger">*</span></label>
                            <select wire:model.live="grupo_id" class="form-control" {{ $tipo_socio == 'Ocasional' ? 'disabled' : '' }}>
                                <option value="">-- Seleccione Grupo --</option>
                                @foreach($grupos as $g)
                                    <option value="{{ $g->id }}">{{ $g->nombre }} ({{ $g->codigo }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Código <span class="text-danger">*</span></label>
                            <input type="text" wire:model="codigo" class="form-control bg-light font-weight-bold" placeholder="Autogenerado" readonly required>
                            @error('codigo') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label>Fecha de Ingreso</label>
                            <input type="date" wire:model="fecha_ingreso" class="form-control">
                        </div>
                        <div class="form-group col-md-8">
                            <label>Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" wire:model="nombre_completo" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>C.I. <span class="text-danger">*</span></label>
                            <input type="text" wire:model="ci" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Teléfono</label>
                            <input type="text" wire:model="telefono" class="form-control">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Celular</label>
                            <input type="text" wire:model="celular" class="form-control">
                        </div>
                        
                        <div class="form-group col-md-8">
                            <label>Dirección</label>
                            <input type="text" wire:model="direccion" class="form-control">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Categoría de Licencia</label>
                            <select wire:model="categoria_licencia" class="form-control">
                                <option value="">-- Seleccionar --</option>
                                <option value="A">Categoría A</option>
                                <option value="B">Categoría B</option>
                                <option value="C">Categoría C</option>
                                <option value="P">Categoría Particular (P)</option>
                                <option value="M">Categoría Motociclista (M)</option>
                            </select>
                        </div>

                        <!-- CAMPOS DEL GARANTE -->
                        <div class="form-group col-md-6">
                            <label>Garante (Nombre)</label>
                            <input type="text" wire:model="garante" class="form-control" placeholder="Nombre completo del garante">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Cód. Garante / CI</label>
                            <input type="text" wire:model="cod_garante" class="form-control" placeholder="Carnet o código del garante">
                        </div>
                    </div>
                </div>

                <!-- Datos del Vehículo: Borde e ícono con Color Secundario para diferenciar -->
                <div class="card shadow-sm mb-4" style="border-top: 3px solid var(--color-secundario, #fbd214);">
                    <div class="card-header bg-light">
                        <h3 class="card-title font-weight-bold text-dark">
                            <i class="fas fa-car mr-2" style="color: var(--color-secundario, #fbd214);"></i> Datos del Vehículo
                        </h3>
                    </div>
                    <div class="card-body row">
                        <div class="form-group col-md-4">
                            <label>Vehículo</label>
                            <input type="text" wire:model="vehiculo" class="form-control" placeholder="Ej: Nissan Cóndor / King Long">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Placa</label>
                            <input type="text" wire:model="placa" class="form-control">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Color</label>
                            <input type="text" wire:model="color" class="form-control">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Tipo de Combustible</label>
                            <select wire:model="tipo_combustible" class="form-control">
                                <option value="">-- Seleccionar --</option>
                                <option value="Gasolina">Gasolina</option>
                                <option value="Diésel">Diésel</option>
                                <option value="GNV">Gas (GNV)</option>
                                <option value="Gasolina/GNV">Gasolina / GNV</option>
                                <option value="Diésel/GNV">Diésel / GNV</option>
                                <option value="Eléctrico">Eléctrico</option>
                                <option value="Híbrido">Híbrido</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Chasis</label>
                            <input type="text" wire:model="chasis" class="form-control">
                        </div>
                        <div class="form-group col-md-4">
                            <label>RUA</label>
                            <input type="text" wire:model="rua" class="form-control">
                        </div>
                        
                        <div class="form-group col-md-4 mt-2">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" id="v_nombre" wire:model="vehiculo_a_su_nombre">
                                <label for="v_nombre" class="custom-control-label">A su nombre</label>
                            </div>
                        </div>
                        <div class="form-group col-md-4 mt-2">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" id="doc_priv" wire:model="doc_privado">
                                <label for="doc_priv" class="custom-control-label">Doc. Privado</label>
                            </div>
                        </div>
                        <div class="form-group col-md-4 mt-2">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" id="poder" wire:model="poder">
                                <label for="poder" class="custom-control-label">Tiene Poder</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm text-center mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-light">
                        <h3 class="card-title font-weight-bold w-100"><i class="fas fa-camera text-secondary"></i> Fotografía</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 mx-auto" style="width: 150px; height: 180px; border: 2px dashed #ccc; border-radius: 10px; overflow: hidden; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                            @if ($foto)
                            <img src="{{ $foto->temporaryUrl() }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                            <span class="text-muted"><i class="fas fa-user fa-3x"></i></span>
                            @endif
                        </div>

                        <div class="custom-file mb-3 text-left">
                            <input type="file" wire:model="foto" class="custom-file-input" id="customFile" accept="image/*">
                            <label class="custom-file-label text-truncate" for="customFile" data-browse="Buscar">Subir Imagen</label>
                        </div>
                        <div wire:loading wire:target="foto" style="color: var(--color-primario, #1a429b);" class="small mb-2 font-weight-bold">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Cargando imagen...
                        </div>
                        @error('foto') <span class="text-danger small d-block mb-2">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 form-group mb-4">
                        <label class="font-weight-bold text-muted"><i class="fas fa-sticky-note mr-1"></i> Observaciones iniciales</label>
                        <textarea wire:model="observaciones" class="form-control" rows="3" placeholder="Escribe observaciones iniciales si el socio las requiere..."></textarea>
                    </div>
                </div>

                <!-- Botón: Fondo Primario, sin bordes raros y texto blanco -->
                <button type="submit" class="btn btn-block btn-lg font-weight-bold shadow text-white" style="background-color: var(--color-primario, #1a429b); border: none;">
                    <i class="fas fa-save mr-2"></i> GUARDAR SOCIO
                </button>
                <a href="{{ route('socios.index') }}" class="btn btn-light border font-weight-bold btn-block mt-2">
                    Cancelar
                </a>
            </div>
        </div>
    </form>
</div>