<div class="container-fluid">
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('message') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header text-white" style="background-color: var(--color-primario, #1a429b);">
                    <h3 class="card-title mb-0" style="color: var(--color-secundario, #fbd214); font-weight: bold;">
                        <i class="fas fa-building"></i> Configuración de la Institución / Sindicato
                    </h3>
                </div>
                
                {{-- Corregido al método "guardar" del componente PHP --}}
                <form wire:submit.prevent="guardar">
                    <div class="card-body">
                        
                        <h5 class="border-bottom pb-2 mb-3" style="color: var(--color-primario, #1a429b); font-weight: bold;">
                            <i class="fas fa-palette"></i> Apariencia del Sistema
                        </h5>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Nombre del Sindicato (Texto Logo)</label>
                                <input type="text" wire:model="nombre" class="form-control" placeholder="Ej. Sindicato">
                                @error('nombre') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Logo (Opcional - Máx. 5MB)</label>
                                <input type="file" wire:model="logo" class="form-control-file">
                                @error('logo') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                
                                @if ($logo)
                                    <div class="mt-2 text-success">
                                        <small><i class="fas fa-check"></i> Nueva imagen seleccionada vista previa:</small><br>
                                        <img src="{{ $logo->temporaryUrl() }}" style="height: 50px; border-radius: 5px;" class="mt-1">
                                    </div>
                                @elseif ($logo_actual)
                                    <div class="mt-2">
                                        <small class="text-muted d-block">Logo Actual:</small>
                                        <img src="{{ asset('storage/' . $logo_actual) }}" alt="Logo Actual" style="height: 50px; background-color: #ccc; padding: 5px; border-radius: 5px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4 form-group">
                                <label>Color Primario (Ej. Cabeceras)</label>
                                <input type="color" wire:model="color_primario" class="form-control form-control-color w-100" style="height: 40px;">
                                @error('color_primario') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Color Secundario (Ej. Botones/Líneas)</label>
                                <input type="color" wire:model="color_secundario" class="form-control form-control-color w-100" style="height: 40px;">
                                @error('color_secundario') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Color de Fondo Menú</label>
                                <input type="color" wire:model="color_fondo" class="form-control form-control-color w-100" style="height: 40px;">
                                @error('color_fondo') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- CONFIGURACIÓN DE PERIODOS -->
                        <h5 class="border-bottom pb-2 mb-3 mt-4" style="color: var(--color-primario, #1a429b); font-weight: bold;">
                            <i class="fas fa-calendar-alt"></i> Configuración de Periodos (Aportes y Hojas de Ruta)
                        </h5>

                        <div class="row mb-4">
                            <div class="col-md-6 form-group">
                                <label>Día de inicio de la semana</label>
                                <select wire:model="dia_inicio_aportes" class="form-control">
                                    <option value="1">Lunes</option>
                                    <option value="2">Martes</option>
                                    <option value="3">Miércoles</option>
                                    <option value="4">Jueves</option>
                                    <option value="5">Viernes</option>
                                    <option value="6">Sábado</option>
                                    <option value="7">Domingo</option>
                                </select>
                                @error('dia_inicio_aportes') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Día de fin de la semana</label>
                                <select wire:model="dia_fin_aportes" class="form-control">
                                    <option value="1">Lunes</option>
                                    <option value="2">Martes</option>
                                    <option value="3">Miércoles</option>
                                    <option value="4">Jueves</option>
                                    <option value="5">Viernes</option>
                                    <option value="6">Sábado</option>
                                    <option value="7">Domingo</option>
                                </select>
                                @error('dia_fin_aportes') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-12">
                                <p class="text-muted text-sm"><i class="fas fa-info-circle"></i> Esto define cuándo empieza a correr la deuda de una nueva semana y cuál es el último día para pagar sin atraso.</p>
                            </div>
                        </div>

                        <h5 class="border-bottom pb-2 mb-3" style="color: var(--color-primario, #1a429b); font-weight: bold;">
                            <i class="fas fa-info-circle"></i> Datos Legales e Institucionales
                        </h5>
                        <p class="text-muted text-sm">Estos datos se utilizarán automáticamente en los recibos, hojas de ruta y reportes PDF.</p>
                        
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Dirección</label>
                                <input type="text" wire:model="direccion" class="form-control">
                                @error('direccion') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Ciudad</label>
                                <input type="text" wire:model="ciudad" class="form-control">
                                @error('ciudad') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Fecha de Fundación</label>
                                <input type="date" wire:model="fecha_fundacion" class="form-control">
                                @error('fecha_fundacion') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Personería Jurídica / NIT</label>
                                <input type="text" wire:model="personeria_juridica" class="form-control">
                                @error('personeria_juridica') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Afiliación (A qué federación pertenecen)</label>
                                <input type="text" wire:model="afiliacion" class="form-control">
                                @error('afiliacion') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn text-dark font-weight-bold" style="background-color: var(--color-secundario, #fbd214);">
                            <i class="fas fa-save"></i> Guardar Configuración
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>